<?php

namespace App\Filament\Resources\JobOffers\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JobOfferSnapshotsRelationManager extends RelationManager
{
    protected static string $relationship = 'snapshots';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            DateTimePicker::make('saved_at')->required(),
            Textarea::make('content')->required()->columnSpanFull(),
            TextInput::make('pdf_path'),
            TextInput::make('original_path'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('saved_at')->dateTime()->sortable(),
                TextColumn::make('content')->limit(80),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
