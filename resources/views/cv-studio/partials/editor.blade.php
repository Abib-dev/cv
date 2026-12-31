<div class="editor" id="editorBox">
  <div class="editor-header" id="editorHeader">
    <div class="brand">
      <div class="brand-l">
        <button id="headPhoto" class="head-photo" type="button" data-for="cv" data-i18n-title="headPhotoTitle"></button>
        <div class="brand-t"><h2>CV Studio</h2><span data-i18n="brandSub"></span></div>
      </div>
      <div class="brand-r">
        <div class="lang-sw" id="langSw">
          <button class="lang-btn" data-lang="fr" type="button">FR</button>
          <button class="lang-btn" data-lang="en" type="button">EN</button>
          <button class="lang-btn" data-lang="it" type="button">IT</button>
        </div>
        <button id="btnHeadFold" class="fold-head" type="button" aria-expanded="true" data-i18n-title="headFoldTitle"><svg viewBox="0 0 24 24"><path d="M6 15l6-6 6 6"/></svg></button>
      </div>
    </div>
    <div class="head-collapse">
      <div class="head-inner">
        
        <div class="head-row">
          <button id="btnCurrentCv" class="current-cv" type="button" aria-haspopup="dialog" aria-controls="cvLibraryModal" data-i18n-title="currentCvTitle">
            <span id="currentCvName"></span>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <button id="btnReset" class="icon-btn" data-i18n-title="resetTitle">↺</button>
          <button id="btnUndo" class="icon-btn" data-i18n-title="undo" disabled>↶</button>
          <button id="btnRedo" class="icon-btn" data-i18n-title="redo" disabled>↷</button>
        </div>


        <div class="lang-sw doc-sw seg" id="docSw">
          <button class="lang-btn" data-doc="cv" type="button"><span>CV</span></button>
          <button class="lang-btn" data-doc="letter" type="button"><span data-i18n="docLetter"></span></button>
        </div>
        <section class="export-card">
          <div class="export-head">
            <div class="lang-sw seg seg-sm" id="scopeSw" data-i18n-title="scopeTitle">
              <button class="lang-btn" data-scope="cv" type="button" data-i18n="scopeCv"></button>
              <button class="lang-btn" data-scope="both" type="button" data-i18n="scopeBoth"></button>
              <button class="lang-btn" data-scope="letter" type="button" data-i18n="scopeLetter"></button>
            </div>
          </div>
          <div class="export-row">
            <button id="btnPdf" class="export-main" type="button" data-i18n-title="exportPdfTitle"><svg viewBox="0 0 24 24"><path d="M12 4v11M7.5 11l4.5 4.5 4.5-4.5M5 20h14"/></svg><span data-i18n="exportPdf"></span></button>
            <div class="export-alt">
              <button id="btnDownload" type="button" data-i18n-title="htmlTitle"><svg viewBox="0 0 24 24"><path d="M8 8l-4 4 4 4M16 8l4 4-4 4"/></svg><span class="sr" data-i18n="html"></span></button>
              <button id="btnCopy" type="button" data-i18n-title="copyTitle"><svg viewBox="0 0 24 24"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 012-2h9"/></svg><span class="sr" data-i18n="copy"></span></button>
              <button id="btnPrint" type="button" data-i18n-title="printTitle"><svg viewBox="0 0 24 24"><path d="M7 9V3h10v6M7 17H5a2 2 0 01-2-2v-4a2 2 0 012-2h14a2 2 0 012 2v4a2 2 0 01-2 2h-2"/><rect x="7" y="14" width="10" height="7"/></svg><span class="sr" data-i18n="print"></span></button>
            </div>
          </div>
          <div class="doc-title" id="docTitleBar">
            <div class="doc-title-row"><input type="text" id="docTitleInput" spellcheck="false" autocomplete="off" autocapitalize="off"><span class="ext">.pdf</span><button id="btnTitleAuto" type="button" data-i18n-title="docTitleAuto"><svg viewBox="0 0 24 24"><path d="M3 12a9 9 0 1 0 3-6.7"/><path d="M3 4v5h5"/></svg></button></div>
          </div>
        </section>
      </div>
    </div>
  </div>
  <div class="tabs">
    <button class="tab active" id="tab_json" type="button" data-i18n="tabJson" data-i18n-title="tabJsonTitle"></button>
    <button class="tab" id="tab_form" type="button" data-i18n="tabForm" data-i18n-title="tabFormTitle"></button>
    <button class="tab fold" id="btnFoldForm" type="button" hidden></button>
  </div>
  <div class="jerr-banner" hidden></div>
  <div id="formEditor"></div>
  <div id="jsonWrap"><div id="jsonGutter"><div id="jsonGutterIn"></div></div><pre id="jsonHl" aria-hidden="true"></pre><textarea id="jsonInput" spellcheck="false" wrap="off" autocapitalize="off" autocomplete="off"></textarea></div>
  <div id="status"></div>
</div>
