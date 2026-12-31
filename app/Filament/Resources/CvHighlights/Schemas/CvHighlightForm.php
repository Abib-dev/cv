<?php

namespace App\Filament\Resources\CvHighlights\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CvHighlightForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('cv_id')
                    ->relationship('cv', 'name')
                    ->required(),
                TextInput::make('value')
                    ->required(),
                Textarea::make('label')
                    ->columnSpanFull(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
