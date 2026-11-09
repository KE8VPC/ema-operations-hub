const assert=require('node:assert/strict'),fs=require('node:fs'),path=require('node:path');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;try{
for(const width of [1366,768,390]){
 const page=await browser.newPage({viewport:{width,height:900}});const errors=[];page.on('pageerror',error=>errors.push(error.message));
 await page.route('**/*',route=>{const url=new URL(route.request().url());assert.equal(url.origin,'https://about.test');return url.pathname.startsWith('/hub/public/assets/')?route.fulfill({path:path.join(process.cwd(),url.pathname.slice(5))}):route.fulfill({contentType:'text/html; charset=utf-8',body:fs.readFileSync('outputs/about-maintenance-fixture.html','utf8')});});
 await page.goto('https://about.test/hub/about');await page.getByRole('heading',{name:'About OPSHUB',exact:true}).waitFor();
 assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));checks++;
 await page.getByText('Software license notices',{exact:true}).click();await page.getByText('WebAuthn 2.2.0 - MIT',{exact:true}).click();
 assert(await page.locator('pre').filter({hasText:'Thomas Bleeker'}).isVisible());checks++;
 assert.equal(await page.locator('script').count(),0);assert.deepEqual(errors,[]);checks+=2;
 await page.screenshot({path:`outputs/about-maintenance-${width}.png`,fullPage:true});await page.close();
}
console.log(`PASS ${checks} About desktop/tablet/mobile layout and license-expansion checks. Local fixture only.`);
}finally{await browser.close();}})().catch(error=>{console.error(error);process.exitCode=1;});
