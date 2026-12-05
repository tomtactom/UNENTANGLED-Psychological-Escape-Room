// Shared adventure renderer: no secrets, only server-provided state.
const el=(tag,text='',cls='')=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const btn=(label,fn,cls='quiet',disabled=false)=>{const b=el('button',label,cls);b.type='button';b.disabled=disabled;b.addEventListener('click',fn);return b;};
const asset=v=>typeof v==='string'&&/^assets\/svg\/[a-zA-Z0-9_-]+\.svg$/.test(v);
function img(src,alt=''){const i=document.createElement('img');if(asset(src))i.src=src;i.alt=alt;return i;}
function details(title,...children){const d=el('details');d.append(el('summary',title),...children);return d;}
const names={drawing:'Deine Zeichnung ausstellen',mystery:'Den Transport rekonstruieren',frame:'Den siebten Rahmen einsetzen'};
export function renderMystery(root,s,action,ui={selected:'',target:'',actor:'',tab:'inventory',markers:true,option:'',proof:[]},busy=false,refresh=()=>{}){
 if(!s)return;
 if(!s.inventory.some(i=>i.id===ui.selected))ui.selected='';ui.proof=ui.proof.filter(id=>s.evidence.some(e=>e.id===id));
 if(!s.objects.some(o=>o.id===ui.target))ui.target='';
 if(!s.actors.some(a=>a.id===ui.actor))ui.actor='';
 const active=document.activeElement,focusKey=active?.dataset?.focus;
 root.replaceChildren();
 const doAction=(type,id='')=>action(type,id);
 const header=el('section','','m-header');const title=el('div');title.append(el('p','DAS SIEBTE FENSTER · ABSCHNITT '+s.tick,'eyebrow'),el('h1',s.room));header.append(title);
 header.append(btn(ui.markers?'Markierungen aus':'Markierungen an',()=>{ui.markers=!ui.markers;refresh();},'quiet',busy),btn('Moment warten',()=>doAction('wait'),'quiet',busy||!!s.ending));root.append(header);
 const goals=el('div','','m-goals');for(const [id,value] of Object.entries(s.goals)){const p=el('span',(value?'✓ ':'○ ')+names[id],value?'m-goal done':'m-goal');goals.append(p);}root.append(goals);
 if(s.tick===0&&s.roomId==='hall')root.append(el('p',s.intro,'m-intro'));
 const layout=el('div','','m-layout'),stage=el('section','','m-stage'),scene=el('div','','m-scene');
 scene.dataset.markers=ui.markers?'on':'off';scene.dataset.light=s.softLight?'soft':'normal';
 const back=img(s.scene,s.description);back.className='m-scene-image';scene.append(back);
 // Render physical state changes as scene props, not a separate dashboard.
 if(s.roomId==='gallery'){
  if(s.goals.frame){const mirror=img('assets/svg/mystery-mirror.svg','Eingesetzter siebter Rahmen');mirror.className='m-installed m-mirror';scene.append(mirror);}
  if(s.goals.drawing){const art=img('assets/svg/mystery-art.svg','Deine ausgestellte Zeichnung');art.className='m-installed m-art';scene.append(art);}
 }
 for(const [ai,a] of s.actors.entries()){const person=btn('',()=>{ui.actor=a.id;ui.target='';refresh();},'m-actor',busy||!!s.ending);
  const overlap=s.actors.slice(0,ai).some(p=>Math.abs(p.x-a.x)<14);person.style.left=Math.max(9,Math.min(91,a.x-(overlap?17:0)))+'%';person.style.top=a.y+'%';person.setAttribute('aria-label','Mit '+a.name+' sprechen');person.dataset.focus='actor:'+a.id;person.append(img(a.asset),el('span',a.name));scene.append(person);
 }
 for(const o of s.objects){const b=btn('',()=>{if(ui.selected){ui.target=o.id;ui.actor='';doAction('use',ui.selected+':'+o.id);}else{ui.target=o.id;ui.actor='';doAction('inspect',o.id);}},'m-hotspot'+(o.seen?' seen':'')+(o.changed?' changed':''),busy||!!s.ending);
  b.style.left=o.x+'%';b.style.top=o.y+'%';b.dataset.focus='obj:'+o.id;b.title=o.label;b.setAttribute('aria-label',o.label+(ui.selected?' verwenden':' untersuchen'));b.append(el('span',o.changed?'◇':o.seen?'·':'+','m-marker'),el('span',o.label,'m-label'));scene.append(b);
 }
 stage.append(scene,el('p',s.description,'m-room-caption'));
 if(s.inventory.length&&!s.ending){const belt=el('div','','m-belt');belt.setAttribute('aria-label','Schnellinventar');belt.append(el('strong','Inventar'));for(const item of s.inventory){const b=btn(item.icon+' '+item.name,()=>{ui.selected=ui.selected===item.id?'':item.id;refresh();},'quiet',busy);b.dataset.belt=item.id;b.dataset.focus='belt:'+item.id;b.setAttribute('aria-pressed',String(ui.selected===item.id));belt.append(b);}stage.append(belt);}
 const navigation=el('nav','','m-navigation');navigation.setAttribute('aria-label','Wege durch das Haus');
 for(const r of s.map.filter(x=>x.reachable)){const b=btn('↗ '+r.name,()=>{ui.actor='';ui.target='';ui.selected='';doAction('move',r.id);},'quiet',busy||!!s.ending);b.dataset.focus='move:'+r.id;b.dataset.room=r.id;navigation.append(b);}stage.append(navigation);
 const feedback=el('section','','m-feedback');feedback.setAttribute('role','status');feedback.setAttribute('aria-live','polite');feedback.append(el('p',s.notice));stage.append(feedback);
 if(s.ending){const end=el('section','','m-ending');end.append(el('h2',s.ending.label),el('p',s.ending.text),btn('Weiter erkunden',()=>doAction('continue'),'primary',busy));stage.append(end);}
 else{
  const o=s.objects.find(x=>x.id===ui.target),a=s.actors.find(x=>x.id===ui.actor);
  if(o){const panel=el('section','','m-interact');panel.append(el('h2',o.label));if(o.text)panel.append(el('p',o.text));
   if(o.canTake)panel.append(btn('Aufnehmen',()=>doAction('take',o.id),'primary',busy));
   if(o.canToggle)panel.append(btn('Schalter betätigen',()=>doAction('toggle',o.id),'quiet',busy));
   if(ui.selected)panel.append(btn('Ausgewählten Gegenstand hier verwenden',()=>doAction('use',ui.selected+':'+o.id),'primary',busy));stage.append(panel);}
  if(a){const panel=el('section','','m-interact');panel.append(el('h2',a.name),el('p',a.task,'muted small'));
   if(a.perception){const memory=el('div','','m-memory');memory.append(el('p','Was '+a.name+' beobachtet hat','eyebrow'),el('p',a.perception.observation),el('p',a.perception.revised?'Aktualisierte Sicht':'Mögliche Deutung','eyebrow'),el('p',a.perception.interpretation));panel.append(details('Sichtweise ansehen',memory));}
   for(const t of a.topics){const b=btn(t.label,()=>doAction('talk',t.id),'quiet',busy);b.dataset.focus=t.id;panel.append(b);}
   if(s.evidence.length){const d=details('Fundstück zeigen');for(const e of s.evidence)d.append(btn(e.name,()=>doAction('present',a.id+':'+e.id),'quiet',busy));panel.append(d);}
   stage.append(panel);}
  if(s.peerTalk){const p=el('section','','m-interact m-peer');p.append(el('p','EIN GESPRÄCH IM RAUM','eyebrow'),el('h2',s.peerTalk.people.join(' & ')));if(s.peerTalk.heard){for(const line of s.peerTalk.lines){p.append(el('strong',line.name),el('p',line.text));}}else p.append(btn('Zuhören',()=>doAction('listen'),'quiet',busy));stage.append(p);}
  if(s.optics&&!s.optics.solved){
   const optics=el('section','','m-optics');optics.append(el('p','OPTISCHE WERKBANK','eyebrow'),el('h2','Drehbare Glasscheiben'),el('p','Verbinde den Licht-Eintritt links oben mit dem Austritt rechts unten über alle sechs Glaselemente. Klicke ein Feld, um es zu drehen.'));
   const glass=el('div','','m-glass');glass.setAttribute('aria-label','Lichtweg mit sechs Glasfeldern');for(const [i,angle] of s.optics.angles.entries()){
    const b=btn('',()=>doAction('rotate',String(i)),'m-pane',busy);b.dataset.focus='rotate:'+i;b.dataset.rotate=String(i);
    b.dataset.lit=String(s.optics.lit.includes(i));
    const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');svg.setAttribute('viewBox','0 0 100 100');svg.setAttribute('aria-hidden','true');
    const g=document.createElementNS(svg.namespaceURI,'g');g.setAttribute('transform','rotate('+(angle*90)+' 50 50)');
    const line=document.createElementNS(svg.namespaceURI,'path');line.setAttribute('d','M50 0V50H100');line.setAttribute('fill','none');line.setAttribute('stroke','currentColor');line.setAttribute('stroke-width','12');line.setAttribute('stroke-linejoin','round');g.append(line);svg.append(g);
    b.setAttribute('aria-label','Glas '+(i+1)+' drehen; Verbindung '+['oben–rechts','rechts–unten','unten–links','links–oben'][angle]+(s.optics.lit.includes(i)?'; beleuchtet':''));b.append(svg);glass.append(b);
   }optics.append(el('p','Eintritt ↘ oben links · Austritt ↗ unten rechts','small muted'),glass);
   if(s.optics.hint)optics.append(details('Lichtprobe ansehen',el('p',s.optics.hint)));else optics.append(el('p','Eine frühere Lichtprobe könnte Hinweise liefern.','muted small'));
   optics.append(btn('Projektion prüfen',()=>doAction('test_optics'),'primary',busy));stage.append(optics);
  }
  if(s.roomId==='gallery'||s.finish.length>1){const exits=el('div','','m-exits');for(const e of s.finish){const b=btn(e.label,()=>doAction('finish',e.id),e.id==='exhibit'?'primary':'quiet',busy);b.dataset.finish=e.id;exits.append(b);}stage.append(exits);}
  else {const b=btn('Haus verlassen',()=>doAction('finish','leave'),'quiet',busy);b.dataset.finish='leave';stage.append(b);}
 }
 const side=el('aside','','m-side'),tabs=el('div','','m-tabs');
 for(const [id,label] of [['inventory','Inventar'],['evidence','Spuren'],['map','Hausplan']]){const b=btn(label,()=>{ui.tab=id;refresh();},'quiet',busy);b.dataset.tab=id;b.setAttribute('aria-pressed',String(ui.tab===id));tabs.append(b);}side.append(tabs);
 if(ui.tab==='inventory'){
  const inv=el('section','','m-inventory');inv.append(el('h2','Deine Gegenstände'),el('p','Wähle einen Gegenstand und anschließend ein Ziel in der Szene.','small muted'));
  if(!s.inventory.length)inv.append(el('p','Noch leer. Du kannst Dinge aufnehmen, wenn du sie untersuchst.','small muted'));
  for(const item of s.inventory){const b=btn(item.icon+' '+item.name,()=>{ui.selected=ui.selected===item.id?'':item.id;refresh();},'m-item',busy);b.dataset.item=item.id;b.dataset.focus='item:'+item.id;b.setAttribute('aria-pressed',String(ui.selected===item.id));b.append(el('small',item.description));inv.append(b);}
  if(ui.selected)inv.append(btn('Auswahl aufheben',()=>{ui.selected='';refresh();},'quiet',busy));side.append(inv);
 }else if(ui.tab==='evidence'){
  const board=el('section','','m-board');board.append(el('h2','Verbindungstafel'),el('p',s.hypothesis.prompt,'small'));
  for(const e of s.evidence){const label=el('label','','m-evidence');const cb=document.createElement('input');cb.type='checkbox';cb.value=e.id;cb.checked=ui.proof.includes(e.id);cb.disabled=busy||s.hypothesis.solved||(!cb.checked&&ui.proof.length>=3);
   cb.addEventListener('change',()=>{ui.proof=cb.checked?[...ui.proof,e.id]:ui.proof.filter(k=>k!==e.id);refresh();});
   const body=el('span');body.append(el('strong',e.name),el('small',e.text),el('small',e.source,'muted'));label.append(cb,body);board.append(label);}
  if(!s.evidence.length)board.append(el('p','Untersuche Dokumente oder frage die Figuren nach ihren Erinnerungen.','muted small'));
  if(s.hypothesis.solved)board.append(el('p','Der Transport ist rekonstruiert.','m-success'));
  else{const sel=document.createElement('select');sel.setAttribute('aria-label','Erklärung');const none=el('option','Erklärung wählen');none.value='';sel.append(none);for(const [id,label] of Object.entries(s.hypothesis.options)){const o=el('option',label);o.value=id;sel.append(o);}sel.value=ui.option;sel.disabled=busy;sel.addEventListener('change',()=>{ui.option=sel.value;refresh();});board.append(sel,btn('Verbindung prüfen',()=>doAction('hypothesis',JSON.stringify({option:ui.option,evidence:ui.proof})),'primary',busy||!ui.option||ui.proof.length!==3));}
  side.append(board);
 }else{
  const map=el('section','','m-map');map.append(el('h2','Das Haus'));for(const r of s.map){const b=btn((r.current?'● ':r.reachable?'↗ ':'○ ')+r.name,()=>doAction('move',r.id),'quiet',busy||!r.reachable||!!s.ending);b.dataset.room=r.id;map.append(b);}
  map.append(el('h3','Wo sind die Figuren?'));for(const a of s.locations)map.append(el('p',a.name+' · '+a.room+' · '+a.task,'small'));side.append(map);
 }
 // Keyboard/touch equivalent of visual hotspots.
 const objects=details('Gegenstände im Raum');objects.open=!ui.markers;objects.className='m-object-list';
 for(const o of s.objects){const b=btn(o.label,()=>{ui.target=o.id;ui.actor='';doAction(ui.selected?'use':'inspect',ui.selected?ui.selected+':'+o.id:o.id);},'quiet',busy||!!s.ending);b.dataset.object=o.id;objects.append(b);}side.append(objects);
 const people=details('Menschen im Raum');for(const a of s.actors)people.append(btn(a.name+' · '+a.task,()=>{ui.actor=a.id;ui.target='';refresh();},'quiet',busy||!!s.ending));side.append(people);
 const history=details('Was im Haus passiert ist');for(const e of s.events.slice(0,12))history.append(el('p',e.text,'small'));side.append(history);
 layout.append(stage,side);root.append(layout);
 if(focusKey&&!busy){const target=[...root.querySelectorAll('[data-focus]')].find(x=>x.dataset.focus===focusKey);target?.focus({preventScroll:true});}
}
