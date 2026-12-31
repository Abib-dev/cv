<?php

namespace Database\Factories;

use App\Models\ProfileLink;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<ProfileLink> */
class ProfileLinkFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => 'portfolio',
            'name' => 'Portfolio',
            'url' => 'https://portfolio.example.test',
            'description' => null,
            'is_primary' => false,
            'is_public' => true,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
