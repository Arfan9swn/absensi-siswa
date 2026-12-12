<?php

use App\Models\User;

test('login page loads successfully', function () {
    $response = $this->get(route('login'));
    $response->assertOk();
    $response->assertInertia(fn ($page) => $page->component('Auth/Login'));
});

test('can login with phone and name', function () {
    $user = User::factory()->create([
        'phone' => '08123456789',
        'name' => 'John Doe',
        'role' => 'admin',
    ]);

    $response = $this->post(route('login'), [
        'name' => 'John Doe',
        'phone' => '08123456789',
    ]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('login rejects invalid credentials', function () {
    User::factory()->create([
        'phone' => '08123456789',
        'name' => 'John Doe',
    ]);

    $response = $this->post(route('login'), [
        'name' => 'Wrong Name',
        'phone' => '08123456789',
    ]);

    $response->assertSessionHasErrors();
    $this->assertGuest();
});

test('login requires name and phone', function () {
    $response = $this->post(route('login'), []);
    $response->assertSessionHasErrors(['name', 'phone']);
});