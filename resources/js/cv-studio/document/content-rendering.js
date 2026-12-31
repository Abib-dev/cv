function vars(d){
  const s = styleOf(d), a = accentOf(d);
  return `--accent:${a};--accent-light:${mix(a,.5)};--tint:${mix(a,.08)};--rule:${mix(a,.28)};--ink:${s.ink};--soft:${s.text};--band:${s.band};--band-text:${s.bandText};--bg:${s.bg};--link:${s.link};--font:${FONTS[s.font]||FONTS.Inter};--fs:${s.size};--sp:${s.space};--pad:${s.margin}mm;--avk:${avkOf(d)};${numOr(d.avatarEdge,null)!==null?`--ave:${numOr(d.avatarEdge,0)-s.margin}mm;`:""}${numOr(d.avatarGap,null)!==null?`--avg:${numOr(d.avatarGap,3)}mm;`:""}`;
}
function faviconUrl(a){
  const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'><rect width='64' height='64' rx='14' fill='${a}'/><rect x='15' y='10' width='34' height='44' rx='4' fill='#fff'/><circle cx='26' cy='24' r='5' fill='${a}'/><rect x='34' y='20' width='10' height='3' rx='1.5' fill='${a}'/><rect x='34' y='26' width='8' height='2.5' rx='1.2' fill='#b8c0c6'/><rect x='20' y='36' width='24' height='3' rx='1.5' fill='#b8c0c6'/><rect x='20' y='43' width='18' height='3' rx='1.5' fill='#b8c0c6'/></svg>`;
  return "data:image/svg+xml," + encodeURIComponent(svg);
}

const cval = v => String(v ?? "");
const CONTACT_EXTRA_LABELS = {
  fr:{name:"Nom",role:"Fonction",company:"Entreprise"},
  en:{name:"Name",role:"Role",company:"Company"},
  it:{name:"Nome",role:"Ruolo",company:"Azienda"}
};
const contactName = (k,lg) => { const m=CV_LABELS[lg]||CV_LABELS.fr, x=CONTACT_EXTRA_LABELS[lg]||CONTACT_EXTRA_LABELS.fr, numbered=k.match(/^(email|phone)_(\d+)$/); return k==="location"?m.city:k==="phone"?m.phone:k==="email"?m.email:k==="name"?x.name:k==="role"?x.role:k==="company"?x.company:numbered?`${numbered[1]==="email"?m.email:m.phone} ${numbered[2]}`:k.replace(/[_-]+/g," ").replace(/\b[a-z]/g,c=>c.toUpperCase()); };
const contactObj = d => (d.contact&&typeof d.contact==="object")?d.contact:{};
const contactPairs = d => { const c=contactObj(d), lg=cvLang(d); return show(d,"contact") ? Object.keys(c).filter(k=>show(d,"c:"+k)&&has(cval(c[k]))).map(k=>[contactName(k,lg),cval(c[k])]) : []; };
const contactHtml = v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v) ? `<a href="mailto:${esc(v)}">${esc(v)}</a>` : /^https?:\/\/\S+$/i.test(v) ? `<a href="${esc(v)}">${esc(v)}</a>` : /^\+?[\d][\d\s().-]{6,}$/.test(v) ? `<a href="tel:${esc(v.replace(/[^\d+]/g,""))}">${esc(v)}</a>` : esc(v);
const statsHtml = d => arr(d.stats).length ? `<div class="stats" data-f="stats">${d.stats.map(x=>`<div class="stat"><div class="stat-value">${esc(x.value)}</div><div class="stat-label">${esc(x.label)}</div></div>`).join("")}</div>` : "";
const shortUrl = u => String(u||"").replace(/^https?:\/\/(www\.)?/i,"").replace(/[?#].*$/,"").replace(/\/$/,"");
const linkTxt = (d,x) => esc(x.label) + (d.showUrls ? " · " + esc(shortUrl(x.url)) : "");
const linksInline = d => { const l=vis(d,"link:",d.links); return l.length ? `<div class="links-line" data-f="links">${l.map(x=>`<a href="${esc(x.url)}">${linkTxt(d,x)}</a>`).join("")}</div>` : ""; };
const tagsHtml = (d,e) => { const tags=arr(e.technologies??e.tags).filter(has); return tags.length ? `<div class="entry-tags"><span class="entry-tags-label">Stack :</span>${tags.map(esc).join(" · ")}</div>` : ""; };
const bulletsHtml = list => list.length ? `<ul class="bullets">${list.map(b=>`<li>${esc(b)}</li>`).join("")}</ul>` : "";
const expHtml = d => vis(d,"exp:",d.experience).map(e=>{
  const details=[e.org,e.location,e.employmentType].filter(has).map(esc).join(" · ");
  return `<div class="entry"><div class="entry-head"><div class="entry-title">${esc(e.title)}</div><div class="entry-date">${esc(e.date)}</div></div>${details?`<div class="entry-org">${details}</div>`:""}${bulletsHtml(arr(e.bullets))}${tagsHtml(d,e)}</div>`;
}).join("");
const projLink = (d,x) => has(x.url) ? `<a class="proj-link" href="${esc(x.url)}">${esc(has(x.linkLabel)?x.linkLabel:Lc(d).viewProject)}${d.showUrls?" · "+esc(shortUrl(x.url)):""}</a>` : "";
const projPoints = p => { const b=arr(p.bullets).filter(has); return b.length ? b : (has(p.desc) ? [p.desc] : []); };
const projHtml = d => vis(d,"proj:",d.projects).map(p=>{
  const dt=has(p.date)?`<div class="entry-date">${esc(p.date)}</div>`:"", lk=projLink(d,p);
  return `<div class="entry"><div class="entry-head proj-head"><div class="entry-title">${esc(p.name)}</div>${(dt||lk)?`<div class="proj-meta">${dt}${lk}</div>`:""}</div>${bulletsHtml(projPoints(p))}${tagsHtml(d,p)}</div>`;
}).join("");
const skillsHtml = d => vis(d,"skill:",d.skills).map(x=>`<div class="skill"><span class="skill-name">${esc(x.name)} :</span> <span class="skill-value">${esc(x.value)}</span></div>`).join("");
const formHtml = d => vis(d,"form:",d.formation).map(f=>{
  const period=[f.startDate,f.endDate].filter(has).join(" – ")||f.year;
  return `<div class="formation-entry">${has(period)?`<div class="formation-year">${esc(period)}</div>`:""}<div class="formation-title">${esc(f.title)}</div>${has(f.school)?`<div class="formation-school">${esc(f.school)}</div>`:""}</div>`;
}).join("");
const softHtml = d => { const s=vis(d,"soft:",d.softSkills).filter(has); return s.length ? `<p class="plain-line">${s.map(esc).join(" · ")}</p>` : ""; };
const softList = d => { const s=vis(d,"soft:",d.softSkills).filter(has); return s.length ? `<ul class="side-list">${s.map(x=>`<li>${esc(x)}</li>`).join("")}</ul>` : ""; };
const lvl = x => has(x.level) ? " · " + esc(x.level) : "";
const langHtml = d => vis(d,"lang:",d.languages).filter(x=>x&&has(x.name)).map(x=>`<div class="skill"><span class="skill-name">${esc(x.name)}</span><span class="skill-value">${lvl(x)}</span></div>`).join("");
const langSide = d => vis(d,"lang:",d.languages).filter(x=>x&&has(x.name)).map(x=>`<div class="side-item skill-inline"><strong>${esc(x.name)}</strong>${lvl(x)}</div>`).join("");
const certHtml = d => vis(d,"cert:",d.certifications).filter(x=>x&&has(x.title)).map(c=>`<div class="formation-entry">${has(c.year)?`<div class="formation-year">${esc(c.year)}</div>`:""}<div class="formation-title">${esc(c.title)}</div>${has(c.issuer)?`<div class="formation-school">${esc(c.issuer)}</div>`:""}</div>`).join("");
const dotLine = (d,p,l) => { const s=vis(d,p,l).filter(has); return s.length ? `<p class="plain-line">${s.map(esc).join(" · ")}</p>` : ""; };
const dotList = (d,p,l) => { const s=vis(d,p,l).filter(has); return s.length ? `<ul class="side-list">${s.map(x=>`<li>${esc(x)}</li>`).join("")}</ul>` : ""; };
const EXTRA_LABELS = {
  fr:{drivingLicense:"Permis",mobility:"Mobilité",workSchedule:"Disponibilité horaire"},
  en:{drivingLicense:"Driving licence",mobility:"Mobility",workSchedule:"Work schedule"},
  it:{drivingLicense:"Patente",mobility:"Mobilità",workSchedule:"Disponibilità oraria"}
};
const additionalInfo = d => {
  const labels=EXTRA_LABELS[cvLang(d)]||EXTRA_LABELS.fr;
  const values=arr(d.extra).filter(has);
  [["drivingLicense",d.drivingLicense],["mobility",d.mobility],["workSchedule",d.workSchedule]].forEach(([key,value])=>{
    if(!has(value)||values.some(item=>item.trim().toLowerCase()===value.trim().toLowerCase()))return;
    values.push(`${labels[key]} : ${value}`);
  });
  return values;
};
const profileHtml = d => has(d.profile) ? `<p class="profil-text">${esc(d.profile)}</p>` : "";
const sectionAttr = key => DEFAULT_ORDER.includes(key) ? ` data-sec="${key}"` : (key==="liens" ? ` data-f="links"` : "");
const sec = (d,key,title,body) => (body && show(d,key)) ? `<section class="section"${sectionAttr(key)}><div class="section-title">${esc(title)}</div>${body}</section>` : "";
const roleHtml = d => (has(d.role)&&show(d,"role"))?`<div class="role" data-f="identity">${esc(d.role)}</div>`:"";
const headerHtml = d => `<h1 data-f="identity">${esc(FIXED.fullName)}</h1>${roleHtml(d)}${(has(d.availability)&&show(d,"availability"))?`<div class="availability" data-f="identity">${esc(d.availability)}</div>`:""}`;
let photoData = "";
let pdfPhotoOverride = null;
const photoSrc = d => pdfPhotoOverride!==null ? pdfPhotoOverride : (photoData || ((has(d.avatarUrl)&&/^(https?:|data:image\/)/i.test(d.avatarUrl.trim())) ? d.avatarUrl.trim() : ""));
const posOf = d => { const v = Number(d.avatarPos); return (d.avatarPos === undefined || d.avatarPos === "" || !isFinite(v)) ? 30 : Math.max(0, Math.min(100, v)); };
const imgStyle = d => `object-position:50% ${posOf(d)}%;transform:scale(${zoomOf(d)/100});transform-origin:50% ${posOf(d)}%`;
const avatarHtml = d => (photoSrc(d) && show(d,"avatar")) ? `<div class="avatar${d.avatarShape==="square"?" sq":""}" data-f="photo"><img src="${esc(photoSrc(d))}" alt="" referrerpolicy="no-referrer" style="${imgStyle(d)}"></div>` : "";
const sideItems = pairs => pairs.map(x=>`<div class="side-item"><strong>${esc(x[0])}</strong>${contactHtml(x[1])}</div>`).join("");
const CAMERA_SVG = `<svg viewBox="0 0 24 24" fill="none" stroke="#e6ecef" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/></svg>`;

