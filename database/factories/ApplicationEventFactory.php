<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\ApplicationEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApplicationEvent> */
class ApplicationEventFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'type' => 'submission',
            'occurred_at' => now(),
            'completed' => true,
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
