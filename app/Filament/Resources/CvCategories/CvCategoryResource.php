<?php

namespace App\Filament\Resources\CvCategories;

use App\Filament\Resources\CvCategories\Pages\CreateCvCategory;
use App\Filament\Resources\CvCategories\Pages\EditCvCategory;
use App\Filament\Resources\CvCategories\Pages\ListCvCategories;
use App\Filament\Resources\CvCategories\Schemas\CvCategoryForm;
use App\Filament\Resources\CvCategories\Tables\CvCategoriesTable;
use App\Models\CvCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CvCategoryResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'I miei CV';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Categorie';

    protected static ?string $modelLabel = 'categoria';

    protected static ?string $pluralModelLabel = 'Categorie';

    protected static ?string $model = CvCategory::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CvCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CvCategoriesTable::configure($table);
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
            'index' => ListCvCategories::route('/'),
            'create' => CreateCvCategory::route('/create'),
            'edit' => EditCvCategory::route('/{record}/edit'),
        ];
    }
}
