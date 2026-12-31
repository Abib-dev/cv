<?php

namespace Database\Factories;

use App\Models\ApplicationQuestion;
use App\Models\PreparedAnswer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<PreparedAnswer> */
class PreparedAnswerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_question_id' => ApplicationQuestion::factory(),
            'language' => 'fr',
            'content' => fake('fr_FR')->paragraph(),
        ];
    }
}
