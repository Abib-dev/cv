const SEC2FORM={profil:"profile",experience:"experience",projets:"projects",competences:"skills",formation:"formation",certifs:"certifications",langues:"languages",softskills:"soft",loisirs:"interests",infos:"extra",contact:"contact",links:"links",stats:"stats",identity:"identity",photo:"identity"};
const FORM2VIS={identity:"header",contact:"contact",profile:"sections",stats:"sections",experience:"experience",projects:"projects",skills:"skills",formation:"formation",soft:"soft",languages:"languages",certifications:"certifications",interests:"interests",extra:"extra",links:"links"};
const VIS2FORM={};
Object.entries(FORM2VIS).forEach(([f,v])=>{ if(v!=="sections"&&!VIS2FORM[v])VIS2FORM[v]=f; });
const ITEM_OF={profil:"profil",stats:"stats"};
const mobileNow=()=>innerWidth<=960;
function flash(el){
  if(!el)return;
  el.classList.remove("focus-flash"); void el.offsetWidth; el.classList.add("focus-flash");
  setTimeout(()=>el.classList.remove("focus-flash"),1200);
}
function openLeftSection(formId,exclusive){
  const target=formEl.querySelector(`.fe-sec[data-g="${formId}"]`);
  if(exclusive)openForm.clear();
  openForm.add(formId);
  formEl.querySelectorAll(".fe-sec").forEach(x=>{ if(x===target)x.open=true; else if(exclusive)x.open=false; });
  return target;
}
function openRightGroup(formId,exclusive){
  let v=FORM2VIS[formId];
  if(!v)return null;
  $("cardSections").open=true;
  if(!panelEl.querySelector(`.chk-group[data-g="${v}"]`))v="sections";
  if(exclusive)openGroups.clear();
  openGroups.add(v);
  panelEl.querySelectorAll(".chk-group").forEach(x=>{ if(x.dataset.g===v)x.open=true; else if(exclusive)x.open=false; });
  return panelEl.querySelector(`.chk-group[data-g="${v}"]`);
}
function focusSection(key,opts){
  opts=opts||{};
  if(docMode!=="cv")return;
  setSettingsCategory(key==="photo"?"layout":"sections");
  const formId=SEC2FORM[key]||key;
  if(opts.fromPreview&&mobileNow())setView("edit");
  setTab("form");
  const fe=openLeftSection(formId,true);
  const grp=openRightGroup(formId,true);
  let rightTarget=grp;
  if(key==="photo"){ const pc=$("cardPhoto"); pc.open=true; rightTarget=pc; }
  const itemKey=ITEM_OF[key];
  const item=itemKey&&grp?grp.querySelector(`input[data-sec="${itemKey}"]`):null;
  setTimeout(()=>{
    if(fe){fe.scrollIntoView({behavior:"smooth",block:"start"});flash(fe)}
    if(rightTarget){rightTarget.scrollIntoView({behavior:"smooth",block:"center"});flash(rightTarget)}
    if(item)flash(item.closest("label"));
  },mobileNow()?420:60);
}
formEl.addEventListener("click",e=>{
  if(docMode!=="cv")return;
  const s=e.target.closest("summary"); if(!s)return;
  const d=s.parentElement; if(!d.classList.contains("fe-sec")||d.open)return;
  const grp=openRightGroup(d.dataset.g,true);
  if(grp)setTimeout(()=>{grp.scrollIntoView({behavior:"smooth",block:"nearest"});flash(grp)},60);
});
$("sectionChecks").addEventListener("click",e=>{
  if(docMode!=="cv"||curTab!=="form"||e.target.closest("input"))return;
  const s=e.target.closest("summary"); if(!s)return;
  const d=s.parentElement; if(!d.classList.contains("chk-group")||d.open)return;
  const f=VIS2FORM[d.dataset.g]; if(!f)return;
  const fe=openLeftSection(f,true);
  if(fe)setTimeout(()=>{fe.scrollIntoView({behavior:"smooth",block:"nearest"});flash(fe)},60);
});
pageBox.addEventListener("click",e=>{
  if(e.target.closest("a"))e.preventDefault();
  if(suppressClick||docMode!=="cv")return;
  const hit=e.target.closest("[data-f],[data-sec]"); if(!hit)return;
  focusSection(hit.dataset.f||hit.dataset.sec,{fromPreview:true});
});

const anyOpen=root=>[...root.querySelectorAll("details")].some(x=>x.open);
function updateFoldLabels(){
  $("btnFold").textContent=t(anyOpen(panelEl)?"foldAll":"unfoldAll");
  $("btnFoldForm").textContent=t(curTab==="json"?(folds.size?"unfoldAll":"foldAll"):(anyOpen(formEl)?"foldAll":"unfoldAll"));
}
function toggleFold(root){
  const open=anyOpen(root);
  root.querySelectorAll("details").forEach(x=>{x.open=!open});
  updateFoldLabels();
}
$("btnFold").onclick=e=>{e.preventDefault();e.stopPropagation();toggleFold(panelEl)};
$("btnFoldForm").onclick=()=>curTab==="json"?toggleJsonFold():toggleFold(formEl);
document.addEventListener("toggle",updateFoldLabels,true);

$("btnHeadFold").onclick=()=>{
  const closed=$("editorHeader").classList.toggle("closed");
  $("btnHeadFold").setAttribute("aria-expanded",String(!closed));
};

function setTab(m){
  curTab=m;
  formEl.hidden=(m!=="form"); $("jsonWrap").hidden=(m!=="json"); $("btnFoldForm").hidden=false;
  ["form","json"].forEach(k=>$("tab_"+k).classList.toggle("active",k===m));
  if(m==="json")hlUpdate();
  updateFoldLabels();
}
["form","json"].forEach(k=>$("tab_"+k).onclick=()=>setTab(k));

const VIEWS=["edit","prev","set"];
function setView(v){
  document.body.dataset.view=v;
  document.body.style.setProperty("--cur",VIEWS.indexOf(v));
  document.querySelectorAll(".mnav button").forEach(b=>b.classList.toggle("on",b.dataset.v===v));
  updatePreviewLayout();
}
document.querySelectorAll(".mnav button").forEach(b=>b.onclick=()=>setView(b.dataset.v));
addEventListener("resize",updatePreviewLayout);
$("btnPdfM").onclick=()=>{if(!$("btnPdf").disabled)exportPdf()};

function applyI18n(){
  document.documentElement.lang=uiLang;
  document.querySelectorAll("[data-i18n]").forEach(el=>{el.textContent=t(el.dataset.i18n)});
  document.querySelectorAll("[data-i18n-title]").forEach(el=>{el.title=t(el.dataset.i18nTitle)});
  document.querySelectorAll("[data-i18n-ph]").forEach(el=>{el.placeholder=t(el.dataset.i18nPh)});
  document.querySelectorAll(".lang-btn[data-lang]").forEach(b=>b.classList.toggle("on",b.dataset.lang===uiLang));
  pageGuides.title=t("pageEnd");
}
function relocalize(){
  applyI18n();
  buildLists();
  updateCurrentCvDisplay();
  buildForm();
  refresh(false);
  renderErr();
  if(!$("cvLibraryModal").hidden){
    if(activeCategoryId!==null)renderCvCategory(activeCategoryId);
    else renderCvCategories();
  }
}
document.querySelectorAll(".lang-btn[data-lang]").forEach(b=>b.onclick=()=>{
  uiLang=b.dataset.lang;
  try{localStorage.setItem("ui-lang",uiLang)}catch(e){}
  relocalize();
  setStatus(t("ready"),false);
});

let activeSettingsCategory="theme";
function setSettingsCategory(category){
  if(!["theme","layout","sections"].includes(category))category="theme";
  activeSettingsCategory=category;
  document.querySelectorAll(".settings-tab").forEach(tab=>{
    tab.classList.toggle("active",tab.dataset.settingsCategory===category);
  });
  document.querySelectorAll(".controls [data-settings-category]").forEach(element=>{
    element.hidden=element.dataset.settingsCategory!==category;
  });
  updateFoldLabels();
}
document.querySelectorAll(".settings-tab").forEach(tab=>{
  tab.onclick=()=>setSettingsCategory(tab.dataset.settingsCategory);
});

try{$("jobText").value=typeof currentData.job_description==="string"?currentData.job_description:""}catch(e){}

relocalize();
setTab("json");
setView("edit");
setSettingsCategory("theme");
refresh(true);
histPush();
setStatus(t("ready"),false);
addEventListener("pagehide",()=>{clearTimeout(histTimer);histPush()});
