const SHORT_KIND = {
  fr:{cv:"CV",letter:"Lettre",both:"CV-Lettre"},
  en:{cv:"CV",letter:"Letter",both:"CV-Letter"},
  it:{cv:"CV",letter:"Lettera",both:"CV-Lettera"}
};
const titleParts = d => [FIXED.fullName, companyOf(d) || positionOf(d), kindOf(d)].filter(has);
const docTitle = d => titleParts(d).join(" – ");
const slug = s => String(s).normalize("NFD").replace(/[\u0300-\u036f]/g,"").replace(/[^\w\s-]/g,"").trim().replace(/\s+/g,"-");
const fileKey = () => pdfScope==="both" ? "fileBoth" : pdfScope==="letter" ? "fileLetter" : "fileCv";
const cleanFile = s => String(s||"").normalize("NFD").replace(/[\u0300-\u036f]/g,"").replace(/[\\\/:*?"<>|]+/g,"").replace(/\.pdf$/i,"").trim().replace(/\s+/g,"-");
const autoBase = d => withMode(scopeMode(), () =>
  [FIXED.fullName, companyOf(d) || positionOf(d), SHORT_KIND[cvLang(d)][pdfScope]]
    .map(slug).filter(Boolean).join("_")
);
const fileBase = d => cleanFile(d[fileKey()]) || autoBase(d);
function renderLetter(d){
  const l=letterDef(d), L=Lc(d), c=contactObj(d);
  const dt=has(l.date)?l.date:new Date().toLocaleDateString(L.loc,{day:"numeric",month:"long",year:"numeric"});
  const city=has(l.city)?l.city:cval(c.location);
  const co=has(l.company)?l.company:cval(d.company);
  const paras=String(l.body||"").split(/\n\s*\n/).filter(has).map(p=>`<p>${esc(p.trim()).replace(/\n/g,"<br>")}</p>`).join("");
  const rec=[[l.recipient,""],[co,"rc"],[l.address,""]].filter(x=>has(x[0])).map(x=>`<div${x[1]?` class="${x[1]}"`:""}>${esc(x[0])}</div>`).join("");
  const from=contactPairs(d).map(x=>`<div>${contactHtml(x[1])}</div>`).join("");
  return `<div class="letter"><div class="lt-from"><strong class="lt-name">${esc(FIXED.fullName)}</strong><div class="lt-contacts">${from}</div></div>
  ${rec?`<div class="lt-rec">${rec}</div>`:""}
  <div class="lt-date">${esc(L.ltDate(city,dt))}</div>
  ${has(l.subject)?`<div class="lt-subj"><strong>${esc(L.ltSubject)} : ${esc(l.subject)}</strong></div>`:""}
  <div class="lt-body"><p>${esc(has(l.greeting)?l.greeting:L.ltGreeting)}</p>${paras}<p>${esc(has(l.closing)?l.closing:L.ltClosing)}</p></div>
  <div class="lt-sign"><div class="lt-sign-space"></div><strong>${esc(has(l.signature)?l.signature:FIXED.fullName)}</strong></div></div>`;
}
const RENDERERS = {pdf:renderSingle,bold:renderSingle,classic:renderSingle,minimal:renderSingle,ats:renderSingle,editorial:renderSingle,compact:renderSingle,sidebar:renderSidebar,modern:renderModern};
const bodyHtml = d => docMode==="letter" ? renderLetter(d) : RENDERERS[themeOf(d)](d);


function renderCV(d){
  const html = bodyHtml(d);
  preview.className = "page" + clsOf(d);
  preview.style.cssText = vars(d);
  return html;
}
function documentStyles(){
  return studio.documentStyles.map(styles=>`<style>${styles}</style>`).join("\n");
}
function buildStandaloneHtml(d, forPdf){
  return `<!DOCTYPE html>
<html lang="${cvLang(d)}"><head><meta charset="UTF-8"><title>${esc(docTitle(d))}</title>
<link rel="icon" type="image/svg+xml" href="${faviconUrl(accentOf(d))}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Lato:wght@400;700;900&family=Poppins:wght@400;500;600;700;800&family=Source+Sans+3:wght@400;600;700;800&family=Merriweather:wght@400;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
${documentStyles()}
${forPdf ? `<style>html,body{margin:0;background:#fff}.page{box-shadow:none}</style>` : `<style>@page{size:A4;margin:0}body{margin:0;background:#e9ecef;display:flex;justify-content:center}.page{box-shadow:none}@media print{body{background:#fff}*{-webkit-print-color-adjust:exact;print-color-adjust:exact}}</style>`}
</head><body><div class="page${clsOf(d)}" style="${vars(d)}">${bodyHtml(d)}</div></body></html>`;
}