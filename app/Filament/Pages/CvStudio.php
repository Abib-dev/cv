<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use Filament\Support\Enums\Width;

class CvStudio extends Page
{
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = Width::Full;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-paint-brush';

    protected static string|\UnitEnum|null $navigationGroup = 'I miei CV';

    protected static ?int $navigationSort = 0;

    protected static ?string $navigationLabel = 'CV Studio';

    protected static ?string $title = 'CV Studio';

    protected string $view = 'filament.cv-studio.open';

    public function getEditorUrl(): string
    {
        return route('cv-studio.new');
    }
}
