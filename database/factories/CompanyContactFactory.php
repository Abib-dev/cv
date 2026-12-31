<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\CompanyContact;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CompanyContact> */
class CompanyContactFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake('fr_FR')->name(),
            'role' => fake()->jobTitle(),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
