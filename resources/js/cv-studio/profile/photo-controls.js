$("btnPhoto").onclick=()=>$("photoFile").click();
$("photoFile").addEventListener("change",e=>{
  const f=e.target.files&&e.target.files[0]; e.target.value="";
  if(!f)return;
  if(!/^image\//.test(f.type)){showToast(t("err.imageType"),3500);return}
  const fr=new FileReader();
  fr.onerror=()=>showToast(t("err.readFile"),3500);
  fr.onload=()=>{
    const img=new Image();
    img.onerror=()=>showToast(t("err.badImage"),3500);
    img.onload=()=>{
      const M=700,r=Math.min(1,M/Math.max(img.naturalWidth,img.naturalHeight));
      const c=document.createElement("canvas");c.width=Math.max(1,Math.round(img.naturalWidth*r));c.height=Math.max(1,Math.round(img.naturalHeight*r));
      const x=c.getContext("2d");x.fillStyle="#ffffff";x.fillRect(0,0,c.width,c.height);x.drawImage(img,0,0,c.width,c.height);
      photoData=c.toDataURL("image/jpeg",.9);
      currentData.hide=arr(currentData.hide).filter(h=>h!=="avatar");
      refresh(true);setStatus(t("st.photoAdded"),false);
    };
    img.src=fr.result;
  };
  fr.readAsDataURL(f);
});
$("btnPhotoDel").onclick=()=>{photoData="";currentData.avatarUrl="";refresh(true);setStatus(t("st.photoRemoved"),false)};
$("photoUrl").addEventListener("input",e=>{
  const v=e.target.value.trim();
  currentData.avatarUrl=v;
  if(v){photoData="";currentData.hide=arr(currentData.hide).filter(h=>h!=="avatar")}
  refresh(true);
});
$("headPhoto").onclick=()=>{
  if(!photoSrc(currentData)){$("photoFile").click();return}
  setView("set");
  setSettingsCategory("layout");
  const card=$("cardPhoto");card.open=true;
  setTimeout(()=>card.scrollIntoView({behavior:"smooth",block:"start"}),520);
};
$("avatarShape").addEventListener("change",e=>{currentData.avatarShape=e.target.value;refresh(true)});
$("avatarSide").addEventListener("change",e=>{currentData.avatarSide=e.target.value;refresh(true)});
$("avSize").addEventListener("input",e=>{currentData.avatarSize=+e.target.value;refresh(true)});
$("avZoom").addEventListener("input",e=>{currentData.avatarZoom=+e.target.value;refresh(true)});
$("avPos").addEventListener("input",e=>{currentData.avatarPos=+e.target.value;refresh(true)});
$("avEdge").addEventListener("input",e=>{currentData.avatarEdge=+e.target.value;refresh(true)});
$("avGap").addEventListener("input",e=>{currentData.avatarGap=+e.target.value;refresh(true)});
$("btnAvReset").onclick=()=>{["avatarShape","avatarSide","avatarSize","avatarZoom","avatarPos","avatarEdge","avatarGap"].forEach(k=>delete currentData[k]);refresh(true);setStatus(t("st.photoReset"),false)};
if(document.fonts&&document.fonts.ready)document.fonts.ready.then(updatePreviewLayout);

