<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\WorkExperience;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<WorkExperience> */
class WorkExperienceFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'date' => '2023 - 2026',
            'title' => fake()->jobTitle(),
            'organization' => fake('fr_FR')->company(),
            'location' => fake('fr_FR')->city(),
            'employment_type' => 'CDI',
            'bullets' => ['Conception et maintenance de services numériques.', 'Collaboration avec les équipes produit.'],
            'technologies' => ['PHP', 'Laravel', 'MySQL'],
            'image_url' => '',
        ];
    }
}
