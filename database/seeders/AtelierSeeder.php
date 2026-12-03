<?php

namespace Database\Seeders;

use App\Models\Atelier;
use App\Models\Competence;
use App\Models\Niveau;
use App\Models\User;
use Illuminate\Database\Seeder;

class AtelierSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $users = User::all();
        $niveaux = Niveau::all();
        $competences = Competence::all();

        for ($i = 0; $i < 20; $i++) {
            $atelier = Atelier::factory()->ouvert()->create([
                'user_id' => $users->random()->id,
                'niveau_id' => $niveaux->random()->id,
            ]);

            $atelier->competences()->attach($competences->random(2));
        }
    }
}