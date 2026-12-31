<?php

namespace App\Filament\Resources\Cvs\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CvForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('candidate_profile_id')
                    ->label('Profil candidat')
                    ->relationship('candidateProfile', 'full_name')
                    ->searchable(),
                Select::make('cv_category_id')
                    ->label('Categorie')
                    ->relationship('category', 'name')
                    ->searchable(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('target_company'),
                TextInput::make('target_position'),
                TextInput::make('role'),
                TextInput::make('availability'),
                Textarea::make('mobility')
                    ->columnSpanFull(),
                TextInput::make('work_schedule'),
                TextInput::make('qr_code'),
                TextInput::make('avatar_url')
                    ->url(),
                Textarea::make('summary')
                    ->columnSpanFull(),
                Textarea::make('job_description')
                    ->label("Description de l'offre d'emploi")
                    ->rows(12)
                    ->columnSpanFull(),
                KeyValue::make('settings')
                    ->label('Paramètres graphiques')
                    ->columnSpanFull(),
                TextInput::make('theme')
                    ->required()
                    ->default('pdf'),
                TextInput::make('accent'),
                TextInput::make('language')
                    ->required()
                    ->default('fr'),
                Toggle::make('one_page')
                    ->required(),
                Toggle::make('is_favorite')
                    ->required(),
            ]);
    }
}
