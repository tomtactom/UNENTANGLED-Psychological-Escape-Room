import {renderMystery} from './mystery-ui.js?v=0.13.0';
import {Soundscape} from './audio.js?v=0.13.0';
import {setupPlaytest} from './playtest.js?v=0.13.0';
const $=id=>document.getElementById(id);
let state=null,csrf='',busy=false;
const ui={selected:'',target:'',actor:'',tab:'inventory',markers:true,option:'',proof:[]};
const audio=new Soundscape();
const draw=()=>{$('m-root').setAttribute('aria-busy',String(busy));renderMystery($('m-root'),state,request,ui,busy,draw);};
const log=setupPlaytest($('m-playtest'),()=>state,{storageKey:'unentangled-mystery-playtest-v1',gameVersion:'0.13.0'});
async function request(type='',id=''){
 if(busy)return;busy=true;const previous=state;let ok=false;draw();$('m-retry').hidden=true;
 try{
  const options=type?{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':csrf},body:JSON.stringify({type,id,revision:state.revision})}:{};
  const r=await fetch('api/mystery.php',options),d=await r.json();if(d.csrf)csrf=d.csrf;if(d.state)state=d.state;
  if(!r.ok)throw Error(d.error||'Verbindung fehlgeschlagen.');
  ok=true;$('m-load').textContent='Automatisch gespeichert';
  if(type==='reset'){ui.selected='';ui.target='';ui.actor='';ui.option='';ui.proof=[];ui.tab='inventory';}
  if(type==='take'||type==='use'||type==='inspect')audio.play('inspect');
  if(type==='test_optics'||type==='hypothesis')audio.play('combine');
  if(type==='finish')audio.play('ending');
  audio.setScene(state.roomId);audio.setActive(!state.ending);
 }catch(e){$('m-load').textContent=e.message;$('m-retry').hidden=false;}
 finally{busy=false;draw();if(type)log.action(type,previous,state,ok);else if(ok)log.observe(state);}
}
$('m-retry').addEventListener('click',()=>request());
$('m-sound').addEventListener('click',async()=>{if(audio.enabled)audio.disable();else await audio.enable();$('m-sound').textContent=audio.enabled?'Ton an':'Ton aus';$('m-sound').setAttribute('aria-pressed',String(audio.enabled));});
document.addEventListener('visibilitychange',()=>audio.update());
const reset=document.createElement('button');reset.type='button';reset.className='quiet';reset.textContent='Mystery-Spielstand zurücksetzen';reset.addEventListener('click',()=>{if(state&&!busy&&confirm('Dieses Abenteuer neu beginnen? Die klassische Kampagne bleibt erhalten.'))request('reset');});$('m-playtest').after(reset);
request();
