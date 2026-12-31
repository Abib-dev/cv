const CTRL=[["cInk","ink"],["cText","text"],["cBand","band"],["cBandText","bandText"],["cBg","bg"],["cLink","link"],["cFont","font"],["cSize","size"],["cSpace","space"],["cMargin","margin"]];
Object.keys(FONTS).forEach(f=>{const o=document.createElement("option");o.value=o.textContent=f;$("cFont").appendChild(o)});
CTRL.forEach(([id,k])=>$(id).addEventListener("input",e=>{ST()[k]=e.target.type==="range"?+e.target.value:e.target.value;refresh(true)}));
$("accentInput").addEventListener("input",e=>{currentData.accent=e.target.value;refresh(true)});

const THUMB_W=88;
const THUMB_H=Math.round(THUMB_W*PAGE_H_PX/PAGE_W_PX);
const THUMB_DELAY=300;
let thumbSig="",thumbTimer;

function fitThumb(page){
  const scale=THUMB_W/PAGE_W_PX;
  page.style.cssText+=`;width:${PAGE_W_PX}px;height:${PAGE_H_PX}px;transform:scale(${scale})`;
  const frame=document.createElement("span");
  frame.className="thumb";
  frame.style.cssText=`width:${THUMB_W}px;height:${THUMB_H}px`;
  frame.appendChild(page);
  return frame;
}

function themeThumb(key){
  const data=clone(currentData);
  data.theme=key;
  data.accent=THEMES[key].accent;
  data.style=Object.assign({},data.style);
  delete data.style.band;
  delete data.style.bg;
  const page=document.createElement("div");
  page.className="page"+pageCls(data);
  page.style.cssText=vars(data);
  page.innerHTML=RENDERERS[key](data);
  return fitThumb(page);
}

function letterThumb(key){
  const data=clone(currentData);
  data.letterDesign=key;
  const page=document.createElement("div");
  page.className="page"+letterCls(data);
  page.style.cssText=vars(data);
  page.innerHTML=renderLetter(data);
  return fitThumb(page);
}

function renderThumbs(){
  const letter=docMode==="letter";
  const card=$(letter?"cardLetterDesign":"cardDesign");
  if(card.hidden||!card.open)return;
  const signature=docMode+"|"+uiLang+"|"+JSON.stringify(currentData)+"|"+photoSrc(currentData).length;
  if(signature===thumbSig)return;
  thumbSig=signature;
  document.querySelectorAll(letter?"#letterPicker .theme-btn":"#themePicker .theme-btn").forEach(button=>{
    const thumb=letter?letterThumb(button.dataset.ld):themeThumb(button.dataset.theme);
    button.querySelector(".thumb-slot").replaceChildren(thumb);
  });
}

function scheduleThumbs(){
  clearTimeout(thumbTimer);
  thumbTimer=setTimeout(renderThumbs,THUMB_DELAY);
}

$("cardDesign").addEventListener("toggle",scheduleThumbs);
$("cardLetterDesign").addEventListener("toggle",scheduleThumbs);

function buildLists(){
  thumbSig="";
  $("palettes").innerHTML="";
  PALETTES.forEach((p,i)=>{
    const b=document.createElement("button");b.className="pal";b.title=t("pal."+i);b.dataset.a=p.a;b.dataset.b=p.b;
    b.innerHTML=`<i style="background:linear-gradient(135deg,${p.b} 50%,${p.a} 50%)"></i>${esc(t("pal."+i))}`;
    b.onclick=()=>{currentData.accent=p.a;ST().band=p.b;refresh(true)};
    $("palettes").appendChild(b);
  });
  $("textPalettes").innerHTML="";
  TEXT_PRESETS.forEach((p,i)=>{
    const b=document.createElement("button");b.className="pal";b.title=t("tpal."+i);b.dataset.i=p.i;b.dataset.t=p.t;
    b.innerHTML=`<i style="background:linear-gradient(135deg,${p.i} 50%,${p.t} 50%)"></i>${esc(t("tpal."+i))}`;
    b.onclick=()=>{Object.assign(ST(),{ink:p.i,text:p.t});refresh(true)};
    $("textPalettes").appendChild(b);
  });
  $("themePicker").innerHTML="";
  Object.entries(THEMES).forEach(([key,th])=>{
    const b=document.createElement("button");b.className="theme-btn";b.dataset.theme=key;b.innerHTML=`<span class="thumb-slot"></span><span class="theme-name">${esc(t("theme."+key))}</span>`;
    b.onclick=()=>{currentData.theme=key;currentData.accent=th.accent;const s=ST();delete s.band;delete s.bg;refresh(true);setStatus(t("st.theme",{n:t("theme."+key)}),false)};
    $("themePicker").appendChild(b);
  });
  $("letterPicker").innerHTML="";
  LETTER_DESIGNS.forEach(key=>{
    const b=document.createElement("button");b.className="theme-btn";b.dataset.ld=key;b.innerHTML=`<span class="thumb-slot"></span><span class="theme-name">${esc(t("ltd."+key))}</span>`;
    b.onclick=()=>{currentData.letterDesign=key;refresh(true);setStatus(t("st.theme",{n:t("ltd."+key)}),false)};
    $("letterPicker").appendChild(b);
  });
}
$("btnReset").onclick=()=>{currentData=clone(currentSourceData);dirtyPaths.clear();buildForm();refresh(true);histPush();setStatus(t("st.cvReloaded"),false)};
$("btnUndo").onclick=()=>histGo(-1);
$("btnRedo").onclick=()=>histGo(1);
$("cvLangSel").onchange=e=>{currentData.lang=e.target.value;refresh(true)};
$("onePage").addEventListener("change",e=>{currentData.onePage=e.target.checked;refresh(true)});
$("showUrls").addEventListener("change",e=>{currentData.showUrls=e.target.checked;refresh(true)});

function setDoc(m){
  docMode=m;
  if(m==="letter"&&!currentData.letter)currentData.letter=clone(LETTER_TPL[cvLang(currentData)]);
  if(typeof setSettingsCategory==="function"){
    setSettingsCategory("theme");
  }
  buildForm(); refresh(true);
}
document.querySelectorAll("#docSw .lang-btn").forEach(b=>b.onclick=()=>setDoc(b.dataset.doc));
document.querySelectorAll("#scopeSw .lang-btn").forEach(b=>b.onclick=()=>{
  pdfScope=b.dataset.scope;
  try{ localStorage.setItem("pdf-scope",pdfScope); }catch(e){}
  refresh(false);
});

