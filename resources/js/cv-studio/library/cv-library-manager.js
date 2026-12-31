let activeCategoryId = null;

function updateCurrentCvDisplay(){
  const name = currentCvName || t("newCv");
  $("currentCvName").textContent = name;
  $("btnCurrentCv").title = name;
}

function renderCvCategories(){
  activeCategoryId = null;
  $("btnCategoryBack").hidden = true;
  $("cvLibraryList").hidden = true;
  $("cvCategoryList").hidden = false;
  $("cvCategoryList").innerHTML = studio.cvCategories.length
    ? studio.cvCategories.map(category=>`
      <button type="button" class="category-card" data-category-id="${esc(category.id)}">
        <span class="category-card-icon" aria-hidden="true">▤</span>
        <span class="category-card-copy">
          <b>${esc(category.name)}</b>
          <small>${esc(t("favoriteCvCount",{n:category.cvs.length}))}</small>
        </span>
        <span class="category-card-arrow" aria-hidden="true">→</span>
      </button>`).join("")
    : `<p class="library-empty">${esc(t("categoriesEmpty"))}</p>`;
}

function renderCvCategory(categoryId){
  const category = studio.cvCategories.find(item=>Number(item.id)===Number(categoryId));
  if(!category){
    showToast(t("categoryLoadError"),4500);
    return;
  }

  activeCategoryId = Number(category.id);
  $("btnCategoryBack").hidden = false;
  $("cvCategoryList").hidden = true;
  $("cvLibraryList").hidden = false;
  $("cvLibraryList").innerHTML = category.cvs.length ? category.cvs.map(cv=>`
    <article class="library-card${Number(cv.id)===currentCvId?" current":""}">
      <button type="button" class="library-card-select" data-cv-load="${esc(cv.id)}">
        <b>${esc(cv.name)}</b>
        <small>${Number(cv.id)===currentCvId?esc(t("currentCvBadge")):esc(t("selectCv"))}</small>
      </button>
      <span class="favorite-mark" title="${esc(t("favoriteBadge"))}" aria-label="${esc(t("favoriteBadge"))}">★</span>
    </article>`).join("") : `<p class="library-empty">${esc(t("categoryEmpty"))}</p>`;
}

async function loadLibraryCv(id){
  const cv = studio.cvCategories
    .flatMap(category=>category.cvs)
    .find(item=>Number(item.id)===Number(id));
  if(!cv)return;

  const button = $("cvLibraryList").querySelector(`[data-cv-load="${CSS.escape(String(id))}"]`);
  if(button)button.disabled=true;

  try{
    const response=await fetch(cv.dataUrl,{headers:{"Accept":"application/json"}});
    if(!response.ok)throw new Error(`CV load failed with status ${response.status}`);
    const result=await response.json();
    if(!result.data||typeof result.data!=="object"||Array.isArray(result.data)){
      throw new Error("CV library response did not contain document data");
    }

    currentData=ensureSchema(lite(result.data));
    currentSourceData=clone(currentData);
    currentCvId=Number(result.id);
    currentCvName=result.name;
    updateCurrentCvDisplay();
    dirtyPaths.clear();
    buildForm();
    refresh(true);
    histPush();
    $("cvLibraryModal").hidden=true;
    setStatus(t("st.cvLoaded",{n:currentCvName}),false);
  }catch(error){
    console.error(error);
    showToast(t("cvLoadError"),4500);
  }finally{
    if(button)button.disabled=false;
  }
}

$("btnCurrentCv").onclick=()=>{
  renderCvCategories();
  $("cvLibraryModal").hidden=false;
};
$("btnCvLibraryClose").onclick=()=>{$("cvLibraryModal").hidden=true};
$("btnCategoryBack").onclick=renderCvCategories;
$("cvLibraryModal").addEventListener("click",event=>{
  if(event.target===$("cvLibraryModal")){$("cvLibraryModal").hidden=true;return}
  const categoryButton=event.target.closest("[data-category-id]");
  if(categoryButton){renderCvCategory(categoryButton.dataset.categoryId);return}
  const loadButton=event.target.closest("[data-cv-load]");
  if(loadButton)loadLibraryCv(loadButton.dataset.cvLoad);
});
document.addEventListener("keydown",event=>{
  if(event.key==="Escape"&&!$("cvLibraryModal").hidden){$("cvLibraryModal").hidden=true;return}
  if(!(event.ctrlKey||event.metaKey))return;
  if(/^(INPUT|TEXTAREA|SELECT)$/.test(event.target.tagName||""))return;
  const key=event.key.toLowerCase();
  if(key==="z"){event.preventDefault();histGo(event.shiftKey?1:-1)}
  else if(key==="y"){event.preventDefault();histGo(1)}
});

updateCurrentCvDisplay();