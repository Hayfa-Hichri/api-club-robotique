<?php

namespace Database\Factories;

use App\Models\Niveau;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Atelier>
 */
class AtelierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => rtrim(fake()->unique()->sentence(3), '.'),
            'description' => fake()->paragraphs(2, true),
            'date_atelier' => fake()->dateTimeBetween('-1 month', '+3 months')->format('Y-m-d'),
            'duree_minutes' => fake()->randomElement([60, 90, 120, 180]),
            'places_max' => fake()->numberBetween(6, 30),
            'est_ouvert' => true,
            'user_id' => User::factory(),
            'niveau_id' => Niveau::factory(),
        ];
    }

    public function ouvert(): static
    {
        return $this->state(fn (array $attributes) => [
            'est_ouvert' => true,
        ]);
    }
}