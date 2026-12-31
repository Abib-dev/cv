#!/usr/bin/env bash
# Uso (dalla cartella management-cv): bash install-cv-studio.sh /percorso/index.html
set -e
[ -f artisan ] || { echo "Esegui lo script dentro management-cv."; exit 1; }
[ -f "$1" ] || { echo "Uso: bash install-cv-studio.sh /percorso/index.html"; exit 1; }
R=app/Filament/Resources/Cvs
[ -f $R/CvResource.php ] || { echo "Manca CvResource."; exit 1; }

mkdir -p resources/cv-studio resources/views/filament $R/Pages $R/Schemas
cp "$1" resources/cv-studio/index.html

grep -q "name('cv-studio')" routes/web.php || cat >> routes/web.php <<'PHP'

Route::get('/cv-studio/{cv}', function (\App\Models\Cv $cv) {
    $html = file_get_contents(resource_path('cv-studio/index.html'));
    $data = json_encode($cv->studio_json, JSON_HEX_TAG);

    $bridge = <<<HTML
    <script>
    window.cvStudio = { get: () => lite(currentData) };
    const saved = {$data};
    if (saved) { currentData = lite(saved); dirtyPaths.clear(); buildForm(); refresh(true); }
    </script>
    HTML;

    // solo l'ultimo </body>: ce n'è un altro dentro il JavaScript
    return substr_replace($html, $bridge, strrpos($html, '</body>'), 0);
})->middleware(\Filament\Http\Middleware\Authenticate::class)->name('cv-studio');
PHP

cat > $R/Pages/CvStudio.php <<'PHP'
<?php

namespace App\Filament\Resources\Cvs\Pages;

use App\Filament\Resources\Cvs\CvResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Enums\Width;

class CvStudio extends Page
{
    use InteractsWithRecord;

    protected static string $resource = CvResource::class;
    protected string $view = 'filament.cv-studio';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    public function save(array $data): void
    {
        $this->record->update(['studio_json' => $data, 'language' => $data['lang'] ?? 'fr']);
        Notification::make()->title('CV salvato')->success()->send();
    }
}
PHP

cat > resources/views/filament/cv-studio.blade.php <<'BLADE'
<x-filament-panels::page>
    <div x-data wire:ignore>
        <x-filament::button x-on:click="$wire.save($refs.studio.contentWindow.cvStudio.get())">
            Salva CV
        </x-filament::button>

        <iframe x-ref="studio" src="{{ route('cv-studio', $this->record) }}"
                style="width:100%;height:80vh;border:0;margin-top:1rem"></iframe>
    </div>
</x-filament-panels::page>
BLADE

cat > $R/Schemas/CvForm.php <<'PHP'
<?php

namespace App\Filament\Resources\Cvs\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CvForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('version_name')->required()->maxLength(150)->unique(ignoreRecord: true),
            Select::make('language')->options(['fr' => 'Français', 'en' => 'English', 'it' => 'Italiano'])->default('fr')->required(),
            FileUpload::make('pdf_path')->label('PDF')->disk('s3')->directory('cv')
                ->visibility('private')->acceptedFileTypes(['application/pdf']),
        ]);
    }
}
PHP

if [ -f $R/Schemas/CvInfolist.php ]; then
cat > $R/Schemas/CvInfolist.php <<'PHP'
<?php

namespace App\Filament\Resources\Cvs\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CvInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('version_name'),
            TextEntry::make('language'),
            TextEntry::make('pdf_path')->placeholder('-'),
            TextEntry::make('created_at')->dateTime(),
        ]);
    }
}
PHP
fi

cat > app/Models/Cv.php <<'PHP'
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cv extends Model
{
    const UPDATED_AT = null;

    protected $guarded = ['id'];
    protected $casts = ['studio_json' => 'array'];

    // 'theme' è calcolato da MySQL: non va mai scritto
    protected static function booted(): void { static::saving(fn ($cv) => $cv->offsetUnset('theme')); }

    public function applications() { return $this->hasMany(Application::class); }
    public function skills() { return $this->belongsToMany(Skill::class); }
}
PHP

python3 - <<'PY'
import re
def edit(path, pattern, new, marker):
    s = open(path).read()
    if marker in s: return
    s, n = re.subn(pattern, lambda m: m.group(0) + new, s, count=1)
    if not n: print("ATTENZIONE: modifica a mano", path); return
    open(path, "w").write(s)

R = "app/Filament/Resources/Cvs/"
edit(R+"CvResource.php", r"function getPages\(\)[^{]*\{\s*return \[",
     "\n            'studio' => \\App\\Filament\\Resources\\Cvs\\Pages\\CvStudio::route('/{record}/studio'),", "CvStudio::route")
edit(R+"Tables/CvsTable.php", r"->recordActions\(\[",
     "\n                \\Filament\\Actions\\Action::make('studio')->label('Studio')\n"
     "                    ->url(fn ($record) => \\App\\Filament\\Resources\\Cvs\\CvResource::getUrl('studio', ['record' => $record])),", "make('studio')")
p = R+"Tables/CvsTable.php"
s = open(p).read()
s = re.sub(r"\n\s*TextColumn::make\('studio_json'\)(?:\s*->\w+\((?:[^()]|\([^()]*\))*\))*,", "", s)
open(p, "w").write(s)
PY

ls database/migrations/*_make_pdf_path_nullable_in_cvs_table.php >/dev/null 2>&1 ||
  ./vendor/bin/sail artisan make:migration make_pdf_path_nullable_in_cvs_table --table=cvs
cat > "$(ls database/migrations/*_make_pdf_path_nullable_in_cvs_table.php)" <<'PHP'
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cvs', function (Blueprint $table) {
            $table->string('pdf_path', 500)->nullable()->change();
        });
    }
};
PHP

./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan optimize:clear
echo "Fatto: apri il pannello, vai su Cvs e clicca Studio."