<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\CandidateProfile;
use App\Models\Cv;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DemoSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_demo_seeder_creates_the_canonical_demo_graph(): void
    {
        $this->seed();

        $this->assertGreaterThan(0, CandidateProfile::query()->count());
        $this->assertGreaterThan(0, Cv::query()->withoutGlobalScopes()->count());
        $this->assertGreaterThan(0, Project::query()->count());
        $this->assertGreaterThan(0, Skill::query()->count());
        $this->assertSame(5, Application::query()->count());
    }
}
