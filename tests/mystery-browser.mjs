import {chromium} from 'playwright';
import assert from 'node:assert/strict';
const browser=await chromium.launch({headless:true,args:['--no-sandbox']});
const base=process.env.GAME_URL||'http://127.0.0.1:8080';
try{
 for(const viewport of [{width:1280,height:900},{width:390,height:844}]){
  const context=await browser.newContext({viewport,reducedMotion:'reduce'}),page=await context.newPage(),errors=[];
  page.on('pageerror',e=>errors.push(e.message));
  const idle=()=>page.waitForFunction(()=>document.querySelector('#m-root').getAttribute('aria-busy')==='false');
  const click=async locator=>{await locator.click();await idle();};
  const move=id=>click(page.locator('.m-navigation [data-room="'+id+'"]'));
  const inspect=id=>click(page.locator('[data-focus="obj:'+id+'"]'));
  const take=()=>click(page.locator('.m-interact').getByRole('button',{name:'Aufnehmen',exact:true}));
  const use=async(item,id)=>{await click(page.locator('[data-belt="'+item+'"]'));await inspect(id);if(await page.locator('[data-belt="'+item+'"][aria-pressed="true"]').count())await click(page.locator('[data-belt="'+item+'"]'));};
  await page.goto(base+'/mystery.php');await page.locator('.m-scene').waitFor({state:'visible'});await idle();
  assert.equal(await page.locator('.m-header h1').textContent(),'Eingangshalle');
  await move('office');await inspect('hook');await take();await use('key','drawer');
  assert.equal(await page.locator('[data-belt="drawing"]').count(),1);
  await move('workshop');await inspect('manifest');await inspect('repair');await inspect('crate');await take();await use('filter','projector');
  assert.equal(await page.locator('[data-rotate]').count(),6);
  await click(page.getByRole('button',{name:'Projektion prüfen',exact:true}));assert.match(await page.locator('.m-feedback').innerText(),/noch nicht/);
  const a=[2,1,2,0,3,0];for(let i=0;i<6;i++)for(let j=0;j<a[i];j++)await click(page.locator('[data-rotate="'+i+'"]'));
  assert.equal(await page.locator('[data-lit="true"]').count(),6);
  await click(page.getByRole('button',{name:'Projektion prüfen',exact:true}));assert.equal(await page.locator('[data-belt="frame"]').count(),1);
  await inspect('secret');await move('hall');await move('cafe');await inspect('photo');
  await click(page.locator('[data-tab="evidence"]'));
  for(const id of ['manifest','receipt','photo'])await page.locator('.m-board input[value="'+id+'"]').check();
  await page.getByLabel('Erklärung',{exact:true}).selectOption('transport');
  await click(page.getByRole('button',{name:'Verbindung prüfen',exact:true}));
  await move('gallery');await use('drawing','display');await use('frame','wall');
  assert.equal(await page.locator('.m-mirror').count(),1);assert.equal(await page.locator('.m-art').count(),1);
  await click(page.locator('[data-finish="exhibit"]'));await page.locator('.m-ending').waitFor({state:'visible'});
  await page.reload();await page.locator('.m-ending').waitFor({state:'visible'});
  assert.equal(await page.evaluate(()=>localStorage.getItem('unentangled-mystery-playtest-v1')),null);
  await page.locator('#m-playtest summary').click();await page.getByRole('button',{name:'Lokalen Playtest starten'}).click();
  assert.ok(await page.evaluate(()=>localStorage.getItem('unentangled-mystery-playtest-v1')));
  await page.getByRole('button',{name:'Erfassung beenden und Daten löschen'}).click();
  assert.equal(await page.evaluate(()=>localStorage.getItem('unentangled-mystery-playtest-v1')),null);
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth+2),true);
  assert.deepEqual(errors,[]);
  console.log('Mystery browser passed '+viewport.width+'px');await context.close();
 }
}finally{await browser.close();}
