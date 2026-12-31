<?php

namespace App\Filament\Resources\SpokenLanguages\Pages;

use App\Filament\Resources\SpokenLanguages\SpokenLanguageResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditSpokenLanguage extends EditRecord
{
    protected static string $resource = SpokenLanguageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
