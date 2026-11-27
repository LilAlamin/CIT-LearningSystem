<?php

use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'John Doe',
        'email' => 'test@example.com',
        'major' => 'Teknik Informatika',
        'batch_year' => '2024',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();

    $user = auth()->user();
    expect($user->major)->toBe('Teknik Informatika');
    expect($user->batch_year)->toBe('2024');
});

test('registration rejects role and email_verified_at injection', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Attacker',
        'email' => 'attacker@example.com',
        'major' => 'Teknik Informatika',
        'batch_year' => '2024',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'admin',
        'email_verified_at' => now()->toDateTimeString(),
    ]);

    $response->assertSessionHasErrors(['role', 'email_verified_at']);
    $this->assertGuest();
});

test('registration rejects disposable email domains', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Disposable User',
        'email' => 'probe@euploading.com',
        'major' => 'Teknik Informatika',
        'batch_year' => '2024',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasErrors(['email']);
    $this->assertGuest();
});

test('registration is rate limited', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('register.store'), []);
    }

    $response = $this->post(route('register.store'), []);
    $response->assertTooManyRequests();
});
