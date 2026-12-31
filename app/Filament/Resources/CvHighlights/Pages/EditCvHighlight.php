<?php

namespace App\Filament\Resources\CvHighlights\Pages;

use App\Filament\Resources\CvHighlights\CvHighlightResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCvHighlight extends EditRecord
{
    protected static string $resource = CvHighlightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
