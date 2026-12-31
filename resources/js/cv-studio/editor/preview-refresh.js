function refresh(writeJson){
  preview.innerHTML=renderCV(currentData);
  updatePreviewLayout();
  $("onePage").checked=currentData.onePage!==false;
  $("showUrls").checked=!!currentData.showUrls;
  document.querySelectorAll("#docSw .lang-btn").forEach(b=>b.classList.toggle("on",b.dataset.doc===docMode));
  document.querySelectorAll("#scopeSw .lang-btn").forEach(b=>b.classList.toggle("on",b.dataset.scope===pdfScope));
  const ti=$("docTitleInput");
  if(document.activeElement!==ti)ti.value=fileBase(currentData);
  $("docTitleBar").title=t("docTitleHint");
  document.title=fileBase(currentData);
  const src=photoSrc(currentData);
  $("photoThumb").innerHTML=src?`<img src="${esc(src)}" alt="" referrerpolicy="no-referrer" style="${imgStyle(currentData)}">`:`<span>${esc(t("photoNone"))}</span>`;
  $("headPhoto").innerHTML=src?`<img src="${esc(src)}" alt="" referrerpolicy="no-referrer" style="width:100%;height:100%;object-fit:cover">`:CAMERA_SVG;
  $("btnPhotoDel").disabled=!src;
  const pu=$("photoUrl");
  if(document.activeElement!==pu)pu.value=/^data:/i.test(currentData.avatarUrl||"")?"":(currentData.avatarUrl||"");
  $("avatarShape").value=currentData.avatarShape==="square"?"square":"round";
  $("avatarSide").value=currentData.avatarSide==="left"?"left":"right";
  $("avSize").value=Math.round(avkOf(currentData)*100);$("vAvSize").textContent=Math.round(avkOf(currentData)*100)+" %";
  $("avZoom").value=zoomOf(currentData);$("vAvZoom").textContent=zoomOf(currentData)+" %";
  $("avPos").value=posOf(currentData);$("vPos").textContent=posOf(currentData)+" %";
  const ed=numOr(currentData.avatarEdge,styleOf(currentData).margin), gp=numOr(currentData.avatarGap,3);
  $("avEdge").value=ed;$("vAvEdge").textContent=ed+" mm";$("avGap").value=gp;$("vAvGap").textContent=gp+" mm";
  if(writeJson){currentData=ensureSchema(currentData);setJson(JSON.stringify(currentData,null,2));}
  const s=styleOf(currentData);
  CTRL.forEach(([id,k])=>{$(id).value=s[k]});
  $("accentInput").value=accentOf(currentData);
  const lc=v=>String(v||"").toLowerCase();
  document.querySelectorAll("#palettes .pal").forEach(b=>b.classList.toggle("on",lc(b.dataset.a)===lc(accentOf(currentData))&&lc(b.dataset.b)===lc(s.band)));
  document.querySelectorAll("#textPalettes .pal").forEach(b=>b.classList.toggle("on",lc(b.dataset.i)===lc(s.ink)&&lc(b.dataset.t)===lc(s.text)));
  $("vSize").textContent=s.size+" px";$("vSpace").textContent="×"+Number(s.space).toFixed(2);$("vMargin").textContent=s.margin+" mm";
  $("cvLangSel").value=cvLang(currentData);
  buildChecks();
  buildOrder();
  document.querySelectorAll("#themePicker .theme-btn").forEach(b=>b.classList.toggle("active",b.dataset.theme===themeOf(currentData)));
  document.querySelectorAll("#letterPicker .theme-btn").forEach(b=>b.classList.toggle("active",b.dataset.ld===letterDesignOf(currentData)));
  document.querySelectorAll("[data-for]").forEach(el=>{el.hidden=el.dataset.for!==docMode});
  if(typeof setSettingsCategory==="function"){
    setSettingsCategory(activeSettingsCategory);
  }
  scheduleThumbs();
  $("favicon").href=faviconUrl(accentOf(currentData));
  updateFoldLabels();
  renderAts();
  histSched();
}

