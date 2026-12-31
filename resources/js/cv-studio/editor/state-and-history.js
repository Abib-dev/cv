const jsonInput=$("jsonInput"), preview=$("preview"), statusEl=$("status"), toastEl=$("toast"), pageBox=$("pageBox"), pageGuides=$("pageGuides"), pageInfo=$("pageInfo"), panelEl=$("panelEl"), formEl=$("formEditor");
let toastTimer, jsonErr=null;
const setStatus=(m,e)=>{statusEl.textContent=m;statusEl.className=e?"error":"ok"};
const showToast=(m,ms)=>{clearTimeout(toastTimer);toastEl.textContent=m;toastEl.classList.add("show");toastTimer=setTimeout(()=>toastEl.classList.remove("show"),ms)};


let hist=[], hi=-1, histLock=false, histTimer;
const updUndo=()=>{$("btnUndo").disabled=hi<=0;$("btnRedo").disabled=hi>=hist.length-1};
let saveQueue=Promise.resolve(), untouchedData=null;
async function send(data){
  const body=JSON.stringify({data});
  const response=await fetch(studio.saveUrl,{method:studio.isNew?"POST":"PUT",keepalive:new Blob([body]).size<65000,headers:{"Accept":"application/json","Content-Type":"application/json","X-CSRF-TOKEN":studio.token},body});
  if(!response.ok)throw new Error(response.status);
  if(!studio.isNew)return;
  const saved=await response.json();
  studio.saveUrl=saved.saveUrl;
  studio.exportUrl=saved.exportUrl;
  studio.isNew=false;
}
function persist(){
  const data=JSON.stringify(lite(currentData));
  if(studio.isNew&&(untouchedData??=data)===data)return saveQueue;
  saveQueue=saveQueue.then(()=>send(data)).catch(()=>showToast(studio.saveError,6000));
  return saveQueue;
}
function persistNow(){
  const data=JSON.stringify(lite(currentData));
  saveQueue=saveQueue.then(()=>send(data)).catch(error=>{
    showToast(studio.saveError,6000);
    throw error;
  });
  return saveQueue;
}
function histPush(){
  if(histLock)return;
  const s=JSON.stringify(currentData); if(hist[hi]===s)return;
  hist=hist.slice(0,hi+1); hist.push(s); if(hist.length>100)hist.shift(); hi=hist.length-1;
  updUndo(); persist();
}
const histSched=()=>{clearTimeout(histTimer);histTimer=setTimeout(histPush,500)};
function histGo(n){
  clearTimeout(histTimer); histPush();
  const j=hi+n; if(j<0||j>=hist.length)return;
  hi=j; currentData=JSON.parse(hist[hi]); jsonErr=null; renderErr();
  dirtyPaths.clear();
  histLock=true; buildForm(); refresh(true); histLock=false; updUndo(); persist();
}

