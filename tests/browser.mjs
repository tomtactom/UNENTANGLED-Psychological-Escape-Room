// Optional development-only browser smoke test; the game itself needs no Node.js.
import {chromium} from 'playwright';
import assert from 'node:assert/strict';
const browser=await chromium.launch({headless:true,args:['--no-sandbox']});
const base=process.env.GAME_URL||'http://127.0.0.1:8080';
const wait=async page=>{await page.waitForFunction(()=>document.querySelector('#game').getAttribute('aria-busy')!=='true'&&document.querySelector('#reset').disabled===false);};
try {
 for(const viewport of [{width:1280,height:900},{width:390,height:844}]){
  const context=await browser.newContext({viewport,reducedMotion:'reduce'});
  const page=await context.newPage();const errors=[];
  page.on('pageerror',e=>errors.push(e.message));
  page.on('console',m=>{if(m.type()==='error')errors.push(m.text());});
  await page.goto(base);await page.locator('#lobby-view').waitFor({state:'visible'});
  assert.equal(await page.locator('#world-rooms article').count(),6);
  assert.equal(await page.locator('[data-room="party"]').isDisabled(),true);
  await page.locator('[data-room="office"]').click();await wait(page);
  assert.equal(await page.locator('#hotspots .hotspot:not(.scene-control)').count(),4);
  assert.equal(await page.locator('#hotspots .scene-control').count(),2);
  assert.equal(await page.locator('#sound').getAttribute('aria-pressed'),'false');
  await page.waitForFunction(()=>{const e=document.querySelector('.actor-image');return e?.complete&&e.naturalWidth>0;});
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),true);
  for(const object of ['computer','folder']){
   await page.locator('#hotspots [data-object="'+object+'"]').click();
   await page.locator('#inspection').waitFor({state:'visible'});
   assert.ok(await page.locator('#inspection-detail dd').count());
   await page.locator('#inspection [data-close]').last().click();
   await page.locator('#inspection').waitFor({state:'hidden'});
   await page.waitForFunction(id=>document.activeElement.dataset.object===id,object);
  }
  await page.locator('#puzzles button').click();
  await page.locator('#inspection').waitFor({state:'visible'});
  await page.keyboard.press('Escape');
  await page.locator('#inspection').waitFor({state:'hidden'});
  assert.equal(await page.locator('#choices button').count(),4);
  await page.locator('#choices button').filter({hasText:'Ich möchte heute keine weitere Aufgabe übernehmen.'}).click();
  await page.waitForFunction(()=>document.querySelector('#scene').dataset.pose==='tense');
  assert.match(await page.locator('.actor-image').getAttribute('src'),/alex-tense\.svg/);
  await page.locator('#choices button').filter({hasText:'Ich verstehe, dass du enttäuscht bist.'}).click();
  await page.locator('#ending-overlay').waitFor({state:'visible'});
  assert.match(await page.locator('#ending-title').textContent(),/Eigener Feierabend/);
  await page.locator('#debrief summary').click();
  assert.match(await page.locator('#debrief-content').innerText(),/Beziehungsmotive/);
  await page.reload();await wait(page);
  assert.equal(await page.locator('#ending-overlay').isVisible(),true);
  await page.locator('#reset').click();await page.locator('#confirm-action').click();await wait(page);
  assert.equal(await page.locator('#progress').textContent(),'0');
  await page.locator('#pause-conversation').click();await wait(page);
  assert.match(await page.locator('#line').textContent(),/Nimm dir ruhig einen Moment/);
  assert.equal(await page.locator('#choices button').count(),4);
  await page.locator('#pause-conversation').click();await wait(page);
  assert.equal(await page.locator('#pause-conversation').isVisible(),false);
  await page.locator('#settings-open').click();
  await page.locator('#markers').uncheck();
  await page.locator('#motion').selectOption('reduced');
  await page.locator('#volume').fill('0');
  await page.locator('#settings [data-close]').last().click();
  assert.equal(await page.locator('#hotspots').isVisible(),false);
  assert.equal(await page.locator('#object-details').getAttribute('open'),'');
  await page.locator('#object-list [data-object="calendar"]').click();
  await page.locator('#inspection').waitFor({state:'visible'});await page.keyboard.press('Escape');
  await page.reload();await wait(page);
  assert.equal(await page.locator('#hotspots').isVisible(),false);
  assert.equal(await page.locator('#motion').inputValue(),'reduced');
  assert.equal(await page.locator('#volume').inputValue(),'0');
  await page.locator('#sound').click();
  await page.waitForFunction(()=>document.querySelector('#sound').getAttribute('aria-pressed')==='true');
  await page.locator('#sound').click();
  await page.waitForFunction(()=>document.querySelector('#sound').getAttribute('aria-pressed')==='false');
  await page.locator('#leave').click();await page.locator('#confirm-action').click();
  await page.locator('#ending-overlay').waitFor({state:'visible'});
  assert.match(await page.locator('#ending-title').textContent(),/Unterbrechung/);
  await page.locator('#lobby-back').click();await page.locator('#lobby-view').waitFor({state:'visible'});
  assert.equal(await page.locator('#world-completed').textContent(),'1 / 6');
  assert.equal(await page.locator('[data-room="family"]').isEnabled(),true);
  await page.locator('[data-room="family"]').click();await wait(page);
  assert.match(await page.locator('#title').textContent(),/Ein Platz am Tisch/);
  assert.match(await page.locator('.actor-image').getAttribute('src'),/sam\.svg/);
  assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth<=window.innerWidth),true);
  await page.locator('#choices button').first().click();await wait(page);
  const line=await page.locator('#line').textContent();
  await page.locator('#lobby-back').click();await page.locator('#lobby-view').waitFor({state:'visible'});
  await page.locator('[data-room="family"]').click();await wait(page);
  assert.equal(await page.locator('#line').textContent(),line);
  // New PHP session, same opaque persistent save cookie.
  const cookies=await context.cookies();await context.clearCookies();await context.addCookies(cookies.filter(c=>c.name==='UNENTANGLED_SAVE'));
  await page.reload();await wait(page);
  assert.equal(await page.locator('#line').textContent(),line);
  // Complete the suspended room, then traverse every remaining room with the
  // alternative object list enabled. Each room has actual playable clues and assets.
  await page.locator('#choices button').first().click();await page.locator('#ending-overlay').waitFor({state:'visible'});
  await page.locator('#lobby-back').click();await page.locator('#lobby-view').waitFor({state:'visible'});
  for(const [id,actor] of [['cafe','noor'],['apartment','sam'],['university','alex'],['party','noor']]){
    await page.locator('[data-room="'+id+'"]').click();await wait(page);
    await page.waitForFunction(()=>{const e=document.querySelector('#scene-image');return e?.complete&&e.naturalWidth>0;});
    assert.match(await page.locator('#scene-image').getAttribute('src'),new RegExp('/'+id+'\\.svg'));
    assert.match(await page.locator('.actor-image').getAttribute('src'),new RegExp('/'+actor+'(?:-reflective|-tense)?\\.svg'));
    assert.equal(await page.locator('#object-list button').count(),4);
    for(const object of ['item0','item1']){
      await page.locator('#object-list [data-object="'+object+'"]').click();await page.locator('#inspection').waitFor({state:'visible'});
      await page.keyboard.press('Escape');await page.locator('#inspection').waitFor({state:'hidden'});
    }
    await page.locator('#puzzles button').click();await page.locator('#inspection').waitFor({state:'visible'});
    await page.keyboard.press('Escape');await page.locator('#inspection').waitFor({state:'hidden'});
    assert.equal(await page.locator('#choices button').count(),4);
    await page.locator('#leave').click();await page.locator('#confirm-action').click();
    await page.locator('#ending-overlay').waitFor({state:'visible'});
    await page.locator('#lobby-back').click();await page.locator('#lobby-view').waitFor({state:'visible'});
  }
  assert.equal(await page.locator('#world-completed').textContent(),'6 / 6');
  assert.equal(await page.locator('#world-finished').isVisible(),true);
  assert.equal(await page.locator('.chronicle-person').count(),3);
  await page.locator('#campaign-reset').click();await page.locator('#confirm-action').click();
  await page.waitForFunction(()=>document.querySelector('#world-completed').textContent==='0 / 6');
  assert.equal(await page.locator('[data-room="family"]').isDisabled(),true);
  assert.deepEqual(errors,[]);
  console.log('Browser smoke passed at '+viewport.width+'px');
  await context.close();
 }
} finally {await browser.close();}
