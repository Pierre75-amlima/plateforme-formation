<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Historique>
 */
class HistoriqueFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date_cours_finalise' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'action' => $this->faker->randomElement([
                'viewed', 'started', 'completed', 'course_enrolled',
                'video_viewed', 'document_downloaded', 'live_session_attended',
                'quiz_completed', 'certificate_obtained'
            ]),
            'detail' => $this->faker->sentence(),
            'cour_id' => \App\Models\Cours::factory(),
            'user_id' => \App\Models\User::factory(),
            'activity_type' => $this->faker->randomElement(['course', 'lesson', 'quiz', 'certificate']),
            'content_id' => $this->faker->numberBetween(1, 100),
            'content_type' => $this->faker->randomElement(['video', 'document', 'quiz', 'live']),
            'score' => $this->faker->numberBetween(0, 100),
            'duration' => $this->faker->numberBetween(1, 120),
            'metadata' => json_encode(['test' => 'data']),
        ];
    }
}
