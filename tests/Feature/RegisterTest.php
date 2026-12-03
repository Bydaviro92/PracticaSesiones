<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('the registration page displays the account form', function () {
    $response = $this->get(route('register'));

    $response
        ->assertOk()
        ->assertSee('Crear cuenta')
        ->assertSee('name="name"', false)
        ->assertSee('name="email"', false)
        ->assertSee('name="password_confirmation"', false);
});

test('valid details create an account with a hashed password', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.test',
        'password' => 'correct-password',
        'password_confirmation' => 'correct-password',
    ]);

    $response
        ->assertRedirect(route('login'))
        ->assertSessionHas('status', 'Cuenta creada correctamente. Ya puedes iniciar sesión.');

    $this->assertDatabaseHas('users', [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.test',
    ]);

    $user = User::where('email', 'ada@example.test')->firstOrFail();

    expect(Hash::check('correct-password', $user->password))->toBeTrue();
});

test('duplicate email addresses are rejected', function () {
    User::factory()->create(['email' => 'ada@example.test']);

    $response = $this->post(route('register.store'), [
        'name' => 'Another Ada',
        'email' => 'ada@example.test',
        'password' => 'correct-password',
        'password_confirmation' => 'correct-password',
    ]);

    $response
        ->assertInvalid(['email'])
        ->assertSessionMissing('status');

    $this->assertDatabaseCount('users', 1);
});

test('password confirmation must match', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.test',
        'password' => 'correct-password',
        'password_confirmation' => 'different-password',
    ]);

    $response->assertInvalid(['password']);

    $this->assertDatabaseMissing('users', ['email' => 'ada@example.test']);
});

test('required registration fields are validated', function () {
    $response = $this->post(route('register.store'), []);

    $response->assertInvalid(['name', 'email', 'password']);

    $this->assertDatabaseCount('users', 0);
});
