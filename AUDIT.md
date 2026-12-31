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

Laravel 13, Filament 5, Livewire 3, MySQL 8.4 e RustFS tramite S3. Il pannello è protetto da login. Lo Studio CV salva i dati tramite rotte Laravel e invia PDF e anteprime al disk S3. La configurazione iniziale di Compose creava il bucket `candidature` e gli assegnava una policy pubblica a ogni avvio del servizio `createbucket`; il bootstrap è stato corretto in questa fase.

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

1. Fermarsi al termine della fase autorizzata; nessuna migration è stata applicata ai volumi esistenti.
2. Prima di considerare conclusa l'installazione, autorizzare l'aggiornamento della guida `README.md` e la prova pulita isolata; verificare anche la configurazione RustFS con le credenziali dell'ambiente target.
