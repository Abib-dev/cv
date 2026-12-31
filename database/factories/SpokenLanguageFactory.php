<?php

namespace Database\Factories;

use App\Models\SpokenLanguage;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<SpokenLanguage> */
class SpokenLanguageFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => fake()->unique()->randomElement(['Français', 'Anglais', 'Italien', 'Espagnol'])];
    }
}
