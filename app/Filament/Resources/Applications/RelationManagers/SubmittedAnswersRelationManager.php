<?php

namespace App\Filament\Resources\Applications\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubmittedAnswersRelationManager extends RelationManager
{
    protected static string $relationship = 'submittedAnswers';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('application_question_id')
                ->relationship('applicationQuestion', 'title')
                ->searchable()
                ->nullable(),
            Select::make('prepared_answer_id')
                ->relationship('preparedAnswer', 'content')
                ->searchable()
                ->nullable(),
            TextInput::make('question_text')->required(),
            TextInput::make('language')->default('fr')->required(),
            Textarea::make('submitted_answer')->required()->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question_text')->limit(50)->searchable(),
                TextColumn::make('language')->badge(),
                TextColumn::make('submitted_answer')->limit(80),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
