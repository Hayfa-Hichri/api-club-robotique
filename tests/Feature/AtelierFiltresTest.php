<?php

use App\Models\Atelier;
use App\Models\Competence;
use App\Models\Niveau;

it('combines the level and competence filters', function () {
    $debutant = Niveau::factory()->create(['slug' => 'debutant']);
    $avance = Niveau::factory()->create(['slug' => 'avance']);
    $capteurs = Competence::factory()->create(['slug' => 'capteurs']);
    $impression = Competence::factory()->create(['slug' => 'impression-3d']);

    $attendu = Atelier::factory()->create(['niveau_id' => $debutant->id]);
    $attendu->competences()->attach($capteurs);

    Atelier::factory()->create(['niveau_id' => $avance->id])->competences()->attach($capteurs);
    Atelier::factory()->create(['niveau_id' => $debutant->id])->competences()->attach($impression);

    $this->getJson('/api/ateliers?niveau=debutant&competence=capteurs')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.id', $attendu->id)
        ->assertJsonPath('data.0.niveau.slug', 'debutant')
        ->assertJsonPath('data.0.competences.0.slug', 'capteurs');
});

it('returns an empty page when the combined filters match nothing', function () {
    $debutant = Niveau::factory()->create(['slug' => 'debutant']);
    $avance = Niveau::factory()->create(['slug' => 'avance']);
    $capteurs = Competence::factory()->create(['slug' => 'capteurs']);
    $impression = Competence::factory()->create(['slug' => 'impression-3d']);

    Atelier::factory()->create(['niveau_id' => $debutant->id])->competences()->attach($impression);
    Atelier::factory()->create(['niveau_id' => $avance->id])->competences()->attach($capteurs);

    $this->getJson('/api/ateliers?niveau=debutant&competence=capteurs')
        ->assertOk()
        ->assertJsonCount(0, 'data')
        ->assertJsonPath('meta.total', 0);
});
