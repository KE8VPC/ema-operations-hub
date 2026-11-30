const fs=require('node:fs');
const path=require('node:path');
const assert=require('node:assert/strict');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');
const output=path.join(root,'outputs/report-pagination');
const reports=['incident-short','incident-long','sitrep-short','sitrep-long','sitrep-empty','eoc-long','weather-long','weather-observed','weather-forecast-only','hazmat-long','volume-bar','volume-table','damage-long'];
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0;const failures=[];
 try{
  const context=await browser.newContext();
  await context.route('**/*',route=>{
   const url=new URL(route.request().url());assert.equal(url.hostname,'opshub.test');assert.equal(route.request().method(),'GET');
   let file;
   if(url.pathname.startsWith('/hub/public/assets/'))file=path.join(root,url.pathname.slice(5));
   else if(url.pathname==='/hub/organization-logo')file=path.join(output,'landscape.png');
   else if(['/hub/incidents/download','/hub/damage-assessments/photo'].includes(url.pathname))file=path.join(output,Number(url.searchParams.get('id'))%2?'portrait.png':'landscape.png');
   else file=path.join(output,path.basename(url.pathname));
   return route.fulfill({path:file,contentType:file.endsWith('.css')?'text/css':file.endsWith('.png')?'image/png':'text/html; charset=utf-8'});
  });
  for(const width of [1366,768,390])for(const report of reports){
   const page=await context.newPage();await page.setViewportSize({width,height:900});const errors=[];page.on('pageerror',error=>errors.push(error.message));
   await page.goto('https://opshub.test/hub/'+report+'.html');
   await page.locator('body').evaluate(async()=>{await Promise.all([...document.images].map(image=>image.decode()));await document.fonts.ready;});
   const facts=await page.evaluate(()=>({width:innerWidth,scroll:document.documentElement.scrollWidth,images:[...document.images].map(image=>({left:image.getBoundingClientRect().left,right:image.getBoundingClientRect().right,loaded:image.naturalWidth>0})),heading:!!document.querySelector('h1')}));
   const check=(ok,label)=>{checks++;if(!ok)failures.push(`${report} ${width}: ${label}`);};
   check(facts.width===width,'Requested viewport was not applied');check(errors.length===0,'JavaScript errors');check(facts.heading,'Report heading missing');check(facts.scroll<=facts.width+1,`whole-page horizontal overflow (${facts.scroll}px)`);
   check(facts.images.every(image=>image.loaded&&image.left>=-1&&image.right<=width+1),'Image outside viewport or not loaded');
   if(report==='incident-short'||report==='incident-long'){
    const columns=await page.locator('.incident-activity-table').evaluate(table=>{
     const author=table.querySelector('th:last-child');const range=document.createRange();range.selectNodeContents(author);
     return {table:table.getBoundingClientRect().width,author:author.getBoundingClientRect().width,headingLines:range.getClientRects().length,entry:table.querySelector('th:nth-child(3)').getBoundingClientRect().width};
    });
    check(columns.headingLines===1,'Author heading broken across lines');
    check(columns.author>=columns.table*.19,'Author column squeezed by entry text');
    check(columns.entry>=columns.table*.41,'Entry column lost its readable share');
   }
   if(report==='incident-long'||report==='hazmat-long')await page.screenshot({path:path.join(output,`screen-${report}-${width}.png`),fullPage:false});
   await page.close();
  }
  fs.writeFileSync(path.join(output,'screen-layout-results.json'),JSON.stringify({checks,failures},null,2));
  assert.deepEqual(failures,[]);console.log(`PASS ${checks} local report screen checks across desktop, tablet and mobile; synthetic data and local assets only.`);
 }finally{await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
