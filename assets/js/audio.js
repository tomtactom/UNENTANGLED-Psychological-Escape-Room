/**
 * Procedural, original audio. No external files or microphone access.
 * AudioContext is created/resumed only after an explicit user gesture.
 */
export class Soundscape {
  constructor() { this.ctx=null; this.master=null; this.ambient=null; this.ambientGain=null; this.enabled=false; this.volume=.35; this.active=false; this.scene='office'; }
  async enable() {
    const Audio = window.AudioContext || window.webkitAudioContext;
    if (!Audio) return false;
    try {
      if (!this.ctx) {
        this.ctx=new Audio();
        this.master=this.ctx.createGain(); this.master.gain.value=0;
        this.master.connect(this.ctx.destination);
      }
      await this.ctx.resume();
      this.enabled=this.ctx.state==='running';
      this.update(); return this.enabled;
    } catch { this.enabled=false; return false; }
  }
  setVolume(value) { this.volume=Math.max(0,Math.min(1,value/100)); this.update(); }
  setScene(scene) { if(scene===this.scene)return;this.scene=scene;const active=this.active;this.setActive(false);this.setActive(active); }
  setActive(active) { this.active=active; this.update(); }
  disable() { this.enabled=false; this.update(); }
  update() {
    if (!this.ctx || !this.master) return;
    const t=this.ctx.currentTime;
    this.master.gain.setTargetAtTime(this.enabled&&!document.hidden?this.volume:0,t,.045);
    const shouldPlay=this.enabled&&this.active&&!document.hidden;
    if (shouldPlay&&!this.ambient) this.startAmbience();
    if (!shouldPlay&&this.ambient) {
      this.ambientGain.gain.setTargetAtTime(0,t,.04);
      this.ambient.stop(t+.22); this.ambient=null; this.ambientGain=null;
    }
  }
  startAmbience() {
    const ctx=this.ctx, frames=ctx.sampleRate*3, buffer=ctx.createBuffer(1,frames,ctx.sampleRate);
    const data=buffer.getChannelData(0); let value=0;
    for(let i=0;i<frames;i++){value=.97*value+.03*(Math.random()*2-1);data[i]=value;}
    // Fade the loop boundaries to avoid clicks.
    for(let i=0;i<1200;i++){const f=i/1200;data[i]*=f;data[frames-1-i]*=f;}
    const source=ctx.createBufferSource(), low=ctx.createBiquadFilter(), gain=ctx.createGain();
    source.buffer=buffer;source.loop=true;low.type='lowpass';low.frequency.value=({office:420,family:310,cafe:760,apartment:250,university:510,party:920})[this.scene]||420;gain.gain.value=0;
    source.connect(low).connect(gain).connect(this.master);source.start();
    gain.gain.setTargetAtTime(.14,ctx.currentTime,.25);
    source.onended=()=>{source.disconnect();low.disconnect();gain.disconnect();};
    this.ambient=source;this.ambientGain=gain;
  }
  tone(freq,delay,duration,amp,type='sine',endFreq=freq) {
    if (!this.enabled||!this.ctx||this.ctx.state!=='running'||document.hidden) return;
    const t=this.ctx.currentTime+delay, osc=this.ctx.createOscillator(), gain=this.ctx.createGain();
    osc.type=type;osc.frequency.setValueAtTime(freq,t);osc.frequency.exponentialRampToValueAtTime(endFreq,t+duration);
    gain.gain.setValueAtTime(.0001,t);gain.gain.exponentialRampToValueAtTime(amp,t+.015);
    gain.gain.exponentialRampToValueAtTime(.0001,t+duration);
    osc.connect(gain).connect(this.master);osc.start(t);osc.stop(t+duration+.01);
    osc.onended=()=>{osc.disconnect();gain.disconnect();};
  }
  play(event) {
    switch(event) {
      case 'inspect': this.tone(470,0,.12,.12,'triangle',300); break;
      case 'combine': this.tone(440,0,.18,.12);this.tone(587,.09,.25,.1); break;
      case 'choose': this.tone(240,0,.13,.09,'triangle',200); break;
      case 'ending': this.tone(330,0,.35,.08);this.tone(440,.13,.45,.07);this.tone(523,.26,.7,.065); break;
      case 'reset': this.tone(330,0,.22,.07,'sine',440); break;
      case 'enabled': this.tone(440,0,.16,.07); break;
    }
  }
}
