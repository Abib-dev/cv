<?php

namespace App\Filament\Resources\CvHighlights\Pages;

use App\Filament\Resources\CvHighlights\CvHighlightResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCvHighlights extends ListRecords
{
    protected static string $resource = CvHighlightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
