<?php

namespace Database\Factories;

use App\Enums\SkillCategory;
use App\Models\Skill;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Skill> */
class SkillFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement(['PHP', 'Laravel', 'Docker', 'MySQL', 'REST APIs']),
            'category' => SkillCategory::Technical,
            'image_url' => '',
        ];
    }

    public function softSkill(): static
    {
        return $this->state(fn (): array => [
            'category' => SkillCategory::SoftSkill,
        ]);
    }
}
