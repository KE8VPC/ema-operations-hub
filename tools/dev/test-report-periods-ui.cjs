const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});const context=await browser.newContext();let checks=0;const check=(ok,msg)=>{assert(ok,msg);checks++;};let captured;
 await context.route('https://opshub.test/**',async route=>{const u=new URL(route.request().url());assert.equal(route.request().method(),'GET');if(u.pathname.endsWith('/public/assets/report-link.js')){await route.fulfill({contentType:'application/javascript',body:fs.readFileSync('public/assets/report-link.js','utf8')});return;}captured=u;const name=u.pathname.split('/').pop();assert(['incidents','unit-activity','eoc','damage'].includes(name));await route.fulfill({contentType:'text/html',body:fs.readFileSync('outputs/report-periods/'+name+'.html','utf8')});});
 const page=await context.newPage();
 for(const width of [1366,768,390])for(const source of ['incidents','unit-activity','eoc','damage']){
  await page.setViewportSize({width,height:900});await page.goto('https://opshub.test/opshub/reports/'+source);await page.addStyleTag({path:'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'});
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'No page overflow '+source+' '+width);
  check(await page.getByRole('group',{name:'Quick report periods'}).getByRole('button').count()===5,'Five accessible preset actions');
  await page.getByLabel('Start date',{exact:true}).fill('');
  const fields=await page.locator('input[name]:not([type=date])').evaluateAll(nodes=>nodes.map(n=>n.name));
  for(const field of fields)await page.getByLabel(field,{exact:true}).fill(field==='chart_style'?'pie':field==='status_id'?'9':field==='assessment_type'?'roadway':field==='classification'?'Test':'draft');
  await page.getByRole('button',{name:'Last 7 days',exact:true}).click();
  check(captured.pathname==='/opshub/reports/'+source&&captured.searchParams.get('period')==='last7','Preset submits only its own form');
  check(captured.searchParams.get('start')==='','Preset can replace cleared dates without browser validation blocking it');
  for(const field of fields)check(captured.searchParams.get(field)===(field==='chart_style'?'pie':field==='status_id'?'9':field==='assessment_type'?'roadway':field==='classification'?'Test':'draft'),'Unsaved filter retained '+field);
  await page.getByLabel('Start date',{exact:true}).fill('2026-01-02');await page.getByLabel('End date',{exact:true}).fill('2026-01-03');await page.getByRole('button',{name:'Run report',exact:true}).click();
  check(!captured.searchParams.has('period')&&captured.searchParams.get('start')==='2026-01-02','Manual run does not retain a previous rolling period');
 }
 await browser.close();console.log(checks+' quick-period form submission, unsaved filter, chart selection and responsive checks passed in local Chrome.');
})().catch(e=>{console.error(e);process.exit(1)});
