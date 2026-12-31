<?php

namespace App\Filament\Resources\ProfileLinks\Pages;

use App\Filament\Resources\ProfileLinks\ProfileLinkResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfileLinks extends ListRecords
{
    protected static string $resource = ProfileLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
