<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Yassine Trabelsi',
            'email' => 'yassine@example.com',
        ]);

        User::factory()->create([
            'name' => 'Ines Ben Ali',
            'email' => 'ines@example.com',
        ]);

        $this->call([
            NiveauSeeder::class,
            CompetenceSeeder::class,
            AtelierSeeder::class,
        ]);
    }
}
