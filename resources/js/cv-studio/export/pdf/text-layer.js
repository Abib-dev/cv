const MM=96/25.4;
const PDF_W=210, PDF_H=297;
const WIN_ANSI_CLASS="\\u0020-\\u007E\\u00A0-\\u00FF\\u0152\\u0153\\u0160\\u0161\\u0178\\u017D\\u017E\\u0192\\u02C6\\u02DC\\u2013\\u2014\\u2018\\u2019\\u201A\\u201C\\u201D\\u201E\\u2020\\u2021\\u2022\\u2026\\u2030\\u2039\\u203A\\u20AC\\u2122";
const WIN_ANSI_KEEP=new RegExp(`[${WIN_ANSI_CLASS}]`);
const WIN_ANSI_DROP=new RegExp(`[^${WIN_ANSI_CLASS}]`,"g");
const ATOM_SELECTOR=".entry,.formation-entry,.skill,.side-item,.stats,.m-head,.lt-from,.lt-rec,.lt-date,.lt-subj,.lt-body p,.lt-sign";
const HEADING_SELECTOR=".section-title,.side-label";
const PDFJS_URL="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js";
const PDFJS_WORKER_URL="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js";
const MIN_ORDER_RATIO=.98;

const toWinAnsi=s=>[...s].map(ch=>WIN_ANSI_KEEP.test(ch)?ch:ch.normalize("NFD").replace(/[\u0300-\u036f]/g,"")).join("").replace(WIN_ANSI_DROP,"");
const normWord=s=>String(s).toLowerCase().replace(/[^\p{L}\p{N}]/gu,"");
const applyTransform=(s,mode)=>mode==="uppercase"?s.toUpperCase():mode==="lowercase"?s.toLowerCase():s;

function collectLayer(doc){
  const words=[],links=[],win=doc.defaultView,walker=doc.createTreeWalker(doc.body,NodeFilter.SHOW_TEXT),range=doc.createRange();
  let node;
  while((node=walker.nextNode())){
    const text=node.nodeValue;
    if(!text.trim()||!node.parentElement)continue;
    const style=win.getComputedStyle(node.parentElement);
    if(style.visibility==="hidden"||style.display==="none")continue;
    const pattern=/\S+/g;
    let match;
    while((match=pattern.exec(text))){
      range.setStart(node,match.index);
      range.setEnd(node,match.index+match[0].length);
      const box=range.getClientRects()[0];
      if(!box||!box.width)continue;
      const raw=applyTransform(match[0],style.textTransform);
      const printable=toWinAnsi(raw);
      if(!printable)continue;
      words.push({s:printable,raw,x:box.left,top:box.top,bottom:box.bottom,w:box.width,fs:parseFloat(style.fontSize)||12,bold:parseInt(style.fontWeight,10)>=600});
    }
  }
  doc.querySelectorAll("a[href]").forEach(a=>{
    const href=a.getAttribute("href")||"";
    if(!/^(https?:|mailto:|tel:)/i.test(href))return;
    Array.from(a.getClientRects()).forEach(box=>{
      if(box.width>1&&box.height>1)links.push({url:href,x:box.left,top:box.top,w:box.width,h:box.height});
    });
  });
  return {words,links};
}

function addLayer(pdf,layer,mmPerCss,from,to){
  const ptPerMm=72/25.4;
  layer.words.forEach(word=>{
    const middle=(word.top+word.bottom)/2;
    if(middle<from||middle>=to)return;
    pdf.setFont("helvetica",word.bold?"bold":"normal");
    pdf.setFontSize(word.fs*mmPerCss*ptPerMm);
    const natural=pdf.getTextWidth(word.s);
    const charSpace=word.s.length>1?(word.w*mmPerCss-natural)/(word.s.length-1):0;
    pdf.text(word.s+" ",word.x*mmPerCss,(word.bottom-from)*mmPerCss,{baseline:"bottom",renderingMode:"invisible",charSpace});
  });
  layer.links.forEach(link=>{
    const middle=link.top+link.h/2;
    if(middle<from||middle>=to)return;
    pdf.link(link.x*mmPerCss,(link.top-from)*mmPerCss,link.w*mmPerCss,link.h*mmPerCss,{url:link.url});
  });
}

function collectAtoms(doc){
  const origin=doc.documentElement.getBoundingClientRect().top;
  const span=(first,last)=>[first.getBoundingClientRect().top-origin,last.getBoundingClientRect().bottom-origin];
  const blocks=[...doc.querySelectorAll(ATOM_SELECTOR)].map(el=>span(el,el));
  const headings=[...doc.querySelectorAll(HEADING_SELECTOR)].map(el=>{
    const next=el.nextElementSibling;
    return span(el,next?(next.firstElementChild||next):el);
  });
  return blocks.concat(headings);
}

function nextCut(atoms,from,pageHeight,minAdvance,pad){
  const limit=from+pageHeight;
  let cut=limit,moved=true;
  while(moved){
    moved=false;
    for(const [top,bottom] of atoms){
      if(top<cut-.5&&bottom>cut+.5&&top>from+minAdvance){cut=top;moved=true}
    }
  }
  if(cut===limit)return cut;
  const above=atoms.reduce((max,[,bottom])=>bottom<=cut+.5?Math.max(max,bottom):max,from);
  return cut-Math.min(Math.max(0,cut-above),pad);
}

function pageCuts(atoms,totalHeight,pageHeight,pad){
  const cuts=[0],minAdvance=pageHeight*.25;
  while(totalHeight-cuts[cuts.length-1]>pageHeight+2){
    cuts.push(nextCut(atoms,cuts[cuts.length-1],pageHeight,minAdvance,pad));
  }
  cuts.push(totalHeight);
  return cuts;
}

function wordDiff(expected,actual){
  const pool=new Map();
  actual.forEach(w=>pool.set(w,(pool.get(w)||0)+1));
  const missing=[];
  expected.forEach(w=>{
    const left=pool.get(w)||0;
    if(left)pool.set(w,left-1);else missing.push(w);
  });
  return missing;
}

function lcsLength(a,b){
  let previous=new Uint16Array(b.length+1);
  for(let i=1;i<=a.length;i++){
    const row=new Uint16Array(b.length+1);
    for(let j=1;j<=b.length;j++)row[j]=a[i-1]===b[j-1]?previous[j-1]+1:Math.max(previous[j],row[j-1]);
    previous=row;
  }
  return previous[b.length];
}

