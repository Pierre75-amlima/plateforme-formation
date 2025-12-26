<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Cours>
 */
class CoursFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(6),
            'description' => $this->faker->paragraph(),
            'prix' => $this->faker->randomFloat(2, 10, 500),
            'image' => 'cours_images/' . $this->faker->uuid() . '.jpg',
            'is_published' => $this->faker->boolean(80),
            'is_free' => $this->faker->boolean(30),
            'user_id' => null,
            'categorie_id' => \App\Models\Categorie::factory(),
        ];
    }
}
