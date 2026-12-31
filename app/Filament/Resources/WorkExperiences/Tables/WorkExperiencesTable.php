<?php

namespace App\Filament\Resources\WorkExperiences\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class WorkExperiencesTable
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
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400' preserveAspectRatio='none' fill='none' stroke='%23c9a45c'><path d='M10 10h380v380H10z'/><path stroke-opacity='.55' d='M70 22H330M70 378H330M22 70V330M378 70V330'/><g id='c'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(-1 0 0 1 400 0)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(1 0 0 -1 0 400)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(-1 0 0 -1 400 400)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g></svg>");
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
        .we-footer .we-badge .fi-badge {
            border-radius: 99px;
            padding-inline: .75rem;
            background: transparent;
            box-shadow: inset 0 0 0 1px rgb(201 164 92 / .5);
            color: #8a6a24;
            letter-spacing: .1em;
        }
        .dark .we-footer .we-badge .fi-badge {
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
    </style>
    HTML;

    public static function configure(Table $table): Table
    {
        return $table
            ->description(new HtmlString(self::CSS))
            ->columns([
                Stack::make([
                    ImageColumn::make('image_url')
                        ->imageHeight(48)
                        ->alignment(Alignment::Center)
                        ->defaultImageUrl(function ($record): string {
                            $initials = mb_strtoupper(
                                collect(explode(' ', str($record->organization)->before(',')->toString()))
                                    ->take(2)
                                    ->map(fn (string $word) => mb_substr($word, 0, 1))
                                    ->implode('')
                            );

                            $svg = '<svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">'
                                .'<rect x=".5" y=".5" width="47" height="47" rx="2" fill="none" stroke="#71717a"/>'
                                .'<text x="24" y="30" text-anchor="middle" font-family="Georgia,serif" font-size="17" fill="#a1a1aa">'
                                .e($initials).'</text></svg>';

                            return 'data:image/svg+xml;base64,'.base64_encode($svg);
                        }),
                    TextColumn::make('date')
                        ->searchable()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-date']),
                    TextColumn::make('title')
                        ->searchable()
                        ->wrap()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-title']),
                    TextColumn::make('organization')
                        ->searchable(['organization', 'company.name'])
                        ->color('gray')
                        ->wrap()
                        ->alignment(Alignment::Center),
                    Split::make([
                        TextColumn::make('location')
                            ->searchable()
                            ->icon('heroicon-o-map-pin')
                            ->color('gray')
                            ->grow(false),
                        TextColumn::make('employment_type')
                            ->searchable()
                            ->badge()
                            ->grow(false)
                            ->extraAttributes(['class' => 'we-badge']),
                    ])->extraAttributes(['class' => 'we-footer']),
                ])->space(3),
            ])
            ->contentGrid([
                'md' => 2,
            ])
            ->recordClasses('we-card')
            ->defaultSort('date', 'desc')
            ->searchPlaceholder('Cerca…')
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make()->iconButton(),
                DeleteAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
