const openForm=new Set();
const dirtyPaths=new Set();
const databaseSkills=Array.isArray(studio.skillOptions)
  ?studio.skillOptions.filter(skill=>typeof skill==="string"&&skill.trim())
  :[];
const databaseSuggestions=studio.databaseSuggestions&&typeof studio.databaseSuggestions==="object"
  ?studio.databaseSuggestions
  :{};
const LISTS={
  stats:{t:()=>({value:"",label:""})},
  experience:{h:"exp:",t:()=>({date:"",title:"",org:"",location:"",employmentType:"",bullets:[],technologies:[]})},
  projects:{h:"proj:",t:()=>({name:"",date:"",bullets:[],tags:[],url:"",linkLabel:""})},
  skills:{h:"skill:",t:()=>({name:"",value:""})},
  formation:{h:"form:",t:()=>({year:"",title:"",school:"",startDate:"",endDate:""})},
  softSkills:{h:"soft:",t:()=>""},
  languages:{h:"lang:",t:()=>({name:"",level:""})},
  certifications:{h:"cert:",t:()=>({year:"",title:"",issuer:""})},
  interests:{h:"int:",t:()=>""},
  extra:{h:"info:",t:()=>""},
  links:{h:"link:",t:()=>({label:"",url:""})}
};
const getP=(o,p)=>p.split(".").reduce((a,k)=>a==null?undefined:a[k],o);
function setP(o,p,v){const ks=p.split(".");let a=o;ks.slice(0,-1).forEach((k,i)=>{if(a[k]==null||typeof a[k]!=="object")a[k]=/^\d+$/.test(ks[i+1])?[]:{};a=a[k]});a[ks[ks.length-1]]=v}
function fIn(label,path,kind,rows,required=false){
  const v=getP(currentData,path);
  const val=kind==="lines"?arr(v).join("\n"):kind==="csv"?arr(v).join(", "):(v??"");
  const el=(kind==="area"||kind==="lines")
    ?`<textarea data-p="${esc(path)}" data-k="${kind}" rows="${rows||4}">${esc(val)}</textarea>`
    :`<input type="text" data-p="${esc(path)}" data-k="${kind||"text"}" value="${esc(val)}"${required?' required':''}>`;
  return `<label class="fe-f${required&&!has(val)? " required-empty":""}"><span>${labHtml(label)}${required?" <small>*</small>":""}</span><div class="fe-in">${el}<button type="button" class="fe-ok${dirtyPaths.has(path)?" dirty":""}" data-act="ok" title="${esc(t("okTitle"))}">✓</button></div></label>`;
}
const fSec=(id,body)=>`<details class="fe-sec" data-g="${id}" ${openForm.has(id)?"open":""}><summary>${esc(t("fs."+id))}</summary><div class="fe-body">${body}</div></details>`;
const fTwo=(a,b)=>`<div class="fe-row2">${a}${b}</div>`;
function fList(key,item){
  const n=arr(currentData[key]).length;
  return arr(currentData[key]).map((x,i)=>`<div class="fe-item"><div class="fe-item-head"><span>${esc(t("n."+key))} ${i+1}</span><span class="fe-acts"><button type="button" class="fe-del" data-act="mv" data-l="${key}" data-i="${i}" data-d="-1" ${i?"":"disabled"}>↑</button><button type="button" class="fe-del" data-act="mv" data-l="${key}" data-i="${i}" data-d="1" ${i<n-1?"":"disabled"}>↓</button><button type="button" class="fe-del" data-act="del" data-l="${key}" data-i="${i}">${esc(t("del"))}</button></span></div>${item(i)}</div>`).join("")
    +`<button type="button" class="fe-add" data-act="add" data-l="${key}">${esc(t("add."+key))}</button>`;
}
function dbSkillPicker(){
  const selectedSkills=new Set(arr(currentData.skills).flatMap(skill=>{
    if(typeof skill==="string")return [skill];
    if(!skill||typeof skill!=="object")return [];
    return [skill.name,...String(skill.value??"").split(",")];
  }).map(skill=>String(skill??"").trim().toLowerCase()).filter(Boolean));
  const options=databaseSkills.filter(skill=>!selectedSkills.has(skill.trim().toLowerCase()));
  const enabled=options.length>0;
  return `<div class="fe-db-skill-picker"><label class="fe-f" for="dbSkillSelect"><span>${esc(t("f.dbSkillPicker"))}</span><select id="dbSkillSelect" ${enabled?"":"disabled"}><option value="" selected>${esc(enabled?t("f.dbSkillPlaceholder"):t("f.dbSkillNone"))}</option>${options.map(skill=>`<option value="${esc(skill)}">${esc(skill)}</option>`).join("")}</select></label><button type="button" class="fe-add" data-act="add-db-skill" ${enabled?"":"disabled"}>${esc(t("f.dbSkillAdd"))}</button></div>`;
}
function dbPicker(section,label,apply=false){
  const options=Array.isArray(databaseSuggestions[section])?databaseSuggestions[section]:[];
  const currentItems=Array.isArray(currentData[section])?currentData[section]:[];
  const available=options.map((option,index)=>({option,index})).filter(({option})=>apply||!currentItems.some(item=>JSON.stringify(item)===JSON.stringify(option.value)));
  const enabled=available.length>0;
  const id=`dbSelect-${section}`;
  return `<div class="fe-db-picker"><label class="fe-f" for="${id}"><span>${esc(t("f.dbPickerLabel",{section:label}))}</span><select id="${id}" ${enabled?"":"disabled"}><option value="" selected>${esc(enabled?t("f.dbPickerPlaceholder"):t("f.dbPickerEmpty"))}</option>${available.map(({option,index})=>`<option value="${index}">${esc(option.label)}</option>`).join("")}</select></label><button type="button" class="fe-add" data-act="apply-db-option" data-db-section="${section}" ${enabled?"":"disabled"}>${esc(t(apply?"f.dbPickerUse":"f.dbPickerAdd"))}</button></div>`;
}
const labHtml=l=>{const m=String(l).match(/^(.*?)\s*\((.+)\)\s*$/);return m?`${esc(m[1])} <small>${esc(m[2])}</small>`:esc(l)};
const fGrp=(label,body)=>`<div class="fe-grp"><div class="fe-grp-t">${esc(label)}</div>${body}</div>`;

function buildLetterForm(){
  const F=(k,kind,r)=>fIn(t("f.l."+k),"letter."+k,kind,r);
  return fSec("letter",
    fGrp(t("fg.recipient"),F("recipient")+F("company")+F("address"))
   +fGrp(t("fg.content"),fTwo(F("city"),F("date"))+F("subject")+F("greeting")+F("body","area",14))
   +fGrp(t("fg.closing"),F("closing")+F("signature")));
}
function buildForm(){
  currentData=ensureSchema(currentData);
  const sc=formEl.scrollTop;
  if(docMode==="letter"){formEl.innerHTML=buildLetterForm();formEl.scrollTop=sc;updateFoldLabels();return}
  const extraContact=Object.keys(contactObj(currentData)).filter(k=>!BASE_CONTACT.includes(k));
  formEl.innerHTML=[
    fSec("identity",dbPicker("identity",t("fs.identity"),true)+fIn(t("f.position"),"position","text")+fIn(t("f.company"),"company","text")+fIn(t("f.role"),"role","text")+fIn(t("f.availability"),"availability","text")+fIn("Plateforme (HelloWork, Indeed…)","platform","text")+fIn("Description de l'offre d'emploi","job_description","area",14)),
    fSec("contact",dbPicker("contact",t("fs.contact"),true)+BASE_CONTACT.map(k=>fIn(contactName(k,uiLang),"contact."+k,"text",null,true)).join("")
      +extraContact.map(k=>`<div class="fe-extra">${fIn(contactName(k,uiLang),"contact."+k,"text")}<button type="button" class="fe-del" data-act="delc" data-k="${esc(k)}">${esc(t("del"))}</button></div>`).join("")
      +`<div class="fe-extra"><input type="text" id="newContactKey" placeholder="${esc(t("f.newContact"))}" autocomplete="off"><button type="button" class="fe-add" data-act="addc">${esc(t("f.add"))}</button></div>`),
    fSec("profile",dbPicker("profile",t("fs.profile"),true)+fIn(t("f.profileText"),"profile","area",7)),
    fSec("stats",dbPicker("stats",t("fs.stats"))+fList("stats",i=>fTwo(fIn(t("f.value"),`stats.${i}.value`,"text"),fIn(t("f.caption"),`stats.${i}.label`,"text")))),
    fSec("experience",dbPicker("experience",t("fs.experience"))+fList("experience",i=>fTwo(fIn(t("f.date"),`experience.${i}.date`,"text"),fIn(t("f.jobTitle"),`experience.${i}.title`,"text"))+fTwo(fIn(t("f.org"),`experience.${i}.org`,"text"),fIn(t("f.location"),`experience.${i}.location`,"text"))+fIn(t("f.employmentType"),`experience.${i}.employmentType`,"text")+fIn(t("f.missions"),`experience.${i}.bullets`,"lines",5)+fIn(t("f.tech"),`experience.${i}.technologies`,"csv"))),
    fSec("projects",dbPicker("projects",t("fs.projects"))+fList("projects",i=>fTwo(fIn(t("f.projName"),`projects.${i}.name`,"text"),fIn(t("f.date"),`projects.${i}.date`,"text"))+fIn(t("f.projPoints"),`projects.${i}.bullets`,"lines",4)+fIn(t("f.tech"),`projects.${i}.tags`,"csv")+fIn(t("f.projUrl"),`projects.${i}.url`,"text")+fIn(t("f.projLinkLabel"),`projects.${i}.linkLabel`,"text"))),
    fSec("skills",dbSkillPicker()+fList("skills",i=>fIn(t("f.skillCat"),`skills.${i}.name`,"text")+fIn(t("f.detail"),`skills.${i}.value`,"area",2))),
    fSec("formation",dbPicker("formation",t("fs.formation"))+fList("formation",i=>fTwo(fIn(t("f.startDate"),`formation.${i}.startDate`,"text"),fIn(t("f.endDate"),`formation.${i}.endDate`,"text"))+fTwo(fIn(t("f.degree"),`formation.${i}.title`,"text"),fIn(t("f.school"),`formation.${i}.school`,"text")))),
    fSec("soft",dbPicker("softSkills",t("fs.soft"))+fList("softSkills",i=>fIn(t("f.quality"),`softSkills.${i}`,"text"))),
    fSec("languages",dbPicker("languages",t("fs.languages"))+fList("languages",i=>fTwo(fIn(t("f.language"),`languages.${i}.name`,"text"),fIn(t("f.level"),`languages.${i}.level`,"text")))),
    fSec("certifications",dbPicker("certifications",t("fs.certifications"))+fList("certifications",i=>fTwo(fIn(t("f.year"),`certifications.${i}.year`,"text"),fIn(t("f.certTitle"),`certifications.${i}.title`,"text"))+fIn(t("f.issuer"),`certifications.${i}.issuer`,"text"))),
    fSec("interests",dbPicker("interests",t("fs.interests"))+fList("interests",i=>fIn(t("f.interest"),`interests.${i}`,"text"))),
    fSec("extra",dbPicker("extra",t("fs.extra"))+fIn(t("f.drivingLicense"),"drivingLicense","text")+fIn(t("f.mobility"),"mobility","text")+fIn(t("f.qrCode"),"qrCode","text")+fIn(t("f.workSchedule"),"workSchedule","text")+fList("extra",i=>fIn(t("f.extraItem"),`extra.${i}`,"text"))),
    fSec("links",dbPicker("links",t("fs.links"))+fList("links",i=>fTwo(fIn(t("f.linkName"),`links.${i}.label`,"text"),fIn(t("f.linkUrl"),`links.${i}.url`,"text"))))
  ].join("");
  formEl.scrollTop=sc;
  updateFoldLabels();
}
formEl.addEventListener("input",e=>{
  const el=e.target,p=el.dataset&&el.dataset.p; if(!p)return;
  let v=el.value;
  if(el.dataset.k==="lines")v=v.split("\n").map(s=>s.trim()).filter(Boolean);
  else if(el.dataset.k==="csv")v=v.split(",").map(s=>s.trim()).filter(Boolean);
  setP(currentData,p,v);
  if(/\.(tags|technologies)$/.test(p) && Array.isArray(v) && v.length && arr(currentData.hide).includes("tags")){
    currentData.hide=arr(currentData.hide).filter(h=>h!=="tags");
    setStatus(t("st.tagsShown"),false);
  }
  if(/^projects\./.test(p) && arr(currentData.hide).includes("projets")){
    currentData.hide=arr(currentData.hide).filter(h=>h!=="projets");
  }
  dirtyPaths.add(p);
  const okb=el.closest(".fe-in")&&el.closest(".fe-in").querySelector(".fe-ok");if(okb)okb.classList.add("dirty");
  refresh(true);
});
formEl.addEventListener("keydown",e=>{
  if(e.key!=="Enter"||e.target.tagName!=="INPUT"||!e.target.dataset.p)return;
  const w=e.target.closest(".fe-in"); if(!w)return;
  e.preventDefault(); const b=w.querySelector(".fe-ok"); if(b)b.click();
});
