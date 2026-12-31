<?php

namespace App\Filament\Resources\PreparedAnswers\Pages;

use App\Filament\Resources\PreparedAnswers\PreparedAnswerResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPreparedAnswers extends ListRecords
{
    protected static string $resource = PreparedAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
