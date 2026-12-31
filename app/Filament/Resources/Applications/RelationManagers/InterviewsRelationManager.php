<?php

namespace App\Filament\Resources\Applications\RelationManagers;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InterviewsRelationManager extends RelationManager
{
    protected static string $relationship = 'interviews';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('company_contact_id')->relationship('companyContact', 'name')->searchable(),
            TextInput::make('position')->numeric()->required(),
            Select::make('type')->options([
                'phone' => 'Phone', 'hr' => 'HR', 'technical_test' => 'Technical test',
                'manager' => 'Manager', 'final' => 'Final', 'other' => 'Other',
            ])->required(),
            DateTimePicker::make('scheduled_at'),
            Select::make('mode')->options(['in_person' => 'In person', 'video' => 'Video', 'phone' => 'Phone', 'online' => 'Online']),
            TextInput::make('interviewer'),
            Select::make('outcome')->options(['pending' => 'Pending', 'passed' => 'Passed', 'failed' => 'Failed', 'cancelled' => 'Cancelled'])->required(),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')->badge(),
                TextColumn::make('scheduled_at')->dateTime()->sortable(),
                TextColumn::make('companyContact.name')->placeholder('-'),
                TextColumn::make('outcome')->badge(),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
