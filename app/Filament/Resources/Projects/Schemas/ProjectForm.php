<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                Textarea::make('description')
                    ->columnSpanFull(),
                TextInput::make('role'),
                Textarea::make('technologies')
                    ->columnSpanFull(),
                TagsInput::make('bullets'),
                TextInput::make('repository_url')
                    ->url(),
                TextInput::make('demo_url')
                    ->url(),
                TextInput::make('link_label'),
                FileUpload::make('image_path')
                    ->image(),
                FileUpload::make('image_url')
                    ->image(),
                DatePicker::make('start_date'),
                DatePicker::make('end_date'),
                Toggle::make('is_featured')
                    ->required(),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->default(0),
            ]);
    }
}
