let urlPhotoCache={u:"",d:""};
async function pdfPhoto(){
  if(photoData)return photoData;
  const u=(currentData.avatarUrl||"").trim();
  if(!/^https?:\/\//i.test(u)||!show(currentData,"avatar"))return /^data:image\//i.test(u)?u:"";
  if(urlPhotoCache.u===u&&urlPhotoCache.d)return urlPhotoCache.d;
  try{
    const r=await fetch(u,{mode:"cors"});
    if(!r.ok)throw new Error("http");
    const b=await r.blob();
    const d=await new Promise((res,rej)=>{const f=new FileReader();f.onload=()=>res(f.result);f.onerror=rej;f.readAsDataURL(b)});
    urlPhotoCache={u,d};
    return d;
  }catch(e){showToast(t("st.pdfPhotoFail"),5500);return ""}
}

async function renderPdfPart(mode,photo){
  return withModeAsync(mode, async () => {
    const holder=document.createElement("iframe");
    holder.setAttribute("sandbox","allow-same-origin");
    holder.setAttribute("aria-hidden","true");
    holder.style.cssText=`position:fixed;left:-20000px;top:0;border:0;width:${Math.ceil(PDF_W*MM)}px;height:10px`;
    let html;
    pdfPhotoOverride=photo;
    try{ html=buildStandaloneHtml(currentData,true); }finally{ pdfPhotoOverride=null; }
    try{
      await new Promise((res,rej)=>{holder.onload=res;holder.onerror=rej;holder.srcdoc=html;document.body.appendChild(holder)});
      const doc=holder.contentDocument;
      if(doc.fonts&&doc.fonts.ready)await doc.fonts.ready;
      await Promise.all(Array.from(doc.images).map(i=>i.decode?i.decode().catch(()=>{}):Promise.resolve()));
      const k=fitPage(doc.querySelector(".page"),onePageOn());
      const Wn=Math.ceil(PAGE_W_PX/k);
      holder.style.width=Wn+"px";
      holder.style.height="10px";
      const H=Math.max(Math.ceil(doc.documentElement.scrollHeight),20);
      holder.style.height=H+"px";
      const layer=collectLayer(doc), atoms=collectAtoms(doc);
      const scale=Math.max(1,Math.min(3,45000/H));
      const canvas=await window.html2canvas(doc.documentElement,{scale,backgroundColor:"#ffffff",width:Wn,height:H,windowWidth:Wn,windowHeight:H,useCORS:true,logging:false});
      const mmPerCss=PDF_W/Wn, pageCss=PDF_H/mmPerCss;
      const cuts=pageCuts(atoms,H,pageCss,styleOf(currentData).margin*MM*.6);
      return {canvas,layer,cuts,scale,mmPerCss,pageCss};
    }finally{
      if(holder.parentNode)holder.parentNode.removeChild(holder);
    }
  });
}

async function exportPdf(){
  const button=$("btnPdf");
  if(typeof blockIfContactIncomplete==="function"&&blockIfContactIncomplete())return;
  button.disabled=true;
  setStatus(t("st.pdfBuilding"),false);
  try{
    if(!window.html2canvas||!window.jspdf)throw new Error(t("st.pdfLibs"));
    const modes=pdfScope==="both"?["cv","letter"]:[scopeMode()];
    if(modes.includes("letter")&&!currentData.letter)currentData.letter=clone(LETTER_TPL[cvLang(currentData)]);
    const photo=modes.includes("cv")?await pdfPhoto():"";
    const parts=[];
    for(const mode of modes)parts.push(await renderPdfPart(mode,photo));
    const pdf=new window.jspdf.jsPDF({unit:"mm",format:[PDF_W,PDF_H],orientation:"portrait",compress:true});
    pdf.setProperties({title:withMode(scopeMode(),()=>docTitle(currentData)),author:FIXED.fullName});
    const layer={words:[],links:[]};
    let pageCount=0;
    parts.forEach(part=>{
      const {canvas,cuts,scale,pageCss,mmPerCss}=part;
      const pageWidth=canvas.width, pageHeight=Math.round(pageCss*scale);
      for(let i=0;i<cuts.length-1;i++){
        const sourceTop=Math.round(cuts[i]*scale);
        const sliceHeight=Math.max(1,Math.min(pageHeight,canvas.height-sourceTop,Math.round((cuts[i+1]-cuts[i])*scale)));
        const page=document.createElement("canvas");
        page.width=pageWidth;
        page.height=pageHeight;
        const context=page.getContext("2d");
        context.fillStyle="#ffffff";
        context.fillRect(0,0,pageWidth,pageHeight);
        context.drawImage(canvas,0,sourceTop,pageWidth,sliceHeight,0,0,pageWidth,sliceHeight);
        if(sliceHeight<pageHeight)context.drawImage(canvas,0,sourceTop+sliceHeight-1,pageWidth,1,0,sliceHeight,pageWidth,pageHeight-sliceHeight);
        if(pageCount++)pdf.addPage([PDF_W,PDF_H],"portrait");
        pdf.addImage(page.toDataURL("image/jpeg",.95),"JPEG",0,0,PDF_W,PDF_H,undefined,"FAST");
        addLayer(pdf,part.layer,mmPerCss,cuts[i],cuts[i+1]);
      }
      layer.words.push(...part.layer.words);
      layer.links.push(...part.layer.links);
    });
    const pageLabel=pageCount+" "+t(pageCount>1?"pageMany":"pageOne");
    const name=fileBase(currentData)+".pdf", blob=pdf.output("blob");
    await persistNow();
    if(!studio.exportUrl)throw new Error(t("st.pdfSaveFail"));
    const previewPart=parts[0];
    let previewCanvas=null;
    if(previewPart?.canvas){
      const source=previewPart.canvas;
      const sourceTop=Math.round(previewPart.cuts[0]*previewPart.scale);
      const sourceBottom=Math.max(sourceTop+1,Math.round((previewPart.cuts[1]||previewPart.cuts[0]+source.height/previewPart.scale)*previewPart.scale));
      const sliceHeight=Math.min(source.height-sourceTop,sourceBottom-sourceTop);
      previewCanvas=document.createElement("canvas");
      previewCanvas.width=source.width;
      previewCanvas.height=sliceHeight;
      const context=previewCanvas.getContext("2d");
      context.imageSmoothingEnabled=true;
      context.imageSmoothingQuality="high";
      context.fillStyle="#ffffff";
      context.fillRect(0,0,previewCanvas.width,previewCanvas.height);
      context.drawImage(source,0,sourceTop,source.width,sliceHeight,0,0,source.width,sliceHeight);
    }
    const previewBlob=previewCanvas?await new Promise(resolve=>previewCanvas.toBlob(resolve,"image/png")):null;
    if(!previewBlob)throw new Error(t("st.previewSaveFail"));
    const form=new FormData();
    form.set("data",JSON.stringify(lite(currentData)));
    form.set("pdf",new File([blob],name,{type:"application/pdf"}));
    form.set("preview",new File([previewBlob],"preview.png",{type:"image/png"}));
    const savedResponse=await fetch(studio.exportUrl,{
      method:"POST",
      headers:{
        "Accept":"application/json",
        "X-CSRF-TOKEN":studio.token
      },
      body:form
    });
    if(!savedResponse.ok)throw new Error(t("st.cvSaveFail"));
    const saved=await savedResponse.json();
    const downloadResponse=await fetch(saved.pdfUrl,{headers:{"Accept":"application/pdf"}});
    if(!downloadResponse.ok||downloadResponse.headers.get("content-type")?.split(";")[0]!=="application/pdf")throw new Error(t("st.pdfDownloadFail"));
    const downloadedBlob=await downloadResponse.blob();
    if(await downloadedBlob.slice(0,5).text()!=="%PDF-")throw new Error(t("st.pdfDownloadFail"));
    const link=document.createElement("a");
    link.href=URL.createObjectURL(downloadedBlob);
    link.download=name;
    link.style.display="none";
    document.body.appendChild(link);
    link.click();
    link.remove();
    setTimeout(()=>URL.revokeObjectURL(link.href),4000);
    setStatus(t("st.pdfReady",{n:name,p:pageLabel}),false);
    verifyPdfText(downloadedBlob,layer).then(report=>reportVerification(name,pageLabel,report)).catch(()=>setStatus(t("st.pdfVerifyOff",{n:name,p:pageLabel}),false));
  }catch(err){
    const message=err&&err.message?err.message:t("st.pdfFail");
    setStatus("❌ "+message,true);
    showToast("❌ "+message,4000);
  }finally{
    pdfPhotoOverride=null;
    button.disabled=false;
  }
}
$("btnPdf").onclick=exportPdf;
$("docTitleInput").addEventListener("input",e=>{currentData[fileKey()]=e.target.value;refresh(true)});
$("docTitleInput").addEventListener("blur",()=>{$("docTitleInput").value=fileBase(currentData)});
$("btnTitleAuto").onclick=()=>{delete currentData[fileKey()];refresh(true)};

