#!/usr/bin/env bash
# Da eseguire dalla radice del progetto: bash ordina-menu.sh
set -euo pipefail
[ -f artisan ] || { echo "Esegui lo script dalla radice di management-cv"; exit 1; }
BACKUP=$(mktemp -d /tmp/menu-backup-XXXXXX)
cp -r app/Filament app/Providers "$BACKUP"/
echo "Copia di sicurezza: $BACKUP"

python3 - <<'PY'
import re, pathlib

# cartella: (gruppo, ordine, singolare, plurale, visibile)
C, M, P, I = 'Candidature', 'I miei CV', 'Contenuti CV', 'Impostazioni'
MENU = {
    'Applications':         (C, 1, 'candidatura', 'Candidature', True),
    'JobOffers':            (C, 2, 'offerta', 'Offerte', True),
    'Companies':            (C, 3, 'azienda', 'Aziende', True),
    'CompanyContacts':      (C, 4, 'contatto', 'Contatti', False),
    'Cvs':                  (M, 1, 'CV', 'CV', True),
    'CvVersions':           (M, 2, 'versione PDF', 'Versioni PDF', True),
    'CvCategories':         (M, 3, 'categoria', 'Categorie', True),
    'CvHighlights':         (M, 4, 'numero in evidenza', 'Numeri in evidenza', False),
    'WorkExperiences':      (P, 1, 'esperienza', 'Esperienze', True),
    'EducationEntries':     (P, 2, 'formazione', 'Formazione', True),
    'Projects':             (P, 3, 'progetto', 'Progetti', True),
    'Skills':               (P, 4, 'competenza', 'Competenze', True),
    'SpokenLanguages':      (P, 5, 'lingua', 'Lingue', True),
    'Certifications':       (P, 6, 'certificazione', 'Certificazioni', True),
    'Interests':            (P, 7, 'interesse', 'Interessi', True),
    'ProfileLinks':         (P, 8, 'link', 'Link', True),
    'CandidateProfiles':    (I, 1, 'profilo', 'Il mio profilo', True),
    'ApplicationQuestions': (I, 2, 'domanda', 'Domande', True),
    'PreparedAnswers':      (I, 3, 'risposta pronta', 'Risposte pronte', False),
    'Users':                (I, 4, 'utente', 'Utenti', True),
}
OLD = r'(navigationGroup|navigationSort|navigationLabel|modelLabel|pluralModelLabel|shouldRegisterNavigation)'

for folder, (group, sort, one, many, visible) in MENU.items():
    files = list(pathlib.Path('app/Filament/Resources', folder).glob('*Resource.php'))
    if len(files) != 1:
        print('SALTATO (file non trovato):', folder); continue
    f = files[0]
    code = f.read_text()
    code = re.sub(r'^[ \t]*protected static [^;=(]*\$' + OLD + r'\b[^;]*;\n\n?', '', code, flags=re.M)
    q = lambda s: "'" + s.replace("'", "\\'") + "'"
    props = [
        f"    protected static string|\\UnitEnum|null $navigationGroup = {q(group)};",
        f"    protected static ?int $navigationSort = {sort};",
        f"    protected static ?string $navigationLabel = {q(many)};",
        f"    protected static ?string $modelLabel = {q(one)};",
        f"    protected static ?string $pluralModelLabel = {q(many)};",
    ]
    if not visible:
        props.append("    protected static bool $shouldRegisterNavigation = false;")
    block = '\n\n'.join(props) + '\n\n'
    code, n = re.subn(r'(class \w+Resource extends \w+\s*\{\n)', lambda m: m.group(1) + block, code, count=1)
    if not n:
        print('SALTATO (classe non riconosciuta):', f); continue
    f.write_text(code)
    print('Aggiornato:', f)
    if re.search(r'function (getNavigation(Group|Label|Sort)|getModelLabel|getPluralModelLabel)\b', code):
        print('  ATTENZIONE: ha un metodo che ha la precedenza sui nuovi valori')

p = pathlib.Path('app/Providers/Filament/AdminPanelProvider.php')
groups = ''.join(f"                NavigationGroup::make('{g}'){'' if g == C else '->collapsed()'},\n" for g in (C, M, P, I))
code, n = re.subn(r'->navigationGroups\(\[.*?\]\)', lambda m: '->navigationGroups([\n' + groups + '            ])', p.read_text(), count=1, flags=re.S)
p.write_text(code)
print('Aggiornato:' if n else 'ATTENZIONE, navigationGroups non trovato in:', p)
PY

./vendor/bin/sail pint app/Filament app/Providers
./vendor/bin/sail artisan optimize:clear
./vendor/bin/sail test