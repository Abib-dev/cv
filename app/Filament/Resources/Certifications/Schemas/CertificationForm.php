<?php

namespace App\Filament\Resources\Certifications\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CertificationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('year'),
                TextInput::make('title')
                    ->required(),
                TextInput::make('issuer'),
                FileUpload::make('image_url')
                    ->image(),
            ]);
    }
}
