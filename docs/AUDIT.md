# Absensi Siswa — Test Audit & Bug Report

## 0. Inventory

### Stack
Laravel 13.46, PHP 8.5.7, MySQL 8.4.3, Vue 3 + Inertia.js v3, Tailwind CSS.
Pest PHP (feature tests only). No Vitest/Vue Test Utils installed.

### Roles
`admin`, `guru`, `siswa`. Auth is identifier-based (NIS for siswa, NIP for guru/admin) + password. No email anywhere.

### Routes (app-facing)
| Route | Method | Middleware | Controller |
|-------|--------|------------|------------|
| `/` | GET | — | redirect to login |
| `login` | GET/POST | guest | LoginController@create/store |
| `logout` | POST | auth | LoginController@destroy |
| `dashboard` | GET | auth | DashboardController@index |
| `register/siswa` | GET/POST | guest | StudentRegisterController@create/store |
| `majors/*` | resource | role:admin | MajorController |
| `classes/*` | resource | role:admin | ClassController |
| `teachers/*` | resource | role:admin | TeacherController |
| `students/*` | resource | role:admin | StudentController |
| `subjects/*` | resource | role:admin | SubjectController |
| `schedules/*` | resource | role:admin | ScheduleController |
| `attendance` | GET | role:admin,guru | AttendanceController@index |
| `attendance/{schedule}/create` | GET | role:admin,guru | AttendanceController@create |
| `attendance/{schedule}` | POST | role:admin,guru | AttendanceController@store |
| `attendance/{schedule}/edit` | GET | role:admin,guru | AttendanceController@edit |
| `attendance/recap` | GET | role:admin,guru | AttendanceController@recap (`attendance.recap`) |
| `attendance/recap` | GET | role:admin | AttendanceController@recap (`attendance.recap.admin`) |
| `attendance/history` | GET | role:siswa | AttendanceController@studentHistory |

### Models
`User` (identifier, identifier_type, password, role, must_change_password), `Teacher` (user_id, major_id, nip, is_homeroom, is_head_of_major), `Student` (user_id, class_id, nis), `ClassModel` (name, major_id, homeroom_teacher_id), `Major` (code, name), `Subject` (code, name), `Schedule` (class_id, subject_id, teacher_id, day, start_time, end_time), `Attendance` (student_id, schedule_id, date, status, marked_by_teacher_id, note).

### Policies
StudentPolicy, TeacherPolicy, ClassPolicy, MajorPolicy, SubjectPolicy, SchedulePolicy, AttendancePolicy. RoleMiddleware gates routes; model policies gate `$this->authorize()` calls.

### Existing tests (baseline)
9 passing, 6 failing:
- `AuthTest` (3 fail): outdated phone-based login tests, app now uses identifier+password.
- `AttendanceTest` (3 fail): `UniqueConstraintViolationException` because `TeacherFactory` hardcodes `identifier => '198502022010012002'` (unique on `users.identifier`), so creating >1 teacher collides.
- `RegisterTest` (2 pass): student registration happy path + invalid class rejection.

## 1. Bugs Found

### B1 — TeacherFactory hardcodes unique identifier → test collisions
**File**: `database/factories/TeacherFactory.php` line 24  
**Impact**: Any test creating two `Teacher` records throws `UniqueConstraintViolationException` on `users.identifier`. Breaks AttendanceTest and any multi-teacher test.  
**Fix**: Make the factory create a unique identifier per teacher (drop the hardcoded value).

### B2 — LoginController mixes identifier + phone login (spec violation)
**File**: `app/Http/Controllers/Auth/LoginController.php`  
**Spec**: Auth is identifier-based (NIS/NIP) only; no phone login.  
**Actual**: `store()` first looks up by `identifier`, then falls back to `phone`+`name`, and `StoreLoginRequest` validates only `identifier`+`password` (no `phone` rule), so the phone fallback path can never validate `phone`. Inconsistent/dead code.  
**Fix**: Remove phone fallback; authenticate purely on `identifier`+`password`.

### B3 — `isBlocked()` never triggers (blocked check is dead)
**File**: `app/Models/User.php` line 104; `LoginController.php` line 59  
**Actual**: `LoginController` reads `$user->isBlocked ?? false`. `isBlocked()` is a **method**, not a property, so PHP returns `null` → `?? false` → blocked users are never rejected.  
**Fix**: Call `$user->isBlocked()`.

### B4 — AttendancePolicy::inputAttendance has bogus class-created-at gate
**File**: `app/Policies/AttendancePolicy.php` line 69  
**Actual**: `now()->toDateString() >= $schedule->class->created_at?->toDateString()` — allows input only "after class creation date", which is meaningless and can wrongly block teachers.  
**Fix**: Remove; weekend + not-future checks already exist elsewhere.

### B5 — No `password.change.required` route (referenced but missing)
**File**: `LoginController.php` line 69 references `route('password.change.required')`; no route exists.  
**Impact**: Users with `must_change_password=true` hit a 500/route-not-found instead of a change-password page.

### B6 — No server-side password strength policy
**Spec**: Password strength policy enforced on register, change password, admin reset.  
**Actual**: Only `min:8` on registration; no uppercase/digit/symbol requirement anywhere server-side. `PasswordStrengthMeter.vue` exists only in UI.

### B7 — Student self-registration doesn't require pre-provisioned NIS
**Spec**: Registration must claim an existing `students.nis`.  
**Actual**: `StoreStudentRegisterRequest` only checks `nis` is *unique* on students/users, not that it *exists* in `students`. Anyone can register with any NIS.  
**Fix**: Add `Rule::exists('students', 'nis')` to registration.

### B8 — Attendance store doesn't re-verify weekend/future server-side
**File**: `AttendanceController@store`; `AttendanceRequest`  
**Actual**: `create()`/`edit()` check weekend + future date, but `store()` trusts the client. A malicious/guru user could POST a weekend/future date.  
**Fix**: Add weekend + future-date validation to `AttendanceRequest`/`store`.

### B9 — No custom 403 view
**Spec**: 403 page renders Indonesian "Anda tidak memiliki akses ke halaman ini."  
**Actual**: `RoleMiddleware` uses `abort(403, ...)` → default Symfony error page (English, stack trace in debug).  
**Fix**: Register a custom 403 view or exception rendering.

### B10 — `User::identifier()` method returns a Cast object (dead/confusing code)
**File**: `app/Models/User.php` line 43  
**Actual**: `identifier()` returns `new CastsStringAttribute(...)` instead of the attribute value. Never used correctly (controller reads `$user->identifier` attribute directly).  
**Fix**: Remove or convert to a proper accessor.

### B11 — ScheduleRequest allows `sabtu` but attendance freezes weekends
Minor inconsistency: schedules can be created on Saturday but attendance cannot be taken. Not a bug per se, but worth noting.

## 2. Missing Features (vs spec)
| Feature | Status |
|---------|--------|
| Password change page + route (`password.change.required`) | ❌ missing |
| Admin password reset (temp password + must_change_password) | ❌ missing |
| Server-side password strength policy | ❌ missing |
| Custom 403 view | ❌ missing |
| Guru scope: create students only in homeroom class | ⚠️ partial (StudentPolicy allows all gurus to create; controller filters classes but `create()` doesn't enforce scope on store) |
| Weekend freeze enforced in Attendance store | ❌ missing (B8) |
| Frontend tests (Vitest + Vue Test Utils) | ❌ not installed |
| Route smoke test (every route exercised) | ❌ missing |

## 3. Test Coverage Baseline
- 9 pass / 6 fail (all pre-existing AuthTest/AttendanceTest issues above).
- No frontend tests.
- No route smoke tests.

## 4. Next Steps (planned commits)
1. `fix(test): make TeacherFactory use unique identifier` — fix B1, unblock AttendanceTest
2. `fix(auth): identifier-only login, remove phone fallback` — fix B2
3. `fix(auth): call isBlocked() method` — fix B3
4. `fix(attendance): remove bogus class-created-at policy gate` — fix B4
5. `fix(registration): require pre-provisioned NIS in students table` — fix B7
6. `fix(attendance): server-side weekend + future date guard` — fix B8
7. `test(auth): rewrite for identifier-based login + rate limit + session regen`
8. `test(attendance): weekend freeze, daily reset, teacher scope, unique constraint`
9. `test(routes): smoke test all endpoints per role`
10. `docs(audit): final findings + fixes`

