const path = require('node:path');
const assert = require('node:assert/strict');
const {pathToFileURL} = require('node:url');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const output = path.resolve(__dirname,'../../outputs/hazmat-evidence-checks');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0;
 try{
  const context=await browser.newContext();const external=[];
  await context.route(/^https?:/,route=>{external.push(route.request().url());return route.abort();});
  const page=await context.newPage();
  for(const file of ['picker','record-controls','report','incident-report','eoc-report','sitrep-report'])for(const width of [390,768,1440]){
   await page.setViewportSize({width,height:1000});await page.goto(pathToFileURL(path.join(output,file+'.html')).href);await page.evaluate(()=>document.fonts.ready);
   assert(await page.locator('h1,h2').first().isVisible());checks++;
   if(file==='record-controls')await page.locator('summary').first().click();
   assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),`${file}: horizontal overflow at ${width}`);checks++;
   const clipped=await page.locator('button,input,textarea,th,td').evaluateAll(nodes=>nodes.filter(n=>n.getBoundingClientRect().width&&n.scrollWidth>n.clientWidth+2).map(n=>n.tagName+':'+n.textContent.slice(0,60)));
   assert.deepEqual(clipped,[],`${file}: clipped controls at ${width}`);checks++;
   if(['picker','report'].includes(file)&&(width===390||width===1440))await page.screenshot({path:path.join(output,`${file}-${width}.png`),fullPage:true});
  }
  assert.deepEqual(external,[]);checks++;
  assert.equal(await page.locator('.hazmat-source-notes').count(),1);checks++;
  await page.emulateMedia({media:'print'});
  for(const file of ['report','incident-report','eoc-report','sitrep-report']){
   await page.goto(pathToFileURL(path.join(output,file+'.html')).href);
   for(const format of ['Letter','A4'])await page.pdf({path:path.join(output,`${file}-${format.toLowerCase()}.pdf`),format,printBackground:true,preferCSSPageSize:true});
  }
  console.log(`${checks} local HazMat attachment layout/offline checks passed. Letter/A4 reports generated; hosted acceptance deferred.`);
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
