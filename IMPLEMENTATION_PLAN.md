# Absensi Siswa - Implementation Plan

## Phase 1: Foundation & Configuration
- [ ] Update `.env.example` and `.env` for MySQL, Indonesian locale, Asia/Jakarta timezone
- [ ] Update `config/app.php` for Indonesian locale and timezone
- [ ] Install/verify Laravel Breeze or implement custom auth
- [ ] Create base layouts (GuestLayout, AppLayout)
- [ ] Create navigation components per role

## Phase 2: Database & Models (Migrations, Models, Relationships)
- [ ] Create `majors` migration and model
- [ ] Create `classes` migration and model
- [ ] Create `teachers` migration and model
- [ ] Create `students` migration and model
- [ ] Create `subjects` migration and model
- [ ] Create `schedules` migration and model
- [ ] Create `attendances` migration and model
- [ ] Update `users` table with `role` enum
- [ ] Add foreign keys and indexes

## Phase 3: Authentication & Authorization
- [ ] Update User model with role enum
- [ ] Create login page (Indonesian UI)
- [ ] Implement role-based redirect after login
- [ ] Create Policies for all models
- [ ] Register policies in AuthServiceProvider
- [ ] Add middleware for role checking

## Phase 4: Admin Features
- [ ] CRUD Jurusan (Majors)
- [ ] CRUD Kelas (Classes)
- [ ] CRUD Guru (Teachers)
- [ ] CRUD Siswa (Students)
- [ ] Assign Wali Kelas / Ketua Jurusan
- [ ] CRUD Mata Pelajaran (Subjects)
- [ ] CRUD Jadwal (Schedules)
- [ ] Admin Dashboard with statistics

## Phase 5: Teacher Features
- [ ] Teacher Dashboard with today's schedules
- [ ] Attendance input page per schedule
- [ ] Attendance correction
- [ ] Teacher attendance reports

## Phase 6: Student Features
- [ ] Student Dashboard with attendance summary
- [ ] Attendance history/recap per subject
- [ ] Overall attendance percentage

## Phase 7: Reports & Exports
- [ ] Admin attendance reports with filters
- [ ] Teacher attendance reports
- [ ] CSV export functionality

## Phase 8: Seeders & Demo Data
- [ ] Create factories for all models
- [ ] Create DatabaseSeeder with demo data
- [ ] 1 admin, 2+ majors, 3 classes, teachers, students, subjects, schedules

## Phase 9: Testing & Polish
- [ ] Feature tests for critical paths
- [ ] Run migrations and seeders
- [ ] Frontend build and linting
- [ ] Final verification

## Phase 10: Documentation
- [ ] Update README with installation steps
- [ ] Commit all changes with atomic commits