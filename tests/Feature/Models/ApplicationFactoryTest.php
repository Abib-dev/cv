<?php

namespace Tests\Feature\Models;

use App\Models\Application;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ApplicationFactoryTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_creates_a_snapshot_for_the_same_job_offer_when_none_is_given(): void
    {
        $application = Application::factory()->create();

        $this->assertNotNull($application->job_offer_snapshot_id);
        $this->assertSame(
            $application->job_offer_id,
            $application->jobOfferSnapshot->job_offer_id
        );
    }
}
