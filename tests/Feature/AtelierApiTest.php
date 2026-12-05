<?php

use App\Models\Atelier;
use App\Models\Competence;
use App\Models\Niveau;
use App\Models\User;
use Laravel\Sanctum\Sanctum;

function atelierPayload(array $overrides = []): array
{
    return array_merge([
        'titre' => 'Atelier de programmation',
        'description' => 'Un atelier pour apprendre à programmer le robot du club.',
        'date_atelier' => '2026-12-20',
        'duree_minutes' => 120,
        'places_max' => 10,
        'est_ouvert' => true,
        'niveau_id' => Niveau::factory()->create()->id,
        'competences' => [Competence::factory()->create()->id],
    ], $overrides);
}

it('lists the workshops with the expected JSON structure', function () {
    $niveau = Niveau::factory()->create(['slug' => 'debutant']);
    $competence = Competence::factory()->create();
    $user = User::factory()->create();

    Atelier::factory()->count(2)->ouvert()->create([
        'user_id' => $user->id,
        'niveau_id' => $niveau->id,
    ])->each(fn (Atelier $atelier) => $atelier->competences()->attach($competence));

    $this->getJson('/api/ateliers')
        ->assertOk()
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => ['*' => [
                'id',
                'titre',
                'description',
                'date_atelier',
                'duree_minutes',
                'places_max',
                'est_ouvert',
                'auteur',
                'niveau' => ['id', 'nom', 'slug'],
                'competences' => ['*' => ['id', 'nom', 'slug']],
                'created_at',
            ]],
            'links' => ['first', 'last', 'prev', 'next'],
            'meta' => ['current_page', 'last_page', 'per_page', 'total'],
        ]);
});

it('filters the workshops by level slug', function () {
    $debutant = Niveau::factory()->create(['slug' => 'debutant']);
    $avance = Niveau::factory()->create(['slug' => 'avance']);

    Atelier::factory()->create(['niveau_id' => $debutant->id]);
    Atelier::factory()->create(['niveau_id' => $avance->id]);

    $this->getJson('/api/ateliers?niveau=debutant')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.niveau.slug', 'debutant');
});

it('filters the workshops by competence slug', function () {
    $capteurs = Competence::factory()->create(['slug' => 'capteurs']);
    $impression = Competence::factory()->create(['slug' => 'impression-3d']);

    Atelier::factory()->create()->competences()->attach($capteurs);
    Atelier::factory()->create()->competences()->attach($impression);

    $this->getJson('/api/ateliers?competence=capteurs')
        ->assertOk()
        ->assertJsonCount(1, 'data')
        ->assertJsonPath('data.0.competences.0.slug', 'capteurs');
});

it('rejects an unknown competence slug', function () {
    $this->getJson('/api/ateliers?competence=inconnue')
        ->assertUnprocessable()
        ->assertJsonPath('errors.competence.0', 'La compétence sélectionnée est invalide.');
});

it('returns 404 for an unknown workshop', function () {
    $this->getJson('/api/ateliers/99999')
        ->assertNotFound();
});

it('shows a workshop with its author, level and competences', function () {
    $owner = User::factory()->create(['name' => 'Yassine Trabelsi']);
    $niveau = Niveau::factory()->create(['slug' => 'debutant']);
    $competence = Competence::factory()->create(['slug' => 'capteurs']);

    $atelier = Atelier::factory()->create([
        'user_id' => $owner->id,
        'niveau_id' => $niveau->id,
    ]);
    $atelier->competences()->attach($competence);

    $this->getJson('/api/ateliers/'.$atelier->id)
        ->assertOk()
        ->assertJsonPath('data.titre', $atelier->titre)
        ->assertJsonPath('data.auteur', 'Yassine Trabelsi')
        ->assertJsonPath('data.niveau.slug', 'debutant')
        ->assertJsonPath('data.competences.0.slug', 'capteurs');
});

it('rejects a per_page value below one', function () {
    $this->getJson('/api/ateliers?per_page=0')
        ->assertUnprocessable()
        ->assertJsonPath('errors.per_page.0', 'Le nombre d\'ateliers par page doit être d\'au moins 1.');
});

it('rejects a per_page value above the limit', function () {
    $this->getJson('/api/ateliers?per_page=100')
        ->assertUnprocessable()
        ->assertJsonPath('errors.per_page.0', 'Le nombre d\'ateliers par page ne peut pas dépasser 50.');
});

it('refuses to create a workshop without a token', function () {
    $this->postJson('/api/ateliers', atelierPayload())
        ->assertUnauthorized();

    $this->assertDatabaseCount('ateliers', 0);
});

it('answers 401 without redirecting when the client does not ask for JSON', function () {
    $this->get('/api/user')->assertUnauthorized();

    $this->post('/api/ateliers', atelierPayload())->assertUnauthorized();

    $this->assertDatabaseCount('ateliers', 0);
});

it('forbids updating the workshop of another user before any validation', function () {
    $owner = User::factory()->create();
    $atelier = Atelier::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs(User::factory()->create());

    $this->putJson('/api/ateliers/'.$atelier->id, ['titre' => ''])
        ->assertForbidden();
});

it('lets the owner update their own workshop', function () {
    $owner = User::factory()->create();
    $atelier = Atelier::factory()->create(['user_id' => $owner->id]);
    $competence = Competence::factory()->create(['slug' => 'impression-3d']);
    $payload = atelierPayload([
        'titre' => 'Atelier impression 3D',
        'competences' => [$competence->id],
    ]);

    Sanctum::actingAs($owner);

    $this->putJson('/api/ateliers/'.$atelier->id, $payload)
        ->assertOk()
        ->assertJsonPath('data.titre', 'Atelier impression 3D')
        ->assertJsonCount(1, 'data.competences')
        ->assertJsonPath('data.competences.0.slug', 'impression-3d');

    $this->assertDatabaseHas('ateliers', [
        'id' => $atelier->id,
        'titre' => 'Atelier impression 3D',
    ]);

    $this->assertDatabaseHas('atelier_competence', [
        'atelier_id' => $atelier->id,
        'competence_id' => $competence->id,
    ]);
});

it('rejects an invalid workshop with French messages', function () {
    Sanctum::actingAs(User::factory()->create());

    $this->postJson('/api/ateliers', atelierPayload(['titre' => '']))
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['titre'])
        ->assertJsonPath('errors.titre.0', 'Le champ titre est obligatoire.');
});

it('creates a workshop with its competences for the token owner', function () {
    $user = User::factory()->create();
    $payload = atelierPayload();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/ateliers', $payload)
        ->assertCreated()
        ->assertJsonPath('data.titre', 'Atelier de programmation')
        ->assertJsonPath('data.auteur', $user->name)
        ->assertJsonCount(1, 'data.competences');

    $this->assertDatabaseHas('ateliers', [
        'id' => $response->json('data.id'),
        'user_id' => $user->id,
        'niveau_id' => $payload['niveau_id'],
    ]);

    $this->assertDatabaseHas('atelier_competence', [
        'atelier_id' => $response->json('data.id'),
        'competence_id' => $payload['competences'][0],
    ]);
});

it('forbids deleting the workshop of another user', function () {
    $owner = User::factory()->create();
    $atelier = Atelier::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs(User::factory()->create());

    $this->deleteJson('/api/ateliers/'.$atelier->id)
        ->assertForbidden();

    $this->assertDatabaseHas('ateliers', ['id' => $atelier->id]);
});

it('lets the owner delete their own workshop', function () {
    $owner = User::factory()->create();
    $atelier = Atelier::factory()->create(['user_id' => $owner->id]);

    Sanctum::actingAs($owner);

    $this->deleteJson('/api/ateliers/'.$atelier->id)
        ->assertNoContent();

    $this->assertDatabaseMissing('ateliers', ['id' => $atelier->id]);
});

it('issues a token that opens the protected routes', function () {
    $user = User::factory()->create();

    $token = $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertCreated()
        ->assertJsonStructure(['token', 'token_type'])
        ->json('token');

    $this->withToken($token)
        ->getJson('/api/user')
        ->assertOk()
        ->assertJsonPath('email', $user->email);
});

it('refuses a wrong password with a neutral message', function () {
    $user = User::factory()->create();

    $this->postJson('/api/login', [
        'email' => $user->email,
        'password' => 'mauvais',
    ])
        ->assertUnprocessable()
        ->assertJsonPath('errors.email.0', 'Ces identifiants ne correspondent à aucun compte.');
});

it('revokes the current token on logout', function () {
    $user = User::factory()->create();
    $token = $user->createToken('api')->plainTextToken;

    $this->withToken($token)
        ->postJson('/api/logout')
        ->assertNoContent();

    $this->assertDatabaseCount('personal_access_tokens', 0);
});