<?php

namespace App\Filament\Resources\Cvs\Schemas;

use App\Models\Cv;
use Filament\Actions\Action;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Html;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

class CvInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Informations de la candidature')
                ->icon(Heroicon::OutlinedBriefcase)
                ->columnSpanFull()
                ->columns(['default' => 1, 'sm' => 2, 'lg' => 4])
                ->schema([
                    TextEntry::make('target_company')->label('Entreprise')->placeholder('-'),
                    TextEntry::make('target_position')->label('Poste')->placeholder('-'),
                    TextEntry::make('language')->label('Langue')->badge()->placeholder('-'),
                    TextEntry::make('platform')
                        ->label('Plateforme')
                        ->state(fn (Cv $record): mixed => $record->settings['platform'] ?? null)
                        ->placeholder('-'),
                ]),

            Section::make("Description de l'offre d'emploi")
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->columnSpanFull()
                ->collapsible()
                ->schema([
                    Html::make(fn (Cv $record): HtmlString => self::jobDescription($record)),
                ]),

            Section::make('Aperçu du CV')
                ->icon(Heroicon::OutlinedDocumentText)
                ->columnSpanFull()
                ->collapsible()
                ->headerActions([
                    Action::make('openPdf')
                        ->label('Ouvrir')
                        ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                        ->color('gray')
                        ->url(fn (Cv $record): string => route('cvs.pdf', $record), shouldOpenInNewTab: true)
                        ->visible(fn (Cv $record): bool => self::hasPdf($record)),

                    Action::make('downloadPdf')
                        ->label('Télécharger')
                        ->icon(Heroicon::OutlinedArrowDownTray)
                        ->url(fn (Cv $record): string => route('cvs.pdf', $record))
                        ->openUrlInNewTab()
                        ->visible(fn (Cv $record): bool => self::hasPdf($record)),
                ])
                ->schema([
                    Html::make(fn (Cv $record): HtmlString => self::pdfPreview($record)),
                ]),
        ]);
    }

    private static function hasPdf(Cv $record): bool
    {
        return filled($record->pdf_path) && Storage::disk('s3')->exists($record->pdf_path);
    }

    private static function pdfPreview(Cv $record): HtmlString
    {
        if (! self::hasPdf($record)) {
            return new HtmlString(<<<'HTML'
                <div style="padding: 3rem 1rem; text-align: center; border: 2px dashed rgb(148 163 184 / 0.5); border-radius: 12px;">
                    <p style="font-weight: 600;">Aucun PDF disponible</p>
                    <p style="opacity: 0.6;">Ouvrez le CV dans le Studio et exportez-le.</p>
                </div>
                HTML);
        }

        $url = e(route('cvs.pdf', $record));

        return new HtmlString(<<<HTML
            <div style="display: flex; justify-content: center; padding: 1.5rem; background: rgb(148 163 184 / 0.12); border-radius: 12px;">
                <iframe
                    src="{$url}#view=FitH&toolbar=0"
                    title="Aperçu du CV"
                    style="width: 100%; max-width: 850px; height: 85vh; border: 0; border-radius: 8px; background: white; box-shadow: 0 10px 30px rgb(0 0 0 / 0.18);"
                ></iframe>
            </div>
            HTML);
    }

    private static function jobDescription(Cv $record): HtmlString
    {
        $description = trim((string) ($record->job_description ?? ''));

        if ($description === '') {
            return new HtmlString('<p style="opacity: 0.6;">Aucune description d\'offre n\'est encore enregistrée.</p>');
        }

        return new HtmlString(
            '<div style="white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.7;">'
            .e($description)
            .'</div>'
        );
    }
}
