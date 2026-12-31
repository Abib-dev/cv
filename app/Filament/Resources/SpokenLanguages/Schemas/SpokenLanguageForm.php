<?php

namespace App\Filament\Resources\SpokenLanguages\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SpokenLanguageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}
