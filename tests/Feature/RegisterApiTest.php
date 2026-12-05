<?php

use App\Models\User;

it('registers a user and returns a working token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Hayfa Hichri',
        'email' => 'hayfa@example.com',
        'password' => 'motdepasse',
        'password_confirmation' => 'motdepasse',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'token_type'])
        ->assertJsonPath('token_type', 'Bearer');

    $this->assertDatabaseHas('users', ['email' => 'hayfa@example.com']);

    $this->withToken($response->json('token'))
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('email', 'hayfa@example.com');
});

it('rejects a registration with an email already taken', function () {
    User::factory()->create(['email' => 'hayfa@example.com']);

    $this->postJson('/api/register', [
        'name' => 'Hayfa Hichri',
        'email' => 'hayfa@example.com',
        'password' => 'motdepasse',
        'password_confirmation' => 'motdepasse',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Un compte existe déjà avec cette adresse e-mail.');

    $this->assertDatabaseCount('users', 1);
});

it('rejects a registration with a password shorter than eight characters', function () {
    $this->postJson('/api/register', [
        'name' => 'Hayfa Hichri',
        'email' => 'hayfa@example.com',
        'password' => 'court',
        'password_confirmation' => 'court',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('errors.password.0', 'Le mot de passe doit contenir au moins 8 caractères.');

    $this->assertDatabaseCount('users', 0);
});
