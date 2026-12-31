<?php

namespace App\Filament\Resources\Cvs\Pages;

use App\Filament\Resources\Cvs\CvResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewCv extends ViewRecord
{
    protected static string $resource = CvResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('studio')
                ->label('Apri nello Studio')
                ->icon(Heroicon::OutlinedPaintBrush)
                ->url(fn (): string => CvResource::getUrl('studio', ['record' => $this->getRecord()])),
            EditAction::make(),
        ];
    }
}
