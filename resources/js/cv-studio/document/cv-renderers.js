function renderSingle(d){
  const L=Lc(d), cl=contactPairs(d).map(x=>contactHtml(x[1])).join(" · ");
  const m={
    profil:sec(d,"profil",L.profile,profileHtml(d)),
    experience:sec(d,"experience",L.experience,expHtml(d)),
    projets:sec(d,"projets",L.projects,projHtml(d)),
    competences:sec(d,"competences",L.skills,skillsHtml(d)),
    formation:sec(d,"formation",L.education,formHtml(d)),
    certifs:sec(d,"certifs",L.certifications,certHtml(d)),
    langues:sec(d,"langues",L.languages,langHtml(d)),
    softskills:sec(d,"softskills",L.soft,softHtml(d)),
    loisirs:sec(d,"loisirs",L.interests,dotLine(d,"int:",d.interests)),
    infos:sec(d,"infos",L.extra,dotLine(d,"info:",additionalInfo(d)))
  };
  return `<div class="single"><header class="head"><div>${headerHtml(d)}${cl?`<div class="contact-line" data-f="contact">${cl}</div>`:""}${show(d,"liens")?linksInline(d):""}</div>${avatarHtml(d)}</header>
  ${show(d,"stats")?statsHtml(d):""}
  ${byOrder(d,m)}</div>`;
}
function renderSidebar(d){
  const L=Lc(d);
  const side = (key,label,body) => (body && show(d,key)) ? `<div class="side-block"${sectionAttr(key)}><div class="side-label">${esc(label)}</div>${body}</div>` : "";
  const l = vis(d,"link:",d.links), cp = contactPairs(d);
  const links = l.map(x=>`<a href="${esc(x.url)}">${linkTxt(d,x)}</a>`).join("");
  const skills = vis(d,"skill:",d.skills).map(s=>`<div class="side-item skill-inline"><strong>${esc(s.name)} :</strong> ${esc(s.value)}</div>`).join("");
  const M={profil:sec(d,"profil",L.profile,profileHtml(d)),experience:sec(d,"experience",L.experience,expHtml(d)),projets:sec(d,"projets",L.projects,projHtml(d))};
  const S={competences:side("competences",L.skills,skills),formation:side("formation",L.education,formHtml(d)),certifs:side("certifs",L.certifications,certHtml(d)),langues:side("langues",L.languages,langSide(d)),softskills:side("softskills",L.soft,softList(d)),loisirs:side("loisirs",L.interests,dotList(d,"int:",d.interests)),infos:side("infos",L.extra,dotList(d,"info:",additionalInfo(d)))};
  return `<div class="main-col"><header class="head">${headerHtml(d)}<div class="head-rule"></div></header>
    ${show(d,"stats")?statsHtml(d):""}${byOrder(d,M)}</div>
    <aside class="sidebar">${avatarHtml(d)}
    ${cp.length?`<div class="side-block" data-f="contact"><div class="side-label">${esc(L.contact)}</div>${sideItems(cp)}</div>`:""}
    ${side("liens",L.links,links?`<div class="side-links">${links}</div>`:"")}
    ${byOrder(d,S)}</aside>`;
}
function renderModern(d){
  const L=Lc(d);
  const l = vis(d,"link:",d.links), cp = contactPairs(d);
  const links = l.length ? `<div class="links-col">${l.map(x=>`<a href="${esc(x.url)}">${linkTxt(d,x)}</a>`).join("")}</div>` : "";
  const skills = vis(d,"skill:",d.skills).map(s=>`<div class="side-item"><strong>${esc(s.name)}</strong>${esc(s.value)}</div>`).join("");
  const M={profil:sec(d,"profil",L.profile,profileHtml(d)),experience:sec(d,"experience",L.experience,expHtml(d)),projets:sec(d,"projets",L.projects,projHtml(d))};
  const S={competences:sec(d,"competences",L.skills,skills),formation:sec(d,"formation",L.education,formHtml(d)),certifs:sec(d,"certifs",L.certifications,certHtml(d)),langues:sec(d,"langues",L.languages,langSide(d)),softskills:sec(d,"softskills",L.soft,softList(d)),loisirs:sec(d,"loisirs",L.interests,dotList(d,"int:",d.interests)),infos:sec(d,"infos",L.extra,dotList(d,"info:",additionalInfo(d)))};
  return `<header class="m-head"><div class="m-top"><div>${headerHtml(d)}</div>${avatarHtml(d)}</div>${show(d,"stats")?statsHtml(d):""}</header>
    <main class="main">${byOrder(d,M)}</main>
    <aside class="aside">${cp.length?`<section class="section" data-f="contact"><div class="section-title">${esc(L.contact)}</div>${sideItems(cp)}</section>`:""}${sec(d,"liens",L.links,links)}${byOrder(d,S)}</aside>`;
}
const letterDef = d => Object.assign({recipient:"",company:"",address:"",city:"",date:"",subject:"",greeting:"",body:"",closing:"",signature:""}, d.letter||{});
const realCo = v => (has(v)&&!/^\s*\[.*\]\s*$/.test(v)) ? v.trim() : "";
const companyOf = d => (docMode==="letter"&&realCo(letterDef(d).company)) || realCo(d.company);
const positionOf = d => realCo(d.position) || realCo(String(d.role||"").split("·")[0]);
const kindOf = d => docMode==="letter" ? Lc(d).ltDoc : Lc(d).title;
