const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0;
 for(const width of [1366,768,390])for(const source of ['incidents','unit-activity','eoc','damage']){
  const context=await browser.newContext({viewport:{width,height:900}});
  await context.route('https://opshub.test/**',route=>route.fulfill({contentType:route.request().url().includes('/assets/')?'application/javascript':'text/html',body:fs.readFileSync(route.request().url().includes('/assets/')?'public/assets/report-link.js':'outputs/report-periods/'+source+'.html','utf8')}));
  const page=await context.newPage();
  await page.addInitScript(()=>Object.defineProperty(navigator,'clipboard',{value:{writeText:async value=>{window.copiedLink=value;}}}));
  await page.goto('https://opshub.test/opshub/reports/'+source+'?period=last7&secret=never-copy#old');
  await page.addStyleTag({path:'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'});
  await page.getByLabel('Start date',{exact:true}).fill('2026-12-01');
  await page.getByRole('button',{name:'Copy report link',exact:true}).click();
  const url=new URL(await page.evaluate(()=>window.copiedLink));
  assert.equal(url.pathname,'/opshub/reports/'+source);assert.equal(url.searchParams.get('start'),'1900-01-01');assert(!url.searchParams.has('secret'));assert(!url.searchParams.has('period'));assert.equal(url.hash,'');checks+=5;
  assert(await page.getByRole('status').textContent());assert(await page.getByRole('button',{name:'Copy report link',exact:true}).isEnabled());checks+=2;
  await page.evaluate(()=>navigator.clipboard.writeText=async()=>{throw Error('denied')});
  await page.getByRole('button',{name:'Copy report link',exact:true}).click();
  assert(await page.locator('#report-link-value').isVisible());assert.equal(await page.locator('#report-link-value').inputValue(),url.href);checks+=2;
  assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));checks++;
  await context.close();
 }
 await browser.close();console.log(checks+' local report-link clipboard, denial fallback, fixed-filter and responsive checks passed.');
})().catch(error=>{console.error(error);process.exit(1)});
