// Scene presentation consumes only the public view supplied by the PHP engine.
const allowedAsset = path => typeof path==='string' && /^assets\/svg\/[a-zA-Z0-9_-]+\.svg$/.test(path);
const versioned = path => path+'?v=0.2.0';
const $=id=>document.getElementById(id);
export class SceneRenderer {
  constructor(onInspect) { this.onInspect=onInspect;this.actor=null;this.lastActor='';this.lastPose=''; }
  render(state,busy) {
    const scene=$('scene'), p=state.presentation||{}, cue=p.cue||{};
    const pose=['open','reflective','tense','neutral'].includes(cue.pose)?cue.pose:'neutral';
    scene.dataset.atmosphere=['neutral','uncertain','tense'].includes(state.atmosphere)?state.atmosphere:'neutral';
    scene.dataset.pose=pose;scene.dataset.ended=state.ending?'true':'false';
    if(allowedAsset(state.scene)&&$('scene-image').getAttribute('src')!==versioned(state.scene)) $('scene-image').src=versioned(state.scene);
    $('location').textContent=p.location||'Raum';
    $('scene-time').textContent=p.time||'';
    $('room-label').textContent=(p.chapter||'01')+' / '+state.title;
    $('scene-description').textContent=p.description||'';
    $('cue').textContent=cue.description||'';
    $('ending-overlay').hidden=!state.ending;
    $('ending-title').textContent=state.ending||'';
    this.renderActor(p.actor,pose);
    this.renderObjects(state.objects,busy);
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
      // Optional frame variants. All other characters can provide just the base.
      const suffix=actor.id==='alex'&&['reflective','tense'].includes(pose)?'-'+pose:'';
      const asset=actor.asset.replace(/\.svg$/,suffix+'.svg');
      this.actor.img.src=versioned(asset);this.lastPose=pose;
    }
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
      b.addEventListener('click',()=>this.onInspect(o.id,o.kind));return b;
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
