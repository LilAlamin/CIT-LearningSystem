<?php

use App\Models\User;
use Laravel\Fortify\Features;

test('login screen can be rendered', function () {
    $response = $this->get(route('login'));

    $response->assertOk();
});

test('login screen renders required form fields, track badges, and preserved auth chrome', function () {
    $response = $this->get(route('login'));

    $response
        ->assertOk()
        ->assertSee('data-test="login-button"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="remember"', false)
        ->assertSee('CIT LMS Version 1.10')
        ->assertSee('Web Dev')
        ->assertSee('Laravel &middot; JS &middot; UI', false)
        ->assertSee('Mobile Dev')
        ->assertSee('Flutter &middot; Dart', false)
        ->assertDontSee('← Home')
        ->assertDontSee('&larr; Home', false);
});

test('sibling auth screens render cleanly with preserved auth chrome', function (string $routeName, bool $authenticated, bool $unverified) {
    $testCase = $this;

    if ($authenticated) {
        $user = $unverified
            ? User::factory()->unverified()->create()
            : User::factory()->create();

        $testCase = $this->actingAs($user);
    }

    $response = $testCase->get(route($routeName));

    $response
        ->assertOk()
        ->assertSee('CIT LMS Version 1.10')
        ->assertDontSee('← Home')
        ->assertDontSee('&larr; Home', false);
})->with([
    'forgot password' => ['password.request', false, false],
    'email verification' => ['verification.notice', true, true],
    'confirm password' => ['password.confirm', true, false],
]);

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $response->assertSessionHasErrorsIn('email');

    $this->assertGuest();
});

test('users with two factor enabled are redirected to two factor challenge', function () {
    $this->skipUnlessFortifyHas(Features::twoFactorAuthentication());

    Features::twoFactorAuthentication([
        'confirm' => true,
        'confirmPassword' => true,
    ]);

    $user = User::factory()->withTwoFactor()->create();

    $response = $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $response->assertRedirect(route('two-factor.login'));
    $this->assertGuest();
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post(route('logout'));

    $response->assertRedirect(route('home'));

    $this->assertGuest();
});
