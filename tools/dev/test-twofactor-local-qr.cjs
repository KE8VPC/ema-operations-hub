const assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path'),cp=require('node:child_process'),crypto=require('node:crypto');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..'),vendor=path.join(root,'public/assets/vendor/qrcode-generator-2.0.4');
const manifest=JSON.parse(fs.readFileSync(path.join(vendor,'manifest.json'),'utf8'));let checks=0;
const check=(ok,message)=>{assert(ok,message);checks++;};
for(const [name,sha] of Object.entries(manifest.files))check(crypto.createHash('sha256').update(fs.readFileSync(path.join(vendor,name))).digest('hex')===sha,'Pinned file: '+name);
check('sha384-'+crypto.createHash('sha384').update(fs.readFileSync(path.join(vendor,'qrcode.js'))).digest('base64')===manifest.script_sri,'Original script SRI retained');
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});try{
 for(const base of ['', '/hub'])for(const width of [1366,768,390])for(const failed of [false,true]){
  const page=await browser.newPage({viewport:{width,height:1000}}),external=[],requests=[];
  await page.route('**/*',route=>{const url=new URL(route.request().url());requests.push(url.href);if(url.origin!=='https://opshub.test'){external.push(url.href);return route.abort();}
   if(url.pathname.startsWith(base+'/public/assets/')){if(failed&&url.pathname.endsWith('/qrcode.js'))return route.fulfill({status:503,body:'Synthetic unavailable local asset'});return route.fulfill({path:path.join(root,url.pathname.slice(base.length+1))});}
   return route.fulfill({contentType:'text/html; charset=utf-8',body:cp.execFileSync('php',['tools/dev/twofactor-qr-fixture.php',base],{cwd:root,encoding:'utf8'})});
  });
  await page.goto('https://opshub.test'+base+'/account/two-factor/setup');
  if(failed){await page.getByText('QR code unavailable. Use the manual setup key below.',{exact:true}).waitFor();check(await page.locator('#two-factor-qr svg').count()===0,'Failure does not claim a rendered QR');}
  else{await page.locator('#two-factor-qr svg').waitFor();check(await page.getByRole('img',{name:'Scan to enroll this account in an authenticator app',exact:true}).isVisible(),'Local library renders enrollment QR');}
  check(external.length===0,'No external/CDN request');check(requests.some(url=>url.endsWith('/qrcode-generator-2.0.4/qrcode.js')),'Only same-installation QR asset requested');
  check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'No horizontal overflow');
  const form=page.locator('form');check(await form.getAttribute('action')===base+'/account/two-factor/enable','Enrollment handler retained');
  check(await form.locator('[name=_csrf]').count()===1&&await form.locator('[name=code]').getAttribute('pattern')==='[0-9]{6}'&&await form.locator('[name=code]').getAttribute('required')!==null,'CSRF and required code validation retained');
  await page.getByText('Cannot scan? Enter the setup key manually',{exact:true}).click();check(await page.getByText('JBSWY3DPEHPK3PXP',{exact:true}).isVisible(),'Manual setup remains available');
  if(base==='/hub'&&width===390){const out=path.join(root,'outputs/twofactor-local-qr');fs.mkdirSync(out,{recursive:true});await page.screenshot({path:path.join(out,failed?'unavailable-mobile.png':'local-mobile.png'),fullPage:true});}
  await page.close();
 }
 console.log(`PASS ${checks} local QR integrity, no-CDN rendering/fallback, root/subfolder and desktop/tablet/phone checks. Synthetic enrollment only; no live account changed.`);
}finally{await browser.close();}})().catch(error=>{console.error(error);process.exitCode=1;});
