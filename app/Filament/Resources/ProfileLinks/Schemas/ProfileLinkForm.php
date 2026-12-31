<?php

namespace App\Filament\Resources\ProfileLinks\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProfileLinkForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('type')
                    ->required(),
                TextInput::make('name'),
                TextInput::make('url')
                    ->url()
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                Toggle::make('is_primary')
                    ->required(),
                Toggle::make('is_public')
                    ->required(),
                Toggle::make('is_active')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
