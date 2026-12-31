<?php

namespace App\Filament\Resources\Applications\Schemas;

use App\Enums\ApplicationStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('job_offer_id')
                    ->relationship('jobOffer', 'title')
                    ->label('Offre')
                    ->searchable()
                    ->required(),
                Select::make('job_offer_snapshot_id')
                    ->relationship('jobOfferSnapshot', 'id')
                    ->label('Snapshot')
                    ->searchable(),
                Select::make('cv_id')
                    ->relationship('cv', 'name')
                    ->label('CV')
                    ->searchable(),
                Select::make('status')
                    ->options(ApplicationStatus::class)
                    ->default('to_send')
                    ->required(),
                DateTimePicker::make('sent_at'),
                Textarea::make('rejection_reason')
                    ->columnSpanFull(),
                TextInput::make('letter_json'),
                TextInput::make('submission_url')
                    ->url(),
                TextInput::make('submission_site'),
            ]);
    }
}
