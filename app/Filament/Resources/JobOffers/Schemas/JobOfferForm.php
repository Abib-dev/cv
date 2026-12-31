<?php

namespace App\Filament\Resources\JobOffers\Schemas;

use App\Enums\ContractType;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class JobOfferForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('company_id')
                    ->relationship('company', 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('title')
                    ->required(),
                Select::make('contract_type')
                    ->options(ContractType::class)
                    ->required(),
                TextInput::make('source'),
                TextInput::make('url')
                    ->url(),
                TextInput::make('city'),
                TextInput::make('salary'),
                DatePicker::make('deadline'),
                TextInput::make('rating')
                    ->numeric(),
                Textarea::make('personal_notes')
                    ->columnSpanFull(),
                TextInput::make('language')
                    ->required()
                    ->default('fr'),
            ]);
    }
}
