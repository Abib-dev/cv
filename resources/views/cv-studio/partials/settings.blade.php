<aside class="panel" id="panelEl">
  <div class="panel-top">
    <div class="panel-head">
      <div class="panel-title">
        <span class="panel-eyebrow">CV STUDIO</span>
        <h3 data-i18n="settings"></h3>
      </div>
      <div class="live-status" role="status" aria-live="polite">
        <span class="live-status-dot" aria-hidden="true"></span>
        <span data-i18n="livePreview"></span>
      </div>
    </div>
    <nav class="settings-tabs" aria-label="Paramètres du CV">
      <button type="button" class="settings-tab active" data-settings-category="theme" data-i18n="settingsTheme"></button>
      <button type="button" class="settings-tab" data-settings-category="layout" data-i18n="settingsLayout"></button>
      <button type="button" class="settings-tab" data-settings-category="sections" data-i18n="settingsSections"></button>
    </nav>
    <div class="jerr-banner" hidden></div>
  </div>
  <div class="controls">
    <section class="grp" data-settings-category="layout">
      <div class="ctl-label" data-i18n="cvLang"></div>
      <select id="cvLangSel"><option value="fr">Français</option><option value="en">English</option><option value="it">Italiano</option></select>
      <p class="hint" data-i18n="cvLangHint"></p>
    </section>

    <div class="cards-head" data-settings-category="theme"><h4 data-i18n="cardsTitle"></h4><button id="btnFold" type="button"></button></div>

    <details class="card" id="cardDesign" data-for="cv" data-settings-category="theme"><summary data-i18n="design"></summary>
      <div class="card-body">
        <div class="theme-picker" id="themePicker"></div>
      </div>
    </details>

    <details class="card" id="cardLetterDesign" data-for="letter" data-settings-category="theme" hidden><summary data-i18n="cardLetterDesign"></summary>
      <div class="card-body">
        <div class="theme-picker" id="letterPicker"></div>
      </div>
    </details>

    <details class="card" data-settings-category="theme"><summary data-i18n="cardColor"></summary>
      <div class="card-body">
        <div class="palettes" id="palettes"></div>
        <div class="rows">
          <label class="row"><span><span data-i18n="accent"></span><small data-i18n="accentHint"></small></span><input type="color" id="accentInput"></label>
          <label class="row"><span><span data-i18n="band"></span><small data-i18n="bandHint"></small></span><input type="color" id="cBand"></label>
          <label class="row"><span><span data-i18n="bandText"></span><small data-i18n="bandTextHint"></small></span><input type="color" id="cBandText"></label>
          <label class="row"><span data-i18n="bg"></span><input type="color" id="cBg"></label>
          <label class="row" data-for="cv"><span><span data-i18n="linkColor"></span><small data-i18n="linkColorHint"></small></span><input type="color" id="cLink"></label>
        </div>
      </div>
    </details>

    <details class="card" data-settings-category="theme"><summary data-i18n="cardText"></summary>
      <div class="card-body">
        <div class="palettes" id="textPalettes"></div>
        <div class="rows">
          <label class="row"><span><span data-i18n="ink"></span><small data-i18n="inkHint"></small></span><input type="color" id="cInk"></label>
          <label class="row"><span data-i18n="body"></span><input type="color" id="cText"></label>
        </div>
      </div>
    </details>

    <details class="card" id="cardPhoto" data-for="cv" data-settings-category="layout"><summary data-i18n="cardPhoto"></summary>
      <div class="card-body">
        <div class="photo-row">
          <div class="photo-thumb" id="photoThumb"></div>
          <div class="photo-btns">
            <button id="btnPhoto" class="primary" type="button" data-i18n="photoAdd"></button>
            <button id="btnPhotoDel" type="button" data-i18n="del"></button>
          </div>
        </div>
        <input type="file" id="photoFile" accept="image/*" hidden>
        <div class="rows">
          <div class="row stack"><span><span data-i18n="photoUrl"></span><small data-i18n="photoUrlHint"></small></span><input type="text" id="photoUrl" class="txt" placeholder="https://…" autocomplete="off" autocapitalize="off" spellcheck="false"></div>
          <div class="row stack"><span data-i18n="shape"></span><select id="avatarShape"><option value="round" data-i18n="round"></option><option value="square" data-i18n="square"></option></select></div>
          <div class="row stack"><span><span data-i18n="side"></span><small data-i18n="sideHint"></small></span><select id="avatarSide"><option value="right" data-i18n="right"></option><option value="left" data-i18n="left"></option></select></div>
          <label class="row"><span><span data-i18n="avSize"></span><small data-i18n="avSizeHint"></small></span><span class="ctl"><input type="range" id="avSize" min="50" max="200" step="5"><output id="vAvSize"></output></span></label>
          <label class="row"><span><span data-i18n="avZoom"></span><small data-i18n="avZoomHint"></small></span><span class="ctl"><input type="range" id="avZoom" min="100" max="300" step="5"><output id="vAvZoom"></output></span></label>
          <label class="row"><span><span data-i18n="avPos"></span><small data-i18n="avPosHint"></small></span><span class="ctl"><input type="range" id="avPos" min="0" max="100" step="1"><output id="vPos"></output></span></label>
          <label class="row"><span><span data-i18n="avEdge"></span><small data-i18n="avEdgeHint"></small></span><span class="ctl"><input type="range" id="avEdge" min="0" max="30" step="1"><output id="vAvEdge"></output></span></label>
          <label class="row"><span><span data-i18n="avGap"></span><small data-i18n="avGapHint"></small></span><span class="ctl"><input type="range" id="avGap" min="0" max="25" step="1"><output id="vAvGap"></output></span></label>
        </div>
        <button id="btnAvReset" type="button" data-i18n="avReset"></button>
        <p class="hint" data-i18n="photoHint"></p>
      </div>
    </details>

    <details class="card" data-settings-category="layout"><summary data-i18n="cardFont"></summary>
      <div class="card-body">
        <div class="rows">
          <div class="row stack"><span data-i18n="font"></span><select id="cFont"></select></div>
          <label class="row"><span data-i18n="fontSize"></span><span class="ctl"><input type="range" id="cSize" min="9.5" max="14" step=".25"><output id="vSize"></output></span></label>
          <label class="row"><span data-i18n="spacing"></span><span class="ctl"><input type="range" id="cSpace" min=".6" max="1.6" step=".05"><output id="vSpace"></output></span></label>
          <label class="row"><span data-i18n="margins"></span><span class="ctl"><input type="range" id="cMargin" min="8" max="24" step="1"><output id="vMargin"></output></span></label>
        </div>
      </div>
    </details>

    <details class="card" id="cardSections" data-for="cv" data-settings-category="sections"><summary data-i18n="cardSections"></summary>
      <div class="card-body"><div id="sectionChecks"></div></div>
    </details>

    <details class="card" id="cardOrder" data-for="cv" data-settings-category="sections"><summary data-i18n="fs.order"></summary>
      <div class="card-body">
        <p class="hint" data-i18n="f.orderHint"></p>
        <div id="ordList"></div>
      </div>
    </details>

    <details class="card" id="cardAts" data-for="cv" data-settings-category="sections"><summary data-i18n="cardAts"></summary>
      <div class="card-body">
        <div id="atsReport" class="ats-list"></div>
        <div class="grp">
          <div class="ctl-label" data-i18n="atsJobLabel"></div>
          <textarea id="jobText" class="txt" rows="6" spellcheck="false"></textarea>
          <p class="hint" data-i18n="atsJobHint"></p>
        </div>
        <div id="atsKw"></div>
      </div>
    </details>

    <section class="opts" data-for="cv" data-settings-category="layout">
      <div class="check-row"><input type="checkbox" id="showUrls"><label for="showUrls" data-i18n="showUrls" data-i18n-title="showUrlsTitle"></label></div>
      <div class="check-row"><input type="checkbox" id="onePage"><label for="onePage" data-i18n="onePage"></label><span id="pageInfo"></span></div>
    </section>
  </div>
</aside>
