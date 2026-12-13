# Error Popup System — Contract & Reference

This document describes the error popup (toast) system used across the Absensi Siswa application, the standardized backend error envelope, and how to read and reproduce failures.

## 1. Error envelope (backend)

All Laravel exceptions are rendered into a single JSON shape:

```json
{
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Data yang dikirim tidak valid.",
    "status": 422,
    "source": "backend",
    "correlation_id": "a1b2c3d4-...",
    "details": { "nis": ["NIS sudah terdaftar."] },
    "route": "POST /register/siswa",
    "timestamp": "2026-12-13T04:17:59.470346Z"
  }
}
```

| Field | Meaning |
|-------|---------|
| `code` | Machine-readable error code (see §3). |
| `message` | Human-readable Indonesian message safe to show users. |
| `status` | HTTP status code. |
| `source` | Where the failure originated: `frontend`, `api`, `backend`, `database`. |
| `correlation_id` | Unique ID echoed in the `X-Correlation-ID` response header and server logs. |
| `details` | Optional structured details (e.g. validation errors per field). |
| `route` | `METHOD /path` of the failing request. |
| `timestamp` | ISO-8601 timestamp of the error. |

## 2. Backend implementation

- `app/Http/Middleware/AttachCorrelationId.php` — reads `X-Correlation-ID` from the request, generates one when missing, stores it on the request, and echoes it back in the `X-Correlation-ID` response header.
- `app/Support/CorrelationId.php` — holds the current correlation ID for the request.
- `app/Exceptions/ErrorEnvelope.php` — builds the standardized array.
- `bootstrap/app.php` (`withExceptions`) — maps exception types to codes/sources/messages, logs each error with correlation context (stack traces only in non-production), and returns:
  - **JSON/API/Inertia requests** → the standardized JSON envelope.
  - **Inertia HTML requests** → the `Errors/Error` Inertia page with the same fields.
  - **Regular HTML requests** → a plain text response with the correct status code (keeps redirect/403 assertions working in tests and browsers).
- `app/Exceptions/Authentication/InvalidCredentialsException.php` (401 `INVALID_CREDENTIALS`)
- `app/Exceptions/AccountInactiveException.php` (403 `ACCOUNT_INACTIVE`)
- `app/Exceptions/NisNotAvailableException.php` (422 `NIS_NOT_AVAILABLE`)

Validation errors still use Laravel's default "redirect back with errors" for regular HTML requests so session-based tests and non-JS browsers keep working.
## 3. HTTP status → code → source mapping

| HTTP status | Code | Source | Typical Indonesian message |
|-------------|------|--------|----------------------------|
| 400 | `VALIDATION_ERROR` | backend | `Data yang dikirim tidak valid.` |
| 401 | `UNAUTHENTICATED` / `INVALID_CREDENTIALS` | backend | `NIS/NIP atau password salah.` |
| 403 | `FORBIDDEN` / `ACCOUNT_INACTIVE` | backend | `Akses ditolak.` / `Akun Anda tidak aktif. Hubungi administrator.` |
| 404 | `NOT_FOUND` | backend | `Data tidak ditemukan.` |
| 419 | `SESSION_EXPIRED` | frontend | `Sesi kedaluwarsa.` |
| 422 | `VALIDATION_ERROR` / `NIS_NOT_AVAILABLE` | backend | `Data yang dikirim tidak valid.` / `NIS tidak tersedia atau sudah digunakan.` |
| 429 | `RATE_LIMITED` | backend | `Terlalu banyak percobaan masuk. Coba lagi dalam N detik.` |
| 500 | `INTERNAL_ERROR` | backend/database | `Terjadi kesalahan pada server.` |
| 503 | `SERVICE_UNAVAILABLE` | backend | `Layanan tidak tersedia.` |
| network failure | `NETWORK_ERROR` | frontend | `Tidak dapat terhubung ke server.` |
| Vue runtime error | `VUE_RUNTIME_ERROR` | frontend | `Terjadi kesalahan pada antarmuka.` |
| unhandled rejection | `UNHANDLED_REJECTION` | frontend | `Permintaan tidak terselesaikan.` |

## 4. How to read a toast in 10 seconds

Every toast/popup shows:

1. **Source badge** — `Frontend` (amber), `API` (rose), `Backend` (red), `Database` (purple).
2. **Status pill** — the HTTP status code with a semantic color.
3. **Short message** — the Indonesian user-facing message (e.g. `NIS/NIP atau password salah.`).
4. **Collapsible "Detail"** block — route (`METHOD /path`), component, code, correlation ID, timestamp, and validation details.
5. **"Salin Detail"** button — copies a JSON blob (`message`, `source`, `route`, `status`, `code`, `correlation_id`, `timestamp`, `details`) to the clipboard and confirms with `Detail disalin`.
6. **"Tutup"** button — dismisses the toast.

Auto-dismiss: non-critical toasts disappear after 8 seconds. 500 / database errors stay on screen until dismissed.

## 5. Correlation ID flow

1. Client (or the test) sends an optional `X-Correlation-ID` request header.
2. `AttachCorrelationId` middleware uses it, or generates a UUID when missing.
3. The ID is stored for the request and echoed back in the `X-Correlation-ID` response header.
4. The error envelope body includes `correlation_id`.
5. Laravel logs every error with `correlation_id`, plus `user_id`/`role`/`route`/`status`, so the same error can be traced from browser toast → response header → server log.

## 6. Reproducing the three canonical failures

### Frontend error
Trigger a Vue runtime error / unhandled rejection → toast with source `Frontend`, code `VUE_RUNTIME_ERROR` / `UNHANDLED_REJECTION`.

### Backend error
Trigger a Laravel exception (e.g. `abort(403)`, `ModelNotFoundException`, or an exception thrown in a controller) → toast with source `Backend`, the mapped code, and a correlation ID.

### Database error
Force a 500 whose underlying cause is a database failure → the backend tags the response `source: database` and shows a generic client message (`Terjadi kesalahan pada server. Hubungi administrator dengan kode korelasi.`) without leaking SQL or stack traces.

## 7. Frontend implementation

- `resources/js/stores/errorStore.ts` — `useErrorStore()` with `push`, `dismiss`, `clear`, 2-second de-duplication (same `code` + `route` + `message`), and a maximum of 5 visible toasts.
- `resources/js/Components/Errors/ErrorToastHost.vue` — mounted once in `AppLayout.vue` and `GuestLayout.vue`; renders toasts with source badge, status pill, collapsible detail, copy button, and close button.
- `resources/js/Components/Errors/SourceBadge.vue` — color-coded source badge.
- `resources/js/composables/useFormError.ts` — wraps Inertia `useForm` and pushes one summary validation toast per submit attempt.
- `resources/js/app.ts` — wires `http.onError`, `http.onHttpException`, `router.on('error')`, `app.config.errorHandler`, `window.onunhandledrejection`, and `window.onerror` into the store.

## 8. Inertia error pages

`resources/js/Pages/Errors/Error.vue` is the shared error page. Status-specific pages exist for `403`, `404`, `419`, `429`, `500`, `503` and render `Error` with Indonesian headlines:

| Page | Headline |
|------|----------|
| 403 | `Anda tidak memiliki akses ke halaman ini.` |
| 404 | `Halaman tidak ditemukan.` |
| 419 | `Sesi kedaluwarsa.` |
| 429 | `Terlalu banyak permintaan.` |
| 500 | `Terjadi kesalahan pada server.` |
| 503 | `Layanan tidak tersedia.` |

The CSRF (419) page tells the user: `Muat ulang halaman lalu coba lagi.`

All pages include the detail block and a `Kembali ke Dashboard` button.

## 9. Guardrails

- Stack traces, SQL, passwords, tokens, and full NIS/NIP are **never** leaked to the client in production; only `correlation_id` and a safe `code` are exposed.
- Inline field errors are **not** replaced — toasts are an additive safety net.
- Identical errors are de-duplicated within 2 seconds to avoid toast spam.

## 10. Running the tests

```bash
# Backend (Pest) — all green
php artisan test

# Frontend production build
npm run build
```

Note: Vitest/Vue Test Utils are not installed in this repository, so frontend unit tests are not run here. The frontend components were verified with `npm run build` (Vite compilation) and manual review against the design requirements.

