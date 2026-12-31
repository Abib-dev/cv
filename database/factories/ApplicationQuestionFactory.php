<?php

namespace Database\Factories;

use App\Models\ApplicationQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ApplicationQuestion> */
class ApplicationQuestionFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category' => 'Motivation',
            'title' => fake()->sentence(),
        ];
    }
}
