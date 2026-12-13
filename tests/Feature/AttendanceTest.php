<?php

use App\Models\Attendance;
use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;

test('admin can access attendance index', function () {
    $admin = User::factory()->admin()->create();
    Teacher::factory()->create(['user_id' => $admin->id]);

    $this->actingAs($admin);

    $response = $this->get(route('attendance.index'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Attendance/Index'));
});

test('guru can access attendance index', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);

    $this->actingAs($guru);

    $response = $this->get(route('attendance.index'));
    $response->assertOk();
});

test('siswa cannot access attendance index', function () {
    $siswa = User::factory()->siswa()->create();
    Student::factory()->create(['user_id' => $siswa->id]);

    $this->actingAs($siswa);

    $this->get(route('attendance.index'))->assertForbidden();
});

test('guru can access attendance create page', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
    ]);

    $this->actingAs($guru);

    $response = $this->get(route('attendance.create', $schedule));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Attendance/Create'));
});

test('guru can store attendance', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
    ]);
    $student = Student::factory()->create(['class_id' => $class->id]);

    $this->actingAs($guru);

    $response = $this->post(route('attendance.store', $schedule), [
        'date' => now()->toDateString(),
        'attendances' => [
            [
                'student_id' => $student->id,
                'status' => 'masuk',
                'note' => '',
            ],
        ],
    ]);

    $response->assertRedirect(route('attendance.index'));
    $response->assertSessionHas('success');

    $this->assertDatabaseHas('attendances', [
        'student_id' => $student->id,
        'schedule_id' => $schedule->id,
        'status' => 'masuk',
    ]);
});

test('siswa cannot access attendance create page', function () {
    $siswa = User::factory()->siswa()->create();
    Student::factory()->create(['user_id' => $siswa->id]);

    $schedule = Schedule::factory()->create();

    $this->actingAs($siswa);

    $this->get(route('attendance.create', $schedule))->assertForbidden();
});

test('dashboard loads for admin', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Dashboard/Index'));
});

test('dashboard loads for guru', function () {
    $guru = User::factory()->guru()->create();

    $this->actingAs($guru);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Dashboard/Guru'));
});

test('dashboard loads for siswa', function () {
    $siswa = User::factory()->siswa()->create();

    $this->actingAs($siswa);

    $response = $this->get(route('dashboard'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Dashboard/Siswa'));

// ---------- Attendance: weekend freeze ----------
test('guru cannot input attendance on weekend schedule', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'sabtu',
    ]);

    $this->actingAs($guru);
    $this->get(route('attendance.create', $schedule))->assertForbidden();
});

test('guru cannot store attendance on weekend schedule', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'sabtu',
    ]);
    $student = Student::factory()->create(['class_id' => $class->id]);

    $this->actingAs($guru);
    $this->post(route('attendance.store', $schedule), [
        'date' => now()->toDateString(),
        'attendances' => [['student_id' => $student->id, 'status' => 'masuk', 'note' => '']],
    ])->assertForbidden();
});

// ---------- Attendance: future date rejected ----------
test('guru cannot store attendance for future date', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
    ]);
    $student = Student::factory()->create(['class_id' => $class->id]);

    $this->actingAs($guru);
    $this->post(route('attendance.store', $schedule), [
        'date' => now()->addDay()->toDateString(),
        'attendances' => [['student_id' => $student->id, 'status' => 'masuk', 'note' => '']],
    ])->assertSessionHasErrors('date');
});

// ---------- Attendance: teacher scope ----------
test('non-assigned teacher cannot input attendance for another teacher schedule', function () {
    $guru = User::factory()->guru()->create();
    $otherGuru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $otherTeacher = Teacher::factory()->create(['user_id' => $otherGuru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
    ]);

    $this->actingAs($otherGuru);
    $this->get(route('attendance.create', $schedule))->assertForbidden();
});

// ---------- Attendance: unique constraint / idempotent ----------
test('attendance store is idempotent for same student/schedule/date', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
    ]);
    $student = Student::factory()->create(['class_id' => $class->id]);

    $this->actingAs($guru);

    $this->post(route('attendance.store', $schedule), [
        'date' => now()->toDateString(),
        'attendances' => [['student_id' => $student->id, 'status' => 'masuk', 'note' => '']],
    ])->assertRedirect();

    $this->post(route('attendance.store', $schedule), [
        'date' => now()->toDateString(),
        'attendances' => [['student_id' => $student->id, 'status' => 'izin', 'note' => 'Sakit']],
    ])->assertRedirect();

    $this->assertDatabaseCount('attendances', 1);
    $this->assertDatabaseHas('attendances', [
        'student_id' => $student->id,
        'schedule_id' => $schedule->id,
        'date' => now()->toDateString(),
        'status' => 'izin',
        'note' => 'Sakit',
    ]);
});

// ---------- Attendance: invalid status rejected ----------
test('attendance store rejects invalid status', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $subject = Subject::factory()->create();
    $schedule = Schedule::factory()->create([
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
    ]);
    $student = Student::factory()->create(['class_id' => $class->id]);

    $this->actingAs($guru);
    $this->post(route('attendance.store', $schedule), [
        'date' => now()->toDateString(),
        'attendances' => [['student_id' => $student->id, 'status' => 'hadir', 'note' => '']],
    ])->assertSessionHasErrors('attendances.*.status');
});

});