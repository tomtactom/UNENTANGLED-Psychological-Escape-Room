import {challengeCard} from './investigation.js?v=0.9.0';
const el=(tag,text='',cls='')=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const btn=(label,fn,busy=false)=>{const b=el('button',label,'quiet');b.type='button';b.disabled=busy;b.addEventListener('click',fn);return b;};
export function renderNarrative(root,n,busy,action,draft={}){
 root.replaceChildren();root.hidden=!n;if(!n)return;
 const header=el('div','','story-heading');header.append(el('p',n.act.toUpperCase(),'eyebrow'),el('h2',n.title),el('p',n.question,'story-question'));
 root.append(header,el('p',n.intro,'story-intro'));
 const progress=document.createElement('progress');progress.max=n.total;progress.value=n.found;progress.setAttribute('aria-label','Historische Fundstücke');
 root.append(el('p',n.found+' / '+n.total+' historische Fundstücke','small muted'),progress);
 if(n.fragments.length){
  const folio=el('details','','story-folio');folio.append(el('summary','Historische Fundstücke · '+n.found));
  for(const item of n.fragments){const card=el('article','','story-fragment');card.append(el('p',item.room,'eyebrow'),el('h3',item.title),el('p',item.text));folio.append(card);}root.append(folio);
 }
 if(n.characters.length){
  const people=el('details','','story-people');people.append(el('summary','Die Menschen im Haus'));
  for(const p of n.characters){const card=el('article','','story-person'),body=el('div');body.append(el('h3',p.name),el('p',p.role,'eyebrow'),el('p',p.bio));if(p.detail)body.append(el('p',p.detail,'story-detail'));
   if(/^assets\/svg\/[a-zA-Z0-9_-]+\.svg$/.test(p.asset)){const img=document.createElement('img');img.src=p.asset;img.alt='';card.append(img);}card.append(body);people.append(card);
  }root.append(people);
 }
 if(!n.available)root.append(el('p','Die letzte Tür öffnet sich, wenn die historischen Spuren gefunden und das Archiv entschlüsselt sind. Gespräche dürfen auf jedem beliebigen Weg enden.','muted small'));
 else{
  const finale=el('section','','story-finale');const image=document.createElement('img');image.src='assets/svg/seventh-window.svg?v=0.9.0';image.alt='Sechs gerahmte Fensterbilder und ein siebter Rahmen';image.loading='lazy';
  finale.append(image,el('h3',n.finished?'Dein Nachklang':'Das letzte Zimmer'));
  if(n.challenge)finale.append(challengeCard({id:'finale',label:'Die Woche im Mai',challenge:n.challenge},id=>action('solve_finale',id),{busy,draft}));
  if(n.reveal)finale.append(el('p',n.reveal,'story-reveal'));
  if(n.choices.length){finale.append(el('p','Wie möchtest du diese Geschichte abschließen?'));for(const c of n.choices)finale.append(btn(c.label,()=>action('choose_epilogue',c.id),busy));}
  if(n.epilogue){const end=el('div','','story-epilogue');end.append(el('p','DEINE GESCHICHTE','eyebrow'),el('h3',n.epilogue.label),el('p',n.epilogue.text),el('p',n.epilogue.closing));const chronicle=el('details');chronicle.append(el('summary','Deine bisherigen Begegnungen'));for(const e of n.epilogue.encounters)chronicle.append(el('p',e.room+' · '+e.ending,'small'));end.append(chronicle);finale.append(end);}
  if(n.notice)finale.append(el('p',n.notice,'investigation-selection'));root.append(finale);
 }
}
export function renderStoryRoom(root,n,room){
 root.replaceChildren();root.hidden=!n?.arrival;if(!n?.arrival)return;
 root.append(el('p','EINE SPUR AUS DER VERGANGENHEIT','eyebrow'),el('p',n.arrival));
 for(const item of n.fragments.filter(f=>f.roomId===room)){const detail=el('details','','story-room-fragment');detail.append(el('summary','Entdecktes Fundstück: '+item.title),el('p',item.text));root.append(detail);}
}
