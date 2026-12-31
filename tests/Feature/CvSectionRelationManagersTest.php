<?php

namespace Tests\Feature;

use App\Filament\Resources\Cvs\Pages\EditCv;
use App\Filament\Resources\Cvs\RelationManagers\CertificationsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\HighlightsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\InterestsRelationManager;
use App\Models\Certification;
use App\Models\Cv;
use App\Models\Interest;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CvSectionRelationManagersTest extends TestCase
{
    use RefreshDatabase;

    public function test_certification_and_interest_can_be_attached(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $cv = Cv::factory()->for($user)->create();
        $certification = Certification::factory()->create();
        $interest = Interest::factory()->create();

        foreach ([
            [CertificationsRelationManager::class, $certification],
            [InterestsRelationManager::class, $interest],
        ] as [$manager, $record]) {
            Livewire::test($manager, ['ownerRecord' => $cv, 'pageClass' => EditCv::class])
                ->callAction(TestAction::make('attach')->table(), data: ['recordId' => $record->getKey()])
                ->assertHasNoFormErrors();
        }

        $this->assertDatabaseHas('certification_cv', ['cv_id' => $cv->id, 'certification_id' => $certification->id, 'sort_order' => 1]);
        $this->assertDatabaseHas('cv_interest', ['cv_id' => $cv->id, 'interest_id' => $interest->id, 'sort_order' => 1]);
    }

    public function test_highlight_can_be_created(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);
        $cv = Cv::factory()->for($user)->create();

        Livewire::test(HighlightsRelationManager::class, ['ownerRecord' => $cv, 'pageClass' => EditCv::class])
            ->callAction(TestAction::make('create')->table(), data: ['value' => '10', 'label' => 'Progetti'])
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('cv_highlights', ['cv_id' => $cv->id, 'value' => '10', 'sort_order' => 1]);
    }
}
