const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),path=require('path'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;const check=(ok,msg)=>{assert(ok,msg);checks++;};
 const context=await browser.newContext();const errors=[];
 await context.route('**/*',async route=>{
  const u=new URL(route.request().url());assert.equal(u.hostname,'opshub.test');assert.equal(route.request().method(),'GET');
  let file;if(u.pathname.startsWith('/opshub/public/assets/'))file=path.join(process.cwd(),u.pathname.slice('/opshub/'.length));
  else if(u.pathname==='/opshub/reports/damage/print')file='outputs/damage-activity-report/print.html';
  else file='outputs/damage-activity-report/'+(u.searchParams.get('empty')?'empty':'populated')+'.html';
  await route.fulfill({path:file,contentType:file.endsWith('.css')?'text/css':file.endsWith('.woff2')?'font/woff2':'text/html'});
 });
 const page=await context.newPage();page.on('pageerror',e=>errors.push(e.message));
 for(const width of [1366,768,390]){
  await page.setViewportSize({width,height:900});await page.goto('https://opshub.test/opshub/reports/damage');await page.addStyleTag({path:'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'});
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'No page-wide overflow '+width);
  check(await page.locator('.damage-activity-table tbody tr').count()===55,'Complete populated table');
  const cards=await page.locator('main > .row > .col-6 > .card').evaluateAll(nodes=>nodes.map(n=>({x:n.getBoundingClientRect().x,y:n.getBoundingClientRect().y,width:n.getBoundingClientRect().width,height:n.getBoundingClientRect().height})));
  check(cards.length===4&&cards.every(c=>c.width>=100&&c.height<200),'Four independent, bounded summary cards');
  check(new Set(cards.map(c=>Math.round(c.y))).size===(width>=992?1:2),'Summary uses one desktop or two narrow-screen rows');

  check(await page.locator('#damage-start').inputValue()==='2026-11-01','Start filter retained');
  check(await page.locator('b').count()===0,'Imported title is text, not markup');
  for(const name of ['Printable report','Export CSV']){const href=await page.getByRole('link',{name,exact:true}).getAttribute('href');const u=new URL(href,'https://opshub.test');check(u.pathname.startsWith('/opshub/reports/damage/')&&u.searchParams.get('start')==='2026-11-01'&&u.searchParams.get('end')==='2026-11-30','Base path and filter preserving '+name);}
  await page.screenshot({path:'outputs/damage-activity-report/screen-'+width+'.png',fullPage:false});
  await page.goto('https://opshub.test/opshub/reports/damage?empty=1');await page.addStyleTag({path:'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'});
  check(await page.getByText('No accessible assessments match these filters.',{exact:true}).isVisible(),'Explicit empty result');
  check(await page.locator('.damage-activity-table tbody tr').count()===0,'No invented empty rows');
 }
 await page.setViewportSize({width:1000,height:900});await page.goto('https://opshub.test/opshub/reports/damage/print');await page.waitForLoadState('networkidle');
 check(await page.locator('.damage-activity-table thead').count()===1&&await page.locator('.damage-activity-table tbody tr').count()===55,'Shared printable table retains all rows');
 check(await page.locator('h1').innerText()==='Damage-Assessment Activity Report','Print heading');
 for(const format of ['Letter','A4']){await page.pdf({path:'outputs/damage-activity-report/damage-'+format+'.pdf',format,printBackground:true,preferCSSPageSize:false});check(fs.statSync('outputs/damage-activity-report/damage-'+format+'.pdf').size>10000,'PDF generated '+format);}
 check(errors.length===0,'No JavaScript errors');await browser.close();console.log(checks+' Damage activity report desktop/tablet/phone and Letter/A4 generation checks passed. Local fictional fixtures.');
})().catch(e=>{console.error(e);process.exit(1)});
