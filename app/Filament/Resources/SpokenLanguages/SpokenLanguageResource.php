<?php

namespace App\Filament\Resources\SpokenLanguages;

use App\Filament\Resources\SpokenLanguages\Pages\CreateSpokenLanguage;
use App\Filament\Resources\SpokenLanguages\Pages\EditSpokenLanguage;
use App\Filament\Resources\SpokenLanguages\Pages\ListSpokenLanguages;
use App\Filament\Resources\SpokenLanguages\Schemas\SpokenLanguageForm;
use App\Filament\Resources\SpokenLanguages\Tables\SpokenLanguagesTable;
use App\Models\SpokenLanguage;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class SpokenLanguageResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Contenuti CV';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Lingue';

    protected static ?string $modelLabel = 'lingua';

    protected static ?string $pluralModelLabel = 'Lingue';

    protected static ?string $model = SpokenLanguage::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return SpokenLanguageForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SpokenLanguagesTable::configure($table);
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
            'index' => ListSpokenLanguages::route('/'),
            'create' => CreateSpokenLanguage::route('/create'),
            'edit' => EditSpokenLanguage::route('/{record}/edit'),
        ];
    }
}
