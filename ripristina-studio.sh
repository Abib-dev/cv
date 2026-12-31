#!/usr/bin/env bash
# Da eseguire dalla radice del progetto: bash ripristina-studio.sh
set -euo pipefail
[ -f app/Filament/Resources/Cvs/CvResource.php ] || { echo "Esegui lo script dalla radice di management-cv"; exit 1; }
BACKUP=$(mktemp -d /tmp/studio-backup-XXXXXX)
cp -r app/Filament/Resources/Cvs "$BACKUP"/
echo "Copia di sicurezza: $BACKUP"

PAGE=app/Filament/Resources/Cvs/Pages/OpenCvStudio.php
if [ ! -e "$PAGE" ]; then
cat > "$PAGE" <<'PHP'
<?php

namespace App\Filament\Resources\Cvs\Pages;

use App\Filament\Resources\Cvs\CvResource;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class OpenCvStudio extends Page
{
    use InteractsWithRecord;

    protected static string $resource = CvResource::class;

    protected string $view = 'filament.cv-studio.open';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getTitle(): string
    {
        return 'CV Studio - '.$this->getRecord()->name;
    }

    public function getEditorUrl(): string
    {
        return route('cv-studio.editor', $this->getRecord());
    }
}
PHP
echo "Creato: $PAGE"
fi

python3 - <<'PY'
import re, pathlib
base = pathlib.Path('app/Filament/Resources/Cvs')

def patch(files, pattern, addition, marker):
    if len(files) != 1:
        print('ATTENZIONE, file non trovato per:', marker); return
    f = files[0]
    code = f.read_text()
    if marker in code:
        print('Già presente in:', f); return
    code, n = re.subn(pattern, lambda m: m.group(0) + addition, code, count=1)
    if n:
        f.write_text(code); print('Aggiornato:', f)
    else:
        print('ATTENZIONE, punto di inserimento non trovato in:', f)

patch([base / 'CvResource.php'],
      r'function getPages\(\): array\s*\{\s*return \[',
      "\n            'studio' => \\App\\Filament\\Resources\\Cvs\\Pages\\OpenCvStudio::route('/{record}/studio'),",
      'OpenCvStudio::route')

patch(list(base.glob('Tables/*Table.php')),
      r'->(recordActions|actions)\(\[',
      "\n                \\Filament\\Actions\\Action::make('studio')"
      "\n                    ->label('Apri nello Studio')"
      "\n                    ->icon('heroicon-o-paint-brush')"
      "\n                    ->url(fn ($record): string => \\App\\Filament\\Resources\\Cvs\\CvResource::getUrl('studio', ['record' => $record])),",
      "make('studio')")

patch(list(base.glob('Pages/List*.php')),
      r'function getHeaderActions\(\): array\s*\{\s*return \[',
      "\n            \\Filament\\Actions\\Action::make('newInStudio')"
      "\n                ->label('Nuovo CV nello Studio')"
      "\n                ->url(fn (): string => route('cv-studio.new')),",
      "make('newInStudio')")
PY

./vendor/bin/sail pint app/Filament/Resources/Cvs
./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail test