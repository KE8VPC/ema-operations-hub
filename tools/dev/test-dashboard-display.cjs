const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {execFileSync} = require('node:child_process');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
const output = path.join(root, 'outputs/dashboard-display');
let checks = 0;
function check(value, message) { assert(value, message); checks++; }
(async () => {
    fs.mkdirSync(output, {recursive:true});
    const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
    try {
        const context = await browser.newContext();
        const page = await context.newPage();
        const errors=[];page.on('pageerror',error=>errors.push(error.message));
        let html='';
        await context.route('**/*',route=>{
            const url=new URL(route.request().url());
            if(url.origin==='https://fixture.test')return route.fulfill({contentType:'image/svg+xml',body:'<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400"><rect width="600" height="400" fill="#163c54"/><circle cx="300" cy="200" r="120" fill="#378465"/><text x="230" y="200" fill="white">Synthetic radar</text></svg>'});
            assert.equal(url.origin,'https://opshub.test','No external requests permitted');
            if(url.pathname==='/hub/display')return route.fulfill({contentType:'text/html',body:html});
            if(url.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,url.pathname.slice(5))});
            throw new Error('Unexpected fixture request: '+url.pathname);
        });
        async function load(count,columns,width,height,mode='wallboard',fill=false){
            await page.setViewportSize({width,height});
            html=execFileSync('php',[path.join(__dirname,'dashboard-display-fixture.php'),String(count),String(columns),mode,fill?'fill':''],{cwd:root,encoding:'utf8'});
            await page.goto('https://opshub.test/hub/display');
            await page.evaluate(()=>document.fonts.ready);
            await page.waitForFunction(()=>document.querySelector('[data-saw-display]')?.dataset.fitActive!==undefined);
            await page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
            check(await page.locator('[data-saw-tile]').count()===count,'Tiles disappeared');
            check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Horizontal page overflow');
        }
        for(const [count,cols,width,height] of [[12,3,1920,1080],[18,6,1920,1080],[24,6,1920,1080],[24,6,3840,2160],[12,4,1366,768],[6,3,768,1024]]){
            await load(count,cols,width,height);
            check(await page.evaluate(()=>Math.max(...[...document.querySelectorAll('[data-saw-tile]')].map(t=>t.getBoundingClientRect().bottom))<=innerHeight),'TV grid exceeds viewport: '+[count,cols,width,height]);
            check(await page.locator('[data-saw-overflow]').isHidden(),'Unexpected overflow warning');
            check(await page.getByText('Stale · Saved NWS readings; last check 14:20.',{exact:true}).first().isVisible(),'Stale warning hidden');
            check(await page.getByText('Unavailable · Synthetic source check failed.',{exact:true}).first().isVisible(),'Unavailable warning hidden');
            check(await page.getByText('Restricted · Active-user count not available',{exact:true}).first().isVisible(),'Restricted warning hidden');
            check(await page.locator('.saw-tile-detail-link').first().isHidden(),'Boilerplate detail link retained in TV grid');
            await page.screenshot({path:path.join(output,`wallboard-${count}-${width}.png`),fullPage:true});
        }
        await load(12,3,1920,1080);
        await page.locator('[data-saw-expand]').first().click();
        check(await page.locator('.saw-tile-focused').count()===1,'Enlarge failed');
        check(await page.locator('.saw-tile-focused .saw-tile-detail-link').isVisible(),'Enlarged tile lost detail link');
        check(await page.locator('.saw-tile-focused').evaluate(el=>el.getBoundingClientRect().height>900),'Enlarged tile remained compact');
        await page.keyboard.press('Escape');
        check(await page.locator('.saw-tile-focused').count()===0,'Escape did not restore grid');
        await page.locator('[data-saw-density]').click();
        check(await page.locator('[data-saw-display]').getAttribute('data-density')==='comfortable','Comfortable spacing toggle failed');
        await page.reload();
        check(await page.locator('[data-saw-density]').getAttribute('aria-pressed')==='false','Preference did not persist');
        await page.locator('[data-saw-density]').click();
        await page.locator('[data-saw-fit]').click();
        check(await page.locator('[data-saw-display]').getAttribute('data-fit-active')==='0','Fit toggle failed');
        await page.locator('[data-saw-fit]').click();
        await load(60,3,1920,1080);
        check(await page.locator('[data-saw-overflow]').isVisible(),'Oversized dashboard failed to announce remaining tiles');
        check(await page.evaluate(()=>document.documentElement.scrollHeight>innerHeight),'Remaining tiles were clipped instead of scrollable');
        await page.evaluate(()=>scrollTo(0,document.documentElement.scrollHeight));await page.setViewportSize({width:1800,height:1080});
        await page.evaluate(()=>new Promise(resolve=>requestAnimationFrame(()=>requestAnimationFrame(resolve))));
        check(await page.locator('[data-saw-tile]').first().evaluate(el=>el.getBoundingClientRect().height===144),'Resize after scrolling enlarged overflowing rows');
        await load(6,3,390,844);
        check(await page.locator('[data-saw-display]').getAttribute('data-fit-active')==='0','Phone forced TV fit');
        check(await page.evaluate(()=>new Set([...document.querySelectorAll('[data-saw-tile]')].map(t=>t.getBoundingClientRect().left)).size===1),'Phone did not stack tiles');
        await page.screenshot({path:path.join(output,'phone-390.png'),fullPage:true});
        await load(12,3,1366,900,'portal');
        check(await page.locator('.saw-tile-detail-link').first().isVisible(),'Portal detail links were hidden');
        check(await page.locator('[data-saw-fit]').count()===0,'Portal exposed TV-only fit');
        await page.screenshot({path:path.join(output,'portal-1366.png'),fullPage:true});
        await load(1,3,1920,1080,'wallboard',true);
        check(await page.locator('[data-saw-tile]').evaluate(el=>el.getBoundingClientRect().bottom<=innerHeight),'Single fill-screen tile overflowed');
        await context.addInitScript(()=>{Storage.prototype.getItem=()=>{throw new Error('Synthetic storage denial');};Storage.prototype.setItem=()=>{throw new Error('Synthetic storage denial');};});
        await load(12,3,1920,1080);
        check(await page.locator('[data-saw-display]').getAttribute('data-density')==='compact','Storage denial lost default layout');
        await page.locator('[data-saw-density]').click();
        check(await page.locator('[data-saw-display]').getAttribute('data-density')==='comfortable','Storage denial broke spacing control');
        check(errors.length===0,errors.join('\n'));
        fs.writeFileSync(path.join(output,'results.json'),JSON.stringify({checks,hosted:false,fixtures:'Actual PHP display templates; synthetic data/services, isolated Chrome'},null,2));
        console.log(`${checks} local dashboard presentation checks passed. Synthetic data and isolated Chrome; no hosted or provider acceptance.`);
    }finally{await browser.close();}
})().catch(error=>{console.error(error);process.exitCode=1;});
