const openGroups=new Set();
const GP={contact:"contact",links:"liens",experience:"experience",projects:"projets",skills:"competences",formation:"formation",soft:"softskills",languages:"langues",certifications:"certifs",interests:"loisirs",extra:"infos"};
const PARENT={"c:":"contact","link:":"liens","exp:":"experience","proj:":"projets","skill:":"competences","form:":"formation","soft:":"softskills","lang:":"langues","cert:":"certifs","int:":"loisirs","info:":"infos"};
const groupOn = (d,id,items) => GP[id] ? show(d,GP[id]) : items.every(([k])=>show(d,k));
function buildChecks(){
  const d=currentData, c=contactObj(d);
  const lst=(p,l,f)=>arr(l).map((x,i)=>[p+i,f(x)||("#"+(i+1))]);
  const groups=[
    ["sections",SECTION_KEYS.map(k=>[k,t("sec."+k)])],
    ["contact",Object.keys(c).filter(k=>has(cval(c[k]))).map(k=>["c:"+k,contactName(k,uiLang)])],
    ["header",[["role",t("f.role")],["availability",t("f.availability")],["avatar",t("cardPhoto")]]],
    ["links",lst("link:",d.links,x=>x.label)],
    ["experience",lst("exp:",d.experience,x=>x.title)],
    ["projects",lst("proj:",d.projects,x=>x.name)],
    ["skills",lst("skill:",d.skills,x=>x.name)],
    ["formation",lst("form:",d.formation,x=>x.title)],
    ["soft",lst("soft:",d.softSkills,x=>x)],
    ["languages",lst("lang:",d.languages,x=>x&&x.name)],
    ["certifications",lst("cert:",d.certifications,x=>x&&x.title)],
    ["interests",lst("int:",d.interests,x=>x)],
    ["extra",lst("info:",d.extra,x=>x)]
  ];
  $("sectionChecks").innerHTML=groups.filter(g=>g[1].length).map(([id,items])=>{
    const on=items.filter(([k])=>show(d,k)).length, off=GP[id]&&!show(d,GP[id]);
    const master=id==="sections"?"":`<input type="checkbox" data-grp="${id}" ${groupOn(d,id,items)?"checked":""}>`;
    return `<details class="chk-group" data-g="${id}" ${openGroups.has(id)?"open":""}><summary>${master}<span>${esc(t("grp."+id))}</span><em class="${off?"off":""}">${on}/${items.length}${off?" · "+esc(t("sectionHidden")):""}</em></summary><div class="checks">${items.map(([k,l])=>`<label title="${esc(l)}"><input type="checkbox" data-sec="${esc(k)}" ${show(d,k)?"checked":""}><span>${esc(l)}</span></label>`).join("")}</div></details>`;
  }).join("");
}
$("sectionChecks").addEventListener("toggle",e=>{
  const g=e.target.dataset&&e.target.dataset.g; if(!g)return;
  e.target.open?openGroups.add(g):openGroups.delete(g);
},true);
$("sectionChecks").addEventListener("change",e=>{
  const grp=e.target.dataset&&e.target.dataset.grp;
  if(grp){
    const h=new Set(arr(currentData.hide));
    if(GP[grp])e.target.checked?h.delete(GP[grp]):h.add(GP[grp]);
    else HEADER_KEYS.forEach(k=>e.target.checked?h.delete(k):h.add(k));
    currentData.hide=[...h];
    refresh(true);
    return;
  }
  const k=e.target.dataset&&e.target.dataset.sec; if(!k)return;
  const h=new Set(arr(currentData.hide)); e.target.checked?h.delete(k):h.add(k);
  if(e.target.checked){const pf=Object.keys(PARENT).find(x=>k.startsWith(x));if(pf&&h.has(PARENT[pf])){h.delete(PARENT[pf]);setStatus(t("st.sectionShown"),false)}}
  currentData.hide=[...h]; refresh(true);
});

