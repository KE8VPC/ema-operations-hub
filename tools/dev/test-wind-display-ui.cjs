const path=require('node:path');
const assert=require('node:assert/strict');
const {pathToFileURL}=require('node:url');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
 try{
  const context=await browser.newContext();const requests=[];await context.route(/^https?:/,route=>{requests.push(route.request().url());return route.abort();});
  const page=await context.newPage();
  for(const width of [390,768,1440]){
   await page.setViewportSize({width,height:1000});await page.goto(pathToFileURL(path.resolve('outputs/wind-display-checks/wind.html')).href);await page.waitForFunction(()=>window.__markers?.length===8);
   assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1));checks++;
   assert.equal(await page.locator('span[aria-hidden="true"]').count(),3);checks++;
   const states=await page.evaluate(()=>window.__markers.map(m=>({state:m.options.element.dataset.directionState,rotation:m.options.rotation,border:m.options.element.style.border,popup:m.popup.content.textContent})));
   assert.equal(states[0].state,'current');assert.equal(states[0].rotation,180);checks++;
   assert.equal(states[1].state,'historical');assert.match(states[1].border,/dashed/);assert.match(states[1].popup,/Last reported.*Stale/);checks++;
   assert.match(states[3].popup,/Wind speed is unavailable/);assert.equal(states[3].state,'unavailable');checks++;
   assert.match(await page.locator('main').innerText(),/68 °F/);checks++;
   await page.screenshot({path:path.resolve(`outputs/wind-display-checks/wind-${width}.png`),fullPage:true});
  }
  assert.deepEqual(requests,[]);checks++;
  console.log(`${checks} local wind card/map/temperature/responsive checks passed. MapLibre is a synthetic adapter, not a live tile/provider test.`);
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
