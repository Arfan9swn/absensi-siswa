<?php

use App\Models\ClassModel;
use App\Models\Major;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

test('guru homeroom can only see students in homeroom class', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->homeroom()->create(['user_id' => $guru->id]);
    $homeroomClass = ClassModel::factory()->create(['homeroom_teacher_id' => $teacher->id]);
    $otherClass = ClassModel::factory()->create();

    Student::factory()->count(2)->create(['class_id' => $homeroomClass->id]);
    Student::factory()->count(2)->create(['class_id' => $otherClass->id]);

    $this->actingAs($guru);
    $response = $this->get(route('students.index'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('Students/Index')
        ->has('students.data', 2));
});

test('guru head of major can see students in their major only', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->headOfMajor()->create(['user_id' => $guru->id]);
    $major = $teacher->major;
    $otherMajor = Major::factory()->create();

    $inMajorClass = ClassModel::factory()->create(['major_id' => $major->id]);
    $otherMajorClass = ClassModel::factory()->create(['major_id' => $otherMajor->id]);

    Student::factory()->count(2)->create(['class_id' => $inMajorClass->id]);
    Student::factory()->count(2)->create(['class_id' => $otherMajorClass->id]);

    $this->actingAs($guru);
    $response = $this->get(route('students.index'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page
        ->component('Students/Index')
        ->has('students.data', 2));
});

test('guru homeroom create page provides classes with major data for the dropdown', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->homeroom()->create(['user_id' => $guru->id]);
    $class = ClassModel::factory()->create(['homeroom_teacher_id' => $teacher->id]);

    $this->actingAs($guru);
    $this->get(route('students.create'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Students/Create')
            ->has('classes', 1)
            ->where('classes.0.id', $class->id)
            ->where('classes.0.major.code', $class->major->code));
});

test('guru without homeroom or major cannot create students', function () {
    $guru = User::factory()->guru()->create();
    Teacher::factory()->create(['user_id' => $guru->id]); // no homeroom, no major
    $class = ClassModel::factory()->create();

    $this->actingAs($guru);
    $this->post(route('students.store'), [
        'name' => 'Siswa Baru',
        'phone' => '081234567890',
        'class_id' => $class->id,
        'nis' => '2425010',
    ])->assertForbidden();
});

test('guru homeroom can create student in own class', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->homeroom()->create(['user_id' => $guru->id]);
    $class = ClassModel::factory()->create(['homeroom_teacher_id' => $teacher->id]);

    $this->actingAs($guru);
    $this->post(route('students.store'), [
        'name' => 'Siswa Baru',
        'phone' => '081234567890',
        'class_id' => $class->id,
        'nis' => '2425011',
    ])->assertRedirect();
});

test('guru cannot create student in class outside scope', function () {
    $guru = User::factory()->guru()->create();
    $teacher = Teacher::factory()->homeroom()->create(['user_id' => $guru->id]);
    $otherClass = ClassModel::factory()->create(); // not homeroom class

    $this->actingAs($guru);
    $this->post(route('students.store'), [
        'name' => 'Siswa Baru',
        'phone' => '081234567890',
        'class_id' => $otherClass->id,
        'nis' => '2425012',
    ])->assertForbidden();
});
