<?php

namespace Database\Seeders;

use App\Models\Niveau;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NiveauSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach (['Débutant', 'Intermédiaire', 'Avancé'] as $nom) {
            Niveau::create([
                'nom' => $nom,
                'slug' => Str::slug($nom),
            ]);
        }
    }
}