<?php

namespace App\Filament\Resources\ApplicationQuestions;

use App\Filament\Resources\ApplicationQuestions\Pages\CreateApplicationQuestion;
use App\Filament\Resources\ApplicationQuestions\Pages\EditApplicationQuestion;
use App\Filament\Resources\ApplicationQuestions\Pages\ListApplicationQuestions;
use App\Filament\Resources\ApplicationQuestions\RelationManagers\PreparedAnswersRelationManager;
use App\Filament\Resources\ApplicationQuestions\Schemas\ApplicationQuestionForm;
use App\Filament\Resources\ApplicationQuestions\Tables\ApplicationQuestionsTable;
use App\Models\ApplicationQuestion;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ApplicationQuestionResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Impostazioni';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Domande';

    protected static ?string $modelLabel = 'domanda';

    protected static ?string $pluralModelLabel = 'Domande';

    protected static ?string $model = ApplicationQuestion::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ApplicationQuestionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ApplicationQuestionsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            PreparedAnswersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListApplicationQuestions::route('/'),
            'create' => CreateApplicationQuestion::route('/create'),
            'edit' => EditApplicationQuestion::route('/{record}/edit'),
        ];
    }
}
