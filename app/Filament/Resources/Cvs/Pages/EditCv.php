<?php

namespace App\Filament\Resources\Cvs\Pages;

use App\Filament\Resources\Cvs\CvResource;
use App\Filament\Resources\Cvs\RelationManagers\CertificationsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\EducationEntriesRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\HighlightsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\InterestsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\ProfileLinksRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\ProjectsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\SkillsRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\SpokenLanguagesRelationManager;
use App\Filament\Resources\Cvs\RelationManagers\WorkExperiencesRelationManager;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCv extends EditRecord
{
    protected static string $resource = CvResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function getRelationManagers(): array
    {
        return [
            HighlightsRelationManager::class,
            InterestsRelationManager::class,
            CertificationsRelationManager::class,
            WorkExperiencesRelationManager::class,
            EducationEntriesRelationManager::class,
            ProjectsRelationManager::class,
            SkillsRelationManager::class,
            SpokenLanguagesRelationManager::class,
            ProfileLinksRelationManager::class,
        ];
    }
}
