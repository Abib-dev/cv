<?php

namespace Database\Factories;

use App\Models\CandidateProfile;
use App\Models\Cv;
use App\Models\CvCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Cv> */
class CvFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'candidate_profile_id' => CandidateProfile::factory(),
            'cv_category_id' => CvCategory::factory(),
            'name' => fake()->unique()->words(3, true).' CV',
            'target_company' => '',
            'target_position' => '',
            'role' => fake()->jobTitle(),
            'availability' => 'Disponible sous un mois',
            'mobility' => 'Lyon et alentours',
            'work_schedule' => 'Temps plein',
            'qr_code' => '',
            'avatar_url' => '',
            'summary' => fake('fr_FR')->paragraph(),
            'settings' => [
                'theme' => 'pdf',
                'lang' => 'fr',
                'accent' => '#2563eb',
                'onePage' => true,
                'showUrls' => false,
                'avatarShape' => 'round',
                'avatarSide' => 'right',
                'hide' => [],
                'order' => [],
                'style' => [],
                'letterDesign' => 'classic',
                'letter' => [
                    'recipient' => '', 'company' => '', 'address' => '', 'city' => '',
                    'date' => '', 'subject' => '', 'greeting' => 'Madame, Monsieur,',
                    'body' => '', 'closing' => 'Cordialement,', 'signature' => '',
                ],
            ],
            'theme' => 'pdf',
            'accent' => '#2563eb',
            'language' => 'fr',
            'one_page' => true,
            'is_favorite' => false,
        ];
    }

    public function favorited(): static
    {
        return $this->state(fn (): array => ['is_favorite' => true]);
    }
}
