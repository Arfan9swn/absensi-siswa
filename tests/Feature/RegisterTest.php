<?php

use App\Models\ClassModel;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registers a student and logs them in', function () {
    $class = ClassModel::factory()->create();
    Student::factory()->create(['class_id' => $class->id, 'nis' => '2425003']);

    $response = $this->post('/register/siswa', [
        'name' => 'Siswa Baru',
        'nis' => '2425003',
        'class_id' => $class->id,
        'password' => 'password123',
        'confirm_password' => 'password123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'identifier' => '2425003',
        'identifier_type' => 'nis',
        'role' => 'siswa',
    ]);
    $this->assertDatabaseHas('students', [
        'nis' => '2425003',
        'class_id' => $class->id,
    ]);
});

it('rejects registration when the NIS already belongs to an account', function () {
    $class = ClassModel::factory()->create();
    User::factory()->create([
        'identifier' => '2425004',
        'identifier_type' => 'nis',
        'role' => 'siswa',
    ]);

    $response = $this->from('/register/siswa')->post('/register/siswa', [
        'name' => 'Akun Duplikat',
        'nis' => '2425004',
        'class_id' => $class->id,
        'password' => 'password123',
        'confirm_password' => 'password123',
    ]);

    $response->assertSessionHasErrors('nis');
    $this->assertDatabaseCount('users', 1);
    $this->assertDatabaseCount('students', 0);
});

it('rejects registration with invalid class', function () {
    $response = $this->post('/register/siswa', [
        'name' => 'Siswa Baru',
        'nis' => '2425003',
        'class_id' => 99999,
        'password' => 'password123',
        'confirm_password' => 'password123',
    ]);

    $response->assertSessionHasErrors('class_id');
});
