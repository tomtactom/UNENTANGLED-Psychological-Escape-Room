// Public, observable fictional events only. Shared by the game and campaign preview.
const el=(tag,text='',cls='')=>{const e=document.createElement(tag);e.textContent=text;if(cls)e.className=cls;return e;};
const btn=(label,fn,busy=false,cls='quiet')=>{const b=el('button',label,cls);b.type='button';b.disabled=busy;b.addEventListener('click',fn);return b;};
const props={note:'world-note.svg',document:'world-document.svg',schedule:'world-schedule.svg',object:'world-object.svg'};
export function renderLiving(root,w,busy,action){
  root.replaceChildren();root.hidden=!w;if(!w)return;
  const header=el('div','','living-header'),title=el('div');
  title.append(el('p','DAS HAUS LEBT','eyebrow'),el('h2','Was inzwischen passiert ist'));
  const time=el('span','Zeitabschnitt '+w.clock,'living-clock');header.append(title,time);root.append(header);
  root.append(el('p','Auch außerhalb deiner Gespräche geschehen Dinge. Die Figuren organisieren eigene Vorhaben und hinterlassen Nachrichten und Gegenstände.','muted small'));
  const controls=el('div','','living-controls');
  controls.append(el('span',w.unread?w.unread+' ungelesene Nachrichten':'Keine ungelesenen Nachrichten','small'),btn('Zeit verstreichen lassen',()=>action('advance_world'),busy||!w.canAdvance));
  root.append(controls);
  if(w.canAdvance)root.append(el('p','Es gibt offene Entwicklungen. Du kannst einen Zeitschritt abwarten oder einen neuen Raum erkunden.','muted small'));
  if(!w.events.length)root.append(el('p','Noch ist es ruhig im Haus. Beginne eine Begegnung oder lass einen Moment verstreichen.','small muted'));
  const feed=el('div','','living-feed');
  for(const event of w.events){
    const card=el('article','','living-event');card.dataset.event=event.id;
    const meta=el('div','','living-event-meta');meta.append(el('span',event.cast.join(' & ')+' · Abschnitt '+event.tick,'eyebrow'),el('span',event.read?'Gelesen':'Neu','living-event-status'));
    card.append(meta,el('h3',event.title));
    if(!event.read)card.append(btn('Nachricht öffnen',()=>action('read_world',event.id),busy,'primary'));
    else{
      card.append(el('p',event.message));
      const dialogue=el('div','','living-dialogue');dialogue.append(el('p',event.cast.length>1?'Zwischen den Figuren':'Nachricht der Figur','eyebrow'));
      for(const line of event.dialogue){const row=el('div','','living-line');row.append(el('strong',line.actor),el('p',line.text));dialogue.append(row);}
      card.append(dialogue);
      if(event.reply){const reply=el('div','','living-reply');reply.append(el('p','Deine Antwort','eyebrow'),el('p',event.reply.label),el('p',event.reply.text,'muted small'));card.append(reply);}
      else if(event.choices.length){const choices=el('div','','living-choices');choices.append(el('p','Optional: Du kannst darauf eingehen oder die Begegnung offenlassen.','muted small'));for(const c of event.choices)choices.append(btn(c.label,()=>action('reply_world',c.id),busy));card.append(choices);}
    }
    feed.append(card);
  }
  root.append(feed);
  if(w.links.length){const links=el('section','','living-links');links.append(el('h3','Zwischen den Figuren'));for(const l of w.links){const pair=el('div','','living-link');pair.append(el('strong',l.people.join(' ↔ ')),el('p',l.description,'small'),el('p',l.encounters+' gemeinsame Ereignisse','muted small'));links.append(pair);}root.append(links);}
}
export function renderRoomUpdates(layer,panel,updates,w,busy,action,onLobby){
  layer.replaceChildren();panel.replaceChildren();panel.hidden=!updates.length&&!w?.unread;
  if(w?.unread){const notice=el('div','','living-room-notice');notice.append(el('p',w.unread+' neue Nachrichten im Haus.','small'),btn('Zur Nachrichtenübersicht',onLobby,busy));panel.append(notice);}
  if(!updates.length)return;
  panel.append(el('p','SPUREN DER ZEIT','eyebrow'),el('h3','Seit deiner letzten Begegnung'));
  for(const u of updates){
    const detail=el('details','','living-update');detail.dataset.update=u.id;
    detail.append(el('summary',u.label),el('p',u.text));panel.append(detail);
    const marker=btn('',()=>{detail.open=true;detail.scrollIntoView({block:'nearest'});detail.querySelector('summary').focus({preventScroll:true});},busy,'living-prop');
    marker.dataset.worldProp=u.id;marker.title=u.label;marker.setAttribute('aria-label',u.label+' ansehen');marker.style.left=u.x+'%';marker.style.top=u.y+'%';
    const img=document.createElement('img');img.src='assets/svg/'+(props[u.kind]||props.note)+'?v=0.8.0';img.alt='';marker.append(img,el('span',u.label));layer.append(marker);
  }
}
