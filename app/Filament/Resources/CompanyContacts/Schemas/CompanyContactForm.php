<?php

namespace App\Filament\Resources\CompanyContacts\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CompanyContactForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('role'),
                Textarea::make('notes')
                    ->columnSpanFull(),
                Repeater::make('channels')
                    ->relationship()
                    ->label('Canaux de contact')
                    ->schema([
                        Select::make('type')
                            ->options([
                                'email' => 'Email',
                                'phone' => 'Téléphone',
                                'website' => 'Site web',
                                'other' => 'Autre',
                            ])
                            ->required(),
                        TextInput::make('label'),
                        TextInput::make('value')->required(),
                        TextInput::make('sort_order')->numeric()->default(0),
                    ])
                    ->defaultItems(0)
                    ->columnSpanFull(),
            ]);
    }
}
