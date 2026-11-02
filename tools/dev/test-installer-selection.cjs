const fs=require('node:fs');
const path=require('node:path');
const assert=require('node:assert/strict');
const {execFileSync}=require('node:child_process');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
 const check=(ok,msg)=>{assert(ok,msg);checks++;};
 try{
  for(const base of ['', '/hub'])for(const width of [1366,768,390]){
   const page=await browser.newPage({viewport:{width,height:900}});const errors=[],assets=[];
   page.on('pageerror',e=>errors.push(e.message));
   const html=execFileSync('php',['tools/dev/installer-selection-fixture.php',base],{cwd:root,encoding:'utf8'});
   await page.route('**/*',route=>{
    const url=new URL(route.request().url());assert.equal(url.origin,'https://installer.test');
    if(url.pathname===base+'/login')return route.fulfill({contentType:'text/html',body:html});
    if(url.pathname.startsWith(base+'/public/assets/')){assets.push(url.pathname);return route.fulfill({path:path.join(root,url.pathname.slice(base.length+1))});}
    return route.fulfill({status:404,body:'Wrong installation asset path'});
   });
   await page.goto('https://installer.test'+base+'/login');
   check(await page.locator('.extension-choice:not(:disabled):checked').count()===0,'Optional choices start unchecked');
   await page.getByRole('button',{name:'Select all available',exact:true}).click();
   check(await page.locator('.extension-choice:not(:disabled):checked').count()===3,'Select all fails at '+base+' width '+width);
   check(await page.locator('#extension-help-center').isChecked(),'Required core remains selected');
   check(!(await page.locator('#extension-incompatible').isChecked()),'Incompatible capability stays off');
   check(await page.locator('form').evaluate(form=>new FormData(form).getAll('extensions[]').length)===3,'Selected options included in form submission');
   await page.getByRole('button',{name:'Custom selection',exact:true}).click();
   check(await page.locator('.extension-choice:not(:disabled):checked').count()===0,'Custom clears optional choices');
   check(await page.locator('#extension-help-center').isChecked(),'Custom preserves required core');
   await page.locator('#extension-dashboard').check();
   check(await page.locator('#extension-weather').isChecked(),'Individual choice selects dependency');
   await page.locator('#extension-weather').uncheck();
   check(!(await page.locator('#extension-dashboard').isChecked()),'Removing dependency clears dependent');
   check(assets.includes(base+'/public/assets/installer.js'),'Installer script requested from correct folder');
   check(await page.locator('form').getAttribute('action')===base+'/install/run','Install submission keeps detected path');
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Horizontal overflow');
   check(errors.length===0,'JavaScript runtime error');
   const out=path.join(root,'outputs/installer-selection');fs.mkdirSync(out,{recursive:true});
   await page.getByRole('button',{name:'Select all available',exact:true}).click();
   await page.getByRole('button',{name:'Select all available',exact:true}).scrollIntoViewIfNeeded();
   await page.screenshot({path:path.join(out,`selection-${base?'sub':'root'}-${width}.png`)});
   await page.close();
  }
  console.log(`PASS ${checks} real-template installer selection checks at root and /hub, desktop/tablet/phone. No installation submitted.`);
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
