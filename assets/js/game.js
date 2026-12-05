import {renderWorld} from './world.js?v=0.6.0';
import {Soundscape} from './audio.js?v=0.6.0';
import {SceneRenderer} from './scene.js?v=0.6.0';
import {loadPreferences,savePreferences,applyPreferences} from './preferences.js?v=0.6.0';

const $=id=>document.getElementById(id);
const audio=new Soundscape(), prefs=loadPreferences();
let state=null,csrf='',busy=false,confirmType='',inspectionKind='document',lastFocus=null,audioPending=false;
const renderer=new SceneRenderer((id,kind,trigger)=>{inspectionKind=kind;request('inspect',id,trigger);},()=>askConfirm('leave'),()=>{$('speaker').focus();$('dialogue').scrollIntoView({block:'nearest'});});
const button=(label,fn,cls='')=>{const b=document.createElement('button');b.type='button';b.className=cls;b.textContent=label;b.disabled=busy;b.addEventListener('click',fn);return b;};
const el=(tag,value,cls)=>{const e=document.createElement(tag);e.textContent=value;if(cls)e.className=cls;return e;};
const status=message=>{$('status').textContent=message;};
function syncSettings() {
  applyPreferences(prefs);$('motion').value=prefs.motion;$('markers').checked=prefs.markers;
  $('volume').value=prefs.volume;$('audio-enabled').checked=audio.enabled;$('audio-enabled').disabled=audioPending;$('sound').disabled=audioPending;
  $('sound').setAttribute('aria-pressed',String(audio.enabled));$('sound').textContent=audio.enabled?'Ton an':'Ton aus';
  audio.setVolume(prefs.volume);
}
syncSettings();
// Playback is opt-in on every page load. Volume and display preferences persist.
async function setSound(on) {
  if(audioPending)return;
  audioPending=true;syncSettings();
  try { if(on){const ok=await audio.enable();if(ok)audio.play('enabled');else status('Ton ist in diesem Browser nicht verfügbar.');}else audio.disable(); }
  finally {audioPending=false;syncSettings();}
}
$('sound').addEventListener('click',()=>setSound(!audio.enabled));
$('audio-enabled').addEventListener('change',e=>setSound(e.target.checked));
$('volume').addEventListener('input',e=>{prefs.volume=Number(e.target.value);savePreferences(prefs);syncSettings();});
$('motion').addEventListener('change',e=>{prefs.motion=e.target.value;savePreferences(prefs);syncSettings();});
$('markers').addEventListener('change',e=>{prefs.markers=e.target.checked;savePreferences(prefs);syncSettings();if(!prefs.markers)$('object-details').open=true;});
if(!prefs.markers)$('object-details').open=true;
document.addEventListener('visibilitychange',()=>audio.update());
function openDialog(id,origin=document.activeElement){const d=$(id);if(!d.open){lastFocus=origin;d.showModal();}}
function closeDialog(id){const d=$(id);if(d.open){const target=lastFocus;d.close();if(target?.isConnected&&!target.disabled)target.focus({preventScroll:true});}}
document.querySelectorAll('[data-close]').forEach(b=>b.addEventListener('click',()=>closeDialog(b.dataset.close)));
document.querySelectorAll('dialog').forEach(d=>d.addEventListener('close',()=>{const target=lastFocus;lastFocus=null;if(target?.isConnected&&!target.disabled)target.focus({preventScroll:true});else if(d.id==='inspection')$('speaker').focus({preventScroll:true});}));
$('settings-open').addEventListener('click',()=>openDialog('settings'));
function askConfirm(type) {
  if(busy||!state)return;confirmType=type;
  $('confirm-title').textContent=type==='restart_campaign'?'Gesamte Kampagne zurücksetzen?':type==='reset'?'Raum neu beginnen?':'Raum verlassen?';
  $('confirm-text').textContent=type==='restart_campaign'?'Alle Raumstände, Entdeckungen und bisherigen Begegnungen werden gelöscht.':type==='reset'?'Der aktuelle Raumzustand wird zurückgesetzt. Der erste Kampagnenausgang bleibt erhalten.':'Du kannst das Gespräch hier beenden. Daraus entsteht ein eigener Ausgang.';
  $('confirm-action').textContent=type==='restart_campaign'||type==='reset'?'Neu beginnen':'Verlassen';
  openDialog('confirm');
}
$('confirm-action').addEventListener('click',()=>{const type=confirmType;closeDialog('confirm');if(type)request(type);});
$('pause-conversation').addEventListener('click',()=>request('pause'));
$('leave').addEventListener('click',()=>askConfirm('leave'));
$('reset').addEventListener('click',()=>askConfirm('reset'));
$('campaign-reset').addEventListener('click',()=>askConfirm('restart_campaign'));
$('lobby-back').addEventListener('click',()=>request('lobby'));
$('retry').addEventListener('click',()=>request());
function showInspection(clue,kind,origin) {
  if(!clue)return;
  $('inspection-title').textContent=clue.title;$('inspection-text').textContent=clue.text;
  $('inspection-art').dataset.kind=kind||'document';
  $('inspection-art').replaceChildren(el('span',({screen:'PROJEKT / 01',calendar:'FR / 16:45',folder:'PROJEKT / STATUS',board:'TEAM / NOTIZ',connection:'VERKNÜPFUNG'})[kind]||'ENTDECKUNGSBUCH'));
  const detail=$('inspection-detail');detail.replaceChildren();
  for(const row of clue.detail||[])detail.append(el('dt',row.label),el('dd',row.value));
  openDialog('inspection',origin);
}
function render() {
  if(!state)return;
  $('title').textContent=state.title;$('subtitle').textContent=state.subtitle;
  const lobby=state.mode==='lobby';
  $('lobby-view').hidden=!lobby;$('room-view').hidden=lobby;
  $('chapter-label').textContent=lobby?'DAS HAUS DER BEGEGNUNGEN':'DAS HAUS DER BEGEGNUNGEN / KAPITEL '+(state.presentation?.chapter||'');
  $('save-status').textContent='Automatisch gespeichert · '+state.campaign.completed+' / '+state.campaign.total+' Räume';
  if(lobby){renderWorld(state.campaign,busy,id=>request('enter',id));audio.setActive(false);return;}
  $('lobby-back').disabled=busy;
  const previous=state.previousEncounters||[];
  $('previous-encounters').hidden=previous.length===0;
  $('previous-encounters').textContent=previous.length?'Frühere Begegnung: '+previous.map(e=>e.room+' — '+e.ending).join(' · '):'';
  $('replay-note').hidden=!state.replay;
  renderer.render(state,busy);
  $('speaker').textContent=state.ending?'AUSGANG · '+state.ending:state.speaker;
  $('dialogue-tag').textContent=state.ending?'Abschluss':'Dialog';
  $('line').textContent=state.line;
  $('feedback').textContent=state.feedback||'';$('feedback').hidden=!state.feedback;
  $('pause-conversation').hidden=!state.canPause;$('pause-conversation').disabled=busy;$('pause-caption').hidden=!state.canPause;
  $('leave').disabled=busy||!!state.ending;$('reset').disabled=busy;
  $('choices').replaceChildren(...state.choices.map(c=>button(c.label,()=>request('choose',c.id),'choice')));
  if(state.ending)$('choices').append(button('Zur Lobby',()=>request('lobby'),'primary'),button('Anderen Weg erkunden',()=>askConfirm('reset'),'quiet'));
  $('progress').textContent=String(state.clues.length);
  $('clues').replaceChildren(...state.clues.map(c=>{
    const d=document.createElement('article');d.className='clue';
    const b=button(c.title,()=>showInspection(c,'document'),'clue-open');d.append(b,el('p',c.text));return d;
  }));
  if(!state.clues.length)$('clues').append(el('p','Noch keine Fundstücke. Die Gegenstände im Raum bieten Hinweise.','empty'));
  $('puzzles').replaceChildren(...state.puzzles.map(p=>button(p.label,()=>request('combine',p.id),'combine')));
  $('debrief').hidden=!state.debrief;
  const panel=$('debrief-content');panel.replaceChildren();
  if(state.debrief){
    panel.append(el('p',state.debrief.intro,'small'));
    for(const [key,label] of [['motives','Beziehungsmotive'],['schemas','Schemata und Kompensation'],['relationship','Beziehungskredit']]){
      panel.append(el('h3',label),el('p',state.debrief[key]));
    }
    if(state.debrief.strategies.length){panel.append(el('h3','Erlebte Reaktionen'));const ul=document.createElement('ul');for(const line of state.debrief.strategies)ul.append(el('li',line));panel.append(ul);}
  }else $('debrief').open=false;
  audio.setScene(state.presentation?.ambience||'office');audio.setActive(!state.ending);
}
async function request(type,id='',trigger=null) {
  if(busy||type&&!state)return;
  const previous=state, origin=trigger||document.activeElement, objectId=origin?.dataset?.object, fromList=origin?.classList.contains('object-button');busy=true;$('game').setAttribute('aria-busy','true');render();$('retry').hidden=true;status('…');
  let success=false;
  try {
    const options=type?{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify({type,id,revision:state.revision})}:{};
    const response=await fetch('api/game.php',{cache:'no-store',credentials:'same-origin',...options});
    const data=await response.json();
    if(data.state){state=data.state;csrf=data.csrf;}
    if(!response.ok)throw new Error(data.error||'Anfrage fehlgeschlagen.');
    status(data.state.notice||'');success=true;
  }catch(e){status(e.message||'Verbindung fehlgeschlagen.');$('retry').hidden=false;}
  finally{busy=false;$('game').removeAttribute('aria-busy');render();}
  if(success&&type) {
    if(['enter','lobby','restart_campaign'].includes(type)){$('title').focus({preventScroll:true});window.scrollTo(0,0);audio.play('choose');return;}
    const newly=state.clues.find(c=>!previous?.clues.some(old=>old.id===c.id));
    if(state.ending&&!previous?.ending){audio.play('ending');$('speaker').focus({preventScroll:true});}
    else audio.play(type);
    if(type==='inspect'||type==='combine'){
      // Re-inspection uses the visible notice; the server does not reveal undiscovered data.
      const clue=newly||state.clues.find(c=>c.text===state.notice);
      const target=objectId?[...document.querySelectorAll('[data-object]')].find(b=>b.dataset.object===objectId&&b.classList.contains('object-button')===fromList):$('speaker');
      showInspection(clue,type==='combine'?'connection':inspectionKind,target||$('speaker'));
    }else if(type==='choose'||type==='pause'||type==='reset') {
      $('dialogue').classList.remove('arrive');void $('dialogue').offsetWidth;$('dialogue').classList.add('arrive');
      $('speaker').focus({preventScroll:true});
    }
  }
}
request();
