<?php

use App\Models\Atelier;
use App\Models\Competence;

it('lists the competences with their workshop count', function () {
    $capteurs = Competence::factory()->create(['nom' => 'Capteurs', 'slug' => 'capteurs']);
    Competence::factory()->create(['nom' => 'Programmation', 'slug' => 'programmation']);

    Atelier::factory()->create()->competences()->attach($capteurs);
    Atelier::factory()->create()->competences()->attach($capteurs);

    $this->getJson('/api/competences')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonFragment(['slug' => 'capteurs', 'ateliers_count' => 2]);
});

it('shows a competence with its workshop count', function () {
    $capteurs = Competence::factory()->create(['nom' => 'Capteurs', 'slug' => 'capteurs']);
    Atelier::factory()->create()->competences()->attach($capteurs);

    $this->getJson('/api/competences/'.$capteurs->id)
        ->assertOk()
        ->assertJsonPath('data.slug', 'capteurs')
        ->assertJsonPath('data.ateliers_count', 1);
});

it('returns 404 for an unknown competence', function () {
    $this->getJson('/api/competences/99999')
        ->assertNotFound();
});
