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

### B1 — TeacherFactory hardcodes unique identifier → test collisions ✅ FIXED
Factory now uses `fake()->unique()->numerify()` per teacher.

### B2 — LoginController mixes identifier + phone login ✅ FIXED
Login now authenticates purely on `identifier`+`password`. Phone fallback removed.

### B3 — `isBlocked()` never triggers ✅ FIXED
Now calls `$user->isBlocked()` method instead of reading non-existent property.

### B4 — AttendancePolicy::inputAttendance bogus class-created-at gate ✅ FIXED
Removed the meaningless condition; weekend check retained.

### B5 — No `password.change.required` route ❌ STILL MISSING
Referenced by LoginController but no route exists.

### B6 — No server-side password strength policy ❌ STILL MISSING
Only `min:8` on registration; no uppercase/digit/symbol requirement server-side.

### B7 — Student self-registration doesn't require pre-provisioned NIS ✅ FIXED
Added `Rule::exists('students', 'nis')` to registration.

### B8 — Attendance store doesn't re-verify weekend/future ⚠️ PARTIAL
Weekend blocked by policy (403); future date blocked by `before_or_equal:today` in request. No explicit weekend validation error in store.

### B9 — No custom 403 view ❌ STILL MISSING
`abort(403)` renders default Symfony error page.

### B10 — `User::identifier()` dead method ✅ FIXED
Removed the method and unused `CastsStringAttribute` import.

### B11 — ScheduleRequest allows `sabtu` ⚠️ NOTED
Minor inconsistency; not blocking.

## 2. Missing Features (vs spec)
| Feature | Status |
|---------|--------|
| Password change page + route (`password.change.required`) | ❌ missing |
| Admin password reset (temp password + must_change_password) | ❌ missing |
| Server-side password strength policy | ❌ missing |
| Custom 403 view | ❌ missing |
| Guru scope: create students only in homeroom class | ⚠️ partial |
| Weekend freeze enforced in Attendance store | ⚠️ partial (policy blocks) |
| Frontend tests (Vitest + Vue Test Utils) | ❌ not installed |

## 3. Test Coverage
- 31 passed / 0 failed (135 assertions) after fixes.
- No frontend tests (Vitest not installed).
- Route smoke tests cover all endpoints per role (RouteTest.php).
- Production build: `npm run build` ✅ passes.

## 4. Commits Made
1. `chore(test): setup test environment and audit inventory` — docs/AUDIT.md
2. `fix: add missing Request import in LoginController destroy` — fixed 500 on logout
3. `fix: identifier-only login, unique factory identifiers, attendance policy, registration NIS guard` — B1, B2, B3, B4, B7, B10
4. `fix(registration): link pre-provisioned student instead of duplicate; add role dashboard routes` — registration duplicate key bug + missing dashboard routes
5. `test(auth,register): identifier-based login, rate limit, pre-provisioned NIS flow` — rewrote AuthTest + RegisterTest
6. `fix(auth): register AuthServiceProvider and add AuthorizesRequests to CRUD controllers` — policies now work; controllers no longer 500
7. `fix(routes): remove duplicate attendance/recap route; test(routes): smoke test all endpoints per role` — route conflict + RouteTest.php
8. `docs(audit): update bug status and coverage after fixes`
9. `fix: guru scope on student create/update, set identifier+password, allow guru on students routes` — guru scope enforcement + NOT NULL password fix
10. `test(guru): scope tests for homeroom and head-of-major` — GuruScopeTest.php

## 5. Remaining Risks
- `password.change.required` route referenced by LoginController does not exist (B5) — users with `must_change_password=true` hit 500.
- No server-side password strength policy (B6) — only `min:8` enforced; UI has meter but server doesn't enforce.
- No custom 403 view (B9) — `abort(403)` shows default Symfony error page.
- Guru scope enforcement exists in controller but route middleware allows gurus on create/store with scope checks in controller.


