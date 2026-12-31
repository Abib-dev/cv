<?php

namespace App\Filament\Resources\CvCategories\Pages;

use App\Filament\Resources\CvCategories\CvCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCvCategories extends ListRecords
{
    protected static string $resource = CvCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
