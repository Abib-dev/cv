<?php

namespace App\Filament\Resources\ApplicationQuestions\Pages;

use App\Filament\Resources\ApplicationQuestions\ApplicationQuestionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateApplicationQuestion extends CreateRecord
{
    protected static string $resource = ApplicationQuestionResource::class;
}
