<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'question' => $this->faker->sentence(),
            'options' => json_encode([$this->faker->word, $this->faker->word, $this->faker->word, $this->faker->word]),
            'correct_answers' => json_encode([0]),
            'cour_id' => \App\Models\Cours::factory(),
            'module_id' => null,
            'time_limit' => 30,
            'passing_score' => 70,
            'max_attempts' => 3,
            'is_active' => true,
        ];
    }
}
