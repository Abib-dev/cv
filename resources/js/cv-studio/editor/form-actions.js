formEl.addEventListener("click",e=>{
  const b=e.target.closest("button[data-act]"); if(!b)return;
  if(b.dataset.act==="ok"){
    histPush();persist();
    const inp=b.closest(".fe-in").querySelector("[data-p]");
    if(inp)dirtyPaths.delete(inp.dataset.p);
    b.classList.remove("dirty");setStatus(t("st.fieldSaved"),false);
    return;
  }
  if(b.dataset.act==="add-db-skill"){
    const skill=$("dbSkillSelect")?.value.trim();
    if(!skill)return;
    if(!Array.isArray(currentData.skills))currentData.skills=[];
    const category=t("f.dbSkillCategory").trim().toLowerCase();
    let index=currentData.skills.findIndex(item=>item&&typeof item==="object"&&!Array.isArray(item)&&String(item.name??"").trim().toLowerCase()===category);
    if(index===-1){
      index=currentData.skills.length;
      currentData.skills.push({name:t("f.dbSkillCategory"),value:skill});
    }else{
      const entry=currentData.skills[index],values=String(entry.value??"").split(",").map(value=>value.trim()).filter(Boolean);
      if(values.some(value=>value.toLowerCase()===skill.toLowerCase()))return;
      entry.value=[...values,skill].join(", ");
    }
    buildForm();refresh(true);
    const valueField=formEl.querySelector(`[data-p="skills.${index}.value"]`);
    if(valueField){
      dirtyPaths.add(valueField.dataset.p);
      valueField.closest(".fe-in").querySelector(".fe-ok").classList.add("dirty");
    }
    return;
  }
  if(b.dataset.act==="apply-db-option"){
    const section=b.dataset.dbSection;
    const selectedValue=$(`dbSelect-${section}`)?.value;
    if(!selectedValue)return;
    const selected=Number(selectedValue);
    const option=databaseSuggestions[section]?.[selected];
    if(!option)return;
    if(section==="identity"){
      Object.assign(currentData,option.value);
    }else if(section==="contact"){
      currentData.contact={...(currentData.contact||{}),...option.value};
    }else if(section==="profile"){
      currentData.profile=option.value;
    }else{
      if(!Array.isArray(currentData[section]))currentData[section]=[];
      if(currentData[section].some(item=>JSON.stringify(item)===JSON.stringify(option.value)))return;
      currentData[section].push(clone(option.value));
    }
    buildForm();refresh(true);return;
  }
  if(b.dataset.act==="addc"||b.dataset.act==="delc"){
    if(!currentData.contact||typeof currentData.contact!=="object")currentData.contact={};
    if(b.dataset.act==="delc"){const k=b.dataset.k;delete currentData.contact[k];dirtyPaths.delete("contact."+k);currentData.hide=arr(currentData.hide).filter(h=>h!=="c:"+k);buildForm();refresh(true);return}
    const k=$("newContactKey").value.replace(/[.\s]+/g," ").trim();
    if(!k){showToast(t("err.contactName"),2500);return}
    if(k in currentData.contact){showToast(t("err.contactExists"),2500);return}
    currentData.contact[k]="";dirtyPaths.add("contact."+k);buildForm();refresh(true);
    const f=[...formEl.querySelectorAll("[data-p]")].find(i=>i.dataset.p==="contact."+k);if(f)f.focus();
    return;
  }
  const key=b.dataset.l,L=LISTS[key]; if(!L)return;
  if(!Array.isArray(currentData[key]))currentData[key]=[];
  if(b.dataset.act==="mv"){
    const i=+b.dataset.i,j=i+ +b.dataset.d,A=currentData[key];
    if(j<0||j>=A.length)return;
    [A[i],A[j]]=[A[j],A[i]];if(L.h)swapHide(L.h,i,j);
    dirtyPaths.clear();buildForm();refresh(true);return;
  }
  const isAdd=b.dataset.act==="add", g=(b.closest(".fe-sec")||{dataset:{}}).dataset.g;
  if(isAdd)currentData[key].push(L.t());
  else{const i=+b.dataset.i;currentData[key].splice(i,1);if(L.h)dropHide(L.h,i);dirtyPaths.clear()}
  buildForm();refresh(true);
  if(isAdd){
    const last=formEl.querySelector(`.fe-sec[data-g="${g}"]`);
    const item=last&&[...last.querySelectorAll(".fe-item")].pop();
    if(item)item.querySelectorAll("[data-p]").forEach(x=>{dirtyPaths.add(x.dataset.p);const ok=x.closest(".fe-in").querySelector(".fe-ok");if(ok)ok.classList.add("dirty")});
  }
});
formEl.addEventListener("toggle",e=>{
  const g=e.target.dataset&&e.target.dataset.g; if(!g)return;
  e.target.open?openForm.add(g):openForm.delete(g);
},true);

