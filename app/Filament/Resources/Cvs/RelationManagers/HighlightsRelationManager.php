<?php

namespace App\Filament\Resources\Cvs\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class HighlightsRelationManager extends RelationManager
{
    protected static string $relationship = 'highlights';

    protected static ?string $title = 'Numeri in evidenza';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('value')->label('Valore')->required()->maxLength(255),
            Textarea::make('label')->label('Etichetta'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('value')
            ->columns([
                TextColumn::make('value')->label('Valore'),
                TextColumn::make('label')->label('Etichetta')->wrap(),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order')
            ->headerActions([
                CreateAction::make()
                    ->mutateDataUsing(function (array $data): array {
                        $data['sort_order'] = (int) $this->getOwnerRecord()->highlights()->max('sort_order') + 1;

                        return $data;
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                DeleteBulkAction::make(),
            ]);
    }
}
