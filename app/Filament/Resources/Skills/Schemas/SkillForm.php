<?php

namespace App\Filament\Resources\Skills\Schemas;

use App\Enums\SkillCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
                Select::make('category')
                    ->options(SkillCategory::class)
                    ->default('technical')
                    ->required(),
                TextInput::make('image_url')->url(),
            ]);
    }
}
