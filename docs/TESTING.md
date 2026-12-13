# Testing — Absensi Siswa

## Test Layers
| Layer | Tool | Coverage | Command |
|-------|------|----------|---------|
| Backend feature | Pest PHP | Auth, registration, attendance, CRUD, routes, guru scope | `php artisan test` |
| Frontend build | Vite | Production asset compilation | `npm run build` |

## Prerequisites
- PHP 8.3+
- MySQL 8.0+ (database `absen`, user `root` no password) — configured in `.env`
- Node.js 20+ (for `npm run build`)

## Running the Backend Tests
```bash
cd /path/to/absensi-siswa
php artisan test
```

Expected: all tests green (31 passed, 135 assertions as of last audit).

Individual test files:
```bash
php artisan test tests/Feature/AuthTest.php
php artisan test tests/Feature/RegisterTest.php
php artisan test tests/Feature/AttendanceTest.php
php artisan test tests/Feature/RouteTest.php
php artisan test tests/Feature/GuruScopeTest.php
```

## Running the Frontend Build
```bash
npm run build
```

Expected: `✓ built in X.XXs` with assets in `public/build/`.

## Test Database
Tests use `RefreshDatabase` which wraps each test in a transaction and rolls back. The test database is the same MySQL `absen` database configured in `.env` (no separate `.env.testing` exists). MySQL-specific constraints (unique indexes, enum types, foreign keys) are exercised against the real database.

## What Is Tested
- **Auth**: login page, identifier+NIP/NIS login, wrong password, unknown identifier, missing fields, logout, session regeneration, rate limiting (5 attempts/min → 429)
- **Registration**: happy path with pre-provisioned NIS, unknown NIS rejection, invalid class rejection, duplicate NIS rejection, auto-login after registration
- **Routes**: all guest/auth/admin/guru/siswa endpoints smoke-tested with correct status codes (200/302/403/429)
- **Attendance**: weekend freeze (create + store), future date rejection, non-assigned teacher 403, idempotent store (unique constraint), invalid status rejection
- **Guru scope**: homeroom sees own class students, head-of-major sees major students, homeroom creates in own class, guru cannot create outside scope, guru without assignment cannot create
- **CRUD**: admin index/create/store for majors, classes, teachers, subjects, schedules

## What Is NOT Tested
- Frontend/Vue components (Vitest + Vue Test Utils not installed)
- Password strength policy server-side (only `min:8` enforced)
- Custom 403 view
- Password change flow (`password.change.required` route missing)

## CI Notes
No CI configuration present. Run `php artisan test && npm run build` as the CI gate.
