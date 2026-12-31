<?php

namespace App\Filament\Resources\PreparedAnswers\Pages;

use App\Filament\Resources\PreparedAnswers\PreparedAnswerResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPreparedAnswer extends EditRecord
{
    protected static string $resource = PreparedAnswerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
