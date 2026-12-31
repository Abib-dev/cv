<?php

namespace App\Filament\Resources\Projects\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;
use Illuminate\Support\HtmlString;

class ProjectsTable
{
    private const CSS = <<<'HTML'
    <style>
        /* nasconde la fascia vuota (il CSS resta attivo) */
        .fi-ta-header:has(style) {
            display: none;
        }

        /* card quadrata con cornice dorata */
        .fi-ta-record.we-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            aspect-ratio: 1;
            width: 100%;
            max-width: 26rem;
            justify-self: center;
            border-radius: 0;
            box-shadow: none;
            padding: 3.25rem 2.75rem 2.75rem;
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400' preserveAspectRatio='none' fill='none' stroke='%23c9a45c'><path d='M10 10h380v380H10z'/><path d='M70 22H330M70 378H330M22 70V330M378 70V330'/><g id='c'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(-1 0 0 1 400 0)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(1 0 0 -1 0 400)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(-1 0 0 -1 400 400)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g></svg>");
            background-size: 100% 100%;
            background-repeat: no-repeat;
        }

        /* checkbox in alto a sinistra */
        .we-card .fi-ta-record-checkbox {
            position: absolute;
            top: 1.75rem;
            left: 1.75rem;
            margin: 0;
            z-index: 1;
            transition: opacity .2s;
        }

        /* Edit e Delete in alto a destra */
        .we-card .fi-ta-actions {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            margin: 0;
            padding: 0;
            width: auto;
            z-index: 1;
            transition: opacity .2s;
        }

        /* visibili solo con hover o tastiera */
        @media (hover: hover) {
            .we-card .fi-ta-record-checkbox:not(:checked):not(:focus-visible),
            .we-card .fi-ta-actions {
                opacity: 0;
            }
            .we-card:hover .fi-ta-record-checkbox:not(:checked),
            .we-card:hover .fi-ta-actions,
            .we-card:focus-within .fi-ta-actions {
                opacity: 1;
            }
        }

        .we-date, .we-date * {
            font-family: Georgia, serif;
            font-style: italic;
            font-size: 1.1rem;
            color: #8a6a24;
        }
        .dark .we-date, .dark .we-date * {
            color: #c9a45c;
        }
        .we-title, .we-title * {
            font-family: Georgia, serif;
            font-size: 1.6rem;
            line-height: 1.2;
        }
        .we-title::after {
            content: "";
            display: block;
            width: 2.5rem;
            height: 1px;
            margin: 1rem auto 0;
            background: #c9a45c;
        }

        /* footer: città e contratto affiancati al centro */
        .we-footer {
            justify-content: center;
            align-items: center;
            gap: .875rem;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid rgb(127 127 127 / .25);
        }
        .we-badge .fi-badge {
            border-radius: 99px;
            padding-inline: .75rem;
            background: transparent;
            box-shadow: inset 0 0 0 1px rgb(201 164 92 / .5);
            color: #8a6a24;
            letter-spacing: .1em;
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
        /* griglia compatta: le card riempiono le colonne */
        .fi-ta-content-grid {
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 22rem), 1fr)) !important;
        }
        .fi-ta-record.we-card {
            max-width: none;
        }
        .we-title {
            margin-top: .75rem;
        }

        /* footer a tutta larghezza, centrato, icona accanto al testo */
        .we-card .we-footer {
            display: flex;
            flex-direction: row;
            align-self: stretch;
            justify-content: center;
            width: 100%;
            gap: 1.25rem;
        }
        .we-footer .fi-ta-text-item {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            white-space: nowrap;
        }
        .we-footer .fi-icon {
            display: inline-block;
            flex-shrink: 0;
        }
        /* linea e link sempre al centro, anche con un solo link */
        .we-card .fi-ta-stack {
            align-items: stretch;
            width: 100%;
        }
        .we-card .fi-ta-stack > * {
            width: 100%;
        }
        .we-card .we-footer > * {
            flex: 0 0 auto;
            width: auto;
        }
        /* il contenuto resta dentro la cornice */
        .fi-ta-record.we-card {
            min-height: min-content;
            padding: 2.75rem 2.5rem;
        }
        .we-card .fi-ta-stack {
            gap: .5rem;
        }
        .we-card .we-title {
            margin-top: .25rem;
        }
        .we-card .we-title::after {
            margin-top: .75rem;
        }
        .we-card .we-footer {
            margin-top: .75rem;
            padding-top: .75rem;
        }
        /* altezza libera: la cornice cresce insieme al contenuto */
        .fi-ta-record.we-card {
            aspect-ratio: auto !important;
            height: auto !important;
            min-height: 23.5rem !important;
            padding: 3rem 2.5rem !important;
        }
        /* niente fondo grigio dietro la cornice */
        .fi-ta-record.we-card,
        .fi-ta-record.we-card:hover,
        .dark .fi-ta-record.we-card,
        .dark .fi-ta-record.we-card:hover {
            background-color: transparent !important;
            box-shadow: none !important;
        }
        .fi-ta-record.we-card > *:not(input),
        .fi-ta-record.we-card .fi-ta-record-content {
            background: transparent !important;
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

        /* card selezionata */
        .fi-ta-record.we-card.fi-selected,
        .dark .fi-ta-record.we-card.fi-selected {
            background-color: rgb(201 164 92 / .14) !important;
        }
    </style>
    HTML;

    public static function configure(Table $table): Table
    {
        return $table
            ->description(new HtmlString(self::CSS))
            ->columns([
                Stack::make([
                    ImageColumn::make('image_path')
                        ->imageHeight(56)
                        ->alignment(Alignment::Center)
                        ->defaultImageUrl(function ($record): string {
                            if (filled($record->image_url)) {
                                return $record->image_url;
                            }

                            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">'
                                .'<rect x=".5" y=".5" width="47" height="47" rx="2" fill="none" stroke="#71717a"/>'
                                .'<text x="24" y="30" text-anchor="middle" font-family="Georgia,serif" font-size="17" fill="#a1a1aa">'
                                .e(mb_strtoupper(mb_substr($record->title, 0, 2))).'</text></svg>';

                            return 'data:image/svg+xml;base64,'.base64_encode($svg);
                        }),
                    TextColumn::make('start_date')
                        ->sortable()
                        ->formatStateUsing(function ($state, $record): string {
                            $start = Carbon::parse($state)->year;
                            $end = $record->end_date ? Carbon::parse($record->end_date)->year : 'oggi';

                            return $start === $end ? (string) $start : "{$start} - {$end}";
                        })
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-date']),
                    TextColumn::make('title')
                        ->searchable()
                        ->wrap()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-title']),
                    TextColumn::make('role')
                        ->searchable()
                        ->color('gray')
                        ->wrap()
                        ->alignment(Alignment::Center),
                    TextColumn::make('is_featured')
                        ->state(fn ($record): ?string => $record->is_featured ? 'In evidenza' : null)
                        ->badge()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-badge']),
                    Split::make([
                        TextColumn::make('repository_url')
                            ->searchable()
                            ->formatStateUsing(fn (): string => 'Repository')
                            ->url(fn ($record): ?string => $record->repository_url, shouldOpenInNewTab: true)
                            ->icon('heroicon-o-code-bracket')
                            ->color('gray')
                            ->grow(false),
                        TextColumn::make('demo_url')
                            ->searchable(['demo_url', 'link_label'])
                            ->formatStateUsing(fn ($record): string => $record->link_label ?: 'Demo')
                            ->url(fn ($record): ?string => $record->demo_url, shouldOpenInNewTab: true)
                            ->icon('heroicon-o-arrow-top-right-on-square')
                            ->color('gray')
                            ->grow(false),
                    ])->extraAttributes(['class' => 'we-footer']),
                ])->space(3),
            ])
            ->contentGrid([
                'md' => 2,
            ])
            ->recordClasses('we-card')
            ->recordUrl(null)
            ->defaultSort('sort_order')
            ->searchPlaceholder('Cerca…')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
