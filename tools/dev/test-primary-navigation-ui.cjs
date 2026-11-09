const path=require('node:path'),assert=require('node:assert/strict');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..');
(async()=>{const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
try{for(const width of [1366,768,390]){for(const base of ['', '/hub']){const page=await browser.newPage({viewport:{width,height:900}});await page.route('**/*',route=>{const pathname=new URL(route.request().url()).pathname;const asset=pathname.slice(base.length).replace(/^\//,'');if(asset.startsWith('public/assets/'))return route.fulfill({path:path.join(root,asset.split('?')[0])});return route.fulfill({path:path.join(root,`outputs/weather-gps-bootstrap-fixtures/app-${base?'sub':'root'}.html`)});});await page.goto(`https://opshub.test${base}/incidents/create`);
if(width<992){await page.getByRole('button',{name:'Toggle main pages',exact:true}).click();}
const reports=page.getByRole('navigation',{name:'Primary navigation',exact:true}).getByRole('link',{name:'Reports',exact:true});assert.equal(await reports.count(),1);assert.equal(await reports.getAttribute('href'),`${base}/reports`);assert.equal(await reports.evaluate(el=>!!el.closest('.dropdown-menu')),false);checks+=3;
for(const label of ['Operations','Maps & Monitoring','Personnel & Resources']){const toggle=page.getByRole('button',{name:label,exact:true});await toggle.click();assert.equal(await toggle.getAttribute('aria-expanded'),'true');checks++;await toggle.click();}
if(width<992){await page.getByRole('button',{name:'Toggle administration',exact:true}).click();}
const settings=page.getByRole('link',{name:'Settings & Administration',exact:true});assert.equal(await settings.getAttribute('href'),`${base}/admin/settings`);assert.equal(await settings.isVisible(),true);checks+=2;
assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);checks++;await page.close();}}
console.log(`${checks} real shared navigation checks passed at root and /hub on desktop, tablet and phone.`);}finally{await browser.close();}})().catch(e=>{console.error(e);process.exitCode=1;});
