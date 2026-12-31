<?php

namespace App\Filament\Resources\ApplicationQuestions\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ApplicationQuestionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category'),
                TextInput::make('title')
                    ->required(),
            ]);
    }
}
