function dropHide(prefix,i){
  currentData.hide=arr(currentData.hide).filter(h=>h!==prefix+i).map(h=>{
    if(h.startsWith(prefix)){const n=+h.slice(prefix.length);if(isFinite(n)&&n>i)return prefix+(n-1)}
    return h;
  });
}
function swapHide(prefix,i,j){
  currentData.hide=arr(currentData.hide).map(h=>h===prefix+i?prefix+j:h===prefix+j?prefix+i:h);
}

function buildOrder(){
  $("ordList").innerHTML=orderKeys(currentData,DEFAULT_ORDER).map(k=>`<div class="fe-ord" data-k="${k}"><span class="fe-grip">⠿</span><span>${esc(t("sec."+k))}</span></div>`).join("");
  $("cardOrder").hidden=docMode==="letter";
}
let ordDrag=null;
$("ordList").addEventListener("pointerdown",e=>{
  const row=e.target.closest(".fe-ord");
  if(!row||e.button!==0)return;
  e.preventDefault();
  ordDrag={row,id:e.pointerId};
  row.classList.add("drag");
  try{$("ordList").setPointerCapture(e.pointerId)}catch(_){}
});
$("ordList").addEventListener("pointermove",e=>{
  if(!ordDrag||e.pointerId!==ordDrag.id)return;
  const list=$("ordList"),{row}=ordDrag;
  const after=[...list.children].filter(x=>x!==row).find(s=>{const r=s.getBoundingClientRect();return e.clientY<r.top+r.height/2});
  if(after){if(row.nextElementSibling!==after)list.insertBefore(row,after)}
  else if(list.lastElementChild!==row)list.appendChild(row);
  const fr=panelEl.getBoundingClientRect();
  if(e.clientY<fr.top+40)panelEl.scrollTop-=10;else if(e.clientY>fr.bottom-40)panelEl.scrollTop+=10;
});
function endOrdDrag(e){
  if(!ordDrag||e.pointerId!==ordDrag.id)return;
  const {row}=ordDrag;
  ordDrag=null;
  row.classList.remove("drag");
  try{$("ordList").releasePointerCapture(e.pointerId)}catch(_){}
  currentData.order=[...$("ordList").children].map(x=>x.dataset.k);
  refresh(true);
}
$("ordList").addEventListener("pointerup",endOrdDrag);
$("ordList").addEventListener("pointercancel",endOrdDrag);


let previewDrag=null, dragChip=null, suppressClick=false;
const chipEl=()=>{if(!dragChip){dragChip=document.createElement("div");dragChip.className="drag-chip";document.body.appendChild(dragChip)}return dragChip};
function contentY(y){
  const sh=[...pageBox.querySelectorAll(".sheet")];
  let i=sh.findIndex(s=>y<s.getBoundingClientRect().bottom+SHEET_GAP/2); if(i<0)i=sh.length-1;
  const r=sh[i].getBoundingClientRect();
  return y-r.top+sh[0].getBoundingClientRect().top+i*r.height;
}
pageBox.addEventListener("pointerdown",e=>{
  if(docMode!=="cv"||e.button!==0||e.target.closest("a"))return;
  const hit=e.target.closest("[data-sec]"); if(!hit)return;
  const el=preview.querySelector(`[data-sec="${hit.dataset.sec}"]`); if(!el)return;
  previewDrag={el,id:e.pointerId,x:e.clientX,y:e.clientY,active:false};
});
pageBox.addEventListener("pointermove",e=>{
  const s=previewDrag;
  if(!s||e.pointerId!==s.id)return;
  let moved=false;
  if(!s.active){
    if(Math.hypot(e.clientX-s.x,e.clientY-s.y)<6)return;
    s.active=true; moved=true;
    s.el.classList.add("sec-drag"); pageBox.classList.add("dragging");
    const sibs=[...s.el.parentElement.children].filter(x=>x.dataset.sec), me=sibs.indexOf(s.el);
    s.slots=[]; s.cur=null;
    for(let n=0;n<=sibs.length;n++){
      if(n===me||n===me+1)continue;
      const sl=document.createElement("div");
      sl.className="drop-slot"; sl.textContent="⤵ "+t("dropHere");
      if(n<sibs.length)sibs[n].before(sl); else sibs[n-1].after(sl);
      s.slots.push(sl);
    }
    try{preview.setPointerCapture(e.pointerId)}catch(_){}
  }
  const c=chipEl(); c.hidden=false; c.textContent=t("sec."+s.el.dataset.sec); c.style.left=(e.clientX+14)+"px"; c.style.top=(e.clientY+14)+"px";
  const wrap=pageBox.parentElement, fr=wrap.getBoundingClientRect();
  if(e.clientY<fr.top+50)wrap.scrollTop-=12; else if(e.clientY>fr.bottom-50)wrap.scrollTop+=12;
  const cy=contentY(e.clientY);
  let best=null,bd=Infinity;
  s.slots.forEach(sl=>{const r=sl.getBoundingClientRect(),d=Math.abs(cy-(r.top+r.height/2));if(d<bd){bd=d;best=sl}});
  if(best!==s.cur){
    if(s.cur)s.cur.classList.remove("on");
    if(best)best.classList.add("on");
    s.cur=best; moved=true;
  }
  if(moved)updatePreviewLayout();
});
function endPreviewDrag(e){
  const s=previewDrag;
  if(!s||e.pointerId!==s.id)return;
  previewDrag=null;
  if(dragChip)dragChip.hidden=true;
  pageBox.classList.remove("dragging");
  if(!s.active)return;
  suppressClick=true; setTimeout(()=>{suppressClick=false},80);
  const par=s.el.parentElement, keys=[];
  [...par.children].forEach(x=>{
    if(x===s.cur)keys.push(s.el.dataset.sec);
    else if(x!==s.el&&x.dataset.sec)keys.push(x.dataset.sec);
  });
  const dropped=!!s.cur;
  s.slots.forEach(x=>x.remove()); s.el.classList.remove("sec-drag");
  try{preview.releasePointerCapture(e.pointerId)}catch(_){}
  if(dropped){
    const current=orderKeys(currentData,DEFAULT_ORDER);
    const slots=current.map((k,i)=>keys.includes(k)?i:-1).filter(i=>i>=0);
    const next=[...current];
    slots.forEach((slot,n)=>{next[slot]=keys[n]});
    currentData.order=next;
  }
  refresh(true);
}
pageBox.addEventListener("pointerup",endPreviewDrag);
pageBox.addEventListener("pointercancel",endPreviewDrag);

