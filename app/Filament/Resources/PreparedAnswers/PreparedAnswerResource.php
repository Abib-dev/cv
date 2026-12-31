<?php

namespace App\Filament\Resources\PreparedAnswers;

use App\Filament\Resources\PreparedAnswers\Pages\CreatePreparedAnswer;
use App\Filament\Resources\PreparedAnswers\Pages\EditPreparedAnswer;
use App\Filament\Resources\PreparedAnswers\Pages\ListPreparedAnswers;
use App\Filament\Resources\PreparedAnswers\Schemas\PreparedAnswerForm;
use App\Filament\Resources\PreparedAnswers\Tables\PreparedAnswersTable;
use App\Models\PreparedAnswer;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PreparedAnswerResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Impostazioni';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Risposte pronte';

    protected static ?string $modelLabel = 'risposta pronta';

    protected static ?string $pluralModelLabel = 'Risposte pronte';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = PreparedAnswer::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PreparedAnswerForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PreparedAnswersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPreparedAnswers::route('/'),
            'create' => CreatePreparedAnswer::route('/create'),
            'edit' => EditPreparedAnswer::route('/{record}/edit'),
        ];
    }
}
