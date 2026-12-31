<?php

namespace App\Filament\Resources\Cvs\Pages;

use App\Filament\Resources\Cvs\CvResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Enums\Width;

class OpenCvStudio extends Page
{
    protected \Filament\Support\Enums\Width|string|null $maxContentWidth = Width::Full;

    use InteractsWithRecord;

    protected static string $resource = CvResource::class;

    protected string $view = 'filament.cv-studio.open';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return 'CV Studio - '.$this->getRecord()->name;
    }

    public function getEditorUrl(): string
    {
        return route('cv-studio.editor', $this->getRecord());
    }
}
