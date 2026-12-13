<?php

use App\Models\ClassModel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('registers a student and logs them in', function () {
    $class = ClassModel::factory()->create();

    $response = $this->post('/register/siswa', [
        'name' => 'Siswa Baru',
        'nis' => '2425002',
        'phone' => '081234567893',
        'class_id' => $class->id,
        'password' => 'password123',
        'confirm_password' => 'password123',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticated();
    $this->assertDatabaseHas('users', [
        'identifier' => '2425002',
        'identifier_type' => 'nis',
        'role' => 'siswa',
        'phone' => '081234567893',
    ]);
    $this->assertDatabaseHas('students', [
        'nis' => '2425002',
        'class_id' => $class->id,
    ]);
});

it('rejects registration with invalid class', function () {
    $response = $this->post('/register/siswa', [
        'name' => 'Siswa Baru',
        'nis' => '2425003',
        'phone' => '081234567894',
        'class_id' => 99999,
        'password' => 'password123',
        'confirm_password' => 'password123',
    ]);

    $response->assertSessionHasErrors('class_id');
});
