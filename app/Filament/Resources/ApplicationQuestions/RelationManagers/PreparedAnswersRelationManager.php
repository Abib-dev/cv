<?php

namespace App\Filament\Resources\ApplicationQuestions\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PreparedAnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'preparedAnswers';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('language')->default('fr')->required(),
            Textarea::make('content')->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('language')->badge(),
                TextColumn::make('content')->limit(100),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
