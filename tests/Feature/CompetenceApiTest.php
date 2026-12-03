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
