<?php

namespace App\Filament\Resources\ApplicationQuestions\Pages;

use App\Filament\Resources\ApplicationQuestions\ApplicationQuestionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditApplicationQuestion extends EditRecord
{
    protected static string $resource = ApplicationQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
