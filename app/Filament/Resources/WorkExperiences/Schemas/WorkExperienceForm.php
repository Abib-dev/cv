<?php

namespace App\Filament\Resources\WorkExperiences\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WorkExperienceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name'),
                TextInput::make('date'),
                TextInput::make('title')
                    ->required(),
                TextInput::make('organization'),
                TextInput::make('location'),
                TextInput::make('employment_type'),
                TagsInput::make('bullets'),
                TagsInput::make('technologies'),
                TextInput::make('image_url')
                    ->url(),
            ]);
    }
}
