<?php

use App\Models\Competence;
use App\Models\Niveau;
use App\Models\User;

it('follows a complete workshop lifecycle with a Sanctum token', function () {
    $user = User::factory()->create();
    $niveau = Niveau::factory()->create();
    $competence = Competence::factory()->create();

    $token = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertCreated()
        ->json('token');

    $atelierId = $this->withToken($token)
        ->postJson('/api/ateliers', [
            'titre' => 'Atelier de bout en bout',
            'description' => 'Un atelier créé par le test de bout en bout.',
            'date_atelier' => '2026-12-20',
            'duree_minutes' => 90,
            'places_max' => 12,
            'est_ouvert' => true,
            'niveau_id' => $niveau->id,
            'competences' => [$competence->id],
        ])
        ->assertCreated()
        ->json('data.id');

    $this->withToken($token)
        ->putJson('/api/ateliers/'.$atelierId, [
            'titre' => 'Atelier de bout en bout (modifié)',
            'description' => 'Un atelier créé par le test de bout en bout.',
            'date_atelier' => '2026-12-21',
            'duree_minutes' => 120,
            'places_max' => 10,
            'est_ouvert' => false,
            'niveau_id' => $niveau->id,
            'competences' => [$competence->id],
        ])
        ->assertOk()
        ->assertJsonPath('data.titre', 'Atelier de bout en bout (modifié)')
        ->assertJsonPath('data.est_ouvert', false);

    $this->withToken($token)
        ->getJson('/api/ateliers?niveau='.$niveau->slug)
        ->assertOk()
        ->assertJsonCount(1, 'data');

    $this->withToken($token)
        ->deleteJson('/api/ateliers/'.$atelierId)
        ->assertNoContent();

    $this->assertDatabaseCount('ateliers', 0);
});
