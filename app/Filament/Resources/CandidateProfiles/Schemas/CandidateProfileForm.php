<?php

namespace App\Filament\Resources\CandidateProfiles\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CandidateProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('full_name'),
                TextInput::make('role'),
                TextInput::make('location'),
                TextInput::make('email')
                    ->label('Email address')
                    ->email(),
                TextInput::make('phone')
                    ->tel(),
                TextInput::make('website')
                    ->url(),
                Textarea::make('mobility')
                    ->columnSpanFull(),
                TextInput::make('driving_license'),
                TextInput::make('work_schedule'),
                TextInput::make('qr_code'),
                TextInput::make('avatar_url')
                    ->url(),
            ]);
    }
}
