const indexOfLC=(text,l,c)=>{const ls=text.split("\n");let i=0;for(let k=0;k<l-1&&k<ls.length;k++)i+=ls[k].length+1;return i+c-1};
const lcOfIndex=(text,i)=>{const b=text.slice(0,i).split("\n");return [b.length,b[b.length-1].length+1]};
function parseJsonError(text,err){
  const message=String(err&&err.message||err);
  const lc=message.match(/line (\d+) column (\d+)/), pm=message.match(/position (\d+)/);
  let idx=pm?+pm[1]:lc?indexOfLC(text,+lc[1],+lc[2]):-1, trailing=false;
  if(idx>=0&&/[}\]]/.test(text[idx]||"")){
    let j=idx-1;while(j>=0&&/\s/.test(text[j]))j--;
    if(j>=0&&text[j]===","){idx=j;trailing=true}
  }
  const [line,col]=idx>=0?lcOfIndex(text,idx):[0,0];
  return {message,line,col,trailing};
}
function renderErr(){
  document.querySelectorAll(".jerr-banner").forEach(b=>{
    b.hidden=!jsonErr;
    if(!jsonErr)return;
    const where=jsonErr.line?t("jerr.line",{l:jsonErr.line,c:jsonErr.col}):"";
    b.innerHTML=`<div class="jerr-top"><strong>${esc(t("jerr.title"))}</strong>${where?`<span>${esc(where)}</span>`:""}</div><div class="jerr-msg">${esc(jsonErr.message)}</div>${jsonErr.trailing?`<div class="jerr-cause">${esc(t("jerr.trailing"))}</div>`:""}<div class="jerr-actions"><button type="button" data-goto="err">${esc(t("jerr.go"))}</button></div><div class="jerr-hint">${esc(t("jerr.hint"))}</div>`;
  });
  document.body.classList.toggle("has-jerr",!!jsonErr);
}
document.addEventListener("click",e=>{
  const b=e.target.closest&&e.target.closest("[data-goto=err]"); if(!b||!jsonErr)return;
  if(innerWidth<=960)setView("edit");
  setTab("json");
  const lines=jsonInput.value.split("\n"), ln=Math.max(1,Math.min(lines.length,jsonErr.line||1));
  let start=0; for(let i=0;i<ln-1;i++)start+=lines[i].length+1;
  const end=start+lines[ln-1].length;
  jsonInput.focus();jsonInput.setSelectionRange(start,end);
  const lh=parseFloat(getComputedStyle(jsonInput).lineHeight)||21;
  jsonInput.scrollTop=Math.max(0,(ln-4)*lh);
  syncHl();
});
let debounceTimer;
jsonInput.addEventListener("input",()=>{
  jsonErr=null;hlUpdate();
  clearTimeout(debounceTimer);
  debounceTimer=setTimeout(()=>{
    const previous=currentData;
    try{
      const parsed=JSON.parse(fullJson());
      if(!parsed||typeof parsed!=="object"||Array.isArray(parsed))throw new Error(t("err.notObject"));
      currentData=parsed;
      refresh(false);
      jsonErr=null;renderErr();hlUpdate();dirtyPaths.clear();buildForm();setStatus(t("st.updated"),false);
    }catch(err){
      currentData=previous;
      if(folds.size){const full=fullJson();folds.clear();jsonInput.value=full}
      jsonErr=parseJsonError(jsonInput.value,err);
      renderErr();hlUpdate();setStatus(t("st.jsonError",{m:jsonErr.message}),true);
    }
  },300);
});

$("btnCopy").onclick=async()=>{
 if(typeof blockIfContactIncomplete==="function"&&blockIfContactIncomplete())return;
  const html=buildStandaloneHtml(currentData);
  try{await navigator.clipboard.writeText(html);setStatus(t("st.htmlCopied"),false)}
  catch(e){const ta=document.createElement("textarea");ta.value=html;ta.style.cssText="position:fixed;opacity:0";document.body.appendChild(ta);ta.select();document.execCommand("copy");ta.remove();setStatus(t("st.htmlCopied"),false)}
};
$("btnDownload").onclick=()=>{
 if(typeof blockIfContactIncomplete==="function"&&blockIfContactIncomplete())return;
  const a=document.createElement("a");
  a.href=URL.createObjectURL(new Blob([buildStandaloneHtml(currentData)],{type:"text/html"}));
  a.download=fileBase(currentData)+".html";a.click();
  setTimeout(()=>URL.revokeObjectURL(a.href),1000);setStatus(t("st.htmlDownloaded"),false);
};
$("btnPrint").onclick=()=>{if(typeof blockIfContactIncomplete==="function"&&blockIfContactIncomplete())return;setStatus(t("st.print"),false);window.print()};

