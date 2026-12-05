import {renderMystery} from './mystery-ui.js?v=0.13.0';
import {renderNarrative,renderStoryRoom} from './narrative.js?v=0.9.0';
import {renderLiving} from './living.js?v=0.9.0';
import {challengeCard,comparisonCard} from './investigation.js?v=0.9.0';

const $=id=>document.getElementById(id);
const el=(tag,text='',cls='')=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const btn=(text,fn,cls='')=>{const b=el('button',text,cls);b.type='button';b.addEventListener('click',fn);return b;};
const clone=x=>JSON.parse(JSON.stringify(x));
const pretty=x=>JSON.stringify(x,null,2);
const safeAsset=x=>typeof x==='string'&&/^assets\/svg\/[a-zA-Z0-9_-]+\.svg$/.test(x);
const map=x=>x&&typeof x==='object'&&!Array.isArray(x)?x:{};
const pairs=x=>Object.entries(map(x));
const keys=x=>Object.keys(map(x));
const idOk=x=>/^[a-z][a-z0-9_]{0,39}$/.test(x)&&!['constructor','prototype','__proto__'].includes(x);
let mysteryRoom='hall',mysteryObject='';
const mysteryUi={selected:'',target:'',actor:'',tab:'inventory',markers:true,option:'',proof:[]};
let bundle=null,revision=0,csrf='',assets=[],roomId='',charId='',tab='scene',nodeId='',markerId='',dirty=false,busy=false,preview=null;
const status=x=>$('studio-status').textContent=x;
const level=()=>bundle?.levels?.[roomId];
const profile=()=>bundle?.characters?.[charId];
const meta=()=>bundle?.world?.find(w=>w.id===roomId);
function changed(){dirty=true;$('draft-status').textContent='Nicht gespeicherte Änderungen · Revision '+revision;}
function clean(){dirty=false;$('draft-status').textContent='Entwurf · Revision '+revision;}
function mark(){changed();renderSidebar();}
function syncSelection(){
 if(!bundle.levels?.[roomId])roomId=bundle.world?.[0]?.id||keys(bundle.levels)[0]||'';
 if(!bundle.characters?.[charId])charId=level()?.npcId||keys(bundle.characters)[0]||'';
 if(!level()?.nodes?.[nodeId])nodeId=level()?.start||keys(level()?.nodes)[0]||'';
 if(markerId&&!level()?.objects?.[markerId]&&!['@actor','@talk','@exit'].includes(markerId))markerId='';
}
async function api(action=null,payload={}){
 const options=action?{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify({action,...payload})}:{};
 const r=await fetch('api/studio.php',{...options,cache:'no-store',credentials:'same-origin'});
 const data=await r.json();if(data.csrf)csrf=data.csrf;
 if(!r.ok){const e=new Error(data.error||'Anfrage fehlgeschlagen');e.data=data;throw e;}return data;
}
function activate(data){bundle=data.bundle;revision=data.revision;assets=data.assets||[];roomId='';charId='';syncSelection();clean();$('login-panel').hidden=true;$('editor').hidden=false;$('logout').hidden=false;render();status('Studio bereit.');}
function showLogin(){bundle=null;preview=null;$('editor').hidden=true;$('preview').hidden=true;$('logout').hidden=true;$('login-panel').hidden=false;$('draft-status').textContent='';}
async function load(){try{const d=await api();if(d.authenticated)activate(d);else{showLogin();status('Anmeldung erforderlich.');}}catch(e){status(e.message);}}
$('login-form').addEventListener('submit',async e=>{e.preventDefault();if(busy)return;busy=true;try{activate(await api('login',{password:$('password').value}));}catch(e){status(e.message);}finally{$('password').value='';busy=false;}});
$('logout').addEventListener('click',async()=>{if(dirty&&!confirm('Nicht gespeicherte Änderungen verwerfen?'))return;try{await api('logout');showLogin();dirty=false;status('Abgemeldet.');}catch(e){status(e.message);}});
window.addEventListener('beforeunload',e=>{if(dirty){e.preventDefault();e.returnValue='';}});
function input(label,value,onChange,opts={}){
 const wrap=el('label',label);let control;
 if(opts.options){control=document.createElement('select');for(const opt of opts.options){const [v,t]=Array.isArray(opt)?opt:[opt,opt];const o=el('option',t);o.value=v;control.append(o);}if(![...control.options].some(o=>o.value===String(value??''))){const o=el('option',String(value??'Nicht gewählt'));o.value=String(value??'');control.prepend(o);}}
 else{control=document.createElement(opts.multiline?'textarea':'input');if(!opts.multiline){control.type=opts.number?'number':'text';if(opts.number){control.min=opts.min??0;control.max=opts.max??100;control.step=opts.step??1;}}}
 control.value=value??'';control.addEventListener('change',()=>{let v=opts.number?Number(control.value):control.value;if(opts.number){if(!Number.isFinite(v))v=0;v=Math.max(opts.min??0,Math.min(opts.max??100,v));control.value=v;}onChange(v);changed();});wrap.append(control);return wrap;
}
function grid(...items){const d=el('div','','form-grid');d.append(...items);return d;}
function section(title,...items){const d=el('section','','studio-row');d.append(el('h3',title),...items);return d;}
function jsonEditor(label,value,onApply){
 const d=el('div','','studio-row'), t=el('textarea','','json');t.value=pretty(value);t.setAttribute('aria-label',label);
 d.append(el('h3',label),t,btn('Daten übernehmen',()=>{try{const next=JSON.parse(t.value);onApply(next);mark();render();status(label+' übernommen.');}catch(e){status('Ungültige Daten: '+e.message);}}));return d;
}
function newId(label,existing){const id=prompt(label,'');if(id===null)return null;if(!idOk(id)||Object.hasOwn(existing,id)){status('Eindeutige ID mit Kleinbuchstaben, Zahlen und Unterstrichen wählen.');return null;}return id;}
function remove(label,fn){return btn(label,()=>{if(confirm(label+'?')){fn();mark();syncSelection();render();}},'danger');}
function renderSidebar(){
 if(!bundle)return;
 $('room-list').replaceChildren(...bundle.world.map(w=>{const b=btn(w.chapter+' · '+w.room,()=>{roomId=w.id;charId=level().npcId;nodeId=level().start;markerId='';if(tab==='character')tab='scene';render();});b.dataset.room=w.id;b.setAttribute('aria-pressed',String(w.id===roomId));return b;}));
 $('character-list').replaceChildren(...keys(bundle.characters).map(id=>{const b=btn(id,()=>{charId=id;tab='character';render();});b.dataset.character=id;b.setAttribute('aria-pressed',String(id===charId));return b;}));
}
function render(){if(!bundle)return;syncSelection();renderSidebar();document.querySelectorAll('[data-tab]').forEach(b=>b.setAttribute('aria-pressed',String(b.dataset.tab===tab)));const root=$('workspace');root.replaceChildren();if(tab==='character'){renderCharacter(root);return;}if(tab==='world'){renderWorld(root);return;}if(!level()){root.append(el('p','Kein Raum ausgewählt.'));return;}({scene:renderScene,dialogue:renderDialogue,puzzles:renderPuzzles,data:renderData})[tab](root);}
document.querySelectorAll('[data-tab]').forEach(b=>b.addEventListener('click',()=>{tab=b.dataset.tab;render();}));
$('add-room').addEventListener('click',()=>{if(!level())return;const id=newId('ID für den neuen Raum',bundle.levels);if(!id)return;const l=clone(level()),w=clone(meta());l.id=id;l.title+=' (Kopie)';w.id=id;w.title=l.title;w.room+=' (Kopie)';w.chapter=String(bundle.world.length+1).padStart(2,'0');w.requires=[roomId];l.presentation.chapter=w.chapter;bundle.levels[id]=l;bundle.world.push(w);roomId=id;nodeId=l.start;tab='scene';mark();render();});
$('add-character').addEventListener('click',()=>{if(!profile())return;const id=newId('ID für die neue Figur',bundle.characters);if(!id)return;const p=clone(profile());p.id=id;bundle.characters[id]=p;charId=id;tab='character';mark();render();});
function renderScene(root){
 const l=level(),w=meta(),p=l.presentation,a=p.actor;
 root.append(el('h2','Szenenlayout'),grid(input('Titel',l.title,v=>{l.title=v;w.title=v;mark();}),input('Raumname',w.room,v=>{w.room=v;p.location=v;mark();}),input('Hintergrund',l.scene,v=>{l.scene=v;render();},{options:assets}),input('Figur',l.npcId,v=>{l.npcId=v;w.actor=v;a.id=v;a.name=v[0].toUpperCase()+v.slice(1);charId=v;mark();render();},{options:keys(bundle.characters)}),input('Zeit',p.time,v=>p.time=v),input('Alternativtext',p.alt,v=>p.alt=v)),input('Szenenbeschreibung',p.description,v=>p.description=v,{multiline:true}));
 const area=el('div','','scene-editor'),canvas=el('div','','scene-canvas'),detail=el('div');canvas.id='scene-canvas';
 if(safeAsset(l.scene)){const img=document.createElement('img');img.src=l.scene;img.alt=p.alt||'Szene';canvas.append(img);}
 const actorImage=document.createElement('img');actorImage.className='scene-actor';actorImage.alt='';
 if(safeAsset(a.asset)){actorImage.src=a.asset;actorImage.style.left=a.x+'%';actorImage.style.top=a.y+'%';actorImage.style.width=a.width+'%';canvas.append(actorImage);}
 const points=[...pairs(l.objects).map(([id,o],i)=>({id,point:o,label:o.label,short:String(i+1),kind:'object'})),{id:'@actor',point:a,label:'Figur',short:'F',kind:'actor'},{id:'@talk',point:a.interaction,label:'Gespräch',short:'…',kind:'actor'},{id:'@exit',point:p.exit,label:'Ausgang',short:'↗',kind:'exit'}].filter(x=>x.point);
 if(!points.some(x=>x.id===markerId))markerId=points[0]?.id||'';
 const select=document.createElement('select');select.setAttribute('aria-label','Position auswählen');for(const item of points){const op=el('option',item.label);op.value=item.id;select.append(op);}select.value=markerId;select.addEventListener('change',()=>{markerId=select.value;render();});
 for(const item of points){const b=btn(item.short,()=>{if(markerId!==item.id){markerId=item.id;render();}},'scene-marker'+(markerId===item.id?' selected':''));b.dataset.kind=item.kind;b.dataset.marker=item.id;b.title=item.label;b.setAttribute('aria-label',item.label+' positionieren');b.style.left=item.point.x+'%';b.style.top=item.point.y+'%';let drag=false,moved=false;
 b.addEventListener('pointerdown',e=>{if(e.button!==0)return;drag=true;moved=false;b.setPointerCapture(e.pointerId);});
 b.addEventListener('pointermove',e=>{if(!drag)return;const r=canvas.getBoundingClientRect();const n=x=>Math.round(Math.max(0,Math.min(100,x))*10)/10;item.point.x=n((e.clientX-r.left)/r.width*100);item.point.y=n((e.clientY-r.top)/r.height*100);b.style.left=item.point.x+'%';b.style.top=item.point.y+'%';if(item.id==='@actor'){actorImage.style.left=b.style.left;actorImage.style.top=b.style.top;}moved=true;});
 b.addEventListener('pointerup',()=>{drag=false;if(moved){markerId=item.id;changed();render();}});b.addEventListener('pointercancel',()=>{drag=false;if(moved){changed();render();}});canvas.append(b);}
 detail.append(el('p','Marker ziehen oder Koordinaten bearbeiten.','muted small'),select);
 const item=points.find(x=>x.id===markerId);
 if(item){detail.append(grid(input('X (%)',item.point.x,v=>{item.point.x=v;render();},{number:true,step:.1}),input('Y (%)',item.point.y,v=>{item.point.y=v;render();},{number:true,step:.1})));
 if(item.kind==='object'){const o=item.point;detail.append(input('Bezeichnung',o.label,v=>{o.label=v;render();}),input('Hinweis',o.clue,v=>o.clue=v,{options:keys(l.clues)}),input('Darstellung',o.kind||'document',v=>o.kind=v,{options:['document','screen','folder','board','calendar']}),remove('Gegenstand entfernen',()=>delete l.objects[item.id]));}
 if(item.id==='@actor')detail.append(input('Figurenname',a.name,v=>a.name=v),input('Breite (%)',a.width,v=>{a.width=v;render();},{number:true,min:1}),input('Basisgrafik',a.asset,v=>{a.asset=v;render();},{options:assets}),...['reflective','tense','neutral','open'].map(pose=>input('Pose '+pose,a.variants?.[pose]||'',v=>{a.variants=map(a.variants);if(v)a.variants[pose]=v;else delete a.variants[pose];},{options:[['','Basisgrafik'],...assets]})));
 }
 detail.append(btn('Gegenstand hinzufügen',()=>{const id=newId('Gegenstands-ID',l.objects);if(!id)return;l.objects=map(l.objects);l.objects[id]={label:'Neuer Gegenstand',x:50,y:50,clue:keys(l.clues)[0]||'',kind:'document'};markerId=id;changed();render();}));area.append(canvas,detail);root.append(area);
}
const svgNS='http://www.w3.org/2000/svg';
function svg(tag,attrs={},text=''){const e=document.createElementNS(svgNS,tag);for(const [k,v] of Object.entries(attrs))e.setAttribute(k,String(v));if(text)e.textContent=text;return e;}
function graph(l){
 const ids=keys(l.nodes),g=el('div','','graph'),cols=3,cellW=218,cellH=82,w=cols*cellW+12,h=Math.max(230,Math.ceil(ids.length/cols)*cellH+20);
 const s=svg('svg',{viewBox:'0 0 '+w+' '+h,role:'group','aria-label':'Dialoggraph'}),positions={};
 ids.forEach((id,i)=>positions[id]={x:12+(i%cols)*cellW,y:12+Math.floor(i/cols)*cellH});
 for(const id of ids){const p=positions[id];for(const c of Object.values(map(l.nodes[id].choices))){const q=positions[c.next];if(!q)continue;const line=svg('path',{d:'M'+(p.x+95)+' '+(p.y+49)+' Q'+(p.x+95)+' '+(q.y-12)+' '+(q.x+95)+' '+q.y,fill:'none',stroke:'#9ba5bd','stroke-opacity':'.55','stroke-width':1.5});line.append(svg('title',{},c.label||''));s.append(line);}}
 for(const id of ids){const p=positions[id],n=l.nodes[id],group=svg('g',{class:'graph-node'+(nodeId===id?' selected':''),tabindex:0,role:'button','aria-label':id+' '+(n.ending||n.speaker||''),'data-node':id});group.append(svg('rect',{x:p.x,y:p.y,width:190,height:49,rx:7,fill:n.ending?'#2a4941':'#30384c',stroke:'#66738c'}),svg('text',{x:p.x+9,y:p.y+18,'font-weight':600},(id===l.start?'▶ ':'')+id),svg('text',{x:p.x+9,y:p.y+36},String(n.ending||n.speaker||'Dialog').slice(0,24)));const pick=()=>{nodeId=id;render();};group.addEventListener('click',pick);group.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();pick();}});s.append(group);}g.append(s);return g;
}
function renderDialogue(root){
 const l=level();root.append(el('h2','Dialoggraph'),el('p','Knoten auswählen, Text und Übergänge bearbeiten. Pfeilpfade zeigen Verbindungen; Schleifen sind zulässig.','muted small'),graph(l));
 root.append(grid(input('Startknoten',l.start,v=>l.start=v,{options:keys(l.nodes)}),input('Globaler Ausgang',l.exit,v=>l.exit=v,{options:keys(l.nodes).filter(id=>l.nodes[id].ending)})));
 root.append(btn('Dialogknoten hinzufügen',()=>{const id=newId('Knoten-ID',l.nodes);if(!id)return;const strategies=keys(bundle.characters[l.npcId].strategies);l.nodes[id]={speaker:l.presentation.actor.name,line:'Neuer Dialog',defaultStrategy:strategies[0],choices:{},presentation:{pose:'neutral',description:'Die Figur wartet.'}};nodeId=id;changed();render();}));
 const n=l.nodes[nodeId];if(!n)return;const strategies=keys(bundle.characters[l.npcId]?.strategies);
 const form=section('Knoten: '+nodeId,input('Typ',n.ending?'ending':'dialogue',v=>{if(v==='ending'){n.ending='Neuer Ausgang';n.feedback='Die Begegnung endet.';delete n.choices;}else{delete n.ending;delete n.feedback;n.speaker=l.presentation.actor.name;n.choices={};}render();},{options:[['dialogue','Dialog'],['ending','Ausgang']]}),input('Text',n.line,v=>n.line=v,{multiline:true}),input('Standardstrategie',n.defaultStrategy,v=>n.defaultStrategy=v,{options:strategies}));
 if(n.ending)form.append(input('Name des Ausgangs',n.ending,v=>n.ending=v),input('Einordnung',n.feedback,v=>n.feedback=v,{multiline:true}));
 else form.append(input('Sprechende Figur',n.speaker,v=>n.speaker=v));
 n.presentation=n.presentation||{pose:'neutral',description:''};
 form.append(grid(input('Pose',n.presentation.pose,v=>n.presentation.pose=v,{options:['neutral','open','reflective','tense']}),input('Beobachtbare Körpersprache',n.presentation.description,v=>n.presentation.description=v)),remove('Knoten entfernen',()=>{delete l.nodes[nodeId];nodeId=l.start;}));root.append(form);
 if(!n.ending){
  for(const [id,c] of pairs(n.choices)){
   const box=section('Option: '+id,input('Antwort',c.label,v=>c.label=v,{multiline:true}),input('Zielknoten',c.next,v=>{c.next=v;render();},{options:keys(l.nodes)}),input('Benötigte Hinweis-IDs (Komma)',(c.requires||[]).join(', '),v=>c.requires=v.split(',').map(x=>x.trim()).filter(Boolean)));
   box.append(input('Ereignis-Tags (Komma)',(c.signal?.tags||[]).join(', '),v=>{c.signal=c.signal||{};c.signal.tags=v.split(',').map(x=>x.trim()).filter(Boolean);}));
   const signal=c.signal||{tags:[]};c.signal=signal;signal.motives=map(signal.motives);
   box.append(grid(...['recognition','importance','reliability','solidarity','autonomy','boundaries'].map(k=>input(k,signal.motives[k]||0,v=>signal.motives[k]=v,{number:true,min:-100,max:100})),...['credit','trust','exchange','tension','frustration'].map(k=>input(k,signal[k]||0,v=>signal[k]=v,{number:true,min:-100,max:100}))));
   box.append(remove('Option entfernen',()=>delete n.choices[id]));root.append(box);
  }
  root.append(btn('Antwort hinzufügen',()=>{const id=newId('Antwort-ID',map(n.choices));if(!id)return;n.choices=map(n.choices);n.choices[id]={label:'Neue Antwort',next:l.exit,signal:{tags:[]}};changed();render();}));
 }
 if(!n.ending){root.append(el('h3','Utility AI'),el('p','Kandidaten konkurrieren anhand gewichteter Zustände. Die Standardstrategie bleibt als unbedingte Alternative verfügbar.','muted small'));
 const u=n.utility;
 if(u){root.append(grid(input('Variation (0–10)',u.noise??0,v=>u.noise=v,{number:true,max:10}),input('Gesprächspause',u.allowPause?'yes':'no',v=>u.allowPause=v==='yes',{options:[['yes','Aktiv'],['no','Inaktiv']]})));
 for(const [id,c] of pairs(u.candidates)){root.append(section('Handlungsalternative: '+id,input('Basisutility',c.base,v=>c.base=v,{number:true,min:-100,max:100}),jsonEditor('Gewichtungen · '+id,c.weights||{},v=>c.weights=v),jsonEditor('Bedingungen · '+id,c.when||{},v=>c.when=v),jsonEditor('Figureneffekte · '+id,c.effects||{},v=>c.effects=v),jsonEditor('Eigenständiges Angebot · '+id,c.offer||null,v=>{if(v===null)delete c.offer;else c.offer=v;}),remove('Alternative entfernen',()=>delete u.candidates[id])));}
 root.append(btn('Alternative hinzufügen',()=>{const id=prompt('Strategie-ID',strategies.find(k=>!Object.hasOwn(u.candidates,k))||'');if(id===null)return;if(!strategies.includes(id)||Object.hasOwn(u.candidates,id)){status('Vorhandene, noch nicht verwendete Strategie wählen.');return;}u.candidates[id]={base:50,weights:{},when:{}};if(id!==n.defaultStrategy){n.variants=map(n.variants);n.variants[id]??={line:n.line,presentation:clone(n.presentation)};}changed();render();}));root.append(remove('Utility AI für diesen Knoten deaktivieren',()=>delete n.utility));
 }else root.append(btn('Utility AI aktivieren',()=>{n.utility={noise:0,allowPause:false,candidates:{[n.defaultStrategy]:{base:50,weights:{}}}};changed();render();}));}
 root.append(jsonEditor('Situative Reaktionsbedingungen',n.reactions||[],v=>{if(!Array.isArray(v))throw Error('Liste erwartet');n.reactions=v;}),jsonEditor('Dialogvarianten je Strategie',n.variants||{},v=>{if(!v||typeof v!=='object'||Array.isArray(v))throw Error('Objekt erwartet');n.variants=v;}));
}
function renderPuzzles(root){const l=level();root.append(el('h2','Hinweise und Rätsel'),jsonEditor('Untersuchungsziel und Archivkategorie',l.investigation||null,v=>{if(v===null)delete l.investigation;else l.investigation=v;}),jsonEditor('Freie Fundstückvergleiche',l.comparisons||{},v=>l.comparisons=v));
 for(const [id,c] of pairs(l.clues))root.append(section('Hinweis: '+id,input('Titel',c.title,v=>c.title=v),input('Inhalt',c.text,v=>c.text=v,{multiline:true}),jsonEditor('Detailzeilen',c.detail||[],v=>{if(!Array.isArray(v))throw Error('Liste erwartet');c.detail=v;}),remove('Hinweis entfernen',()=>delete l.clues[id])));
 root.append(btn('Hinweis hinzufügen',()=>{const id=newId('Hinweis-ID',l.clues);if(!id)return;l.clues=map(l.clues);l.clues[id]={title:'Neuer Hinweis',text:'Beschreibung',detail:[]};changed();render();}));
 for(const [id,p] of pairs(l.puzzles))root.append(section('Rätsel: '+id,input('Bezeichnung',p.label,v=>p.label=v),input('Benötigte Hinweise (Komma)',(p.requires||[]).join(', '),v=>p.requires=v.split(',').map(x=>x.trim()).filter(Boolean)),input('Freigeschalteter Hinweis',p.reward,v=>p.reward=v,{options:keys(l.clues)}),jsonEditor('Interaktive Aufgabe · '+id,p.challenge||null,v=>{if(v===null)delete p.challenge;else p.challenge=v;}),remove('Rätsel entfernen',()=>delete l.puzzles[id])));
 root.append(btn('Rätsel hinzufügen',()=>{const id=newId('Rätsel-ID',l.puzzles);if(!id)return;l.puzzles=map(l.puzzles);l.puzzles[id]={label:'Neue Verbindung',requires:[],reward:keys(l.clues)[0]||''};changed();render();}));
}
function renderCharacter(root){const p=profile();if(!p){root.append(el('p','Keine Figur ausgewählt.'));return;}root.append(el('h2','Psychologisches Profil: '+charId),el('p','Alle Zahlen sind fiktive Simulationsparameter. Änderungen wirken in allen Räumen dieser Figur.','muted small'));
 for(const [group,title] of [['motives','Motivhierarchie'],['initialActivation','Anfangsaktivierung'],['initialSatisfaction','Anfangszufriedenheit'],['initialState','Affekt und Vertrauen'],['relationship','Beziehungskredit']])root.append(section(title,grid(...pairs(p[group]).map(([k,v])=>input(k,v,n=>p[group][k]=n,{number:true})))));
 for(const [group,title] of [['schemas','Selbst- und Beziehungsschemata'],['norms','Normen'],['rules','Regeln'],['strategies','Strategien, Images und Appelle']])root.append(jsonEditor(title,p[group],v=>{if(!v||typeof v!=='object'||Array.isArray(v))throw Error('Objekt erwartet');p[group]=v;}));
 root.append(remove('Figur entfernen',()=>{if(bundle.world.some(w=>w.actor===charId)){status('Figur wird noch in Räumen verwendet.');return;}delete bundle.characters[charId];}));
}
function renderMysteryObjects(root){
 const m=bundle.mystery;if(!m?.rooms||!m?.objects)return;
 if(!m.rooms[mysteryRoom])mysteryRoom=Object.keys(m.rooms)[0];const r=m.rooms[mysteryRoom];
 const panel=section('Mystery · Szenen- und Objekteditor',grid(input('Mystery-Raum',mysteryRoom,v=>{mysteryRoom=v;mysteryObject='';render();},{options:pairs(m.rooms).map(([id,x])=>[id,x.name])}),input('Raumgrafik',r.scene,v=>{r.scene=v;render();},{options:assets})),input('Raumbeschreibung',r.description,v=>r.description=v,{multiline:true}));
 const objects=pairs(m.objects).filter(([,o])=>o.room===mysteryRoom);if(!objects.some(([id])=>id===mysteryObject))mysteryObject=objects[0]?.[0]||'';
 const canvas=el('div','','preview-scene');const image=document.createElement('img');if(safeAsset(r.scene))image.src=r.scene;image.alt=r.name;canvas.append(image);
 for(const [id,o] of objects){const b=btn(o.label,()=>{mysteryObject=id;render();},'preview-hotspot');b.style.left=o.x+'%';b.style.top=o.y+'%';b.setAttribute('aria-pressed',String(mysteryObject===id));canvas.append(b);}
 panel.append(canvas);
 if(mysteryObject){const o=m.objects[mysteryObject];panel.append(grid(input('Objektname',o.label,v=>{o.label=v;render();}),input('X-Position',o.x,v=>{o.x=v;render();},{number:true,min:5,max:95}),input('Y-Position',o.y,v=>{o.y=v;render();},{number:true,min:5,max:95})),input('Beschreibung',o.text,v=>o.text=v,{multiline:true}),jsonEditor('Objektaktionen · '+mysteryObject,o,v=>{if(!v||typeof v!=='object'||Array.isArray(v))throw Error('Objekt erwartet');m.objects[mysteryObject]=v;}));}
 panel.append(btn('Objekt ergänzen',()=>{const id=newId('Objekt-ID',m.objects);if(!id)return;m.objects[id]={room:mysteryRoom,label:'Neues Objekt',x:50,y:50,text:'Ein Gegenstand.'};mysteryObject=id;mark();render();}));root.append(panel);
}
function renderWorld(root){root.append(el('h2','Mystery Adventure'),el('p','Objektaktionen, Räume, Figurenaktivitäten, Gesprächsinhalte und Belege des neuen Abenteuers.','muted small'),jsonEditor('Mystery · Welt und Interaktionen',bundle.mystery||{},v=>{if(!v||typeof v!=='object'||Array.isArray(v))throw Error('Objekt erwartet');bundle.mystery=v;}),btn('Mystery-Abenteuer testen',()=>{Object.assign(mysteryUi,{selected:'',target:'',actor:'',tab:'inventory',markers:true,option:'',proof:[]});operation('preview_start',{mode:'mystery',seed:$('preview-seed').value});}));renderMysteryObjects(root);root.append(jsonEditor('Rahmenhandlung · Figurenbiografien und Finale',bundle.narrative||{},v=>{if(!v||typeof v!=='object'||Array.isArray(v))throw Error('Objekt erwartet');bundle.narrative=v;}));root.append(jsonEditor('Lebendige Welt · Ereignisse und Folgebegegnungen',bundle.living||{},v=>{if(!v||typeof v!=='object'||Array.isArray(v))throw Error('Objekt erwartet');bundle.living=v;}));root.append(el('h2','Kampagnenstruktur'),el('p','Freischaltungen verweisen auf vorherige Räume. Reihenfolge kann angepasst werden.','muted small'));
 for(const [i,w] of bundle.world.entries()){
  const box=section(w.chapter+' · '+w.room,grid(input('Raumname',w.room,v=>{w.room=v;bundle.levels[w.id].presentation.location=v;mark();}),input('Kapitel',w.chapter,v=>{w.chapter=v;bundle.levels[w.id].presentation.chapter=v;mark();}),input('Schwerpunkt',w.theme,v=>w.theme=v),input('Kurzbeschreibung',w.summary,v=>{w.summary=v;bundle.levels[w.id].subtitle=v;})));
  box.append(el('p','Voraussetzungen','muted small'));
  for(const other of bundle.world.filter(o=>o.id!==w.id)){const label=el('label',other.room);const check=document.createElement('input');check.type='checkbox';check.checked=w.requires.includes(other.id);check.addEventListener('change',()=>{w.requires=check.checked?[...new Set([...w.requires,other.id])]:w.requires.filter(x=>x!==other.id);changed();});label.prepend(check);box.append(label);}
  const move=delta=>{const j=i+delta;if(j<0||j>=bundle.world.length)return;[bundle.world[i],bundle.world[j]]=[bundle.world[j],bundle.world[i]];mark();render();};
  box.append(btn('Nach oben',()=>move(-1)),btn('Nach unten',()=>move(1)),remove('Raum entfernen',()=>{if(bundle.world.length===1){status('Mindestens ein Raum bleibt erhalten.');return;}bundle.world=bundle.world.filter(x=>x.id!==w.id);delete bundle.levels[w.id];for(const x of bundle.world)x.requires=x.requires.filter(id=>id!==w.id);}));
  root.append(box);
 }
}
function renderData(root){const l=level();root.append(el('h2','Erweiterte Inhaltsdaten'),jsonEditor('Psychologische Einordnung',l.debrief,v=>l.debrief=v),jsonEditor('Raum-JSON',l,v=>{if(v.id!==roomId)throw Error('Raum-ID bleibt unverändert');bundle.levels[roomId]=v;}),jsonEditor('Gesamtes Bundle',bundle,v=>{shape(v);bundle=v;syncSelection();}));}
function shape(v){if(!v||v.version!==1||!Array.isArray(v.world)||!v.levels||!v.characters||!v.world.length||v.world.some(w=>!w||typeof w.id!=='string'||!v.levels[w.id]||!Array.isArray(w.requires)))throw Error('Bundle-Struktur ungültig.');}
function displayValidation(v){const d=$('validation-result');d.replaceChildren(el('p',v.valid?'Inhalte validiert.':'Validierung fehlgeschlagen.',v.valid?'validation-ok':'validation-error'));d.append(el('p',v.stats.rooms+' Räume · '+v.stats.characters+' Figuren · '+v.stats.nodes+' Knoten · '+v.stats.endings+' Ausgänge · '+v.stats.objects+' Gegenstände','muted small'));for(const e of v.errors)d.append(el('p',e,'validation-error'));for(const w of v.warnings)d.append(el('p',w,'validation-warning'));}
function download(data,name){const blob=new Blob([pretty(data)],{type:'application/json'}),url=URL.createObjectURL(blob),a=document.createElement('a');a.href=url;a.download=name;a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);}
async function operation(action,extra={}){if(busy||!bundle)return;busy=true;const snapshot=clone(bundle);status('Prüfung läuft …');try{const d=await api(action,{bundle:snapshot,revision,...extra});if(d.validation)displayValidation(d.validation);if(action==='save'){revision=d.revision;if(JSON.stringify(snapshot)===JSON.stringify(bundle)){clean();status('Entwurf gespeichert.');}else{changed();status('Version gespeichert. Weitere lokale Änderungen sind noch offen.');}}else if(action==='release'){download(d.bundle,'unentangled-release.json');status('Geprüftes Release exportiert.');}else if(d.preview){preview=d.preview;renderPreview(d.debug);status('Vorschau gestartet.');}else status(d.validation?.valid?'Validierung bestanden.':'Bitte Fehler prüfen.');}catch(e){if(e.data?.validation)displayValidation(e.data.validation);status(e.message);}finally{busy=false;}}
$('save').addEventListener('click',()=>operation('save'));$('validate').addEventListener('click',()=>operation('validate'));$('release').addEventListener('click',()=>operation('release'));
$('preview-room').addEventListener('click',()=>operation('preview_start',{room:roomId,seed:$('preview-seed').value}));$('preview-world').addEventListener('click',()=>operation('preview_start',{seed:$('preview-seed').value}));
$('export').addEventListener('click',()=>{if(bundle)download(bundle,'unentangled-draft.json');});
$('import').addEventListener('change',async e=>{const file=e.target.files?.[0];e.target.value='';if(!file)return;if(file.size>1000000){status('Datei ist zu groß.');return;}try{const v=JSON.parse(await file.text());shape(v);const check=await api('validate',{bundle:v});displayValidation(check.validation);if(!check.validation.valid){status('Import enthält Fehler. Der bisherige Entwurf bleibt erhalten.');return;}if(!confirm('Lokalen Entwurf durch importierte Daten ersetzen?'))return;bundle=v;roomId='';charId='';syncSelection();mark();render();status('Importiert. Vor Speicherung validieren.');}catch(err){status('Import fehlgeschlagen: '+err.message);}});
$('preview-close').addEventListener('click',()=>{$('preview').hidden=true;preview=null;});
async function previewAction(type,id=''){if(busy||!preview)return;busy=true;try{const d=await api('preview_action',{type,id,revision:preview.revision});preview=d.preview;renderPreview(d.debug);}catch(e){status(e.message);}finally{busy=false;}}
function renderPreview(debug){const d=$('preview-content');$('preview').hidden=false;if(preview.mode==='mystery'){renderMystery(d,preview,previewAction,mysteryUi,false,()=>renderPreview(debug));if(debug){const diag=el('details');diag.append(el('summary','Fiktive NPC-Zustände'),el('pre',JSON.stringify(debug,null,2)));d.append(diag);}return;}d.replaceChildren(el('h3',preview.title),el('p',preview.subtitle,'muted small'));
 if(preview.mode==='lobby'){const story=el('section','','story-panel');renderNarrative(story,preview.campaign.narrative,false,(type,id)=>previewAction(type,id));d.append(story);const living=el('section','','living-panel');renderLiving(living,preview.campaign.living,false,(type,id)=>previewAction(type,id));d.append(living);if(preview.campaign.archive?.challenge)d.append(challengeCard({id:'archive',label:'Archiv',challenge:preview.campaign.archive.challenge},id=>previewAction('solve_archive',id)));if(preview.campaign.archive?.solved)d.append(el('p','Archiv entschlüsselt.'));for(const w of preview.campaign.rooms){const b=btn(w.room+' · '+w.status,()=>previewAction('enter',w.id));b.disabled=w.status==='locked';d.append(b);}return;}
 if(safeAsset(preview.scene)){const canvas=el('div','','preview-scene');const image=document.createElement('img');image.src=preview.scene;image.alt=preview.presentation?.alt||'Szene';canvas.append(image);const a=preview.presentation?.actor;const asset=a?.variants?.[preview.presentation?.cue?.pose]||a?.asset;if(a&&safeAsset(asset)){const im=document.createElement('img');im.className='preview-actor';im.src=asset;im.alt='';im.style.left=a.x+'%';im.style.top=a.y+'%';im.style.width=a.width+'%';canvas.append(im);}for(const o of preview.objects||[]){const b=btn(o.found?'✓':'+',()=>previewAction('inspect',o.id),'preview-hotspot');b.style.left=o.x+'%';b.style.top=o.y+'%';b.title=o.label;b.setAttribute('aria-label',o.label);canvas.append(b);}d.append(canvas);}
 d.append(el('p',preview.presentation?.cue?.description||'','muted small'),el('p',preview.ending||preview.speaker,'eyebrow'),el('p',preview.line));
 if(preview.campaign?.narrative){const storyRoom=el('section','','story-room');renderStoryRoom(storyRoom,preview.campaign.narrative,preview.roomId);d.append(storyRoom);}
 if(preview.worldUpdates?.length){const changes=section('Veränderungen im Raum');for(const u of preview.worldUpdates)changes.append(section(u.label,el('p',u.text)));d.append(changes);}
 const actions=el('div','','preview-actions');for(const c of preview.choices||[])actions.append(btn(c.label,()=>previewAction('choose',c.id)));for(const o of preview.objects||[])actions.append(btn('Untersuchen: '+o.label,()=>previewAction('inspect',o.id)));for(const p of preview.puzzles||[])actions.append(p.challenge?challengeCard(p,id=>previewAction('solve',id)):btn(p.label,()=>previewAction('combine',p.id)));if(preview.investigation&&preview.clues?.length>=2&&(!preview.ending||preview.exploring))actions.append(comparisonCard(preview.clues,id=>previewAction('compare',id)));if(preview.canExplore)actions.append(btn(preview.exploring?'Erkundung beenden':'Fundstücke weiter erkunden',()=>previewAction('explore')));if(preview.notice)d.append(el('p',preview.notice,'small'));for(const c of preview.connections||[])d.append(section(c.title,el('p',c.text,'small')));if(preview.canPause)actions.append(btn('Moment innehalten',()=>previewAction('pause')));if(!preview.ending)actions.append(btn('Raum verlassen',()=>previewAction('leave')));actions.append(btn('Raum zurücksetzen',()=>previewAction('reset')));if(preview.mode==='room')actions.append(btn('Zur Lobby',()=>previewAction('lobby')));d.append(actions);for(const c of preview.clues||[])d.append(el('p',c.title+': '+c.text,'small'));if(preview.feedback)d.append(el('p',preview.feedback));
 if(debug){const detail=el('details');detail.append(el('summary','Interner NPC-Zustand (nur Studio)'));const g=el('div','','debug-grid');for(const k of ['tension','trust','frustration','pressure','strategy'])g.append(el('span',k+': '+debug[k]));detail.append(g);if(debug.decision){const t=document.createElement('table');t.className='utility-table';const head=document.createElement('tr');for(const h of ['Strategie','Utility','Status'])head.append(el('th',h));t.append(head);for(const [id,c] of pairs(debug.decision.candidates)){const tr=document.createElement('tr');tr.append(el('td',id),el('td',c.eligible?String(c.score):'–'),el('td',id===debug.strategy?'Gewählt':c.eligible?'Verfügbar':'Bedingung nicht erfüllt'));t.append(tr);}detail.append(el('h3','Utility-Entscheidung'),t,el('p','Seed: '+debug.seed,'small'));}detail.append(el('pre',pretty(debug),'json'));d.append(detail);}
}
load();
