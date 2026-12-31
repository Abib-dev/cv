<?php

namespace Database\Factories;

use App\Models\JobOffer;
use App\Models\JobOfferSnapshot;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<JobOfferSnapshot> */
class JobOfferSnapshotFactory extends Factory
{
    public function definition(): array
    {
        return [
            'job_offer_id' => JobOffer::factory(),
            'saved_at' => now(),
            'content' => fake('fr_FR')->paragraph(),
            'pdf_path' => null,
            'original_path' => null,
        ];
    }
}
