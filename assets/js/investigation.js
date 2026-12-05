// Public puzzle DTOs contain no solution. Shared by game and Studio.
const el=(tag,text='',cls='')=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const btn=(label,fn)=>{const b=el('button',label);b.type='button';b.addEventListener('click',fn);return b;};
const assignment=t=>['classify','perspective','match'].includes(t);
const titles={pair:'Belege kombinieren',sequence:'Zeitlinie',classify:'Einordnung',perspective:'Perspektivwechsel',match:'Zuordnung',hypothesis:'Hypothesen prüfen'};
export function challengeCard(p,onSubmit,{busy=false,draft={}}={}){
  const c=p.challenge,box=el('section','','investigation-card');box.dataset.puzzle=p.id;
  box.append(el('p',titles[c.type]||'Untersuchung','eyebrow'),el('h3',p.label),el('p',c.prompt));
  const controls=el('div','','investigation-items'),summary=el('p','','investigation-selection');
  const selectMode=assignment(c.type);
  if(selectMode){draft.mapping??={};}
  else {draft.selected??=[];draft.selected=draft.selected.filter(k=>Object.hasOwn(c.items,k));}
  const submit=btn('Ergebnis prüfen',()=>onSubmit(JSON.stringify({puzzle:p.id,answer:selectMode?draft.mapping:draft.selected})));submit.className='primary investigation-submit';
  function ready(){return selectMode?Object.keys(c.items).every(k=>Object.hasOwn(c.options,draft.mapping[k])):draft.selected.length===c.count;}
  function redraw(){
    controls.replaceChildren();
    if(selectMode){
      for(const [id,title] of Object.entries(c.items)){
        const label=el('label',title,'investigation-assignment'),s=document.createElement('select');s.dataset.item=id;s.disabled=busy;
        const placeholder=el('option','Zuordnung wählen');placeholder.value='';s.append(placeholder);
        for(const [key,value] of Object.entries(c.options)){const o=el('option',value);o.value=key;s.append(o);}
        s.value=draft.mapping[id]||'';s.addEventListener('change',()=>{if(s.value)draft.mapping[id]=s.value;else delete draft.mapping[id];submit.disabled=busy||!ready();summary.textContent=Object.keys(draft.mapping).length+' / '+Object.keys(c.items).length+' zugeordnet';});label.append(s);controls.append(label);
      }
      summary.textContent=Object.keys(draft.mapping).length+' / '+Object.keys(c.items).length+' zugeordnet';
    }else{
      for(const [id,title] of Object.entries(c.items)){
        const position=draft.selected.indexOf(id);
        const label=(position>=0?(c.type==='sequence'?String(position+1)+'. ':'✓ · '):'')+title;
        const b=btn(label,()=>{const i=draft.selected.indexOf(id);if(i>=0)draft.selected.splice(i,1);else if(draft.selected.length<c.count)draft.selected.push(id);redraw();controls.querySelector('[data-item="'+id+'"]')?.focus();});
        b.dataset.item=id;b.className='investigation-option';b.setAttribute('aria-pressed',String(position>=0));b.disabled=busy||(position<0&&draft.selected.length>=c.count);controls.append(b);
      }
      summary.textContent=c.type==='sequence'?(draft.selected.length?'Zeitlinie: '+draft.selected.map(k=>c.items[k]).join(' → '):'Wähle die Ereignisse in zeitlicher Reihenfolge.'):'Ausgewählt: '+draft.selected.length+' / '+c.count;
    }
    submit.disabled=busy||!ready();
  }
  redraw();summary.setAttribute('aria-live','polite');
  const hint=el('details','','investigation-hint');hint.append(el('summary','Kleiner Hinweis'),el('p',c.hint));
  const clear=btn('Auswahl zurücksetzen',()=>{draft.selected=[];draft.mapping={};redraw();});clear.disabled=busy;clear.className='quiet';
  box.append(controls,summary,hint,submit,clear);return box;
}
export function comparisonCard(clues,onCompare,busy=false){
  const box=el('section','','comparison-card');box.append(el('h3','Fundstücke vergleichen'),el('p','Wähle zwei entdeckte Hinweise. Eine Verbindung eröffnet eine Perspektive, keine gesicherte Aussage über Absichten.','small muted'));
  const selects=[];
  for(const label of ['Erster Hinweis','Zweiter Hinweis']){
    const wrap=el('label',label),s=document.createElement('select'),none=el('option','Hinweis auswählen');none.value='';s.append(none);
    for(const c of clues){const o=el('option',c.title);o.value=c.id;s.append(o);}
    s.disabled=busy;wrap.append(s);box.append(wrap);selects.push(s);
  }
  const go=btn('Zusammenhang untersuchen',()=>onCompare(selects.map(s=>s.value).join(':')));go.disabled=true;
  const update=()=>go.disabled=busy||!selects[0].value||!selects[1].value||selects[0].value===selects[1].value;
  selects.forEach(s=>s.addEventListener('change',update));box.append(go);return box;
}
