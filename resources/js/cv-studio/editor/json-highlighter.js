const jsonHl=$("jsonHl");
const e2=s=>s.replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;");
const jsonRe=/("(?:\\.|[^"\\])*")(\s*:)?|\b(?:true|false|null)\b|-?\d+(?:\.\d+)?(?:[eE][+-]?\d+)?|[{}\[\]]/g;
function hlLine(text,stack){
  jsonRe.lastIndex=0;
  let out="",last=0,m;
  while((m=jsonRe.exec(text))){
    out+=e2(text.slice(last,m.index));
    const token=m[0];
    if(m[1]!==undefined){
      if(m[2]){
        const level=Math.max(0,stack.filter(c=>c==="{").length-1)%5;
        out+=`<span class="jk jk${level}">${e2(m[1])}</span>`+e2(m[2]);
      }else out+=`<span class="js">${e2(m[1])}</span>`;
    }else if(/^[{}\[\]]$/.test(token)){
      if(token==="{"||token==="[")stack.push(token);else stack.pop();
      out+=token;
    }else out+=`<span class="${/^-?\d/.test(token)?"jn":"jb"}">${token}</span>`;
    last=jsonRe.lastIndex;
  }
  return out+e2(text.slice(last));
}

const folds=new Map();
let foldId=0, curTab="json";
const FOLD_MK=/\/\*#(\d+) \.\.\. \d+\*\//;
const FOLD_MK_G=/\/\*#(\d+) \.\.\. \d+\*\//g;
function expandText(s){
  let prev;
  do{prev=s;s=s.replace(FOLD_MK_G,(m,i)=>folds.has(+i)?folds.get(+i):m)}while(s!==prev);
  return s;
}
const fullJson=()=>folds.size?expandText(jsonInput.value):jsonInput.value;
function foldRanges(text){
  const stack=[],res=new Map();
  text.split("\n").forEach((ln,i)=>{
    jsonRe.lastIndex=0;let m;
    while((m=jsonRe.exec(ln))){
      if(m[1]!==undefined)continue;
      const tk=m[0];
      if(tk==="{"||tk==="[")stack.push({line:i,col:m.index,depth:stack.length});
      else if(tk==="}"||tk==="]"){
        const o=stack.pop();
        if(o&&o.line<i){const ex=res.get(o.line);if(!ex||ex.openCol>o.col)res.set(o.line,{endLine:i,openCol:o.col,closeCol:m.index,depth:o.depth})}
      }
    }
  });
  return res;
}
function doFold(lines,i,r){
  const id=++foldId;
  folds.set(id,[lines[i].slice(r.openCol+1),...lines.slice(i+1,r.endLine),lines[r.endLine].slice(0,r.closeCol)].join("\n"));
  const repl=lines[i].slice(0,r.openCol+1)+`/*#${id} ... ${r.endLine-i-1}*/`+lines[r.endLine].slice(r.closeCol);
  lines.splice(i,r.endLine-i+1,repl);
}
function buildGutter(){
  const lines=jsonInput.value.split("\n"),rg=foldRanges(jsonInput.value);
  $("jsonGutterIn").innerHTML=lines.map((ln,i)=>
    FOLD_MK.test(ln)?`<div class="fgr col" data-l="${i}">▸</div>`
    :rg.has(i)?`<div class="fgr" data-l="${i}">▾</div>`
    :`<div class="fgr"></div>`).join("")+`<div class="fgr"></div>`;
}
function toggleFoldLine(i){
  const st=jsonInput.scrollTop,text=jsonInput.value,lines=text.split("\n"),mm=lines[i]&&lines[i].match(FOLD_MK);
  if(mm){
    const id=+mm[1];
    lines[i]=lines[i].replace(FOLD_MK,()=>folds.has(id)?folds.get(id):"");
    folds.delete(id);
  }else{
    const r=foldRanges(text).get(i);if(!r)return;
    doFold(lines,i,r);
  }
  jsonInput.value=lines.join("\n");hlUpdate();jsonInput.scrollTop=st;syncHl();
}
function toggleJsonFold(){
  if(folds.size){const full=fullJson();folds.clear();jsonInput.value=full}
  else{
    const text=jsonInput.value,lines=text.split("\n");
    [...foldRanges(text).entries()].filter(([,r])=>r.depth===1).sort((a,b)=>b[0]-a[0]).forEach(([i,r])=>doFold(lines,i,r));
    jsonInput.value=lines.join("\n");
  }
  hlUpdate();
}
$("jsonGutter").addEventListener("mousedown",e=>{
  const r=e.target.closest("[data-l]");if(!r)return;
  e.preventDefault();toggleFoldLine(+r.dataset.l);
});
function hlJson(text){
  const stack=[];
  const rows=text.split("\n").map((ln,i)=>{
    const mm=ln.match(FOLD_MK);
    const h=(mm
      ?hlLine(ln.slice(0,mm.index),stack)+`<span class="jfold">${e2(mm[0])}</span>`+hlLine(ln.slice(mm.index+mm[0].length),stack)
      :hlLine(ln,stack))||" ";
    return (jsonErr&&jsonErr.line===i+1)?`<span class="jl-err">${h}</span>`:h;
  });
  return rows.join("\n")+"\n ";
}
function syncHl(){jsonHl.scrollTop=jsonInput.scrollTop;jsonHl.scrollLeft=jsonInput.scrollLeft;$("jsonGutter").scrollTop=jsonInput.scrollTop}
function hlUpdate(){jsonHl.innerHTML=hlJson(jsonInput.value);buildGutter();syncHl();updateFoldLabels()}
function setJson(v){folds.clear();jsonInput.value=v;hlUpdate()}
jsonInput.addEventListener("scroll",syncHl);

