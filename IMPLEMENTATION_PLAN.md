# Absensi Siswa - Implementation Plan

## Phase 1: Foundation & Configuration
- [x] Update `.env.example` and `.env` for MySQL, Indonesian locale, Asia/Jakarta timezone
- [x] Update `config/app.php` for Indonesian locale and timezone
- [x] Install/verify Laravel Breeze or implement custom auth
- [x] Create base layouts (GuestLayout, AppLayout)
- [x] Create navigation components per role

## Phase 2: Database & Models (Migrations, Models, Relationships)
- [x] Create `majors` migration and model
- [x] Create `classes` migration and model
- [x] Create `teachers` migration and model
- [x] Create `students` migration and model
- [x] Create `subjects` migration and model
- [x] Create `schedules` migration and model
- [x] Create `attendances` migration and model
- [x] Update `users` table with `role` enum
- [x] Add foreign keys and indexes

## Phase 3: Authentication & Authorization
- [x] Update User model with role enum
- [x] Create login page (Indonesian UI)
- [x] Implement role-based redirect after login
- [x] Create Policies for all models
- [x] Register policies in AuthServiceProvider
- [x] Add middleware for role checking

## Phase 4: Admin Features
- [x] CRUD Jurusan (Majors)
- [x] CRUD Kelas (Classes)
- [x] CRUD Guru (Teachers)
- [x] CRUD Siswa (Students)
- [x] Assign Wali Kelas / Ketua Jurusan
- [x] CRUD Mata Pelajaran (Subjects)
- [x] CRUD Jadwal (Schedules)
- [x] Admin Dashboard with statistics

## Phase 5: Teacher Features
- [x] Teacher Dashboard with today's schedules
- [x] Attendance input page per schedule
- [x] Attendance correction
- [x] Teacher attendance reports

## Phase 6: Student Features
- [x] Student Dashboard with attendance summary
- [x] Attendance history/recap per subject
- [x] Overall attendance percentage

## Phase 7: Reports & Exports
- [x] Admin attendance reports with filters
- [x] Teacher attendance reports
- [x] CSV export functionality

## Phase 8: Seeders & Demo Data
- [x] Create factories for all models
- [x] Create DatabaseSeeder with demo data
- [x] 1 admin, 2+ majors, 3 classes, teachers, students, subjects, schedules

## Phase 9: Testing & Polish
- [x] Feature tests for critical paths (written, requires SQLite ext to run)
- [x] Run migrations and seeders
- [x] Frontend build and linting
- [ ] Final verification (requires DB)

## Phase 10: Documentation
- [ ] Update README with installation steps
- [x] Commit all changes with atomic commits