<?php

namespace App\Filament\Resources\PreparedAnswers\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class PreparedAnswerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('application_question_id')
                    ->relationship('applicationQuestion', 'title')
                    ->required(),
                TextInput::make('language')
                    ->required()
                    ->default('fr'),
                Textarea::make('content')
                    ->required()
                    ->columnSpanFull(),
            ]);
    }
}
