<?php

namespace Database\Seeders;

use App\Models\Competence;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompetenceSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $noms = [
            'Programmation',
            'Électronique',
            'Impression 3D',
            'Capteurs',
            'Robotique mobile',
        ];

        foreach ($noms as $nom) {
            Competence::create([
                'nom' => $nom,
                'slug' => Str::slug($nom),
            ]);
        }
    }
}