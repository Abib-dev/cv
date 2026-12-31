const PAGE_W_PX=210*96/25.4, PAGE_H_PX=297*96/25.4;
const SHEET_GAP=24;
let lastK=1, lastPages=1;
const onePageOn=()=>docMode==="cv"&&currentData.onePage!==false;
function fitPage(el,enabled){
  el.style.transform="none"; el.style.width=PAGE_W_PX+"px"; el.style.minHeight=PAGE_H_PX+"px";
  let k=1;
  const minK=Math.min(1,Math.max(.70,MIN_BODY_PX/styleOf(currentData).size));
  if(enabled && el.offsetHeight>PAGE_H_PX+1){
    let ok=false;
    for(let s=.98;s>=minK-1e-9;s-=.02){
      el.style.width=(PAGE_W_PX/s)+"px"; el.style.minHeight=(PAGE_H_PX/s)+"px";
      if(el.offsetHeight<=PAGE_H_PX/s+1){k=s;ok=true;break}
    }
    if(!ok){k=minK;el.style.width=(PAGE_W_PX/k)+"px";el.style.minHeight=(PAGE_H_PX/k)+"px"}
  }
  return k;
}
function updatePreviewLayout(){
  const k=fitPage(preview,onePageOn()), h=preview.offsetHeight*k;
  preview.style.transform=k<1?`scale(${k})`:"none";
  const pages=Math.max(1,Math.ceil((h-2)/PAGE_H_PX)), total=pages*PAGE_H_PX+(pages-1)*SHEET_GAP;
  const bg=styleOf(currentData).bg, s0=$("sheet0");
  pageBox.querySelectorAll(".sheet.clone").forEach(x=>x.remove());
  for(let i=1;i<pages;i++){
    const sh=document.createElement("div"); sh.className="sheet clone"; sh.style.background=bg; sh.dataset.pg=(i+1)+" / "+pages;
    const c=preview.cloneNode(true); c.removeAttribute("id"); c.style.top=(-i*PAGE_H_PX)+"px";
    sh.appendChild(c); pageBox.appendChild(sh);
  }
  s0.style.background=bg; s0.dataset.pg=pages>1?"1 / "+pages:"";
  pageBox.style.width=PAGE_W_PX+"px"; pageBox.style.height=total+"px"; pageBox.style.setProperty("--ch",h+"px");
  const avail=pageBox.parentElement.clientWidth-(innerWidth<=960?24:40), m=(avail>100&&avail<PAGE_W_PX)?avail/PAGE_W_PX:1;
  pageBox.style.transformOrigin="0 0"; pageBox.style.transform=m<1?`scale(${m})`:"none";
  pageBox.style.marginRight=m<1?`${-PAGE_W_PX*(1-m)}px`:"0"; pageBox.style.marginBottom=m<1?`${-total*(1-m)}px`:"0";
  lastK=k; lastPages=pages;
  pageInfo.textContent=pages+" "+t(pages>1?"pageMany":"pageOne")+(k<1?" · "+Math.round(k*100)+"%":"");
  pageInfo.className=pages>1?"warn":"";
}

