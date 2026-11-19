const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');

(async () => {
    const root = path.resolve(__dirname, '../..');
    const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
    let checks=0;
    const check=(ok,message)=>{assert(ok,message);checks++;};
    try {
        const context=await browser.newContext();
        await context.route('**/*',route=>{
            const url=new URL(route.request().url());
            assert.equal(url.origin,'https://neris-local.test');
            const prefix='/opshub/public/assets/';
            if(url.pathname.startsWith(prefix))return route.fulfill({path:path.join(root,'public/assets',url.pathname.slice(prefix.length))});
            if(url.pathname.endsWith('/notice'))return route.fulfill({contentType:'application/json',body:'{"available":false}'});
            return route.fulfill({path:path.join(root,'outputs/neris-main/form.html'),contentType:'text/html; charset=utf-8'});
        });
        for(const width of [1366,768,390]){
            const page=await context.newPage();
            await page.setViewportSize({width,height:900});
            const errors=[];page.on('pageerror',e=>errors.push(e.message));
            await page.goto('https://neris-local.test/opshub/neris-main');
            const form=page.locator('form[action$="/incidents/neris"]');
            check(await form.count()===1,'Exactly one main reporting form at '+width);
            const version=await form.locator('[name="draft_version"]').inputValue();
            check(/^[a-f0-9]{64}$/.test(version),'Main form has a bounded version at '+width);
            await form.locator('[name="external_incident_id"]').fill('FICTIONAL-UI-PREVIEW');
            check(await form.evaluate(f=>new FormData(f).get('draft_version'))===version,'Editing retains the originally opened version at '+width);
            check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'No horizontal overflow at '+width);
            check(await page.evaluate(()=>innerWidth)===width,'Requested viewport applied at '+width);
            check(errors.length===0,'No browser errors at '+width);
            await page.screenshot({path:path.join(root,'outputs/neris-main/form-'+width+'.png'),fullPage:true});
            await page.close();
        }
        console.log(checks+' NERIS main-form desktop, tablet, phone and version-retention checks passed. Locally generated controller HTML; no provider or hosted requests.');
    } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exit(1);});
