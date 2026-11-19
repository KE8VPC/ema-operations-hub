const assert = require('node:assert/strict');
const fs = require('node:fs');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');

(async () => {
    const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
    let checks=0;
    try {
        const context=await browser.newContext();
        const requests=[];
        await context.route('**/*',async route=>{
            const request=route.request();
            assert.equal(new URL(request.url()).origin,'http://gpims-local.test');
            if(new URL(request.url()).pathname==='/opshub/public/assets/gpims-activity.css') {
                return route.fulfill({contentType:'text/css',body:fs.readFileSync('public/assets/gpims-activity.css')});
            }
            assert.equal(request.resourceType(),'document');
            requests.push(request.url());
            await route.fulfill({contentType:'text/html; charset=utf-8',body:fs.readFileSync('outputs/gpims-history-fixture.html')});
        });
        for(const width of [1366,768,390]) {
            const page=await context.newPage();
            await page.setViewportSize({width,height:900});
            const errors=[];page.on('pageerror',e=>errors.push(e.message));
            await page.goto('http://gpims-local.test/opshub/gpims/activity?state=confirmed&operation=restock&page=2');
            assert.equal(await page.getByLabel('Action',{exact:true}).inputValue(),'restock');checks++;
            assert.equal(await page.getByLabel('Result',{exact:true}).inputValue(),'confirmed');checks++;
            assert.equal(await page.locator('tbody tr').count(),50);checks++;
            assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));checks++;
            assert.equal(await page.evaluate(()=>innerWidth),width);checks++;
            assert(await page.locator('tbody th').first().evaluate(el=>el.getBoundingClientRect().width>=190));checks++;
            assert.match(await page.getByRole('link',{name:'Next',exact:true}).getAttribute('href'),/state=confirmed&operation=restock&page=3$/);checks++;
            await page.getByLabel('Result',{exact:true}).selectOption('pending');
            await page.getByRole('button',{name:'Filter',exact:true}).click();
            await page.waitForLoadState('networkidle');
            const request=new URL(requests.at(-1));
            assert.equal(request.searchParams.get('state'),'pending');checks++;
            assert.equal(request.searchParams.get('operation'),'restock');checks++;
            assert.equal(request.searchParams.has('page'),false);checks++;
            assert.deepEqual(errors,[]);checks++;
            await page.screenshot({path:'outputs/gpims-history-'+width+'.png',fullPage:false});
            await page.close();
        }
        console.log(checks+' GPIMS history desktop/tablet/phone and filter-submit checks passed. Local controller-rendered fixture only.');
    } finally {await browser.close();}
})().catch(error=>{console.error(error);process.exit(1);});
