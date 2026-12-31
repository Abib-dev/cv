<?php

namespace App\Filament\Resources\Cvs\Pages;

use App\Filament\Pages\CvStudio;
use App\Filament\Resources\Cvs\CvResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCvs extends ListRecords
{
    protected static string $resource = CvResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('newInStudio')
                ->label('Nuovo CV nello Studio')
                ->url(fn (): string => CvStudio::getUrl()),
            CreateAction::make(),
        ];
    }
}
