<?php

namespace App\Filament\Resources\Cvs\Tables;

use App\Filament\Resources\Cvs\CvResource;
use App\Models\Cv;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Alignment;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class CvsTable
{
    private const CSS = <<<'HTML'
    <style>
        .fi-ta-header:has(style) {
            display: none;
        }

        .fi-ta-content-grid {
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 22rem), 1fr)) !important;
        }

        .fi-ta-record.we-card {
            position: relative;
            cursor: pointer;
            min-height: 23.5rem;
            padding: 3rem 2.5rem !important;
            justify-content: center;
            border-radius: 0;
            box-shadow: none !important;
            background: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400' preserveAspectRatio='none' fill='none' stroke='%23c9a45c'><path d='M10 10h380v380H10z'/><path d='M70 22H330M70 378H330M22 70V330M378 70V330'/><defs><path id='c' d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></defs><use href='%23c'/><use href='%23c' transform='matrix(-1 0 0 1 400 0)'/><use href='%23c' transform='matrix(1 0 0 -1 0 400)'/><use href='%23c' transform='matrix(-1 0 0 -1 400 400)'/></svg>") center / 100% 100% no-repeat !important;
        }

        .fi-ta-record.we-card.fi-selected {
            background-color: rgb(201 164 92 / .14) !important;
        }

        .we-card .fi-ta-record-content {
            background: transparent !important;
        }

        /* il link della card copre tutto il riquadro */
        .we-card a.fi-ta-record-content {
            position: static;
        }

        .we-card a.fi-ta-record-content::after {
            content: "";
            position: absolute;
            inset: 0;
        }

        .we-card .fi-ta-record-checkbox,
        .we-card .fi-ta-actions {
            position: absolute;
            top: 1.6rem;
            margin: 0;
            width: auto;
            z-index: 1;
        }

        .we-card .fi-ta-record-checkbox {
            left: 1.75rem;
        }

        .we-card .fi-ta-actions {
            right: 1.5rem;
        }

        @media (hover: hover) {
            .we-card:not(:hover, :focus-within) .fi-ta-actions,
            .we-card:not(:hover) .fi-ta-record-checkbox:not(:checked, :focus-visible) {
                opacity: 0;
            }
        }

        .we-title, .we-title * {
            font-family: Georgia, serif;
            font-size: 1.5rem;
            line-height: 1.2;
        }

        .we-title::after {
            content: "";
            display: block;
            width: 2.5rem;
            height: 1px;
            margin: .75rem auto 0;
            background: #c9a45c;
        }

        .we-subtitle, .we-subtitle * {
            font-family: Georgia, serif;
            font-style: italic;
            color: #8a6a24;
        }

        .dark .we-subtitle, .dark .we-subtitle * {
            color: #c9a45c;
        }

        .we-card .we-footer {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 1rem;
            margin-top: .75rem;
            padding-top: .75rem;
            border-top: 1px solid rgb(127 127 127 / .25);
        }

        .we-card .we-footer > * {
            flex: 0 0 auto;
            width: auto;
        }

        .we-company, .we-company * {
            font-size: .8rem;
            font-weight: 600;
            letter-spacing: .15em;
            text-transform: uppercase;
            color: #c9a45c;
        }

        .we-muted, .we-muted * {
            font-size: .75rem;
            color: #a1a1aa;
        }

        .we-badge .fi-badge {
            border-radius: 99px;
            background: transparent;
            box-shadow: inset 0 0 0 1px rgb(201 164 92 / .5);
            color: #8a6a24;
            letter-spacing: .1em;
            text-transform: uppercase;
        }

        .dark .we-badge .fi-badge {
            color: #e6c985;
        }

        /* ===== parte alta della pagina ===== */
        .fi-header-heading {
            font-family: Georgia, serif;
            font-weight: 400;
            font-size: 2.25rem;
        }
        .fi-header .fi-btn {
            background: transparent;
            border-radius: 8px;
            box-shadow: inset 0 0 0 1px rgb(201 164 92 / .6);
            color: #8a6a24;
            padding-inline: 1.25rem;
        }
        .fi-header .fi-btn:hover {
            background: rgb(201 164 92 / .12);
        }
        .dark .fi-header .fi-btn {
            color: #e6c985;
        }

        /* pannello elegante attorno a ricerca e card */
        .fi-ta-ctn,
        .dark .fi-ta-ctn {
            background: rgb(127 127 127 / .04);
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px rgb(127 127 127 / .22);
        }
        .fi-ta-ctn > *,
        .fi-ta-main > *,
        .fi-ta-content-ctn > * {
            border-color: rgb(127 127 127 / .16);
        }
        .fi-ta-header-toolbar {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid rgb(127 127 127 / .16);
        }

        /* ricerca: campo ovale con bordo oro */
        .fi-ta-header-toolbar .fi-input-wrp {
            min-width: 18rem;
            background: rgb(127 127 127 / .08);
            border-radius: 8px;
            box-shadow: inset 0 0 0 1px rgb(127 127 127 / .3);
        }
        .fi-ta-header-toolbar .fi-input-wrp:focus-within {
            box-shadow: inset 0 0 0 1px #c9a45c;
        }

        /* riga "seleziona tutto" */
        .fi-ta-content-header,
        .dark .fi-ta-content-header {
            align-items: center;
            gap: .75rem;
            background: rgb(127 127 127 / .05);
            border-bottom: 1px solid rgb(127 127 127 / .16);
            padding: .75rem 1.5rem;
        }
        .fi-ta-content-header::after {
            content: "Seleziona tutto";
            font-size: .875rem;
            color: #a1a1aa;
        }
        /* caselle di selezione dorate */
        .fi-ta-ctn .fi-checkbox-input {
            width: 1.15rem;
            height: 1.15rem;
            box-shadow: 0 0 0 1px #c9a45c;
        }
        .fi-ta-ctn .fi-checkbox-input:checked,
        .fi-ta-ctn .fi-checkbox-input:indeterminate {
            background-color: #c9a45c !important;
        }
    </style>
    HTML;

    public static function configure(Table $table): Table
    {
        return $table
            ->description(new HtmlString(self::CSS))
            ->columns([
                Stack::make([
                    ImageColumn::make('monogram')
                        ->imageHeight(56)
                        ->alignment(Alignment::Center)
                        ->defaultImageUrl(self::monogram(...)),
                    self::line('target_company', 'we-company')
                        ->placeholder('Candidatura spontanea'),
                    self::line('target_position', 'we-title')
                        ->placeholder('Senza titolo'),
                    self::line('role', 'we-subtitle'),
                    self::line('candidateProfile.full_name', 'we-muted'),
                    Split::make([
                        TextColumn::make('availability')
                            ->icon(Heroicon::OutlinedCalendar),
                        TextColumn::make('work_schedule')
                            ->icon(Heroicon::OutlinedClock),
                        TextColumn::make('one_page')
                            ->icon(Heroicon::OutlinedDocument)
                            ->formatStateUsing(fn (bool $state): string => $state ? '1 pagina' : 'Più pagine'),
                    ])->extraAttributes(['class' => 'we-footer we-muted']),
                    Split::make([
                        TextColumn::make('language')
                            ->badge()
                            ->extraAttributes(['class' => 'we-badge']),
                        TextColumn::make('category.name')
                            ->badge()
                            ->extraAttributes(['class' => 'we-badge']),
                    ])->extraAttributes(['class' => 'we-footer']),
                ])->space(2),
            ])
            ->contentGrid(['md' => 2])
            ->recordClasses('we-card')
            ->recordUrl(self::viewUrl(...))
            ->searchPlaceholder('Cerca…')
            ->filters([
                SelectFilter::make('category')
                    ->label('Categoria')
                    ->relationship('category', 'name'),
                TernaryFilter::make('is_favorite')
                    ->label('Preferiti'),
            ])
            ->recordActions([
                Action::make('favorite')
                    ->label('Preferito')
                    ->icon(fn (Cv $record): Heroicon => $record->is_favorite ? Heroicon::Star : Heroicon::OutlinedStar)
                    ->action(fn (Cv $record): bool => $record->update(['is_favorite' => ! $record->is_favorite]))
                    ->iconButton(),
                Action::make('studio')
                    ->label('Apri nello Studio')
                    ->icon(Heroicon::OutlinedPaintBrush)
                    ->url(self::studioUrl(...))
                    ->iconButton(),
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function line(string $attribute, string $class): TextColumn
    {
        return TextColumn::make($attribute)
            ->searchable()
            ->wrap()
            ->alignment(Alignment::Center)
            ->extraAttributes(['class' => $class]);
    }

    private static function viewUrl(Cv $record): string
    {
        return CvResource::getUrl('view', ['record' => $record]);
    }

    private static function studioUrl(Cv $record): string
    {
        return CvResource::getUrl('studio', ['record' => $record]);
    }

    private static function monogram(Cv $record): string
    {
        $initials = e(mb_strtoupper(mb_substr($record->target_company ?? $record->target_position ?? 'CV', 0, 2)));

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">
            <rect x=".5" y=".5" width="47" height="47" rx="2" fill="none" stroke="#c9a45c"/>
            <text x="24" y="30" text-anchor="middle" font-family="Georgia,serif" font-size="17" fill="#c9a45c">{$initials}</text>
        </svg>
        SVG;

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
