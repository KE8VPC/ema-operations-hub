const fs=require('node:fs');
const path=require('node:path');
const assert=require('node:assert/strict');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');
const php=fs.readFileSync(path.join(root,'app/Core/SecurityHeaders.php'),'utf8');
const policy=php.match(/BASELINE_CSP = "([^"]+)"/)[1];
const pdf=(()=>{
 const stream='BT /F1 12 Tf 30 100 Td (Synthetic CSP PDF fixture) Tj ET';
 const objects=['<< /Type /Catalog /Pages 2 0 R >>','<< /Type /Pages /Kids [3 0 R] /Count 1 >>','<< /Type /Page /Parent 2 0 R /MediaBox [0 0 300 150] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>','<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',`<< /Length ${Buffer.byteLength(stream)} >>\nstream\n${stream}\nendstream`];
 let text='%PDF-1.4\n';const offsets=[0];
 objects.forEach((object,index)=>{offsets.push(Buffer.byteLength(text));text+=`${index+1} 0 obj\n${object}\nendobj\n`;});
 const xref=Buffer.byteLength(text);text+=`xref\n0 6\n0000000000 65535 f \n`+offsets.slice(1).map(offset=>String(offset).padStart(10,'0')+' 00000 n \n').join('')+`trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n${xref}\n%%EOF\n`;
 return Buffer.from(text);
})();
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0;
 try{
  const context=await browser.newContext();
  const violations=[];const requests=[];
  await context.addInitScript(()=>{window.__violations=[];document.addEventListener('securitypolicyviolation',e=>window.__violations.push(e.effectiveDirective));});
  await context.route('**/*',async route=>{
   const u=new URL(route.request().url());requests.push(u.href);
   if(u.protocol==='chrome-extension:')return route.continue();
   if(!['opshub.test','parent.test','provider.test'].includes(u.hostname))return route.abort();
   const headers={'Content-Security-Policy':policy};
   if(u.pathname==='/script.js')return route.fulfill({contentType:'text/javascript',body:'window.externalScriptWorked=true;'});
   if(u.pathname==='/child')return route.fulfill({headers:u.hostname==='provider.test'?{}:headers,contentType:'text/html',body:'<p id="child-marker">Frame loaded</p>'});
   if(u.pathname==='/sample.pdf')return route.fulfill({headers,contentType:'application/pdf',body:pdf});
   if(u.hostname==='parent.test')return route.fulfill({contentType:'text/html',body:'<iframe src="https://opshub.test/child"></iframe>'});
   return route.fulfill({headers,contentType:'text/html',body:`<!doctype html><html><head><base href="https://provider.test/redirect/"><style>p{color:rgb(1,2,3)}</style></head><body><p id="marker">Baseline policy fixture</p><script>window.inlineScriptWorked=true</script><script src="/script.js"></script><object data="/forbidden-object"></object><iframe id="same" src="/child"></iframe><iframe id="provider" src="https://provider.test/child"></iframe><iframe id="pdf" src="/sample.pdf"></iframe></body></html>`});
  });
  const page=await context.newPage();page.on('console',m=>{if(m.type()==='error')violations.push(m.text());});
  await page.goto('https://opshub.test/index');
  assert.equal(await page.evaluate(()=>document.baseURI),'https://opshub.test/index');checks++;
  assert.equal(await page.evaluate(()=>window.inlineScriptWorked&&window.externalScriptWorked),true);checks++;
  assert.equal(await page.locator('#marker').evaluate(e=>getComputedStyle(e).color),'rgb(1, 2, 3)');checks++;
  assert.equal(await page.frameLocator('#same').locator('#child-marker').innerText(),'Frame loaded');checks++;
  assert.equal(await page.frameLocator('#provider').locator('#child-marker').innerText(),'Frame loaded');checks++;
  const blocked=await page.evaluate(()=>window.__violations);
  assert(blocked.includes('base-uri'));assert(blocked.includes('object-src'));checks+=2;
  assert(!requests.some(x=>x.includes('forbidden-object')));checks++;
  assert(requests.some(x=>x.endsWith('/sample.pdf')));checks++;
  assert(!violations.some(x=>/frame-src|script-src|style-src/.test(x)));checks++;
  await page.goto('https://parent.test/');
  await page.waitForLoadState('load');
  assert.equal(await page.frameLocator('iframe').locator('#child-marker').count(),0);checks++;
  assert(violations.some(x=>x.includes('frame-ancestors')));checks++;
  console.log(`${checks} isolated Chrome CSP checks passed: base/object rejection, same-origin framing, provider frames/scripts/styles, PDF response and foreign framing denial. No real network, GPS or credentials used.`);
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
