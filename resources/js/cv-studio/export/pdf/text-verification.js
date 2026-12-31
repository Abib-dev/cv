function loadPdfJs(){
  if(window.pdfjsLib)return Promise.resolve(window.pdfjsLib);
  return new Promise((resolve,reject)=>{
    const script=document.createElement("script");
    script.src=PDFJS_URL;
    script.onload=()=>{window.pdfjsLib.GlobalWorkerOptions.workerSrc=PDFJS_WORKER_URL;resolve(window.pdfjsLib)};
    script.onerror=()=>reject(new Error("pdfjs"));
    document.head.appendChild(script);
  });
}

async function extractPdfWords(blob){
  const lib=await loadPdfJs();
  const pdf=await lib.getDocument({data:await blob.arrayBuffer()}).promise;
  const words=[];
  for(let n=1;n<=pdf.numPages;n++){
    const content=await (await pdf.getPage(n)).getTextContent();
    content.items.forEach(item=>words.push(...item.str.split(/\s+/).filter(Boolean)));
  }
  return words;
}

async function verifyPdfText(blob,layer){
  const expected=layer.words.map(w=>normWord(w.raw)).filter(Boolean);
  const actual=(await extractPdfWords(blob)).map(normWord).filter(Boolean);
  const missing=wordDiff(expected,actual);
  const order=expected.length?lcsLength(expected,actual)/expected.length:1;
  return {total:expected.length,missing,order};
}

function reportVerification(name,pages,report){
  const order=Math.round(report.order*100);
  if(!report.missing.length&&report.order>=MIN_ORDER_RATIO){
    setStatus(t("st.pdfVerified",{n:name,p:pages,w:report.total,o:order}),false);
    return;
  }
  const sample=[...new Set(report.missing)].slice(0,5).join(", ");
  const message=t("st.pdfVerifyWarn",{n:report.missing.length,l:sample||"–",o:order});
  setStatus(message,true);
  showToast(message,6000);
}

