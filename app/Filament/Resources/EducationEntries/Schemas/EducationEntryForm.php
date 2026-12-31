<?php

namespace App\Filament\Resources\EducationEntries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class EducationEntryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('year'),
                TextInput::make('title')
                    ->required(),
                Textarea::make('school')
                    ->columnSpanFull(),
                TextInput::make('start_date'),
                TextInput::make('end_date'),
                FileUpload::make('image_url')
                    ->image(),
            ]);
    }
}
