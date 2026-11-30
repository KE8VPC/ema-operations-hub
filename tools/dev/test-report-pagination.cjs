const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
const output = path.join(root, 'outputs/report-pagination');
(async () => {
 const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 const reports=['incident-short','incident-long','sitrep-short','sitrep-long','sitrep-empty','eoc-long','weather-long','weather-observed','weather-forecast-only','hazmat-long','volume-bar','volume-table','damage-long'];
 const results=[];
 try {
  const context=await browser.newContext();
  await context.route('**/*',async route=>{
   const url=new URL(route.request().url());
   assert.equal(url.hostname,'opshub.test','Fixture must not use external network');
   assert.equal(route.request().method(),'GET','Fixture must not submit operational data');
   let file;
   if(url.pathname.startsWith('/hub/public/assets/'))file=path.join(root,url.pathname.slice(5));
   else if(url.pathname==='/hub/organization-logo')file=path.join(output,'landscape.png');
   else if(['/hub/incidents/download','/hub/damage-assessments/photo'].includes(url.pathname))file=path.join(output,Number(url.searchParams.get('id'))%2?'portrait.png':'landscape.png');
   else file=path.join(output,path.basename(url.pathname));
   const contentType=file.endsWith('.css')?'text/css':file.endsWith('.png')?'image/png':'text/html; charset=utf-8';
   await route.fulfill({path:file,contentType});
  });
  for(const format of ['Letter','A4'])for(const report of reports){
   const page=await context.newPage({viewport:{width:format==='Letter'?816:794,height:1056}});
   const errors=[];page.on('pageerror',e=>errors.push(e.message));
   await page.goto('https://opshub.test/hub/'+report+'.html');
   await page.emulateMedia({media:'print'});
   await page.locator('body').evaluate(async()=>{await Promise.all([...document.images].map(image=>image.decode()));await document.fonts.ready;});
   assert.deepEqual(errors,[],report);
   assert.equal(await page.locator('.no-print:visible').count(),0,report+' print controls');
   if(report.startsWith('incident-')){
    const activity=await page.locator('.incident-activity-table').evaluate(table=>{
     const author=table.querySelector('th:last-child');const range=document.createRange();range.selectNodeContents(author);
     return {headingLines:range.getClientRects().length,author:author.getBoundingClientRect().width,total:table.getBoundingClientRect().width};
    });
    assert.equal(activity.headingLines,1,format+' Author heading must stay on one line');
    assert(activity.author>=activity.total*.19,format+' Author column must retain its space');
   }
   if(report==='damage-long'){
    const spacing=await page.locator('.report-photo-grid').evaluate(grid=>({top:grid.getBoundingClientRect().top,headingBottom:grid.previousElementSibling.getBoundingClientRect().bottom}));
    assert(spacing.top>=spacing.headingBottom,format+' photo grid crowds its heading');
   }
   const facts=await page.evaluate(()=>({
    headings:[...document.querySelectorAll('h1,h2,h3')].map(e=>({text:e.textContent,breakBefore:getComputedStyle(e).breakBefore})),
    images:[...document.images].map(e=>({alt:e.alt,width:e.getBoundingClientRect().width,height:e.getBoundingClientRect().height,loaded:e.naturalWidth>0})),
    graphs:[...document.querySelectorAll('.report-evidence svg')].map(e=>({width:e.getBoundingClientRect().width,height:e.getBoundingClientRect().height})),
    bodyWidth:document.body.scrollWidth,viewport:innerWidth
   }));
   await page.pdf({path:path.join(output,report+'-'+format+'.pdf'),format,printBackground:true,preferCSSPageSize:false});
   results.push({report,format,...facts});
   await page.close();
   console.log('Printed fixture',report,format);
  }
  fs.writeFileSync(path.join(output,'browser-results.json'),JSON.stringify(results,null,2));
  console.log(results.length+' synthetic PDFs generated from actual templates. Inspect PDF pagination separately; these are not hosted/printer acceptance.');
 } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
