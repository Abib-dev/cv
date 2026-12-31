<?php

namespace App\Filament\Resources\ProfileLinks\Pages;

use App\Filament\Resources\ProfileLinks\ProfileLinkResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProfileLink extends EditRecord
{
    protected static string $resource = ProfileLinkResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
