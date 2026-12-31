<?php

namespace App\Filament\Resources\ProfileLinks;

use App\Filament\Resources\ProfileLinks\Pages\CreateProfileLink;
use App\Filament\Resources\ProfileLinks\Pages\EditProfileLink;
use App\Filament\Resources\ProfileLinks\Pages\ListProfileLinks;
use App\Filament\Resources\ProfileLinks\Schemas\ProfileLinkForm;
use App\Filament\Resources\ProfileLinks\Tables\ProfileLinksTable;
use App\Models\ProfileLink;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProfileLinkResource extends Resource
{
    protected static string|\UnitEnum|null $navigationGroup = 'Contenuti CV';

    protected static ?int $navigationSort = 8;

    protected static ?string $navigationLabel = 'Link';

    protected static ?string $modelLabel = 'link';

    protected static ?string $pluralModelLabel = 'Link';

    protected static ?string $model = ProfileLink::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return ProfileLinkForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfileLinksTable::configure($table);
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
            'index' => ListProfileLinks::route('/'),
            'create' => CreateProfileLink::route('/create'),
            'edit' => EditProfileLink::route('/{record}/edit'),
        ];
    }
}
