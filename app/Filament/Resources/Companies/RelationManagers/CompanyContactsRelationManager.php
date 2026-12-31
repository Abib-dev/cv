<?php

namespace App\Filament\Resources\Companies\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CompanyContactsRelationManager extends RelationManager
{
    protected static string $relationship = 'contacts';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->required(),
            TextInput::make('role'),
            Textarea::make('notes')->columnSpanFull(),
            Repeater::make('channels')
                ->relationship()
                ->schema([
                    Select::make('type')->options([
                        'email' => 'Email', 'phone' => 'Téléphone', 'website' => 'Site web', 'other' => 'Autre',
                    ])->required(),
                    TextInput::make('label'),
                    TextInput::make('value')->required(),
                    TextInput::make('sort_order')->numeric()->default(0),
                ])
                ->defaultItems(0)
                ->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('role')->placeholder('-'),
                TextColumn::make('channels_count')->counts('channels')->label('Canaux'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
