<?php

namespace App\Filament\Resources\CandidateProfiles\Tables;

use App\Models\CandidateProfile;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Support\Enums\Alignment;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class CandidateProfilesTable
{
    private const CSS = <<<'HTML'
    <style>
        :root {
            --we-gold: #c9a45c;
            --we-gold-ink: #8a6a24;
            --we-gold-light: #e6c985;
            --we-divider: rgb(127 127 127 / .16);
            --we-serif: Georgia, serif;
        }

        .fi-header-heading {
            font-family: var(--we-serif);
            font-weight: 400;
            font-size: 2.25rem;
        }

        .fi-header .fi-btn {
            background: transparent;
            border-radius: 8px;
            box-shadow: inset 0 0 0 1px rgb(201 164 92 / .6);
            color: var(--we-gold-ink);
            padding-inline: 1.25rem;
        }

        .fi-header .fi-btn:hover {
            background: rgb(201 164 92 / .12);
        }

        .dark .fi-header .fi-btn {
            color: var(--we-gold-light);
        }

        .fi-ta-header:has(style) {
            display: none;
        }

        .fi-ta-ctn,
        .dark .fi-ta-ctn {
            background: rgb(127 127 127 / .04);
            border-radius: 12px;
            box-shadow: inset 0 0 0 1px rgb(127 127 127 / .22);
        }

        .fi-ta-ctn > *,
        .fi-ta-main > *,
        .fi-ta-content-ctn > * {
            border-color: var(--we-divider);
        }

        .fi-ta-header-toolbar {
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--we-divider);
        }

        .fi-ta-header-toolbar .fi-input-wrp {
            min-width: 18rem;
            background: rgb(127 127 127 / .08);
            border-radius: 8px;
            box-shadow: inset 0 0 0 1px rgb(127 127 127 / .3);
        }

        .fi-ta-header-toolbar .fi-input-wrp:focus-within {
            box-shadow: inset 0 0 0 1px var(--we-gold);
        }

        .fi-ta-content-header,
        .dark .fi-ta-content-header {
            align-items: center;
            gap: .75rem;
            background: rgb(127 127 127 / .05);
            border-bottom: 1px solid var(--we-divider);
            padding: .75rem 1.5rem;
        }

        .fi-ta-content-header:has(.fi-ta-page-checkbox)::after {
            content: "Seleziona tutto";
            order: 1;
            font-size: .875rem;
            color: #71717a;
        }

        .dark .fi-ta-content-header:has(.fi-ta-page-checkbox)::after {
            color: #a1a1aa;
        }

        .fi-ta-content-header .fi-ta-sorting-settings {
            order: 2;
            margin-inline-start: auto;
        }

        .fi-ta-content-grid {
            grid-template-columns: repeat(auto-fill, minmax(min(100%, 22rem), 1fr)) !important;
        }

        .fi-ta-record.we-card {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            width: 100%;
            height: auto !important;
            min-height: 23.5rem;
            border-radius: 0;
            padding: 3rem 2.5rem !important;
            background-image: url("data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400' preserveAspectRatio='none' fill='none' stroke='%23c9a45c'><path d='M10 10h380v380H10z'/><path d='M70 22H330M70 378H330M22 70V330M378 70V330'/><g id='c'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(-1 0 0 1 400 0)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(1 0 0 -1 0 400)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g><g transform='matrix(-1 0 0 -1 400 400)'><path d='M22 70V40Q40 40 40 22H70M30 30q18 2 16 16q-14 2-9-8M30 30q2 18 16 16'/></g></svg>");
            background-size: 100% 100%;
            background-repeat: no-repeat;
        }

        .fi-ta-record.we-card,
        .fi-ta-record.we-card:hover,
        .dark .fi-ta-record.we-card,
        .dark .fi-ta-record.we-card:hover {
            background-color: transparent !important;
            box-shadow: none !important;
        }

        .fi-ta-record.we-card.fi-selected,
        .dark .fi-ta-record.we-card.fi-selected {
            background-color: rgb(201 164 92 / .14) !important;
        }

        .fi-ta-record.we-card > *:not(input),
        .fi-ta-record.we-card .fi-ta-record-content {
            background: transparent !important;
        }

        .we-card .fi-ta-record-checkbox {
            position: absolute;
            top: 1.75rem;
            left: 1.75rem;
            margin: 0;
            z-index: 1;
            transition: opacity .2s;
        }

        .we-card .fi-ta-actions {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            width: auto;
            margin: 0;
            padding: 0;
            z-index: 1;
            transition: opacity .2s;
        }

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

        .fi-ta-ctn .fi-checkbox-input {
            width: 1.15rem;
            height: 1.15rem;
            box-shadow: 0 0 0 1px var(--we-gold);
        }

        .fi-ta-ctn .fi-checkbox-input:checked,
        .fi-ta-ctn .fi-checkbox-input:indeterminate {
            background-color: var(--we-gold) !important;
        }

        .we-card .fi-ta-stack {
            align-items: stretch;
            width: 100%;
            gap: .5rem;
        }

        .we-card .fi-ta-stack > * {
            width: 100%;
        }

        .we-eyebrow,
        .we-eyebrow * {
            font-family: var(--we-serif);
            font-style: italic;
            font-size: 1.1rem;
            color: var(--we-gold-ink);
        }

        .dark .we-eyebrow,
        .dark .we-eyebrow * {
            color: var(--we-gold);
        }

        .we-title,
        .we-title * {
            font-family: var(--we-serif);
            font-size: 1.6rem;
            line-height: 1.2;
        }

        .we-card .we-title {
            margin-top: .25rem;
        }

        .we-card .we-title::after {
            content: "";
            display: block;
            width: 2.5rem;
            height: 1px;
            margin: .75rem auto 0;
            background: var(--we-gold);
        }

        .we-badge .fi-badge {
            border-radius: 99px;
            padding-inline: .75rem;
            background: transparent;
            box-shadow: inset 0 0 0 1px rgb(201 164 92 / .5);
            color: var(--we-gold-ink);
            letter-spacing: .1em;
        }

        .dark .we-badge .fi-badge {
            color: var(--we-gold-light);
        }

        .we-card .we-footer {
            display: flex;
            flex-direction: row;
            align-self: stretch;
            justify-content: center;
            align-items: center;
            gap: 1.25rem;
            width: 100%;
            margin-top: .75rem;
            padding-top: .75rem;
            border-top: 1px solid rgb(127 127 127 / .25);
        }

        .we-card .we-footer > * {
            flex: 0 0 auto;
            width: auto;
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
    </style>
    HTML;

    public static function configure(Table $table): Table
    {
        return $table
            ->description(new HtmlString(self::CSS))
            ->columns([
                Stack::make([
                    ImageColumn::make('avatar_url')
                        ->imageSize(96)
                        ->alignment(Alignment::Center)
                        ->defaultImageUrl(fn (CandidateProfile $record): string => self::initialsPlaceholder($record->full_name)),
                    TextColumn::make('role')
                        ->searchable()
                        ->wrap()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-eyebrow']),
                    TextColumn::make('full_name')
                        ->placeholder('Senza nome')
                        ->searchable()
                        ->wrap()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-title']),
                    TextColumn::make('place')
                        ->state(fn (CandidateProfile $record): string => implode(' · ', array_filter([$record->location, $record->mobility])))
                        ->searchable(['location', 'mobility'])
                        ->color('gray')
                        ->wrap()
                        ->alignment(Alignment::Center),
                    TextColumn::make('details')
                        ->state(fn (CandidateProfile $record): array => self::details($record))
                        ->searchable(['work_schedule', 'driving_license'])
                        ->badge()
                        ->alignment(Alignment::Center)
                        ->extraAttributes(['class' => 'we-badge']),
                    ImageColumn::make('qr_code')
                        ->imageSize(72)
                        ->alignment(Alignment::Center),
                    Split::make([
                        TextColumn::make('email')
                            ->searchable()
                            ->formatStateUsing(fn (): string => 'Email')
                            ->tooltip(fn (CandidateProfile $record): ?string => $record->email)
                            ->url(fn (CandidateProfile $record): ?string => filled($record->email) ? "mailto:{$record->email}" : null)
                            ->icon('heroicon-o-envelope')
                            ->color('gray')
                            ->grow(false),
                        TextColumn::make('phone')
                            ->searchable()
                            ->formatStateUsing(fn (): string => 'Telefono')
                            ->tooltip(fn (CandidateProfile $record): ?string => $record->phone)
                            ->url(fn (CandidateProfile $record): ?string => self::phoneUrl($record->phone))
                            ->icon('heroicon-o-phone')
                            ->color('gray')
                            ->grow(false),
                        TextColumn::make('website')
                            ->searchable()
                            ->formatStateUsing(fn (): string => 'Sito')
                            ->tooltip(fn (CandidateProfile $record): ?string => $record->website)
                            ->url(fn (CandidateProfile $record): ?string => self::websiteUrl($record->website), shouldOpenInNewTab: true)
                            ->icon('heroicon-o-globe-alt')
                            ->color('gray')
                            ->grow(false),
                    ])->extraAttributes(['class' => 'we-footer']),
                ])->space(3),
            ])
            ->contentGrid(['md' => 2])
            ->recordClasses('we-card')
            ->recordUrl(null)
            ->searchPlaceholder('Cerca…')
            ->recordActions([
                EditAction::make()->iconButton(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    private static function details(CandidateProfile $record): array
    {
        return array_values(array_filter([
            $record->work_schedule,
            filled($record->driving_license) ? "Patente {$record->driving_license}" : null,
        ]));
    }

    private static function phoneUrl(?string $phone): ?string
    {
        return filled($phone) ? 'tel:'.preg_replace('/[^\d+]/', '', $phone) : null;
    }

    private static function websiteUrl(?string $website): ?string
    {
        if (blank($website)) {
            return null;
        }

        return preg_match('#^https?://#i', $website) ? $website : "https://{$website}";
    }

    private static function initialsPlaceholder(?string $label): string
    {
        $initials = e(Str::of($label ?? '?')
            ->squish()
            ->explode(' ')
            ->take(2)
            ->map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)))
            ->implode(''));

        $svg = <<<SVG
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48">
            <rect x=".5" y=".5" width="47" height="47" rx="2" fill="none" stroke="#71717a"/>
            <text x="24" y="30" text-anchor="middle" font-family="Georgia,serif" font-size="17" fill="#a1a1aa">{$initials}</text>
        </svg>
        SVG;

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}
