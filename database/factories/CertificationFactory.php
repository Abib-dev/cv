<?php

namespace Database\Factories;

use App\Models\Certification;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Certification> */
class CertificationFactory extends Factory
{
    public function definition(): array
    {
        return [
            'year' => '2024',
            'title' => 'AWS Cloud Practitioner',
            'issuer' => 'Amazon Web Services',
            'image_url' => '',
        ];
    }
}
