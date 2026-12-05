<?php

use App\Models\Atelier;
use App\Models\Niveau;

it('paginates with the requested page size and keeps the query string in the links', function () {
    $niveau = Niveau::factory()->create(['slug' => 'debutant']);
    Atelier::factory()->count(12)->create(['niveau_id' => $niveau->id]);

    $response = $this->getJson('/api/ateliers?niveau=debutant&per_page=5&page=2')
        ->assertOk()
        ->assertJsonCount(5, 'data')
        ->assertJsonPath('meta.current_page', 2)
        ->assertJsonPath('meta.per_page', 5)
        ->assertJsonPath('meta.last_page', 3)
        ->assertJsonPath('meta.total', 12);

    expect($response->json('links.next'))
        ->toContain('niveau=debutant')
        ->toContain('per_page=5');
});

it('serves the remaining workshops on the last page', function () {
    Atelier::factory()->count(12)->create();

    $this->getJson('/api/ateliers?per_page=5&page=3')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonPath('meta.current_page', 3)
        ->assertJsonPath('links.next', null);
});
