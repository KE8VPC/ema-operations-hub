const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');

const root = path.resolve(__dirname, '../..');
const output = path.join(root, 'outputs/eoc-workflow');
const reports = ['activation', 'staffing', 'handoff', 'activity', 'sitrep'];

(async () => {
    const browser = await chromium.launch({
        executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe',
        headless: true,
    });
    let checks = 0;
    const check = (ok, label) => { assert(ok, label); checks++; };
    try {
        const context = await browser.newContext();
        await context.route('**/*', async route => {
            const url = new URL(route.request().url());
            assert.equal(url.origin, 'https://opshub.test');
            const assetPrefix = '/opshub/public/assets/';
            if (url.pathname.startsWith(assetPrefix)) {
                return route.fulfill({path: path.join(root, 'public/assets', url.pathname.slice(assetPrefix.length))});
            }
            const name = path.basename(url.pathname, '.html');
            assert(reports.includes(name), 'Unexpected local fixture request');
            return route.fulfill({path: path.join(output, name + '.html'), contentType: 'text/html; charset=utf-8'});
        });
        for (const name of reports) {
            for (const width of [1366, 768, 390]) {
                const page = await context.newPage({viewport: {width, height: 900}});
                const errors = [];
                page.on('pageerror', error => errors.push(error.message));
                await page.goto('https://opshub.test/opshub/' + name + '.html');
                check(await page.locator('h1').count() > 0, name + ' has a heading');
                check(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), name + ' fits at ' + width);
                check(errors.length === 0, name + ' has no browser errors');
                await page.close();
            }
            const page = await context.newPage();
            await page.goto('https://opshub.test/opshub/' + name + '.html');
            for (const format of ['Letter', 'A4']) {
                const pdf = await page.pdf({format, printBackground: true});
                check(pdf.subarray(0, 4).toString() === '%PDF' && pdf.length > 8000, name + ' prints on ' + format);
                fs.writeFileSync(path.join(output, name + '-' + format + '.pdf'), pdf);
            }
            await page.close();
        }
        console.log(checks + ' EOC/SITREP desktop, tablet, phone and PDF checks passed on locally generated controller reports.');
    } finally {
        await browser.close();
    }
})().catch(error => { console.error(error); process.exit(1); });
