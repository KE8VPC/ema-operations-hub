const assert=require('node:assert/strict');
const path=require('node:path');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
(async()=>{
 const root=path.resolve(__dirname,'../..'),out=path.join(root,'outputs/eoc-resource-report');
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0;const check=(ok,message)=>{assert(ok,message);checks++;};
 try{
  const context=await browser.newContext();
  await context.route('**/*',route=>{const u=new URL(route.request().url());assert.equal(u.origin,'https://report.test');return route.fulfill({path:u.pathname.startsWith('/public/assets/')?path.join(root,u.pathname):path.join(out,'report.html')});});
  const page=await context.newPage();const errors=[];page.on('pageerror',e=>errors.push(e.message));
  for(const width of [1366,768,390]){
   await page.setViewportSize({width,height:900});await page.goto('https://report.test/eoc/resource-report?id=1');
   check(await page.evaluate(()=>innerWidth)===width,'Actual viewport');
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'No page overflow');
   check(await page.getByRole('button',{name:'Print resource requests'}).isVisible(),'Print control visible');
   await page.getByLabel('Status',{exact:true}).selectOption('fulfilled');
   check(await page.getByLabel('Status',{exact:true}).inputValue()==='fulfilled','Status selection');
   check(await page.locator('.eoc-resource-report-entry').count()===2,'Both authorized records rendered');
   await page.screenshot({path:path.join(out,'screen-'+width+'.png'),fullPage:true});
  }
  await page.emulateMedia({media:'print'});
  check(!await page.getByRole('button',{name:'Print resource requests'}).isVisible(),'Controls hidden in print');
  check(await page.locator('.eoc-resource-report-entry').first().evaluate(e=>getComputedStyle(e).breakInside)==='auto','Long records can flow across pages');
  for(const format of ['Letter','A4'])await page.pdf({path:path.join(out,format+'.pdf'),format,printBackground:true});
  check(errors.length===0,'No browser errors');
  console.log(checks+' local browser checks passed; Letter and A4 PDFs generated. No hosted requests.');
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
