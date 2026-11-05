const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const cp = require('node:child_process');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
const render = role => cp.execFileSync('php', [path.join(__dirname, 'application-update-notice-fixture.php'), role], {encoding:'utf8'});
(async () => {
    const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe', headless:true});
    let checks=0;
    const check = (ok, label) => {assert.ok(ok,label);checks++;};
    try {
        for (const width of [1366,768,390]) {
            const page = await browser.newPage({viewport:{width,height:900}});
            const errors=[];page.on('pageerror',e=>errors.push(e.message));
            let available=true,requests=0,fail=false;
            await page.clock.install({time:new Date('2026-11-05T12:00:00Z')});
            await page.route('**/*', route => {
                const u=new URL(route.request().url());
                if(u.pathname.endsWith('/notice')){requests++;return route.fulfill({status:fail?500:200,contentType:'application/json',body:JSON.stringify({available,build:3})});}
                if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});
                return route.fulfill({contentType:'text/html',body:render('admin')});
            });
            await page.goto('https://opshub.test/hub/incidents');
            const badge=page.getByRole('link',{name:'Update available',exact:true});
            await badge.waitFor({state:'visible'});
            check(await badge.getAttribute('href')==='/hub/admin/application-updates','Base-path-safe review link');
            const box=await badge.boundingBox();check(box.x>=0&&box.x+box.width<=width&&box.y<100,'Badge visible without opening mobile navigation');
            check(requests===1,'One initial request');
            available=false;await page.clock.runFor(60001);await badge.waitFor({state:'hidden'});
            check(requests===2,'Installed/missing package clears badge on next poll');
            fail=true;available=true;await page.clock.runFor(60001);check(await badge.isHidden(),'Failed status never advertises availability');
            check(errors.length===0,'No script errors');
            await page.close();
            const ordinary=await browser.newPage({viewport:{width,height:900}});let ordinaryRequests=0;
            await ordinary.route('**/*',route=>{
                const u=new URL(route.request().url());
                if(u.pathname.endsWith('/notice'))ordinaryRequests++;
                if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});
                return route.fulfill({contentType:'text/html',body:render('ordinary')});
            });
            await ordinary.goto('https://opshub.test/hub/incidents');
            check(await ordinary.locator('[data-application-update-notice]').count()===0&&ordinaryRequests===0,'Ordinary view neither displays nor requests update status');
            await ordinary.close();
        }
        const layout=fs.readFileSync(path.join(root,'app/Views/layouts/app.php'),'utf8');
        check(layout.includes("!\\App\\Core\\AgencyPreview::active()&&!\\App\\Core\\AgencyWorkspace::support()"),'Preview and support excluded from badge rendering');
        check(!layout.includes('$releaseOffer'),'No duplicate remote-only banner');
        console.log(`PASS ${checks} notifier browser/layout checks at desktop, tablet and phone sizes (local synthetic responses).`);
    } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
