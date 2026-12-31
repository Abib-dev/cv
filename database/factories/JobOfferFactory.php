<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\JobOffer;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JobOffer> */
class JobOfferFactory extends Factory
{
    public function definition(): array
    {
        $salary = fake()->numberBetween(40, 58).'000';

        return [
            'company_id' => Company::factory(),
            'title' => fake()->jobTitle(),
            'contract_type' => 'permanent',
            'source' => 'Company careers page',
            'url' => 'https://careers.example.test/job',
            'city' => fake('fr_FR')->city(),
            'salary' => $salary.' EUR gross/year',
            'deadline' => fake()->optional()->dateTimeBetween('+7 days', '+3 months'),
            'rating' => fake()->numberBetween(1, 5),
            'personal_notes' => fake()->optional()->sentence(),
            'language' => 'fr',
        ];
    }
}
