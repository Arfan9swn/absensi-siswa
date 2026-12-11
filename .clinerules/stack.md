# Project Stack Rules — Laravel 13 + Vue 3 + MySQL

This project uses **Laravel 13** (PHP) as the backend, **Vue 3** with
**Inertia.js v3** as the frontend, and **MySQL** as the database. Tailwind CSS
handles styling. All conventions below are mandatory for this project.

Global rules (`programming-principles.md`, `ui-design.md`, `git-version-control.md`)
still apply. This file adds stack-specific detail and overrides only where stated.

---

## 1. Environment & Versions

### Hard requirements
- **PHP 8.3+** (Laravel 13 minimum) 
- **Laravel 13.x** (`^13.0` in `composer.json`)
- **Node.js 20+**
- **MySQL 8.0+** (or MariaDB 10.6+; see §3 for the MariaDB caveat)
- **Inertia.js v3** (`@inertiajs/vue3@^3.0` and `inertiajs/inertia-laravel@^3.0`)
- **Vue 3.5+** (Composition API)
- **Tailwind CSS** (v3 or v4 — follow whatever the project skeleton ships with)

### Verification before starting
- Check `composer.json` for `laravel/framework: ^13.0`.
- Check `package.json` for `@inertiajs/vue3: ^3.0` and `vue: ^3.5`.
- Check `php -v` reports 8.3 or higher.
- If any of these are wrong, **stop and tell the user** before writing code.

---

## 2. Laravel 13 Conventions

### Required patterns
- **Strict types** in every PHP file: `declare(strict_types=1);` at the top.
- **Typed signatures** on every method: parameters and return types.
- **Form Requests** for all validation — never `$request->validate()` inline
  unless the validation is trivial (single field, no custom messages).
- **Policies** for authorization on `update`, `delete`, and any ownership check.
  Call `$this->authorize(...)` in controllers or use `#[Authorize]` attributes.
- **Resource controllers** for CRUD (`Route::resource`).
- **Eloquent relationships** declared on both sides (`hasMany` / `belongsTo`).
- **Eager loading** on every list query (`->with('user')`). N+1 is a bug.

### Laravel 13 specifics
- **CSRF middleware is now `PreventRequestForgery`**, not `VerifyCsrfToken`.
  When excluding middleware in tests, use the new class name .
- **PHP attributes** are preferred for declarative config:
  - `#[Middleware('auth')]` on controllers
  - `#[Authorize('update', 'comment')]` on controller methods 
  - `#[Tries(3)]`, `#[Backoff(60)]` on jobs (if jobs are added)
- **`Cache::touch($key, $seconds)`** exists — use it to extend TTL without
  fetching and re-storing .
- **Queue routing** via `Queue::route(JobClass::class, connection: ..., queue: ...)`
  in a service provider — do not scatter queue names across jobs .
- **MySQL joined deletes**: Laravel 13 now includes `ORDER BY` / `LIMIT` in
  joined `DELETE` queries. MySQL may throw `QueryException` for syntax it does
  not support. **Do not use `ORDER BY`/`LIMIT` on joined deletes** unless you
  have verified the MySQL version supports it .
- **`upsert` with MySQL/MariaDB** requires a non-empty `uniqueBy` — an empty
  array throws `InvalidArgumentException` .
- **Cache serialization is hardened by default** (`serializable_classes => false`).
  If you cache PHP objects, list the allowed classes in `config/cache.php`
  under `serializable_classes` .

### Things to avoid
- Do not use `VerifyCsrfToken` — it is deprecated. Use `PreventRequestForgery` .
- Do not rely on implicit route model binding for soft-deleted models without
  `withTrashed()`.
- Do not disable CSRF for any state-changing route. If a webhook or external
  callback needs exclusion, ask the user first.

---

## 3. MySQL Conventions

### Configuration
- `.env` must use:
  ```
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=sugguestee
  DB_USERNAME=...
  DB_PASSWORD=...
  DB_CHARSET=utf8mb4
  DB_COLLATION=utf8mb4_unicode_ci
  ```
- **Never commit `.env`.** `.env.example` contains placeholder values only.
- `config/database.php` should use `env()` for all connection values —
  do not hardcode credentials .

### Schema rules
- **Engine:** InnoDB (default in Laravel migrations).
- **Charset:** `utf8mb4` / `utf8mb4_unicode_ci` — required for emoji in
  user-generated content (comments may contain emojis; UI chrome may not).
- **Foreign keys:** `$table->foreignId('user_id')->constrained()->cascadeOnDelete();`
  — choose `cascadeOnDelete`, `nullOnDelete`, or `restrictOnDelete` deliberately
  and document why in a migration comment.
- **Indexes:** every foreign key gets an index automatically. Add explicit
  indexes for columns used in `WHERE` or `ORDER BY` in hot paths (e.g.,
  `comments.created_at` if you paginate by it).
- **Never edit the database by hand.** Schema changes go through migrations.

### Query rules
- **No raw SQL** unless the query builder cannot express it. If raw SQL is
  necessary, use bindings — never string concatenation.
- **No `SELECT *` in application queries.** Select the columns you render.
- **Paginate all lists.** Default `paginate(15)` unless the user specifies.
- **Use `DB::transaction()`** for any operation touching more than one table or
  one table plus an external service.

### MariaDB caveat
If the environment uses MariaDB instead of MySQL:
- Vector queries and some newer MySQL features may not be available.
- Joined deletes with `ORDER BY` / `LIMIT` may throw on MariaDB before 11.8.1
  . Verify the version before relying on this syntax.
- `upsert` uses the table's primary/unique indexes — the second argument is
  ignored on MariaDB and MySQL .

---

## 4. Vue 3 + Inertia v3 Conventions

### Vue component rules
- **`<script setup lang="ts">` only.** Options API is forbidden in new code.
  If an existing file uses Options API, convert it when you touch it .
- **Typed `defineProps` and `defineEmits`** — use the type-only form:
  ```ts
  const props = defineProps<{ comment: Comment; canEdit: boolean }>();
  const emit = defineEmits<{ update: [id: number]; delete: [id: number] }>();
  ```
- **`ref()` over `reactive()`** for all reactive state. `reactive()` is allowed
  only for a bag of related fields that are always accessed together and never
  destructured .
- **Never mutate props.** Emit events instead. Use `defineModel()` for `v-model`
  bindings.
- **Composables** start with `use`, return a plain object of refs/computeds/
  functions, and clean up side effects in `onUnmounted` .
- **Component files are PascalCase** (`CommentCard.vue`), one component per file.
- **Props are typed and required where mandatory.** Optional props have defaults
  via `withDefaults` or destructuring defaults.

### Inertia v3 rules
- **Forms use `useForm`** from `@inertiajs/vue3`. Never use `fetch` or raw
  Axios for form submissions.
- **Server validation errors** surface via `form.errors`. Display them inline
  next to the relevant field.
- **Flash messages** come through shared Inertia props (`flash.success`,
  `flash.error`) — render them as banners or toasts.
- **Inertia v3 replaces Axios** with a built-in XHR client. Do not install
  Axios for Inertia requests. If you need standalone HTTP, use `useHttp` or
  `fetch` .
- **The `@inertiajs/vite` plugin** handles page resolution. Do not hand-write
  `resolve` callbacks unless the plugin is not in use .
- **Deferred props** (`Inertia::defer(...)`) are available — use them for
  non-critical data that should not block initial render.

### Tailwind rules
- **Utility classes only.** No custom CSS files for component styling.
- **No inline `style=""`** unless the value is genuinely dynamic (computed
  widths, transforms, CSS variables set from JS).
- **Responsive by default** — mobile-first with `sm: md: lg:`.
- **Focus states are mandatory** on every interactive element
  (`focus-visible:ring-2 focus-visible:ring-indigo-500`).
- **Touch targets ≥ 44px** on mobile (`min-h-11 min-w-11` or `p-3`).

### State management
- **Local state by default.** Props and Inertia page props cover most needs.
- **Pinia only if genuinely global state emerges.** Do not add Pinia
  preemptively. If you do add it, one store per concern, no god stores.
- **URL state** (filters, pagination, search) lives in query strings, not
  component state, so it survives reloads and is shareable.

---

## 5. Project Structure (Locked)

Do not invent new top-level directories. Place files here:

```
app/
├── Http/
│   ├── Controllers/          # Resource controllers only
│   ├── Middleware/
│   └── Requests/             # One Form Request per action that validates
├── Models/                   # Eloquent models
├── Policies/                 # One policy per model that needs authz
└── Providers/

config/                       # Laravel config (do not edit unless necessary)

database/
├── migrations/               # One migration per schema change
└── seeders/                  # Realistic Indonesian seed data

lang/
└── id/                       # Indonesian validation/auth/pagination messages

resources/
├── css/                      # app.css — Tailwind directives only
├── js/
│   ├── Components/           # Reusable Vue components
│   │   ├── Icons/            # Custom icon components (per ui-design.md)
│   │   └── ...
│   ├── Layouts/              # GuestLayout.vue, AppLayout.vue
│   ├── Pages/                # Inertia pages (Auth/Login.vue, Comments/Index.vue)
│   └── app.ts                # Inertia entry point
└── views/
    └── app.blade.php         # Root template (lang="id")

routes/
└── web.php                   # All routes
```

### Naming rules (locked)
- Controllers: `CommentController` (singular model + `Controller`)
- Models: `Comment`, `User` (singular, PascalCase)
- Form Requests: `StoreCommentRequest`, `UpdateCommentRequest`
- Policies: `CommentPolicy`
- Vue pages: `Comments/Index.vue`, `Auth/Login.vue` (folder + PascalCase)
- Vue components: `CommentCard.vue`, `CommentForm.vue` (PascalCase)
- Migrations: default Laravel timestamped format
- DB tables: plural snake_case (`comments`, `users`)
- DB columns: snake_case (`user_id`, `created_at`)

---

## 6. Authentication (Project-Specific)

This project uses **phone-number-only authentication** — no password.

### Rules
- Login form accepts **Nama** and **Nomor Telepon** (both required).
- Phone number is the unique identifier. Validate Indonesian format:
  `^(\+62|62|0)8[1-9][0-9]{6,11}$`
- If the phone exists, log the user in and update the name if it changed.
- If the phone does not exist, create the user and log them in.
- Use `Auth::login($user)` and Laravel's session guard.
- **No password column** in the `users` table — do not add one "for later".
- **No registration route** — login handles both create and authenticate.
- All guestbook routes are behind `auth` middleware.
- Logout is `POST /logout` with CSRF, invalidates the session, regenerates the
  token, and redirects to the login page.

### Security
- Rate-limit the login route (`throttle:5,1`) to prevent phone enumeration.
- Do not reveal whether a phone exists in error messages — always say
  "Nama atau nomor telepon tidak valid" for any failure.
- Mask phone numbers in the UI (`0812****789`).

---

## 7. Localization (Locked to Indonesian)

- `config/app.php`: `'locale' => 'id'`, `'fallback_locale' => 'id'`,
  `'faker_locale' => 'id_ID'`.
- `lang/id/` must contain `validation.php`, `auth.php`, `passwords.php`,
  `pagination.php` — all in Indonesian.
- **Every user-facing string is Indonesian.** See `ui-design.md` for the
  glossary and the emoji ban.
- Carbon output uses Indonesian: `->translatedFormat('d F Y')` and
  `->diffForHumans()` with `app()->setLocale('id')` set per request (Laravel
  does this automatically from `APP_LOCALE=id`).
- `<html lang="id">` in `resources/views/app.blade.php`.
- Seeder content is natural Indonesian (see the original project brief).

---

## 8. Testing (If Tests Are Added)

- **Pest** is the preferred test framework unless the project already uses
  PHPUnit. Match the existing convention.
- **Feature tests** for every route: login, comment create/update/delete,
  authorization failures, validation failures.
- **Use `RefreshDatabase`** on tests that touch the DB.
- **Use factories** for test data — no inline `DB::table()->insert()`.
- **Assert Inertia responses** with `AssertableInertia`:
  ```php
  $response->assertInertia(fn (Assert $page) => $page
      ->component('Comments/Index')
      ->has('comments.data', 15)
  );
  ```
- Frontend tests are optional unless the user asks. If added, use Vitest.

---

## 9. Commands (Locked)

Do not run package managers or build commands without the user asking.

| Task | Command |
|---|---|
| Install PHP deps | `composer install` |
| Install JS deps | `npm install` |
| Run migrations | `php artisan migrate` |
| Fresh migrate + seed | `php artisan migrate:fresh --seed` (⚠️ destructive — confirm first) |
| Run dev server | `php artisan serve` |
| Run Vite | `npm run dev` |
| Build for prod | `npm run build` |
| Run tests | `./vendor/bin/pest` (or `php artisan test`) |
| Lint PHP | `./vendor/bin/pint` |
| Type-check Vue | `npm run type-check` (if configured) |

**Never run `migrate:fresh`, `db:wipe`, or `db:seed` without explicit
confirmation.** These destroy data.

---

## 10. Self-Audit Before Finishing

Before reporting any task complete, verify against this project's stack:

- [ ] PHP 8.3+ syntax; `declare(strict_types=1);` in every PHP file.
- [ ] All validation via Form Requests (or trivial inline for single fields).
- [ ] All `update`/`delete` actions authorized via Policy or `#[Authorize]`.
- [ ] All list queries eager-load relationships (`->with(...)`).
- [ ] All lists paginated.
- [ ] All multi-step writes inside `DB::transaction()`.
- [ ] Migrations use `foreignId()->constrained()` with deliberate `onDelete`.
- [ ] No `VerifyCsrfToken` references — use `PreventRequestForgery` if needed.
- [ ] MySQL charset is `utf8mb4` / `utf8mb4_unicode_ci`.
- [ ] Vue components use `<script setup lang="ts">` and typed `defineProps`/
      `defineEmits`.
- [ ] All forms use Inertia's `useForm`, not `fetch`/Axios.
- [ ] All async actions have loading and error states.
- [ ] Tailwind utilities only; no custom CSS files for components.
- [ ] All user-facing strings in Bahasa Indonesia; `lang/id/` is complete.
- [ ] No emojis in UI chrome (see `ui-design.md`).
- [ ] No new dependencies installed without user approval.
- [ ] Output ends with `Stack Compliance: PASS` or
      `Stack Compliance: FIXED (n issues)`.

If any item fails, fix it before returning. Do not hand back code that violates
this file.

---

## 💡 Design notes

- **§1 (versions) is the gate.** Laravel 13 requires PHP 8.3+ , and Inertia v3 has its own breaking changes . Verifying the environment first prevents the agent from writing code that won't run.
- **§2 (Laravel 13 specifics) captures the traps.** The `VerifyCsrfToken` → `PreventRequestForgery` rename, the joined-delete MySQL behavior, and `upsert`'s stricter `uniqueBy` are the three things that will bite an agent writing Laravel 12 habits into a 13 project .
- **§4 (Vue/Inertia) locks the frontend patterns.** `<script setup lang="ts">` and typed `defineProps` are non-negotiable in Vue 3 codebases — letting the agent mix Options API creates inconsistency . Inertia v3's `useForm` and the Axios removal are equally load-bearing .
- **§5 (structure) prevents invention.** Agents love to create `app/Services/` or `resources/js/helpers/` on a whim. Locking the tree means every file has an obvious home.
- **§6 (auth) is project-specific and cannot be inferred.** Phone-only auth is unusual enough that the agent will default to password auth if not told explicitly. Every rule here exists because the default would be wrong.
- **§10 is the enforcement.** Same pattern as your other rules — a checklist the agent must verify against its own output, with a compliance line that forces the check to happen.

Register it at `.clinerules/project-stack.md` and it will load alongside your global rules. The priority order in `programming-principles.md` §17 means global rules win on conflict — except where this file says "locked", which is a deliberate override for project-specific decisions.