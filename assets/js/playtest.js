// Optional, local-only evaluation. No telemetry endpoint, account, raw dialog or answer contents.
export const KEY='unentangled-playtest-v1';
export const QUESTIONS={fun:'Wie viel Freude hat dir das Spielen gemacht?',curiosity:'Wie neugierig warst du auf den weiteren Verlauf?',clarity:'Wie verständlich waren Bedienung und Rätsel?',agency:'Wie viel Einfluss hast du auf den Spielverlauf erlebt?',immersion:'Wie stark bist du in die Geschichte eingetaucht?',challenge:'Wie anspruchsvoll waren die Aufgaben?'};
const roomKey=v=>typeof v==='string'&&/^[a-z][a-z0-9_]{0,39}$/.test(v)&&!['constructor','prototype'].includes(v)?v:'lobby';
const blank=()=>({version:1,gameVersion:'0.9.0',enabled:true,activeSeconds:0,rooms:{},lastRoom:'lobby',progress:{rooms:0,discoveries:0,story:false},survey:{}});
const metric=()=>({seconds:0,visits:0,inspections:0,comparisons:0,puzzleAttempts:0,puzzlesSolved:0,dialogueActions:0,pauses:0,exits:0,resets:0,errors:0,worldActions:0,itemsTaken:0,itemUses:0,rotations:0});
const cap=(n,max=1000000)=>Math.min(max,Math.max(0,Math.round(Number.isFinite(n)?n:0)));
export class PlaytestLog{
 constructor(storage,now=()=>performance.now(),{storageKey=KEY,gameVersion='0.9.0'}={}){
  this.storageKey=storageKey;this.gameVersion=gameVersion;
  this.storage=storage;this.now=now;this.data=null;this.last=null;this.clock=now();this.visible=true;this.available=true;
  try{const raw=storage?.getItem(this.storageKey);if(raw){const x=JSON.parse(raw);if(x?.version===1&&x.enabled===true&&x.rooms&&typeof x.rooms==='object')this.data=this.normalize(x);}}catch{this.available=false;}
 }
 normalize(x){
  const n=blank();n.gameVersion=this.gameVersion;n.activeSeconds=cap(x.activeSeconds,864000);n.lastRoom=roomKey(x.lastRoom);
  for(const [id,m] of Object.entries(x.rooms).slice(0,40)){const k=roomKey(id);if(k!==id||!m||typeof m!=='object')continue;n.rooms[k]=metric();for(const key of Object.keys(metric()))n.rooms[k][key]=cap(m[key]);}
  n.progress={rooms:cap(x.progress?.rooms,32),discoveries:cap(x.progress?.discoveries,512),story:x.progress?.story===true};
  for(const id of Object.keys(QUESTIONS))if(Number.isInteger(x.survey?.[id])&&x.survey[id]>=1&&x.survey[id]<=5)n.survey[id]=x.survey[id];
  return n;
 }
 save(){if(!this.data)return;try{this.storage?.setItem(this.storageKey,JSON.stringify(this.data));}catch{this.available=false;}}
 enable(state){this.data=blank();this.data.gameVersion=this.gameVersion;this.clock=this.now();this.last=null;this.observe(state);this.save();}
 erase(){this.data=null;this.last=null;try{this.storage?.removeItem(this.storageKey);}catch{this.available=false;}}
 bucket(id){const k=roomKey(id);if(!this.data.rooms[k])this.data.rooms[k]=metric();return this.data.rooms[k];}
 tick(){const t=this.now(),delta=this.visible?Math.min(15,Math.max(0,(t-this.clock)/1000)):0;this.clock=t;if(!this.data||!this.last)return;
  // Record only foreground time, in bounded increments; approximate, not a measure of attention.
  this.data.activeSeconds=Math.min(864000,this.data.activeSeconds+delta);const b=this.bucket(this.last);b.seconds=Math.min(864000,b.seconds+delta);this.save();
 }
 visibility(visible){this.tick();this.visible=visible;this.clock=this.now();}
 observe(state){if(!this.data||!state)return;const id=roomKey(state.roomId||'lobby');if(this.last!==id){this.tick();this.last=id;this.bucket(id).visits++;}this.data.lastRoom=id;
  this.data.progress=state.mode==='mystery'?{rooms:cap(Object.values(state.goals||{}).filter(Boolean).length,32),discoveries:cap(state.evidence?.length,512),story:!!state.ending}:{rooms:cap(state.campaign?.completed,32),discoveries:cap(state.campaign?.discoveries,512),story:state.campaign?.narrative?.finished===true};this.save();
 }
 action(type,before,after,success){
  if(!this.data||!type||!before)return;this.tick();const b=this.bucket(before.roomId||'lobby');
  if(!success)b.errors++;
  else{
   const keys={inspect:'inspections',compare:'comparisons',solve:'puzzleAttempts',combine:'puzzleAttempts',solve_archive:'puzzleAttempts',solve_finale:'puzzleAttempts',choose:'dialogueActions',pause:'pauses',leave:'exits',reset:'resets',restart_campaign:'resets',advance_world:'worldActions',read_world:'worldActions',reply_world:'worldActions',take:'itemsTaken',use:'itemUses',rotate:'rotations',talk:'dialogueActions',present:'dialogueActions',wait:'worldActions',test_optics:'puzzleAttempts',hypothesis:'puzzleAttempts',finish:'exits'};
   if(keys[type])b[keys[type]]++;
   if(type==='solve'||type==='combine'){if((after?.clues?.length||0)>(before.clues?.length||0))b.puzzlesSolved++;}
   if(type==='solve_archive'&&!before.campaign?.archive?.solved&&after?.campaign?.archive?.solved)b.puzzlesSolved++;
   if(type==='solve_finale'&&!before.campaign?.narrative?.solved&&after?.campaign?.narrative?.solved)b.puzzlesSolved++;
   if(type==='test_optics'&&!before.optics?.solved&&after?.optics?.solved)b.puzzlesSolved++;
   if(type==='hypothesis'&&!before.hypothesis?.solved&&after?.hypothesis?.solved)b.puzzlesSolved++;
  }
  this.observe(after||before);
 }
 rate(id,value){if(!this.data||!Object.hasOwn(QUESTIONS,id))return;if(value>=1&&value<=5&&Number.isInteger(value))this.data.survey[id]=value;else delete this.data.survey[id];this.save();}
 export(){if(!this.data)return null;this.tick();return this.normalize(this.data);}
 csv(){const x=this.export();if(!x)return '';const keys=Object.keys(metric());return [['room',...keys].join(','),...Object.entries(x.rooms).map(([id,m])=>[id,...keys.map(k=>m[k])].join(','))].join('\n')+'\n';}
}
const el=(tag,text='',cls='')=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const btn=(label,fn)=>{const b=el('button',label,'quiet');b.type='button';b.addEventListener('click',fn);return b;};
function download(name,data,type){const url=URL.createObjectURL(new Blob([data],{type})),a=document.createElement('a');a.href=url;a.download=name;a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);}
export function setupPlaytest(root,getState,options={}){
 let storage;try{storage=window.localStorage;}catch{}
 const log=new PlaytestLog(storage,()=>performance.now(),options);
 if(!storage)log.available=false;
 log.visibility(!document.hidden);
 document.addEventListener('visibilitychange',()=>log.visibility(!document.hidden));
 window.addEventListener('pagehide',()=>log.tick());setInterval(()=>log.tick(),10000);
 window.addEventListener('storage',e=>{if(e.key===log.storageKey&&e.newValue===null&&log.data){log.data=null;log.last=null;render();}});
 function render(){
  root.replaceChildren(el('summary','Freiwilliger Playtest'),el('p','Die Auswertung ist optional. Sie erfasst nur ungefähre Vordergrundzeit, Aktionsanzahlen, Spielfortschritt und deine freiwilligen Bewertungen in diesem Browser. Keine Antworttexte, psychologischen Werte, personenbezogenen Kennungen oder automatische Übertragung. Du kannst die Daten selbst exportieren oder löschen.','small'));
  if(!log.data){root.append(btn('Lokalen Playtest starten',()=>{log.enable(getState());render();}));return;}
  root.append(el('p','Lokale Erfassung aktiv. Ein Export erfolgt ausschließlich auf deine Auswahl.','small playtest-active'));
  const questions=el('div','','playtest-questions');
  for(const [id,text] of Object.entries(QUESTIONS)){
   const wrap=el('label',text),select=document.createElement('select');select.name=id;
   const opts=[['','Keine Angabe'],['1','1 – sehr wenig'],['2','2 – eher wenig'],['3','3 – mittel'],['4','4 – eher viel'],['5','5 – sehr viel']];
   for(const [value,title] of opts){const o=el('option',title);o.value=value;select.append(o);}
   select.value=String(log.data.survey[id]||'');select.addEventListener('change',()=>log.rate(id,Number(select.value)));wrap.append(select);questions.append(wrap);
  }
  root.append(questions);
  const controls=el('div','','playtest-controls');
  controls.append(btn('JSON-Auswertung exportieren',()=>download(options.storageKey?'unentangled-mystery-playtest.json':'unentangled-playtest.json',JSON.stringify(log.export(),null,2),'application/json')),btn('Raumstatistik als CSV',()=>download(options.storageKey?'unentangled-mystery-playtest.csv':'unentangled-playtest.csv',log.csv(),'text/csv')),btn('Erfassung beenden und Daten löschen',()=>{log.erase();render();}));
  root.append(controls);if(!log.available)root.append(el('p','Der Browserspeicher ist nicht verfügbar. Daten bleiben nur für diese geöffnete Seite erhalten.','small'));
 }
 render();return log;
}
