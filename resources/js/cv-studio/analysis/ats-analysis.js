const STOP=new Set(("les des une aux par pour dans sur avec sans que qui quoi dont est sont etre avoir ont plus tres vous nous notre votre vos nos leur leurs cette cet ces ainsi aussi mais donc car comme entre chez vers sous lors afin tout tous toute toutes pouvez serez sera fait faire etc poste offre entreprise profil missions mission annees years anni "+
"the and for with that this you your are our will have has from not but all can their they who what which about into over more other such also able within between through any may must should would could been being were was than then them its his her she him how when where while both each per via "+
"gli delle degli della dei del dal dalla dalle nel nella nelle sul sulla con che chi non una uno sono essere avere abbiamo siamo come anche piu molto ogni tra fra suo sua suoi loro nostro nostra vostro vostra presso questa questo questi queste cui dove quando oltre sulle alla alle agli nei nell dell all sull").split(" "));
const norm=s=>String(s||"").toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g,"");
const toks=s=>norm(s).split(/[^a-z0-9+#]+/).filter(w=>w.length>=3||(w.length===2&&/[+#]/.test(w)));
const stem=w=>w.length>3?w.replace(/(s|x)$/,""):w;
function keywordsOf(txt){
  const m=new Map();let i=0;
  toks(txt).forEach(w=>{
    if(STOP.has(w)||/^\d+$/.test(w))return;
    const s=stem(w),e=m.get(s);
    if(e)e.n++;else m.set(s,{s,w,n:1,i:i++});
  });
  return [...m.values()].sort((a,b)=>b.n-a.n||a.i-b.i).slice(0,30);
}
function cvPlain(d){
  const tmp=document.createElement("div");
  tmp.innerHTML=RENDERERS[themeOf(d)](d).replace(/<img[^>]*>/g,"");
  return tmp.textContent||"";
}
const hexOk=h=>/^#[0-9a-f]{6}$/i.test(h||"");
const lum=h=>{const n=parseInt(h.slice(1),16);return [n>>16,(n>>8)&255,n&255].map(v=>{v/=255;return v<=.03928?v/12.92:Math.pow((v+.055)/1.055,2.4)}).reduce((a,v,i)=>a+v*[.2126,.7152,.0722][i],0)};
const ratio=(a,b)=>{const x=lum(a),y=lum(b);return (Math.max(x,y)+.05)/(Math.min(x,y)+.05)};
function strs(o,out){
  if(typeof o==="string")out.push(o);
  else if(Array.isArray(o))o.forEach(x=>strs(x,out));
  else if(o&&typeof o==="object")Object.values(o).forEach(x=>strs(x,out));
  return out;
}
function renderAts(){
  const rep=$("atsReport"),kw=$("atsKw"); if(!rep||!kw)return;
  const d=currentData,th=themeOf(d),s=styleOf(d),a=accentOf(d),it=[];
  const two=th==="sidebar"||th==="modern", atsTh=["ats","editorial","compact"].includes(th);
  it.push(two?["warn",t("ats.layoutWarn")]:atsTh?["ok",t("ats.layoutAts")]:["ok",t("ats.layoutOk")]);
  const pairs=[["ctr.body",s.text,s.bg,4.5],["ctr.ink",s.ink,s.bg,4.5],["ctr.accent",a,s.bg,3]];
  if(["sidebar","bold","modern"].includes(th)){
    pairs.push(["ctr.band",s.bandText,s.band,4.5]);
    pairs.push(["ctr.accentBand",th==="sidebar"?a:mix(a,.5),s.band,3]);
  }
  const bad=pairs.filter(p=>hexOk(p[1])&&hexOk(p[2])&&ratio(p[1],p[2])<p[3]);
  it.push(bad.length?["bad",t("ats.contrastBad",{l:bad.map(p=>`${t(p[0])} ${ratio(p[1],p[2]).toFixed(1)}:1 (min ${p[3]}:1)`).join(" ; ")})]:["ok",t("ats.contrastOk")]);
  const px=s.size*lastK, pxs=(Math.round(px*10)/10).toString();
  it.push(px<8.5?["bad",t("ats.sizeBad",{px:pxs,m:MIN_BODY_PX})]:px<MIN_BODY_PX?["warn",t("ats.sizeWarn",{px:pxs,m:MIN_BODY_PX})]:["ok",t("ats.sizeOk",{px:pxs})]);
  if(lastPages>2)it.push(["warn",t("ats.pagesWarn",{n:lastPages})]);
  const c=contactObj(d), okC=k=>show(d,"contact")&&show(d,"c:"+k)&&has(cval(c[k]));
  if(!(okC("email")&&okC("phone")))it.push(["warn",t("ats.contactBad")]);
  const found=[...new Set((strs([d.role,d.profile,d.experience,d.projects,d.skills,d.formation,d.letter],[]).join("\n").match(/\[[^\]\n]{1,40}\]/g))||[])];
  if(found.length)it.push(["warn",t("ats.placeholder",{l:found.slice(0,4).join(" ")})]);
  if(atsTh&&photoSrc(d)&&show(d,"avatar"))it.push(["warn",t("ats.photoAts")]);
  if(has(d.profile)&&d.profile.length>650)it.push(["warn",t("ats.profileLong",{n:d.profile.length})]);
  rep.innerHTML=it.map(([l,m])=>`<div class="ats-item ${l}"><i>${l==="ok"?"✓":l==="warn"?"!":"✕"}</i><span>${esc(m)}</span></div>`).join("");
  const ks=keywordsOf($("jobText").value);
  if(!ks.length){kw.innerHTML=`<p class="hint">${esc(t("atsKwEmpty"))}</p>`;return}
  const have=new Set(toks(cvPlain(d)).map(stem));
  const f=ks.filter(k=>have.has(k.s)), m=ks.filter(k=>!have.has(k.s));
  const chips=(l,c)=>l.map(k=>`<span class="kw-chip ${c}">${esc(k.w)}</span>`).join("");
  kw.innerHTML=`<div class="kw-sum">${esc(t("atsKwSummary",{f:f.length,n:ks.length}))}</div>`
    +(m.length?`<div class="kw-h">${esc(t("atsMissing",{n:m.length}))}</div><div class="kw-chips">${chips(m,"no")}</div>`:"")
    +(f.length?`<div class="kw-h">${esc(t("atsFound",{n:f.length}))}</div><div class="kw-chips">${chips(f,"ok")}</div>`:"");
}
$("jobText").addEventListener("input",e=>{
  currentData.job_description=e.target.value;
  renderAts();
  if(typeof histSched==="function")histSched();
});

