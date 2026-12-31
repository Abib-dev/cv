<?php

namespace Database\Factories;

use App\Models\CvCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CvCategory> */
class CvCategoryFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->words(2, true)];
    }
}
