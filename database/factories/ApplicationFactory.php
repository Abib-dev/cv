<?php

namespace Database\Factories;

use App\Models\Application;
use App\Models\JobOffer;
use App\Models\JobOfferSnapshot;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Application> */
class ApplicationFactory extends Factory
{
    public function configure(): static
    {
        return $this->afterCreating(function (Application $application): void {
            if ($application->job_offer_snapshot_id !== null) {
                return;
            }
            $snapshot = JobOfferSnapshot::query()->firstOrCreate(
                ['job_offer_id' => $application->job_offer_id],
                [
                    'saved_at' => now(),
                    'content' => 'Demo job offer snapshot',
                ],
            );
            $application->update(['job_offer_snapshot_id' => $snapshot->id]);
        });
    }

    public function definition(): array
    {
        return [
            'job_offer_id' => JobOffer::factory(),
            'job_offer_snapshot_id' => null,
            'cv_id' => null,
            'status' => 'to_send',
            'sent_at' => null,
            'rejection_reason' => null,
            'letter_json' => null,
            'submission_url' => null,
            'submission_site' => null,
        ];
    }
}
