const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
const fixture=require('./neris-ui-fixture.cjs');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,args:['--no-sandbox']});
 const page=await browser.newPage({viewport:{width:1366,height:1000}}),errors=[];page.on('pageerror',e=>errors.push(e.message));
 const content=fs.readFileSync('outputs/neris-foundation-fixture.html','utf8');
 const unexpected=await fixture.install(page,content);
 await page.goto('http://neris.test/EOCHUB/incidents/neris');await page.waitForLoadState('networkidle');
 assert.equal(await page.locator('#neris-type-0 option:not([disabled])').count(),140);
 const search=page.locator('#neris-type-search');await search.fill('breathing');assert((await page.locator('#neris-search-status').innerText()).startsWith('1 matching'));
 const visible=await page.locator('#neris-type-0 option').evaluateAll(options=>options.filter(o=>!o.hidden&&o.value).map(o=>o.value));assert(visible.includes('MEDICAL||ILLNESS||BREATHING_PROBLEMS'));assert(visible.includes('PUBSERV||CITIZEN_ASSIST||LIFT_ASSIST'));
 await page.locator('#neris-type-0').selectOption('MEDICAL||ILLNESS||BREATHING_PROBLEMS');assert((await page.locator('#neris-type-0').locator('..').locator('.neris-type-code').innerText()).includes('BREATHING_PROBLEMS'));
 await search.fill('no such type xyz');assert((await page.locator('#neris-search-status').innerText()).startsWith('0 matching'));await search.fill('');await page.locator('input[name=neris_primary][value="2"]').check();assert(await page.locator('input[name=neris_primary][value="2"]').isChecked());
 assert.equal(await page.locator('option[value="HAZSIT||HAZARD_NONCHEM||ELEC_POWER_LINE_DOWN_ARCHING_MALFUNC"]').count(),0);
 await page.locator('#neris-type-0').selectOption('PUBSERV||CITIZEN_ASSIST||LIFT_ASSIST');
 await page.screenshot({path:'outputs/neris-foundation-desktop.png',fullPage:true});await page.locator('#neris-types').screenshot({path:'outputs/neris-types-preview.png'});await page.setViewportSize({width:390,height:844});assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));await page.screenshot({path:'outputs/neris-foundation-mobile.png',fullPage:true});assert.deepEqual(errors,[]);
 await page.setContent(fixture.document(fs.readFileSync('outputs/neris-agency-identity-fixture.html','utf8')));await page.waitForLoadState('networkidle');assert.equal(await page.locator('#reporting-fdid').inputValue(),'00123');assert.equal(await page.locator('#reporting-neris').inputValue(),'FD00000003');assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));await page.screenshot({path:'outputs/neris-agency-identifiers-mobile.png',fullPage:true});
 for(const width of [1366,768,390]){await page.setViewportSize({width,height:900});await page.goto('http://neris.test/EOCHUB/incidents/neris');assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'Width '+width);}
 assert.deepEqual(unexpected,[]);assert.deepEqual(errors,[]);await browser.close();console.log('NERIS UI passed: searchable catalog, preserved selections, primary radio, retired type omitted, mobile width, no script errors.');
})().catch(error=>{console.error(error);process.exit(1)});
