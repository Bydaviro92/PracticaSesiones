<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the login page displays the credential form', function () {
    $response = $this->get(route('login'));

    $response
        ->assertOk()
        ->assertSee('Iniciar sesión')
        ->assertSee('name="email"', false)
        ->assertSee('name="password"', false);
});

test('valid credentials create a token and store the user name in the session', function () {
    $user = User::factory()->create([
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.test',
        'password' => 'correct-password',
    ]);

    $response = $this->post(route('login.store'), [
        'email' => 'ada@example.test',
        'password' => 'correct-password',
    ]);

    $response
        ->assertRedirect(route('home'))
        ->assertSessionHas('name', $user->name)
        ->assertSessionHas('token', fn ($token) => is_string($token) && strlen($token) === 60);
});

test('invalid credentials do not create an authenticated session', function () {
    User::factory()->create([
        'email' => 'ada@example.test',
        'password' => 'correct-password',
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'ada@example.test',
        'password' => 'wrong-password',
    ]);

    $response
        ->assertRedirectBackWithErrors(['email'])
        ->assertSessionMissing('token')
        ->assertSessionMissing('name');
});

test('a missing user receives the same invalid credentials response', function () {
    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => 'missing@example.test',
        'password' => 'any-password',
    ]);

    $response
        ->assertRedirectBackWithErrors(['email'])
        ->assertSessionMissing('token')
        ->assertSessionMissing('name');
});

test('missing credentials are rejected', function () {
    $response = $this->post(route('login.store'), []);

    $response
        ->assertInvalid(['email', 'password'])
        ->assertSessionMissing('token');
});

test('logout clears the session and redirects to the login page', function () {
    $response = $this
        ->withSession([
            'token' => 'existing-token',
            'name' => 'Ada Lovelace',
            'other-data' => 'remove this too',
        ])
        ->post(route('logout'));

    $response
        ->assertRedirect(route('login'))
        ->assertSessionMissing('token')
        ->assertSessionMissing('name')
        ->assertSessionMissing('other-data');
});

test('the home header changes according to the session token', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Iniciar sesión')
        ->assertSee('Crear cuenta')
        ->assertDontSee('Cerrar sesión');

    $this->withSession([
        'token' => 'existing-token',
        'name' => 'Ada Lovelace',
    ])->get(route('home'))
        ->assertOk()
        ->assertSee('Hola, Ada Lovelace')
        ->assertSee('Cerrar sesión')
        ->assertDontSee('Iniciar sesión')
        ->assertDontSee('Crear cuenta');
});
