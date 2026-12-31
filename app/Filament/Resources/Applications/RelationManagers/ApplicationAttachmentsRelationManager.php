<?php

namespace App\Filament\Resources\Applications\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ApplicationAttachmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'attachments';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('type')->options([
                'cover_letter' => 'Cover letter', 'email' => 'Email', 'other' => 'Other',
            ])->required(),
            FileUpload::make('path')
                ->disk('s3')
                ->directory('applications')
                ->storeFileNamesIn('original_name')
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')->badge(),
                TextColumn::make('original_name')->placeholder('-'),
                TextColumn::make('mime_type'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
