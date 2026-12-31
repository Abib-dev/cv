<?php

namespace Database\Factories;

use App\Models\CandidateProfile;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CandidateProfile> */
class CandidateProfileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'full_name' => fake('fr_FR')->name(),
            'role' => fake()->jobTitle(),
            'location' => fake('fr_FR')->city().', France',
            'email' => fake()->safeEmail(),
            'phone' => '+33 '.fake()->numerify('# ## ## ## ##'),
            'website' => 'https://'.fake()->domainName(),
            'mobility' => 'Lyon et alentours',
            'driving_license' => 'B',
            'work_schedule' => 'Temps plein',
            'qr_code' => '',
            'avatar_url' => '',
        ];
    }
}
