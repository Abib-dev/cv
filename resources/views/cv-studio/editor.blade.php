<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CV Studio</title>
  <link id="favicon" rel="icon" type="image/svg+xml" href="">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lato:wght@400;700;900&family=Poppins:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;600;700;800&family=Merriweather:wght@400;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  @vite([
  'resources/css/cv-studio/templates/cv.css',
  'resources/css/cv-studio/templates/cover-letter.css',
  'resources/css/cv-studio/studio.css',
  ])
</head>

<body data-view="edit">
  <div id="bgFlow" aria-hidden="true">
    <div class="flow-track"></div>
  </div>
  @include('cv-studio.partials.editor')
  @include('cv-studio.partials.preview')
  @include('cv-studio.partials.settings')
  @include('cv-studio.partials.mobile-navigation')
  @include('cv-studio.partials.cv-library-modal')
  <script>
    window.cvStudio = {
      data: @js($data),
      cvCategories: @js($cvCategories),
      currentCvId: @js($currentCvId),
      currentCvName: @js($currentCvName),
      skillOptions: @js($skillOptions),
      databaseSuggestions: @js($databaseSuggestions),
      saveUrl: @js($saveUrl),
      exportUrl: @js($exportUrl),
      requiredContact: @js($requiredContact),
      fullName: @js($fullName),
      isNew: @js(!$studioCv->exists),
      token: @js(csrf_token()),
      saveError: @js(__('Save failed: reload the page.')),
      documentStyles: @js($documentStyles),
    };
  </script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  @vite('resources/js/cv-studio.js')

  <!-- key-help -->
  <style>
    #key-help-btn {
      position: fixed;
      right: 16px;
      bottom: 16px;
      z-index: 1000;
      padding: 10px 18px;
      border: 0;
      border-radius: 999px;
      background: #1d5c63;
      color: #fff;
      font: 600 14px system-ui, sans-serif;
      cursor: pointer;
      box-shadow: 0 6px 20px rgba(0, 0, 0, .35)
    }

    #key-help {
      position: fixed;
      inset: 0;
      margin: auto;
      padding: 0;
      width: min(760px, 92vw);
      height: min(720px, 86vh);
      border: 0;
      border-radius: 18px;
      overflow: hidden;
      background: #f8fafc;
      color: #1f2933;
      font: 14px/1.5 system-ui, sans-serif;
      box-shadow: 0 30px 80px rgba(0, 0, 0, .45)
    }

    #key-help::backdrop {
      background: rgba(8, 15, 20, .7);
      backdrop-filter: blur(4px)
    }

    #key-help .kh-box {
      display: flex;
      flex-direction: column;
      height: 100%
    }

    #key-help header {
      padding: 18px 24px 14px;
      background: #1d5c63;
      color: #fff
    }

    #key-help header h2 {
      margin: 0 0 12px;
      font-size: 20px;
      color: #fff
    }

    #key-help header button {
      border: 0;
      border-radius: 999px;
      padding: 7px 16px;
      cursor: pointer;
      background: rgba(255, 255, 255, .16);
      color: #fff;
      font: 600 13px system-ui, sans-serif
    }

    #key-help header button.on {
      background: #fff;
      color: #1d5c63
    }

    #key-help .kh-close {
      float: right
    }

    #key-help .kh-body {
      flex: 1;
      overflow: auto;
      padding: 18px 24px 24px
    }

    #key-help [hidden] {
      display: none
    }

    #key-help section {
      margin-bottom: 14px;
      padding: 6px 16px 10px;
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px
    }

    #key-help h3 {
      margin: 8px 0;
      font-size: 15px;
      color: #1d5c63
    }

    #key-help .kh-row {
      display: grid;
      grid-template-columns: minmax(120px, 32%) 1fr;
      gap: 12px;
      padding: 7px 0;
      border-top: 1px solid #eef2f6
    }

    #key-help code {
      font: 600 12.5px ui-monospace, monospace;
      color: #0f4c53;
      overflow-wrap: anywhere
    }

    #key-help pre {
      margin: 10px 0 0;
      padding: 16px;
      border-radius: 12px;
      background: #0f172a;
      color: #e2e8f0;
      font: 12.5px/1.6 ui-monospace, monospace;
      white-space: pre-wrap
    }

    #key-help .kh-copy {
      border: 0;
      border-radius: 8px;
      padding: 8px 14px;
      background: #1d5c63;
      color: #fff;
      cursor: pointer
    }

    @media print {

      #key-help-btn,
      #key-help {
        display: none !important
      }
    }
  </style>
  <button type="button" id="key-help-btn" onclick="document.getElementById('key-help').showModal()">? Guida</button>
  <dialog id="key-help" onclick="if(event.target===this)this.close()">
    <div class="kh-box">
      <header>
        <button type="button" class="kh-close" onclick="this.closest('dialog').close()">✕</button>
        <h2>Guida al CV</h2>
        <button type="button" class="on" onclick="khTab(this,'kh-keys')">Chiavi</button>
        <button type="button" onclick="khTab(this,'kh-json')">Esempio JSON</button>
      </header>
      <div class="kh-body">
        <div id="kh-keys">
          <section>
            <h3>Candidatura</h3>
            <div class='kh-row'><code>company</code><span>Azienda a cui invii (entra nel nome del PDF)</span></div>
            <div class='kh-row'><code>position</code><span>Posto a cui ti candidi (entra nel nome del PDF)</span></div>
            <div class='kh-row'><code>platform</code><span>Dove invii: HelloWork, Indeed... (non stampato)</span></div>
            <div class='kh-row'><code>fileCv, fileLetter, fileBoth</code><span>Nome scelto da te per i PDF</span></div>
          </section>
          <section>
            <h3>Contenuto</h3>
            <div class='kh-row'><code>role</code><span>Titolo sotto il tuo nome</span></div>
            <div class='kh-row'><code>availability</code><span>Disponibilità</span></div>
            <div class='kh-row'><code>contact</code><span>location, email, phone, phone_2...</span></div>
            <div class='kh-row'><code>links</code><span>Elenco di label e url</span></div>
            <div class='kh-row'><code>stats</code><span>Numeri in evidenza: value e label</span></div>
            <div class='kh-row'><code>profile</code><span>Testo di presentazione</span></div>
            <div class='kh-row'><code>experience</code><span>date, title, org, location, employmentType, bullets, technologies</span></div>
            <div class='kh-row'><code>projects</code><span>name, date, bullets, tags, url, linkLabel</span></div>
            <div class='kh-row'><code>skills</code><span>name (categoria) e value (dettaglio)</span></div>
            <div class='kh-row'><code>formation</code><span>year o startDate/endDate, title, school</span></div>
            <div class='kh-row'><code>softSkills, interests, extra</code><span>Elenchi di testi semplici</span></div>
            <div class='kh-row'><code>languages</code><span>name e level</span></div>
            <div class='kh-row'><code>certifications</code><span>year, title, issuer</span></div>
            <div class='kh-row'><code>drivingLicense, mobility, workSchedule</code><span>Patente, mobilità, orari</span></div>
            <div class='kh-row'><code>qrCode</code><span>Indirizzo o testo del codice QR</span></div>
          </section>
          <section>
            <h3>Aspetto</h3>
            <div class='kh-row'><code>theme</code><span>pdf, bold, classic, minimal, ats, editorial, compact, sidebar, modern</span></div>
            <div class='kh-row'><code>category</code><span>Categoria del modello, per esempio info</span></div>
            <div class='kh-row'><code>lang</code><span>fr, en, it (titoli delle sezioni)</span></div>
            <div class='kh-row'><code>accent</code><span>Colore principale, per esempio #1d5c63</span></div>
            <div class='kh-row'><code>style</code><span>ink, text, band, bandText, bg, link, font, size, space, margin</span></div>
            <div class='kh-row'><code>onePage</code><span>true o false: opzione pagina singola</span></div>
            <div class='kh-row'><code>showUrls</code><span>true mostra gli indirizzi dei link</span></div>
            <div class='kh-row'><code>order</code><span>Ordine: profil, experience, projets, competences, formation, certifs, langues, softskills, loisirs, infos</span></div>
            <div class='kh-row'><code>hide</code><span>Nasconde: &quot;projets&quot;, &quot;exp:0&quot;, &quot;proj:1&quot;, &quot;link:2&quot;, &quot;c:phone&quot; (si conta da 0)</span></div>
          </section>
          <section>
            <h3>Foto</h3>
            <div class='kh-row'><code>avatarUrl</code><span>Indirizzo dell&#x27;immagine</span></div>
            <div class='kh-row'><code>avatarShape</code><span>square per la foto quadrata</span></div>
            <div class='kh-row'><code>avatarSide</code><span>left o right</span></div>
            <div class='kh-row'><code>avatarSize</code><span>Dimensione in percentuale (50-250)</span></div>
            <div class='kh-row'><code>avatarZoom</code><span>Ingrandimento (100-300)</span></div>
            <div class='kh-row'><code>avatarPos</code><span>Posizione verticale (0-100)</span></div>
            <div class='kh-row'><code>avatarEdge, avatarGap</code><span>Distanze in millimetri</span></div>
          </section>
          <section>
            <h3>Lettera</h3>
            <div class='kh-row'><code>letter</code><span>recipient, company, address, city, date, subject, greeting, body, closing, signature</span></div>
            <div class='kh-row'><code>letterDesign</code><span>classic, modern, elegant, minimal</span></div>
          </section>
        </div>
        <div id="kh-json" hidden>
          <button type="button" class="kh-copy" onclick="navigator.clipboard.writeText(document.getElementById('kh-code').textContent).then(()=>this.textContent='Copiato ✓')">Copia JSON</button>
          <pre id="kh-code">{
  &quot;theme&quot;: &quot;pdf&quot;,
  &quot;category&quot;: &quot;info&quot;,
  &quot;lang&quot;: &quot;fr&quot;,
  &quot;company&quot;: &quot;Entreprise Exemple&quot;,
  &quot;position&quot;: &quot;Développeur backend&quot;,
  &quot;platform&quot;: &quot;HelloWork&quot;,
  &quot;fileCv&quot;: &quot;CV_Exemple_HelloWork&quot;,
  &quot;fileLetter&quot;: &quot;&quot;,
  &quot;fileBoth&quot;: &quot;&quot;,
  &quot;accent&quot;: &quot;#1d5c63&quot;,
  &quot;onePage&quot;: true,
  &quot;showUrls&quot;: false,
  &quot;role&quot;: &quot;Développeur backend&quot;,
  &quot;availability&quot;: &quot;Disponible immédiatement&quot;,
  &quot;drivingLicense&quot;: &quot;B&quot;,
  &quot;mobility&quot;: &quot;Lyon et alentours&quot;,
  &quot;qrCode&quot;: &quot;&quot;,
  &quot;workSchedule&quot;: &quot;Temps plein&quot;,
  &quot;contact&quot;: {
    &quot;location&quot;: &quot;Lyon&quot;,
    &quot;email&quot;: &quot;prenom.nom&#64;example.com&quot;,
    &quot;phone&quot;: &quot;06 00 00 00 00&quot;,
    &quot;phone_2&quot;: &quot;07 00 00 00 00&quot;
  },
  &quot;links&quot;: [
    {
      &quot;label&quot;: &quot;GitHub&quot;,
      &quot;url&quot;: &quot;https://github.com/exemple&quot;
    }
  ],
  &quot;stats&quot;: [
    {
      &quot;value&quot;: &quot;3&quot;,
      &quot;label&quot;: &quot;projets en production&quot;
    }
  ],
  &quot;profile&quot;: &quot;Texte de présentation en quelques lignes.&quot;,
  &quot;experience&quot;: [
    {
      &quot;date&quot;: &quot;2024 – 2026&quot;,
      &quot;title&quot;: &quot;Développeur backend&quot;,
      &quot;org&quot;: &quot;Société Exemple&quot;,
      &quot;location&quot;: &quot;Lyon&quot;,
      &quot;employmentType&quot;: &quot;CDI&quot;,
      &quot;bullets&quot;: [
        &quot;Conception d&#x27;API REST.&quot;
      ],
      &quot;technologies&quot;: [
        &quot;PHP&quot;,
        &quot;Laravel&quot;
      ]
    }
  ],
  &quot;projects&quot;: [
    {
      &quot;name&quot;: &quot;Projet Exemple&quot;,
      &quot;date&quot;: &quot;2025&quot;,
      &quot;bullets&quot;: [
        &quot;Application de suivi.&quot;
      ],
      &quot;tags&quot;: [
        &quot;Python&quot;,
        &quot;Docker&quot;
      ],
      &quot;url&quot;: &quot;https://example.com&quot;,
      &quot;linkLabel&quot;: &quot;Demo&quot;
    }
  ],
  &quot;skills&quot;: [
    {
      &quot;name&quot;: &quot;Bases de données&quot;,
      &quot;value&quot;: &quot;MySQL, PostgreSQL&quot;
    }
  ],
  &quot;formation&quot;: [
    {
      &quot;year&quot;: &quot;2023&quot;,
      &quot;title&quot;: &quot;Intitulé du diplôme&quot;,
      &quot;school&quot;: &quot;Nom de l&#x27;école&quot;,
      &quot;startDate&quot;: &quot;&quot;,
      &quot;endDate&quot;: &quot;&quot;
    }
  ],
  &quot;softSkills&quot;: [
    &quot;Autonomie&quot;,
    &quot;Rigueur&quot;
  ],
  &quot;languages&quot;: [
    {
      &quot;name&quot;: &quot;Français&quot;,
      &quot;level&quot;: &quot;Courant&quot;
    }
  ],
  &quot;certifications&quot;: [
    {
      &quot;year&quot;: &quot;2025&quot;,
      &quot;title&quot;: &quot;Nom de la certification&quot;,
      &quot;issuer&quot;: &quot;Organisme&quot;
    }
  ],
  &quot;interests&quot;: [
    &quot;Randonnée&quot;
  ],
  &quot;extra&quot;: [],
  &quot;order&quot;: [
    &quot;profil&quot;,
    &quot;experience&quot;,
    &quot;projets&quot;,
    &quot;competences&quot;,
    &quot;formation&quot;
  ],
  &quot;hide&quot;: [
    &quot;c:phone_2&quot;
  ],
  &quot;style&quot;: {},
  &quot;avatarUrl&quot;: &quot;&quot;,
  &quot;avatarShape&quot;: &quot;square&quot;,
  &quot;avatarSide&quot;: &quot;right&quot;,
  &quot;avatarSize&quot;: 100,
  &quot;avatarZoom&quot;: 100,
  &quot;avatarPos&quot;: 30,
  &quot;avatarEdge&quot;: &quot;&quot;,
  &quot;avatarGap&quot;: &quot;&quot;,
  &quot;letterDesign&quot;: &quot;classic&quot;,
  &quot;letter&quot;: {
    &quot;recipient&quot;: &quot;Service recrutement&quot;,
    &quot;company&quot;: &quot;Entreprise Exemple&quot;,
    &quot;address&quot;: &quot;1 rue Exemple&quot;,
    &quot;city&quot;: &quot;Lyon&quot;,
    &quot;date&quot;: &quot;&quot;,
    &quot;subject&quot;: &quot;Candidature au poste de développeur backend&quot;,
    &quot;greeting&quot;: &quot;Madame, Monsieur,&quot;,
    &quot;body&quot;: &quot;Premier paragraphe.\n\nDeuxième paragraphe.&quot;,
    &quot;closing&quot;: &quot;Cordialement,&quot;,
    &quot;signature&quot;: &quot;&quot;
  }
}</pre>
        </div>
      </div>
    </div>
    <script>
      function khTab(button, id) {
        button.parentElement.querySelectorAll('button:not(.kh-close)').forEach(b => b.classList.toggle('on', b === button));
        ['kh-keys', 'kh-json'].forEach(panel => document.getElementById(panel).hidden = panel !== id);
      }
    </script>
  </dialog>
  <!-- key-help-i18n -->
  <script>
    (() => {
      const words = {
        "? Guida": [
          "? Aide",
          "? Help"
        ],
        "Guida al CV": [
          "Guide du CV",
          "CV guide"
        ],
        "Chiavi": [
          "Clés",
          "Keys"
        ],
        "Esempio JSON": [
          "Exemple JSON",
          "JSON example"
        ],
        "Copia JSON": [
          "Copier le JSON",
          "Copy JSON"
        ],
        "Candidatura": [
          "Candidature",
          "Application"
        ],
        "Contenuto": [
          "Contenu",
          "Content"
        ],
        "Aspetto": [
          "Apparence",
          "Appearance"
        ],
        "Foto": [
          "Photo",
          "Photo"
        ],
        "Lettera": [
          "Lettre",
          "Letter"
        ],
        "Azienda a cui invii (entra nel nome del PDF)": [
          "Entreprise visée (utilisée dans le nom du PDF)",
          "Target company (used in the PDF name)"
        ],
        "Posto a cui ti candidi (entra nel nome del PDF)": [
          "Poste visé (utilisé dans le nom du PDF)",
          "Target position (used in the PDF name)"
        ],
        "Dove invii: HelloWork, Indeed... (non stampato)": [
          "Plateforme d'envoi : HelloWork, Indeed... (non imprimé)",
          "Where you send it: HelloWork, Indeed... (not printed)"
        ],
        "Nome scelto da te per i PDF": [
          "Nom personnalisé des PDF",
          "Custom PDF file names"
        ],
        "Titolo sotto il tuo nome": [
          "Titre sous votre nom",
          "Title under your name"
        ],
        "Disponibilità": [
          "Disponibilité",
          "Availability"
        ],
        "location, email, phone, phone_2...": [
          "location, email, phone, phone_2...",
          "location, email, phone, phone_2..."
        ],
        "Elenco di label e url": [
          "Liste de label et url",
          "List of label and url"
        ],
        "Numeri in evidenza: value e label": [
          "Chiffres clés : value et label",
          "Key figures: value and label"
        ],
        "Testo di presentazione": [
          "Texte de présentation",
          "Introduction text"
        ],
        "name (categoria) e value (dettaglio)": [
          "name (catégorie) et value (détail)",
          "name (category) and value (detail)"
        ],
        "year o startDate/endDate, title, school": [
          "year ou startDate/endDate, title, school",
          "year or startDate/endDate, title, school"
        ],
        "Elenchi di testi semplici": [
          "Listes de textes simples",
          "Lists of plain text"
        ],
        "name e level": [
          "name et level",
          "name and level"
        ],
        "Patente, mobilità, orari": [
          "Permis, mobilité, horaires",
          "Driving licence, mobility, schedule"
        ],
        "Indirizzo o testo del codice QR": [
          "Adresse ou texte du QR code",
          "QR code address or text"
        ],
        "Categoria del modello, per esempio info": [
          "Catégorie du modèle, par exemple info",
          "Template category, for example info"
        ],
        "fr, en, it (titoli delle sezioni)": [
          "fr, en, it (titres des sections)",
          "fr, en, it (section titles)"
        ],
        "Colore principale, per esempio #1d5c63": [
          "Couleur principale, par exemple #1d5c63",
          "Main colour, for example #1d5c63"
        ],
        "true o false: opzione pagina singola": [
          "true ou false : option page unique",
          "true or false: single page option"
        ],
        "true mostra gli indirizzi dei link": [
          "true affiche les adresses des liens",
          "true shows link addresses"
        ],
        "Ordine: profil, experience, projets, competences, formation, certifs, langues, softskills, loisirs, infos": [
          "Ordre : profil, experience, projets, competences, formation, certifs, langues, softskills, loisirs, infos",
          "Order: profil, experience, projets, competences, formation, certifs, langues, softskills, loisirs, infos"
        ],
        "Nasconde: \"projets\", \"exp:0\", \"proj:1\", \"link:2\", \"c:phone\" (si conta da 0)": [
          "Masque : \"projets\", \"exp:0\", \"proj:1\", \"link:2\", \"c:phone\" (on compte à partir de 0)",
          "Hides: \"projets\", \"exp:0\", \"proj:1\", \"link:2\", \"c:phone\" (counting from 0)"
        ],
        "Indirizzo dell'immagine": [
          "Adresse de l'image",
          "Image address"
        ],
        "square per la foto quadrata": [
          "square pour une photo carrée",
          "square for a square photo"
        ],
        "left o right": [
          "left ou right",
          "left or right"
        ],
        "Dimensione in percentuale (50-250)": [
          "Taille en pourcentage (50-250)",
          "Size as a percentage (50-250)"
        ],
        "Ingrandimento (100-300)": [
          "Zoom (100-300)",
          "Zoom (100-300)"
        ],
        "Posizione verticale (0-100)": [
          "Position verticale (0-100)",
          "Vertical position (0-100)"
        ],
        "Distanze in millimetri": [
          "Distances en millimètres",
          "Distances in millimetres"
        ]
      };
      const open = document.getElementById('key-help-btn');
      const nodes = [open, ...document.querySelectorAll('#key-help h2, #key-help h3, #key-help .kh-row span, #key-help header button:not(.kh-close), #key-help .kh-copy')];
      nodes.forEach(n => n.dataset.it = n.textContent);
      let chosen = '';
      const bar = document.createElement('div');
      bar.style.cssText = 'display:flex;gap:6px;margin-top:10px';
      ['fr', 'en', 'it'].forEach(lang => {
        const b = document.createElement('button');
        b.type = 'button';
        b.dataset.pick = lang;
        b.textContent = lang.toUpperCase();
        b.onclick = () => {
          chosen = lang;
          translate();
        };
        bar.append(b);
      });
      document.querySelector('#key-help header').append(bar);
      const translate = () => {
        const current = chosen || document.documentElement.lang;
        bar.querySelectorAll('button').forEach(b => b.style.opacity = b.dataset.pick === current ? '1' : '.5');
        const i = {
          fr: 0,
          en: 1
        } [current];
        nodes.forEach(n => n.textContent = words[n.dataset.it]?.[i] ?? n.dataset.it);
      };
      open.addEventListener('click', translate);
      new MutationObserver(() => {
        chosen = '';
        translate();
      }).observe(document.documentElement, {
        attributeFilter: ['lang']
      });
      translate();
    })();
  </script>
</body>

</html>