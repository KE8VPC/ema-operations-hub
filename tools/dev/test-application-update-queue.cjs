const assert=require('node:assert/strict');
const fs=require('node:fs');const path=require('node:path');const {execFileSync}=require('node:child_process');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');
const render=mode=>execFileSync('php',['tools/dev/application-update-fixture.php',mode],{cwd:root,encoding:'utf8'});
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
 const check=(ok,label)=>{assert(ok,label);checks++;};
 try{
  for(const width of [1366,768,390])for(const mode of ['catalog','gap','staged','blocked','complete']){
   const page=await browser.newPage({viewport:{width,height:900}});const errors=[];page.on('pageerror',e=>errors.push(e.message));
   await page.route('**/*',route=>{const url=new URL(route.request().url());assert.equal(url.origin,'https://opshub.test');if(url.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,url.pathname.slice(5))});return route.fulfill({contentType:'text/html',body:render('queue-'+mode)});});
   await page.goto('https://opshub.test/hub/admin/application-updates');
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),mode+' '+width+' no page overflow');
   check(errors.length===0,'No runtime errors');
   check(await page.locator('script:not([src])').count()===0,'Release notes safely escaped');
   check(await page.locator('[name=current_password],[name=code]').count()===0,'No repeat password/authenticator prompts');
   if(mode==='catalog'||mode==='gap'){
    check(await page.getByRole('button',{name:'Prepare next update',exact:true}).isVisible(),'Prepare next visible');
    check(await page.getByRole('button',{name:'Prepare all 2 updates',exact:true}).isEnabled()===(mode==='catalog'),'Gaps disable all');
    check((await page.locator('form[action$="/queue/stage"] input[name=plan]').getAttribute('value')).length===64,'Preview binds plan');
   }
   if(mode==='staged'){
    check(await page.getByRole('button',{name:'Install all 2 updates',exact:true}).isVisible(),'All requires explicit approval');
    check(await page.locator('[name=reviewed_update]').count()===1,'One sequence confirmation');
    const review=page.getByRole('checkbox',{name:'I have reviewed these updates.',exact:true});
    check(await review.evaluate(e=>e.required&&!e.checked&&e.validity.valueMissing),'Review starts unchecked and blocks submission');
    await review.check();check(await review.evaluate(e=>e.validity.valid&&e.value==='1'),'Checked review satisfies browser validation');
    await review.uncheck();check(await review.evaluate(e=>e.validity.valueMissing),'Clearing review requires acknowledgement again');
    check(await page.getByRole('button',{name:'Inspect and prepare update',exact:true}).count()===0,'No competing legacy prepare');
    check(await page.getByRole('link',{name:'Database updates',exact:true}).count()===0,'No migration navigation during queue');
   }
   if(mode==='blocked')check(await page.locator('[data-update-queue]').count()===0,'Blocked sequence never auto-advances');
   if(mode==='complete')check(await page.getByText('Private packages, per-release journals and recovery backups are retained.',{exact:false}).isVisible(),'Recovery retention explained');
   const out=path.join(root,'outputs/update-queue');fs.mkdirSync(out,{recursive:true});if(['catalog','staged'].includes(mode))await page.screenshot({path:path.join(out,mode+'-'+width+'.png'),fullPage:true});await page.close();
  }
  for(const width of [1366,768,390])for(const fail of [false,true]){
   const page=await browser.newPage({viewport:{width,height:900}});let documents=0,requests=0;const errors=[];page.on('pageerror',e=>errors.push(e.message));
   await page.route('**/*',async route=>{
    const url=new URL(route.request().url());assert.equal(url.origin,'https://opshub.test');
    if(url.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,url.pathname.slice(5))});
    if(url.pathname.endsWith('/queue/step')){
     requests++;check(route.request().method()==='POST'&&route.request().postData().includes('_csrf'),'Queue step posts CSRF');
     if(fail)return route.fulfill({status:409,contentType:'application/json',body:JSON.stringify({error:'Injected backup failure'})});
     return route.fulfill({contentType:'application/json',body:JSON.stringify({phase:requests===1?'next':'complete',release_phase:'complete',index:requests,count:2,files:2,total:2})});
    }
    documents++;return route.fulfill({contentType:'text/html',body:render('queue-'+(requests>=2?'complete':requests===1?'next':'running'))});
   });
   await page.goto('https://opshub.test/hub/admin/application-updates');
   if(fail){await page.locator('[data-queue-review]').waitFor({state:'visible'});check(requests===1&&documents===1,'Failure does not retry or advance');check((await page.locator('[data-queue-status]').innerText()).includes('Injected backup failure'),'Failure shown for review');}
   else{await page.getByRole('heading',{name:'Update sequence complete',exact:true}).waitFor();check(requests===2&&documents===3,'Reload between releases and after completion');}
   check(errors.length===0,'Queue progress no script errors');await page.close();
  }
  console.log(`PASS ${checks} local queue approval, gap, progress/failure and responsive UI checks.`);
 }finally{await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
