const $ = id => document.getElementById(id);
const clone = o => JSON.parse(JSON.stringify(o));
const esc = v => String(v ?? "").replace(/&/g,"&amp;").replace(/</g,"&lt;").replace(/>/g,"&gt;").replace(/"/g,"&quot;");
const has = v => typeof v === "string" && v.trim().length > 0;
const arr = v => Array.isArray(v) ? v : [];
function lite(d){ const c=clone(d); if(typeof c.avatarUrl==="string"&&/^data:/i.test(c.avatarUrl)) c.avatarUrl=""; return c; }
const SCHEMA_TOP = {theme:"pdf",category:"info",lang:"fr",company:"",position:"",job_description:"",accent:null,onePage:true,role:"",availability:"",drivingLicense:"",mobility:"",qrCode:"",workSchedule:"",avatarUrl:"",contact:{location:"",phone:"",email:""},links:[],stats:[],profile:"",experience:[],projects:[],skills:[],formation:[],softSkills:[],languages:[],certifications:[],interests:[],extra:[],hide:[],platform:"",fileCv:"",fileLetter:"",fileBoth:"",showUrls:false,avatarShape:"",avatarSide:"",avatarSize:"",avatarZoom:"",avatarPos:"",avatarEdge:"",avatarGap:"",order:[],style:{},letterDesign:"classic",letter:{recipient:"",company:"",address:"",city:"",date:"",subject:"",greeting:"",body:"",closing:"",signature:""}};
const SCHEMA_ITEM = {
  links:{label:"",url:""},
  stats:{value:"",label:""},
  experience:{date:"",title:"",org:"",location:"",employmentType:"",bullets:[],technologies:[]},
  projects:{name:"",date:"",bullets:[],tags:[],url:"",linkLabel:""},
  skills:{name:"",value:""},
  formation:{year:"",title:"",school:"",startDate:"",endDate:""},
  languages:{name:"",level:""},
  certifications:{year:"",title:"",issuer:""}
};
function fillKeys(o,tpl){
  const r={};
  Object.keys(tpl).forEach(k=>{ r[k]=(k in o)?o[k]:JSON.parse(JSON.stringify(tpl[k])); });
  Object.keys(o).forEach(k=>{ if(!(k in r)) r[k]=o[k]; });
  return r;
}
const normalizeExperience = experience => {
  const normalized={...experience};
  if(!("technologies" in normalized)&&"tags" in normalized)normalized.technologies=normalized.tags;
  delete normalized.tags;
  return normalized;
};
function ensureSchema(d){
  if(!d||typeof d!=="object"||Array.isArray(d)) return d;
  const top=Object.assign({},SCHEMA_TOP);
  top.accent=(THEMES[d.theme]||THEMES.pdf).accent;
  const r=fillKeys(d,top);
  Object.keys(SCHEMA_ITEM).forEach(k=>{
    if(Array.isArray(r[k])) r[k]=r[k].map(x=>{
      if(!x||typeof x!=="object"||Array.isArray(x))return x;
      const item=k==="experience"?normalizeExperience(x):x;
      return fillKeys(item,SCHEMA_ITEM[k]);
    });
  });
  return r;
}
let docMode = "cv";
let pdfScope = "cv";
try{ const s=localStorage.getItem("pdf-scope"); if(["cv","both","letter"].includes(s)) pdfScope=s; }catch(e){}
const scopeMode = () => pdfScope==="letter" ? "letter" : "cv";
function withMode(mode,fn){ const previous=docMode; docMode=mode; try{ return fn(); }finally{ docMode=previous; } }
async function withModeAsync(mode,fn){ const previous=docMode; docMode=mode; try{ return await fn(); }finally{ docMode=previous; } }
let currentData = ensureSchema(lite(JSON.parse(studio.data)));
if(studio.requiredContact&&typeof studio.requiredContact==="object"){
  currentData.contact=currentData.contact&&typeof currentData.contact==="object"?currentData.contact:{};
  ["location","phone","email"].forEach(key=>{
    if(!has(currentData.contact[key])&&has(studio.requiredContact[key]))currentData.contact[key]=studio.requiredContact[key];
  });
}
function missingRequiredContact(){
  const contact=contactObj(currentData);
  return ["location","phone","email"].filter(key=>!has(contact[key]));
}
function blockIfContactIncomplete(){
  const missing=missingRequiredContact();
  if(!missing.length)return false;
  setTab("form");
  openForm.add("contact");
  buildForm();
  setTimeout(()=>{
    const target=formEl.querySelector('.fe-sec[data-g="contact"]');
    if(target){target.open=true;target.scrollIntoView({behavior:"smooth",block:"start"})}
  },60);
  showToast(t("contactRequired",{fields:missing.map(key=>contactName(key,uiLang)).join(" · ") }),5500);
  return true;
}
let currentCvId = studio.currentCvId ? Number(studio.currentCvId) : null;
let currentCvName = studio.currentCvName || "";
let currentSourceData = clone(currentData);

const hid = (d,k) => arr(d.hide).includes(k);
const show = (d,k) => !hid(d,k);
const vis = (d,p,l) => arr(l).map((x,i)=>[x,i]).filter(([,i])=>!hid(d,p+i)).map(([x])=>x);
const ST = () => (currentData.style = currentData.style || {});

try{localStorage.removeItem("cv-data")}catch(e){}

const mix = (hex,k) => { const n=parseInt(hex.slice(1),16); return "#"+[n>>16,(n>>8)&255,n&255].map(v=>Math.round(255+(v-255)*k).toString(16).padStart(2,"0")).join(""); };
const themeOf = d => THEMES[d.theme] ? d.theme : "pdf";
const accentOf = d => /^#[0-9a-f]{6}$/i.test(d.accent||"") ? d.accent : THEMES[themeOf(d)].accent;
const styleOf = d => Object.assign({}, STYLE_DEF, (docMode==="letter"?{}:THEME_STYLE[themeOf(d)])||{}, d.style||{});
const cvLang = d => CV_LABELS[d.lang] ? d.lang : "fr";
const Lc = d => CV_LABELS[cvLang(d)];
const avkOf = d => { const v=Number(d.avatarSize); return (isFinite(v)&&v>0) ? Math.max(.5,Math.min(2.5,v/100)) : 1; };
const zoomOf = d => { const v=Number(d.avatarZoom); return (isFinite(v)&&v>=100) ? Math.min(300,v) : 100; };
const numOr = (v,def) => { if(v===undefined||v===null||v==='')return def; const n=Number(v); return isFinite(n)?n:def; };
const avCls = d => d.avatarSide==="left"?" av-left":d.avatarSide==="right"?" av-right":"";
const pageCls = d => " t-"+themeOf(d)+avCls(d);
const LETTER_DESIGNS = ["classic","modern","elegant","minimal"];
const letterDesignOf = d => LETTER_DESIGNS.includes(d.letterDesign) ? d.letterDesign : "classic";
const letterCls = d => " lt-doc lt-"+letterDesignOf(d);
const clsOf = d => docMode==="letter" ? letterCls(d) : pageCls(d);
const orderKeys = (d,keys) => { const o=arr(d.order).filter(k=>keys.includes(k)); return [...o,...keys.filter(k=>!o.includes(k))]; };
const byOrder = (d,m) => orderKeys(d,Object.keys(m)).map(k=>m[k]).join("");
