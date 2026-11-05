const assert=require('node:assert/strict');
const fs=require('node:fs');const path=require('node:path');const {execFileSync}=require('node:child_process');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');const render=mode=>execFileSync('php',['tools/dev/application-update-fixture.php',mode],{cwd:root,encoding:'utf8'});
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;const check=(ok,label)=>{assert(ok,label);checks++;};
try{
 for(const width of [1366,768,390])for(const mode of ['unconfigured','setup','local','staged','backup','copy-review','migrate','health','recovery_required','complete','cancelled']){
  const page=await browser.newPage({viewport:{width,height:900}});const errors=[];page.on('pageerror',e=>errors.push(e.message));
  await page.route('**/*',async route=>{const u=new URL(route.request().url());assert.equal(u.origin,'https://opshub.test');if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});return route.fulfill({contentType:'text/html',body:render(mode)});});
  await page.goto('https://opshub.test/hub/admin/application-updates');check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Overflow '+mode+' '+width);
  check(await page.getByRole('heading',{name:'Application updates',exact:true}).isVisible(),'Update heading');
  check(await page.locator('script:not([src])').count()===0,'Release notes injected markup');
  check(await page.locator('[name=current_password], [name=code]').count()===0,'Updater does not repeat sign-in credentials');
  const pending=['staged','backup','copy-review','migrate','health','recovery_required'].includes(mode);
  if(pending){check(await page.getByRole('button',{name:'Inspect and prepare update',exact:true}).count()===0,'No competing package inspection in '+mode);check(await page.getByRole('button',{name:'Check for updates',exact:true}).count()===0,'No competing release check in '+mode);check(await page.getByRole('button',{name:'Save check preference',exact:true}).count()===0,'No scheduling change in '+mode);check(await page.getByRole('link',{name:'Database updates',exact:true}).count()===0,'No concurrent database update navigation in '+mode);}
  if(mode==='complete'||mode==='cancelled'){check(await page.getByRole('button',{name:'Inspect and prepare update',exact:true}).isVisible(),'Package inspection returns after '+mode);check(await page.getByRole('button',{name:'Check for updates',exact:true}).isVisible(),'Release checks return after '+mode);check(await page.getByRole('link',{name:'Database updates',exact:true}).isVisible(),'Database updates return after '+mode);}
  if(mode==='staged'){check(await page.getByRole('button',{name:'Back up and install / resume',exact:true}).isVisible(),'Approval form');check(await page.getByLabel('Current password',{exact:true}).count()===0,'No repeated password field');check(await page.getByText('Synthetic release <script>alert(1)</script>',{exact:true}).first().isVisible(),'Escaped release notes');}
  if(mode==='staged'||mode==='copy-review'){
   const review=page.getByRole('checkbox',{name:'I have reviewed this update.',exact:true});
   check(await review.evaluate(e=>e.required&&!e.checked&&e.validity.valueMissing),'Single update/resume requires unchecked review');
   await review.check();check(await review.evaluate(e=>e.validity.valid&&e.value==='1'),'Checked review satisfies single update/resume');
   await review.uncheck();check(await review.evaluate(e=>e.validity.valueMissing),'Cleared review blocks single update/resume again');
   check(await page.locator('[name=confirmation]').count()===0,'No phrase entry remains');
  }
  if(mode==='staged'){await page.locator('[data-update-files] summary').click();check(await page.locator('[data-update-files]').getByText('app/example.php',{exact:true}).isVisible(),'Signed file plan can be reviewed before approval');check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Expanded file plan layout '+width);}
  if(mode==='recovery_required')check(await page.getByText('Installation stopped.',{exact:false}).isVisible(),'Recovery information');
  if(mode==='unconfigured')check(await page.getByRole('button',{name:'Check for updates',exact:true}).count()===0,'Unconfigured service is inactive');
  if(mode==='local'){check(await page.getByRole('button',{name:'Check for updates',exact:true}).count()===0,'Local mode does not offer server checks');check(await page.getByRole('button',{name:'Inspect and prepare update',exact:true}).isVisible(),'Local signed ZIP remains available');}
  if(mode==='setup'){check(await page.getByRole('button',{name:'Prepare private update storage',exact:true}).isVisible(),'One-time storage setup');check(await page.getByLabel('Current password',{exact:true}).count()===0,'Setup uses administrator session');}
  check(errors.length===0,'Runtime errors');const out=path.join(root,'outputs/application-updater');fs.mkdirSync(out,{recursive:true});await page.screenshot({path:path.join(out,`${mode}-${width}.png`),fullPage:true});await page.close();
 }
 for(const width of [1366,768,390])for(const failing of [false,true]){
  const page=await browser.newPage({viewport:{width,height:900}});let requests=0,complete=false,documents=0,releaseFirst,firstRequested;
  const heldFirst=new Promise(resolve=>{releaseFirst=resolve;});const firstSeen=new Promise(resolve=>{firstRequested=resolve;});
  await page.route('**/*',async route=>{const u=new URL(route.request().url());assert.equal(u.origin,'https://opshub.test');if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});
   if(u.pathname.endsWith('/step')){requests++;check(route.request().method()==='POST','Step method');check(route.request().postData().includes('_csrf'),'Step CSRF field');if(requests===1){firstRequested();await heldFirst;}if(failing)return route.fulfill({status:409,contentType:'application/json',body:JSON.stringify({error:'Injected migration uncertainty'})});const phase=['copy','migrate','health','complete'][Math.min(requests-1,3)];complete=phase==='complete';return route.fulfill({contentType:'application/json',body:JSON.stringify({phase,files:1,total:1,migrations:1})});}
   documents++;return route.fulfill({contentType:'text/html',body:render(failing&&documents>1?'recovery_required':complete?'complete':'copy')});
  });
  await page.goto('https://opshub.test/hub/admin/application-updates');
  await firstSeen;check(await page.getByRole('button',{name:'Resume update',exact:true}).isHidden(),'Running update hides redundant resume button');check(await page.locator('[data-update-spinner]').isVisible(),'Running progress indicator');check(await page.locator('[data-application-update]').getAttribute('aria-busy')==='true','Running update announced as busy');check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Running layout '+width);
  check(await page.getByRole('heading',{name:'Installing files',exact:true}).isVisible(),'Heading reflects the active stage');
  await page.locator('[data-application-update]').evaluate(form=>form.requestSubmit());check(requests===1,'Duplicate submit during an active request');releaseFirst();
  if(failing){await page.getByRole('status').filter({hasText:'Injected migration uncertainty'}).waitFor();await page.waitForTimeout(800);check(requests===1,'Failed step was automatically retried');check(await page.getByRole('button',{name:'Review update status',exact:true}).isEnabled(),'Stopped update offers status review');check(await page.locator('[data-update-spinner]').isHidden(),'Stopped progress indicator hidden');await page.getByRole('button',{name:'Review update status',exact:true}).click();await page.getByText('Installation stopped.',{exact:false}).waitFor();check(requests===1,'Review must reload journal instead of blindly retrying uncertain step');}
  else{await page.getByText('File hashes, database updates and the sign-in page verified.',{exact:false}).waitFor();check(requests===4,'Sequential approved steps');}
  await page.close();
 }
 for(const failure of ['session','csrf','html','network','counts','phase']){
  const page=await browser.newPage();let requests=0;
  await page.route('**/*',async route=>{
   const u=new URL(route.request().url());assert.equal(u.origin,'https://opshub.test');
   if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});
   if(!u.pathname.endsWith('/step'))return route.fulfill({contentType:'text/html',body:render('copy')});
   requests++;
   if(failure==='network')return route.abort('failed');
   if(['session','csrf','html'].includes(failure))return route.fulfill({status:failure==='session'?403:failure==='csrf'?419:502,contentType:'text/html',body:'<h1>Unavailable</h1>'});
   return route.fulfill({contentType:'application/json',body:JSON.stringify({phase:failure==='phase'?'unrecognized':'copy',files:failure==='counts'?2:1,total:1,migrations:0})});
  });
  await page.goto('https://opshub.test/hub/admin/application-updates');await page.getByRole('button',{name:'Review update status',exact:true}).waitFor();await page.waitForTimeout(600);
  const message=await page.getByRole('status').innerText();check(requests===1,'No retry for '+failure);check(message.includes('No automatic retry was made.'),'State review required for '+failure);check(!message.includes('Unexpected token'),'No raw JSON parsing error');
  if(failure==='session')check(message.includes('Administrator verification is needed'),'Session expiry explanation');
  if(failure==='csrf')check(message.includes('page has expired'),'Expired page explanation');
  if(failure==='network'||failure==='html')check(message.includes('may still be working'),'Uncertain request is not declared rolled back');
  await page.close();
 }
 {
  const page=await browser.newPage();let requests=0;
  await page.route('**/*',async route=>{
   const u=new URL(route.request().url());assert.equal(u.origin,'https://opshub.test');
   if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});
   if(!u.pathname.endsWith('/step'))return route.fulfill({contentType:'text/html',body:render('copy-no-migrations')});
   requests++;if(requests>1)return route.fulfill({status:409,contentType:'application/json',body:JSON.stringify({error:'Fixture stop'})});
   return route.fulfill({contentType:'application/json',body:JSON.stringify({phase:'migrate',files:1,total:1,migrations:0})});
  });
  await page.goto('https://opshub.test/hub/admin/application-updates');await page.getByRole('heading',{name:'Applying database updates',exact:true}).waitFor();check((await page.getByRole('status').innerText()).includes('No database updates are included'),'File-only update has a clear zero-migration stage');
  await page.close();
 }
 for(const width of [1366,768,390])for(const state of ['available','absent','installed','older','incompatible','invalid','unavailable']){
  const page=await browser.newPage({viewport:{width,height:900}});
  await page.route('**/*',route=>{const u=new URL(route.request().url());assert.equal(u.origin,'https://opshub.test');if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});return route.fulfill({contentType:'text/html',body:render('upload-'+state)});});
  await page.goto('https://opshub.test/hub/admin/application-updates');
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Upload status layout '+state+' '+width);
  check(await page.getByText('New signed update detected',{exact:true}).count()===(state==='available'?1:0),'Only verified newer compatible upload is advertised');
  check(await page.getByRole('button',{name:'Inspect and prepare update',exact:true}).count()===(['available','unavailable'].includes(state)?1:0),'Inspection action matches upload status '+state);
  await page.close();
 }
 console.log(`PASS ${checks} local update UI checks including responsive approval/recovery views and sequenced/error-stopped requests. Synthetic transport only.`);
}finally{await browser.close();}})().catch(e=>{console.error(e);process.exit(1);});
