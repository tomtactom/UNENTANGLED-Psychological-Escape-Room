// Scene presentation consumes only the public view supplied by the PHP engine.
const allowedAsset = path => typeof path==='string' && /^assets\/svg\/[a-zA-Z0-9_-]+\.svg$/.test(path);
const versioned = path => path+'?v=0.7.0';
const $=id=>document.getElementById(id);
export class SceneRenderer {
  constructor(onInspect,onLeave,onTalk) { this.onInspect=onInspect;this.onLeave=onLeave;this.onTalk=onTalk;this.actor=null;this.lastActor='';this.lastPose=''; }
  render(state,busy) {
    const scene=$('scene'), p=state.presentation||{}, cue=p.cue||{};
    const pose=['open','reflective','tense','neutral'].includes(cue.pose)?cue.pose:'neutral';
    scene.dataset.atmosphere=['neutral','uncertain','tense'].includes(state.atmosphere)?state.atmosphere:'neutral';
    scene.dataset.pose=pose;scene.dataset.ended=state.ending&&!state.exploring?'true':'false';
    if(allowedAsset(state.scene)&&$('scene-image').getAttribute('src')!==versioned(state.scene)) $('scene-image').src=versioned(state.scene);
    $('scene-image').alt=p.alt||'Interaktiver Raum';
    $('location').textContent=p.location||'Raum';
    $('scene-time').textContent=p.time||'';
    $('room-label').textContent=(p.chapter||'01')+' / '+state.title;
    $('scene-description').textContent=p.description||'';
    $('cue').textContent=cue.description||'';
    $('ending-overlay').hidden=!state.ending||state.exploring;
    $('ending-title').textContent=state.ending||'';
    this.renderActor(p.actor,pose);
    this.renderObjects(state.objects,busy);
    this.renderSceneControls(state,busy);
  }
  renderActor(actor,pose) {
    if(!actor||!allowedAsset(actor.asset)) { $('actor-layer').replaceChildren();this.actor=null;this.lastActor='';return; }
    if(!this.actor||this.lastActor!==actor.id) {
      const holder=document.createElement('div');holder.className='actor';
      const img=document.createElement('img');img.alt='';img.className='actor-image';
      const name=document.createElement('span');name.className='actor-name';name.textContent=actor.name;
      holder.append(img,name);$('actor-layer').replaceChildren(holder);this.actor={holder,img};this.lastActor=actor.id;this.lastPose='';
    }
    const bounded=(n,f)=>Number.isFinite(Number(n))?Math.max(0,Math.min(100,Number(n))):f;
    this.actor.holder.style.left=bounded(actor.x,72)+'%';this.actor.holder.style.top=bounded(actor.y,71)+'%';this.actor.holder.style.width=bounded(actor.width,22)+'%';
    if(this.lastPose!==pose){
      // Optional pose assets are authored in the level, not hardcoded to a character.
      const variant=actor.variants?.[pose];
      const asset=allowedAsset(variant)?variant:actor.asset;
      this.actor.img.src=versioned(asset);this.lastPose=pose;
    }
  }
  renderSceneControls(state,busy) {
    if(state.ending)return;
    const p=state.presentation||{};
    const add=(point,label,icon,action)=>{
      if(!point||!Number.isFinite(point.x)||!Number.isFinite(point.y))return;
      const b=document.createElement('button');b.type='button';b.className='hotspot scene-control';b.disabled=busy;b.title=label;b.setAttribute('aria-label',label);
      b.style.left=point.x+'%';b.style.top=point.y+'%';
      const marker=document.createElement('span');marker.className='marker';marker.textContent=icon;marker.setAttribute('aria-hidden','true');
      const text=document.createElement('span');text.className='marker-label';text.textContent=label;b.append(marker,text);b.addEventListener('click',action);$('hotspots').append(b);
    };
    add(p.actor?.interaction,'Mit '+(p.actor?.name||'der Figur')+' sprechen','…',this.onTalk);
    add(p.exit,p.exit?.label||'Ausgang','↗',this.onLeave);
  }
  renderObjects(objects,busy) {
    const active=document.activeElement, focusId=active?.dataset?.object;
    const make=(o,list=false)=>{
      const b=document.createElement('button');b.type='button';b.dataset.object=o.id;
      b.className=list?'object-button':'hotspot'+(o.found?' found':'');
      b.disabled=busy;b.title=o.label;
      b.setAttribute('aria-label',o.label+(o.found?', bereits untersucht':' untersuchen'));
      if(list){b.textContent=(o.found?'✓ · ':'')+o.label;}
      else {
        const marker=document.createElement('span');marker.className='marker';marker.textContent=o.found?'✓':'＋';marker.setAttribute('aria-hidden','true');
        const label=document.createElement('span');label.className='marker-label';label.textContent=o.label;
        b.append(marker,label);b.style.left=o.x+'%';b.style.top=o.y+'%';
      }
      b.addEventListener('click',()=>this.onInspect(o.id,o.kind,b));return b;
    };
    $('hotspots').replaceChildren(...objects.map(o=>make(o)));
    $('object-list').replaceChildren(...objects.map(o=>make(o,true)));
    if(focusId&&!busy) {
      const candidates=[...document.querySelectorAll('[data-object]')];
      const target=candidates.find(b=>b.dataset.object===focusId&&b.getClientRects().length);
      target?.focus({preventScroll:true});
    }
  }
}
