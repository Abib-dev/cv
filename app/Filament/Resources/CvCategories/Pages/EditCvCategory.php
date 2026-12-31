<?php

namespace App\Filament\Resources\CvCategories\Pages;

use App\Filament\Resources\CvCategories\CvCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCvCategory extends EditRecord
{
    protected static string $resource = CvCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
