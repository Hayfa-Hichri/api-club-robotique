<?php

use App\Models\Atelier;
use App\Models\Niveau;

it('lists the levels with their workshop count', function () {
    $debutant = Niveau::factory()->create(['slug' => 'debutant']);
    Niveau::factory()->create(['slug' => 'avance']);

    Atelier::factory()->count(2)->create(['niveau_id' => $debutant->id]);

    $this->getJson('/api/niveaux')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['slug' => 'debutant', 'ateliers_count' => 2]);
});

it('shows a level with its workshop count', function () {
    $niveau = Niveau::factory()->create(['slug' => 'debutant']);
    Atelier::factory()->count(3)->create(['niveau_id' => $niveau->id]);

    $this->getJson('/api/niveaux/'.$niveau->id)
        ->assertOk()
        ->assertJsonPath('data.slug', 'debutant')
        ->assertJsonPath('data.ateliers_count', 3);
});

it('returns 404 for an unknown level', function () {
    $this->getJson('/api/niveaux/99999')
        ->assertNotFound();
});
