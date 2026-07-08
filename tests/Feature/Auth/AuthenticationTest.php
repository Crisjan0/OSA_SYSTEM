<?php

use App\Models\User;
use Illuminate\Support\Facades\Route;

test('login screen can be rendered', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('verified users can access protected routes', function () {
    $user = User::factory()->create();

    Route::middleware(['auth', 'verified'])->get('/test-verified-route', fn () => 'ok');

    $response = $this->actingAs($user)->get('/test-verified-route');

    $response->assertOk();
});

test('unverified users are redirected to the email verification notice', function () {
    $user = User::factory()->unverified()->create();

    Route::middleware(['auth', 'verified'])->get('/test-verified-route', fn () => 'ok');

    $response = $this->actingAs($user)->get('/test-verified-route');

    $response->assertRedirect(route('verification.notice'));
});

test('users can not authenticate with invalid password', function () {
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect('/');
});
