# Audit produzione — sicurezza e installazione

Aggiornato: 31 dicembre 2026

## Stato

- Branch: `audit/produzione`.
- Fase autorizzata: sicurezza dei file, autorizzazioni utenti e installazione MySQL.
- Correzioni autorizzate committate: `421fd88`, `b3a53be`, `40b6622`.
- La correzione di privacy dei file è implementata e testata; commit dedicato in questa fase.
- Nessun volume Docker originale è stato modificato.
- Creata una copia locale protetta e verificata ripristinandola in container temporanei su RAM.
- Nessuna migration è stata applicata ai volumi esistenti.
- I container `management-cv-*` risultano fermi; i volumi `management-cv_sail-mysql` e `management-cv_sail-rustfs` esistono.
- `ripristina-studio.sh` non ripristina dati: copia alcuni sorgenti CV e poi li modifica. Non è stato eseguito.

## Architettura rilevata

Laravel 13, Filament 5, Livewire 3, MySQL 8.4 e RustFS tramite S3. Il pannello è protetto da login. Lo Studio CV salva i dati tramite rotte Laravel e invia PDF e anteprime al disk S3. I PDF sono generati nel browser con `html2canvas` e `jsPDF`, non nel container PHP. La configurazione iniziale di Compose creava il bucket `candidature` e gli assegnava una policy pubblica a ogni avvio del servizio `createbucket`; il bootstrap è stato corretto in questa fase.

## Verifica del flusso PDF e deploy simulato

- Percorso del pulsante: rendering nel browser (CSS dei template iniettato nell'iframe; librerie `html2canvas`/`jsPDF` da cdnjs e font da Google Fonts) → POST dello stesso origin a Laravel → salvataggio privato PDF/anteprima su S3 → URL PDF relativo restituito da Laravel → GET autenticato alla rotta PDF → risposta `Storage::download` in streaming dal disk S3 al browser. RustFS non riceve richieste dirette dal client.
- Correzione applicata: gli URL AJAX di creazione, salvataggio, export e libreria sono ora relativi; prima `route()` li generava assoluti e, con `APP_URL=http://localhost:8000`, potevano puntare a localhost dal browser remoto. L'export usa ora la risposta `pdfUrl` per scaricare il file persistito dalla rotta Laravel. La rotta PDF restituisce `application/pdf` e `Content-Disposition: attachment`.
- Le porte S3 e console RustFS pubblicate da Compose sono ora vincolate a `127.0.0.1`: restano disponibili per manutenzione locale ma non sono pubblicate su LAN/Tailscale; il traffico applicativo usa il servizio interno `rustfs:9000`.
- Prova applicativa simulata con `APP_URL=https://app.production.test`, richieste HTTP di test e MySQL 8.4 temporaneo su tmpfs: test mirati **6 superati, 54 assertion**, inclusi URL relativi, stato/headers del download e prefisso PDF nel corpo streamed. I test usano `Storage::fake('s3')`, quindi non dimostrano l'accesso a un RustFS deployato.
- `npm run build` Vite riuscito; manifest presente e `public/hot` assente. Pint passato. Il build segnala solo che il pacchetto opzionale `fontaine` non è installato.
- Il rendering avviene nel browser: librerie e font esterni richiedono connettività del client verso cdnjs e Google Fonts. Le immagini URL richiedono CORS; gli upload locali o data URL sono invece incorporati dal browser. Nessuna prova del motore PDF dentro il container PHP è applicabile a questo flusso.
- Il `.env` di questo checkout risolve a `APP_ENV=local`, `APP_DEBUG=true`, `APP_URL=http://localhost:8000`, disk predefinito `s3`, endpoint S3 `http://rustfs:9000` e `AWS_URL=http://localhost:9000/candidature`. `FILESYSTEM_DISK` è dichiarato due volte con valori diversi nel file; Laravel risolve attualmente `s3`. L'URL `AWS_URL` locale non viene usato dalle rotte protette di download. Questi sono valori di sviluppo, non una configurazione deploy.
- `bootstrap/app.php` non configura esplicitamente gli IP proxy attendibili; Compose contiene solo i servizi Sail e non un reverse proxy/TLS. Il proxy reale, gli header `X-Forwarded-*`, i cookie HTTPS e l'eventuale contenuto misto restano da verificare/configurare per l'infrastruttura scelta.
- **Deploy reale non verificato**: non è stato fornito un host di staging raggiungibile; non sono stati eseguiti click in un browser remoto, prova da altro dispositivo, accesso RustFS reale, apertura del PDF scaricato o misure separate di generazione/trasferimento per PDF piccoli e grandi. Non dichiarare questi punti verificati sulla base dei test locali.

## Decisioni e blocchi

| Tema | Decisione / stato |
|---|---|
| Perimetro | Solo sicurezza e installazione; prestazioni, osservabilità e hardening generale restano fuori da questa fase. |
| Proprietà CV | Scelta l'opzione A: ogni utente può accedere solo ai propri CV. |
| CV già esistenti | La copia ripristinata contiene un solo account, ID `1`, e 4 CV. In base alla delega “qualsiasi”, assegnerò i CV esistenti a quell'unico account. |
| Backup e restore | Verificati per i volumi locali esistenti; non sono una copia off-host né attestano lo stato di un eventuale ambiente di produzione esterno. |
| Credenziali | Nessuna modifica autorizzata. |

## Backup locale e prova di ripristino

Gli archivi sono in `/home/el/.copilot/session-state/c857d4e3-d8ef-438c-a22b-983667d34a9c/files/cv-backups-2026-12-31/`, fuori dal repository. La directory ha permessi `700`; i due archivi hanno permessi `600`. Sono copie dei volumi Docker locali, letti in sola lettura:

| Volume | Archivio | SHA-256 | Prova |
|---|---|---|---|
| `management-cv_sail-mysql` | `mysql-volume.tar.gz` | `ec9f4cf17c2b7b2700263daf5f22bde1027386e9aa7b8812d1171fde1b0e82d4` | Restore da copia in tmpfs con la stessa immagine MySQL 8.4; server avviato, 3 database applicativi e 146 tabelle rilevati. |
| `management-cv_sail-rustfs` | `rustfs-volume.tar.gz` | `099e03ae7ce7e244c1f91525ca2f328e5161dfd18a33c9e71a7017f0e95385d2` | Restore in tmpfs con la stessa immagine RustFS; health endpoint HTTP 200 e 9 oggetti elencati autenticandosi al bucket `candidature`. |

I container di prova e la rete privata di test sono stati rimossi; gli archivi di backup restano conservati. La verifica riguarda i volumi locali fermi di questo checkout, non un server di produzione non disponibile.

## Problemi rilevati

| Gravità | Prova | Rischio | Correzione / stato | Costo |
|---|---|---|---|---|
| Alto | `compose.yaml` assegnava `s3:GetObject` a `Principal: *`; l'export salvava PDF e anteprima con visibilità `public`. | CV, anteprime e altri allegati nel bucket erano leggibili senza autenticazione. | **Implementata e verificata**: scrittura esplicita privata; rotte applicative per PDF/anteprime; il bootstrap Compose elimina la policy pubblica esistente. Feature test: 4 passati, 25 assertion. Sul restore RustFS: dopo aver reimpostato la policy pubblica e lanciato il comando di bootstrap aggiornato, elenco e download anonimi negati. | Medio |
| Alto | `cvs` non aveva `user_id`; le rotte dello Studio applicavano autenticazione ma non ownership/policy. | Un utente autenticato poteva raggiungere CV altrui per ID. | **Implementata e verificata**: ownership, policy, scope nelle query CV/Filament e backfill dei record esistenti all'utente ID `1` come delegato. I test rifiutano l'accesso incrociato con `404`. | Medio/alto |
| Alto | `.env.example` usava SQLite; `2026_12_29_220018_create_job_offer_snapshots_table.php` crea un indice full-text non supportato da SQLite. La prova isolata SQLite fallisce su questa migration. | Installazione da zero con la configurazione d'esempio non completa le migration. | **Implementata e verificata**: impostati MySQL, host Compose `mysql`, credenziali d'esempio e UID/GID Sail; `docker compose --env-file .env.example config --quiet` passa senza variabili mancanti. | Basso |
| Alto | Gli URL JS di salvataggio/export erano assoluti; il `.env` locale ha `APP_URL=http://localhost:8000`. Il click scaricava il blob locale senza richiedere il PDF persistito. | Da un host remoto l'export può inviare richieste a localhost; il download immediato non prova il percorso S3→Laravel→client. | **Corretto e testato in simulazione**: endpoint JS relativi; dopo il salvataggio il browser richiede il PDF alla rotta Laravel autorizzata, che lo streamma con MIME e disposition espliciti. Test su storage fake, non su deploy/RustFS reale. | Medio |
| Medio | `README.md` contiene ancora il testo generico Laravel e non descrive l'installazione di questo progetto. | Un nuovo amministratore non ha la procedura richiesta per installare/verificare il sistema da zero. | **Non verificato / non aggiornato in questa fase**: manca una guida passo-passo specifica e la prova di installazione pulita. | Medio |
| Alto | Nessun backup off-host o procedura periodica documentati; il restore locale dei due volumi è ora verificato. | Un guasto del server o del disco può compromettere insieme dati originali e copia locale. | Mantenere una copia fuori host e automatizzare retention/controlli; fuori dal perimetro di implementazione corrente. | Medio |

## Misure già disponibili

- Baseline precedente su MySQL 8.4 temporaneo in RAM: 13 test superati, 104 assertion, 2,39 s.
- Il test non ha usato i volumi del progetto. Il test SQLite ha riprodotto il problema dell'indice full-text.
- Restore MySQL e RustFS verificati sulle copie locali; gli originali non sono stati montati in scrittura.
- Dopo il cambio al bootstrap Compose, la copia RustFS ripristinata con la policy pubblica reimpostata è risultata non leggibile anonimamente; la policy non viene ripristinata a ogni avvio.
- Test PHP eseguiti su MySQL 8.4 temporaneo in tmpfs, con storage applicativo temporaneo; nessuna connessione ai volumi del progetto.
- Test suite dopo l'ownership: 16 test e 129 assertion superati. Sul restore MySQL in tmpfs, la migration ha assegnato tutti i 4 CV a user ID `1`, senza righe ownerless; il vincolo è `NOT NULL` con foreign key `ON DELETE RESTRICT`.
- Configurazione Compose risolta con `.env.example` senza avviare servizi né creare/alterare volumi.
- Accesso reale da LAN/Tailscale non provato; le URL dei documenti restituite dal controller sono relative all'origine corrente.
- Non sono misurati p95 delle richieste né restore da un backup off-host.

## Prossimi passi

1. Fornire un URL di staging raggiungibile dal browser integrato e provare login, click, salvataggio privato, download, apertura PDF e tempi con file piccoli/grandi.
2. Configurare e verificare `APP_URL` HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, endpoint/credenziali S3 via secret store e IP/header del reverse proxy effettivi; non riusare i valori locali.
3. Completare la guida d'installazione `README.md` e la prova pulita isolata prima di dichiarare conclusa l'installazione.
