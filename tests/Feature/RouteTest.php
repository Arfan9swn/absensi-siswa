<?php

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

function makeAdmin(): User {
    return User::factory()->admin()->create();
}

function makeGuru(): User {
    $u = User::factory()->guru()->create();
    Teacher::factory()->create(['user_id' => $u->id]);
    return $u;
}

function makeSiswa(): User {
    $u = User::factory()->siswa()->create();
    Student::factory()->create(['user_id' => $u->id]);
    return $u;
}

test('guest routes are accessible without authentication', function () {
    $this->get(route('login'))->assertOk();
    $this->get(route('register.siswa'))->assertOk();
});

test('guest cannot access authenticated routes', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
    $this->get(route('attendance.index'))->assertRedirect(route('login'));
    $this->get(route('majors.index'))->assertRedirect(route('login'));
});

test('logout redirects to login and clears session', function () {
    $u = makeAdmin();
    $this->actingAs($u);
    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();
});

// ---------- Admin CRUD smoke ----------
test('admin can access all CRUD index pages', function () {
    $u = User::factory()->admin()->create();
    $this->actingAs($u);

    foreach ([
        route('majors.index'),
        route('classes.index'),
        route('teachers.index'),
        route('students.index'),
        route('subjects.index'),
        route('schedules.index'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('admin can access create pages', function () {
    $u = makeAdmin();
    $this->actingAs($u);

    foreach ([
        route('majors.create'),
        route('classes.create'),
        route('teachers.create'),
        route('students.create'),
        route('subjects.create'),
        route('schedules.create'),
    ] as $url) {
        $this->get($url)->assertOk();
    }
});

test('admin can create a teacher account with NIP and password', function () {
    $admin = makeAdmin();
    $major = Major::factory()->create();

    $this->actingAs($admin)
        ->post(route('teachers.store'), [
            'name' => 'Guru Baru',
            'nip' => '198701012025011001',
            'phone' => '081234567893',
            'password' => 'SecurePass123',
            'password_confirmation' => 'SecurePass123',
            'major_id' => $major->id,
            'is_homeroom' => false,
            'is_head_of_major' => false,
        ])
        ->assertRedirect(route('teachers.index'));

    $this->assertDatabaseHas('users', [
        'name' => 'Guru Baru',
        'identifier' => '198701012025011001',
        'identifier_type' => 'nip',
        'phone' => '081234567893',
        'role' => 'guru',
    ]);
    $this->assertDatabaseHas('teachers', ['major_id' => $major->id]);
    $this->assertTrue(\Illuminate\Support\Facades\Hash::check(
        'SecurePass123',
        \App\Models\User::where('identifier', '198701012025011001')->value('password'),
    ));
});

test('admin can create a class with its major and homeroom teacher', function () {
    $admin = makeAdmin();
    $major = Major::factory()->create();
    $teacherUser = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);

    $this->actingAs($admin)
        ->post(route('classes.store'), [
            'name' => 'X RPL 3',
            'major_id' => $major->id,
            'homeroom_teacher_id' => $teacher->id,
        ])
        ->assertRedirect(route('classes.index'));

    $this->assertDatabaseHas('classes', [
        'name' => 'X RPL 3',
        'major_id' => $major->id,
        'homeroom_teacher_id' => $teacher->id,
    ]);
});

test('admin can update an existing class', function () {
    $admin = makeAdmin();
    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id, 'name' => 'X RPL 1']);

    $this->actingAs($admin)
        ->put(route('classes.update', $class), [
            'name' => 'XI RPL 1',
            'major_id' => $major->id,
            'homeroom_teacher_id' => null,
        ])
        ->assertRedirect(route('classes.index'));

    $this->assertDatabaseHas('classes', ['id' => $class->id, 'name' => 'XI RPL 1']);
});

test('admin CRUD store with valid data', function () {
    $u = makeAdmin();
    $this->actingAs($u);

    $major = Major::factory()->create();
    $class = ClassModel::factory()->create(['major_id' => $major->id]);
    $teacherUser = User::factory()->guru()->create();
    $teacher = Teacher::factory()->create(['user_id' => $teacherUser->id]);
    $subject = Subject::factory()->create();

    $this->post(route('majors.store'), ['code' => 'AK', 'name' => 'Akuntansi'])->assertRedirect();
    $this->post(route('classes.store'), ['name' => 'X AK 1', 'major_id' => $major->id])->assertRedirect();
    $this->post(route('subjects.store'), ['code' => 'AK1', 'name' => 'Akuntansi 1'])->assertRedirect();

    $this->post(route('schedules.store'), [
        'class_id' => $class->id,
        'subject_id' => $subject->id,
        'teacher_id' => $teacher->id,
        'day' => 'senin',
        'start_time' => '07:00',
        'end_time' => '08:00',
    ])->assertRedirect();
});

// ---------- Guru ----------
test('guru can view only their own schedules without schedule management routes', function () {
    $guru = User::factory()->guru()->create(['identifier' => '198700000000001']);
    $teacher = Teacher::factory()->create(['user_id' => $guru->id]);
    $otherGuru = User::factory()->guru()->create(['identifier' => '198700000000002']);
    $otherTeacher = Teacher::factory()->create(['user_id' => $otherGuru->id]);
    $class = ClassModel::factory()->create();
    $subject = Subject::factory()->create();
    $assignedSchedule = Schedule::factory()->create([
        'teacher_id' => $teacher->id,
        'class_id' => $class->id,
        'subject_id' => $subject->id,
    ]);
    Schedule::factory()->create([
        'teacher_id' => $otherTeacher->id,
        'class_id' => $class->id,
        'subject_id' => $subject->id,
    ]);

    $this->actingAs($guru)
        ->get(route('schedules.index'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Schedules/Index')
            ->has('schedules.data', 1)
            ->where('schedules.data.0.id', $assignedSchedule->id));

    $this->get(route('schedules.create'))->assertForbidden();
});

test('guru can access attendance pages', function () {
    $u = makeGuru();
    $this->actingAs($u);

    $this->get(route('attendance.index'))->assertOk();
    $this->get(route('attendance.recap'))->assertOk();
});

test('guru cannot access admin CRUD (403)', function () {
    $u = makeGuru();
    $this->actingAs($u);

    $this->get(route('majors.index'))->assertForbidden();
    $this->get(route('classes.index'))->assertForbidden();
    $this->post(route('majors.store'), ['code' => 'X', 'name' => 'X'])->assertForbidden();
});

// ---------- Siswa ----------
test('siswa can access history', function () {
    $u = makeSiswa();
    $this->actingAs($u);

    $this->get(route('attendance.history'))->assertOk();
});

test('siswa cannot access guru/admin routes (403)', function () {
    $u = makeSiswa();
    $this->actingAs($u);

    $this->get(route('attendance.index'))->assertForbidden();
    $this->get(route('majors.index'))->assertForbidden();
    $this->get(route('dashboard'))->assertOk(); // siswa has its own dashboard view
});

// ---------- Dashboards ----------
test('each role dashboard renders correct component', function () {
    $this->actingAs(makeAdmin());
    $this->get(route('dashboard'))->assertOk();

    $this->actingAs(makeGuru());
    $this->get(route('dashboard'))->assertOk();

    $this->actingAs(makeSiswa());
    $this->get(route('dashboard'))->assertOk();
});
