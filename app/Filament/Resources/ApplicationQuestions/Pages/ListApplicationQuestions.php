<?php

namespace App\Filament\Resources\ApplicationQuestions\Pages;

use App\Filament\Resources\ApplicationQuestions\ApplicationQuestionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListApplicationQuestions extends ListRecords
{
    protected static string $resource = ApplicationQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
