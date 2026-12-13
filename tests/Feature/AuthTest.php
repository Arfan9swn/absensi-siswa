<?php

use App\Models\User;

test('login page loads successfully', function () {
    $response = $this->get(route('login'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Auth/Login'));
});

test('login succeeds with correct identifier and password', function () {
    $user = User::factory()->create([
        'identifier' => '1234567890',
        'identifier_type' => 'nis',
        'password' => bcrypt('password123'),
        'role' => 'siswa',
    ]);

    $response = $this->post(route('login'), [
        'identifier' => '1234567890',
        'password' => 'password123',
    ]);

    $response->assertRedirect(route('siswa.dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('login fails with wrong password', function () {
    User::factory()->create([
        'identifier' => '1234567890',
        'identifier_type' => 'nis',
        'password' => bcrypt('password123'),
        'role' => 'siswa',
    ]);

    $response = $this->post(route('login'), [
        'identifier' => '1234567890',
        'password' => 'wrongpassword',
    ], [
        'X-Inertia' => 'true',
        'Accept' => 'application/json',
    ]);

    $response->assertStatus(401);
    $response->assertJson([
        'error' => [
            'code' => 'INVALID_CREDENTIALS',
            'message' => 'NIS/NIP atau password salah.',
            'status' => 401,
        ],
    ]);
    $this->assertGuest();
});

test('login requires identifier and password', function () {
    $response = $this->post(route('login'), []);
    $response->assertSessionHasErrors(['identifier', 'password']);

test('logout invalidates session and redirects to login', function () {
    $user = User::factory()->create([
        'identifier' => '1234567890',
        'identifier_type' => 'nis',
        'password' => bcrypt('password123'),
        'role' => 'siswa',
    ]);

    $this->actingAs($user);

    $response = $this->post(route('logout'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('login is rate-limited after 5 attempts within a minute', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('login'), [
            'identifier' => '9999999999',
            'password' => 'wrong',
        ]);
    }

    $response = $this->post(route('login'), [
        'identifier' => '9999999999',
        'password' => 'wrong',
    ]);

    $response->assertStatus(429);
});
});