<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\SubmittedAnswer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SubmittedAnswer> */
class SubmittedAnswerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory(),
            'prepared_answer_id' => null,
            'application_question_id' => null,
            'question_text' => fake()->sentence(),
            'language' => 'fr',
            'submitted_answer' => fake('fr_FR')->paragraph(),
        ];
    }
}
