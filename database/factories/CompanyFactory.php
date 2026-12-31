<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Company> */
class CompanyFactory extends Factory
{
    public function definition(): array
    {
        $name = fake('fr_FR')->unique()->company();

        return [
            'name' => $name,
            'industry' => fake()->randomElement(['Software', 'Energy', 'Healthcare']),
            'size' => fake()->randomElement(['11-50', '51-200', '201-500']),
            'city' => fake('fr_FR')->city(),
            'website' => 'https://'.Str::slug($name).'.example.test',
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
