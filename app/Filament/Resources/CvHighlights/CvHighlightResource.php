<?php

namespace App\Filament\Resources\CvHighlights;

use App\Filament\Resources\CvHighlights\Pages\CreateCvHighlight;
use App\Filament\Resources\CvHighlights\Pages\EditCvHighlight;
use App\Filament\Resources\CvHighlights\Pages\ListCvHighlights;
use App\Filament\Resources\CvHighlights\Schemas\CvHighlightForm;
use App\Filament\Resources\CvHighlights\Tables\CvHighlightsTable;
use App\Models\CvHighlight;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CvHighlightResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'I miei CV';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Numeri in evidenza';

    protected static ?string $modelLabel = 'numero in evidenza';

    protected static ?string $pluralModelLabel = 'Numeri in evidenza';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $model = CvHighlight::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CvHighlightForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CvHighlightsTable::configure($table);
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
            'index' => ListCvHighlights::route('/'),
            'create' => CreateCvHighlight::route('/create'),
            'edit' => EditCvHighlight::route('/{record}/edit'),
        ];
    }
}
