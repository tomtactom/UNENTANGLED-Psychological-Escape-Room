// Lobby renders only public campaign metadata; PHP decides accessibility.
const $=id=>document.getElementById(id);
const el=(tag,text,cls)=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const labels={available:'Verfügbar',locked:'Verschlossen',in_progress:'Begonnen',completed:'Abgeschlossen'};
export function renderWorld(campaign,busy,onEnter){
  $('world-hero-total').textContent=campaign.total+' BEGEGNUNGEN';
  $('world-completed').textContent=campaign.completed+' / '+campaign.total;
  $('world-discoveries').textContent=campaign.discoveries;
  $('world-endings').textContent=campaign.endings;
  $('world-progress').max=campaign.total;$('world-progress').value=campaign.completed;
  $('world-finished').hidden=!campaign.finished;
  $('campaign-reset').disabled=busy;
  $('world-rooms').replaceChildren(...campaign.rooms.map(room=>{
    const article=document.createElement('article');article.className='world-room';article.dataset.status=room.status;
    const image=document.createElement('img');image.alt='';image.loading='lazy';
    if(/^assets\/svg\/[a-zA-Z0-9_-]+\.svg$/.test(room.scene))image.src=room.scene+'?v=0.8.0';
    const body=document.createElement('div');body.className='world-room-body';
    const meta=el('p','TÜR '+room.chapter+' · '+labels[room.status],'eyebrow');
    body.append(meta,el('h3',room.room),el('p',room.title,'room-title'),el('p',room.summary,'muted small'),el('p',room.theme+' · '+room.actor,'room-theme'));
    if(room.status==='locked')body.append(el('p','Verfügbar nach: '+room.requires.join(' und '),'small muted'));
    if(room.ending)body.append(el('p','Erster Ausgang: '+room.ending,'world-ending'));
    if(room.endings.length>1)body.append(el('p','Erlebte Ausgänge: '+room.endings.join(' · '),'small muted'));
    if(room.trace!==null&&room.trace!==undefined)body.append(el('p',room.trace?'Spur gefunden':'Spur noch offen',room.trace?'world-ending':'small muted'));
    if(room.worldChanges&&room.status!=='locked')body.append(el('p',room.worldChanges+' neue Spuren im Raum','world-change-label'));
    if(room.discoveries)body.append(el('p',room.discoveries+' Entdeckungen','small muted'));
    const enter=document.createElement('button');enter.type='button';enter.className='full '+(room.status==='locked'?'quiet':'primary');
    enter.dataset.room=room.id;enter.textContent=({available:'Raum betreten',in_progress:'Fortsetzen',completed:'Raum ansehen / erneut erkunden',locked:'Noch verschlossen'})[room.status];
    enter.disabled=busy||room.status==='locked';enter.addEventListener('click',()=>onEnter(room.id));
    body.append(enter);article.append(image,body);return article;
  }));
  const chronicle=$('world-chronicle');chronicle.replaceChildren();
  if(!campaign.relationships.length)chronicle.append(el('p','Deine Begegnungen erscheinen hier, sobald du einen Raum abgeschlossen hast.','muted small'));
  for(const person of campaign.relationships){
    const block=document.createElement('section');block.className='chronicle-person';
    block.append(el('h3',person.name));
    for(const encounter of person.encounters)block.append(el('p',encounter.room+' — '+encounter.ending,'small'));
    chronicle.append(block);
  }
}
