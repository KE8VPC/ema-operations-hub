const fs=require('node:fs'),path=require('node:path'),cp=require('node:child_process'),assert=require('node:assert/strict');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
try{for(const width of [1366,768,390]){const page=await browser.newPage({viewport:{width,height:900}});const errors=[];page.on('pageerror',e=>errors.push(e.message));await page.route('**/*',route=>{const u=new URL(route.request().url());if(u.pathname.includes('/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});return route.fulfill({contentType:'text/html',body:cp.execFileSync('php',[path.join(__dirname,'settings-directory-fixture.php')],{encoding:'utf8'})});});await page.goto('https://opshub.test/hub/admin/settings');
assert.equal(await page.getByRole('heading',{name:'Settings & Administration'}).count(),1);checks++;
assert.equal(await page.getByLabel('Find a setting').getAttribute('placeholder'),'Try users, weather, email, backups\u2026');assert.equal(await page.getByRole('link',{name:'Organization capabilities',exact:true}).count(),1);assert.equal((await page.locator('body').innerText()).includes('\ufffd'),false);checks+=3;
const links=await page.locator('[data-settings-item] a').evaluateAll(xs=>xs.map(x=>x.getAttribute('href')));assert.equal(new Set(links).size,links.length);checks++;
assert.equal(links.includes('/hub/admin/application-updates'),true);assert.equal(links.includes('/hub/admin/users'),true);assert.equal(links.includes('/hub/workspaces'),false);checks+=3;
await page.getByLabel('Find a setting').fill('weather');assert.equal(await page.locator('[data-settings-item]:visible').count(),1);checks++;await page.getByRole('link',{name:'Weather',exact:true}).waitFor();
await page.getByLabel('Find a setting').fill('no-such-setting-123');assert.equal(await page.locator('#settings-empty').isVisible(),true);checks++;await page.getByLabel('Find a setting').fill('');assert.equal(await page.locator('#settings-empty').isVisible(),false);checks++;
assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);assert.deepEqual(errors,[]);checks+=2;await page.close();}
console.log(`${checks} settings directory checks passed at desktop, tablet and phone widths.`);}finally{await browser.close();}})().catch(e=>{console.error(e);process.exitCode=1;});
