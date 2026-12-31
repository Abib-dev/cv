<div id="cvLibraryModal" class="modal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="cvLibraryTitle">
        <header class="modal-head">
            <div class="modal-heading">
                <span class="modal-eyebrow">CV STUDIO</span>
                <h3 id="cvLibraryTitle" data-i18n="cvLibraryTitle"></h3>
                <p class="hint" data-i18n="cvLibraryHint"></p>
            </div>

            <button id="btnCvLibraryClose" class="modal-close" type="button" aria-label="Close">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
            </button>
        </header>

        <button id="btnCategoryBack" class="modal-back" type="button" hidden>
            <span aria-hidden="true">←</span>
            <span data-i18n="backToCategories"></span>
        </button>
        <div id="cvCategoryList" class="category-grid"></div>
        <div id="cvLibraryList" class="library-grid" hidden></div>
    </div>
</div>

<div id="toast"></div>