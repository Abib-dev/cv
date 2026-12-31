<?php

namespace Database\Factories;

use App\Models\EducationEntry;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<EducationEntry> */
class EducationEntryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'year' => '2021',
            'title' => 'Master Informatique',
            'school' => 'Université de Lyon',
            'start_date' => '2018',
            'end_date' => '2021',
            'image_url' => '',
        ];
    }
}
