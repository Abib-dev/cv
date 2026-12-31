<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\Interview;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Interview> */
class InterviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'company_contact_id' => null,
            'position' => 1,
            'type' => 'hr',
            'scheduled_at' => now()->addDays(7),
            'mode' => 'video',
            'interviewer' => fake('fr_FR')->name(),
            'outcome' => 'pending',
            'questions' => null,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
