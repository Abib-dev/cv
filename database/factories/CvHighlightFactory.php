<?php

namespace Database\Factories;

use App\Models\Cv;
use App\Models\CvHighlight;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CvHighlight> */
class CvHighlightFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cv_id' => Cv::factory(),
            'value' => (string) fake()->numberBetween(3, 12),
            'label' => 'Années d’expérience',
            'sort_order' => 0,
        ];
    }
}
