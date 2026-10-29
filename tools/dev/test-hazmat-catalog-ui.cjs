const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const {pathToFileURL} = require('node:url');
const {chromium} = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const output = path.resolve(__dirname, '../../outputs/hazmat-catalog-checks');
(async () => {
  const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe', headless:true});
  let checks = 0;
  try {
    const context = await browser.newContext();
    const external = [];
    await context.route(/^https?:/, route => { external.push(route.request().url()); return route.abort(); });
    const page = await context.newPage();
    for (const file of ['search', 'manage', 'epa-first', 'epa-last', 'epa-filtered', 'epa-empty', 'reference']) {
      for (const width of [390, 768, 1440]) {
        await page.setViewportSize({width, height:1000});
        await page.goto(pathToFileURL(path.join(output, file + '.html')).href);
        await page.evaluate(() => document.fonts.ready);
        assert(await page.locator('h1').isVisible()); checks++;
        assert(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth + 1), `${file} overflows at ${width}`); checks++;
        const broken = await page.locator('a,button,input,td,th').evaluateAll(nodes => nodes.filter(n => n.getBoundingClientRect().width && n.scrollWidth > n.clientWidth + 2).map(n => n.tagName + ':' + n.textContent.slice(0,80)));
        assert.deepEqual(broken, [], `${file} clipped controls/cells at ${width}`); checks++;
        if (width === 390 || width === 1440) await page.screenshot({path:path.join(output, `${file}-${width}.png`), fullPage:true});
      }
    }
    assert.deepEqual(external, [], 'Local catalog fixture made a network request'); checks++;
    await page.emulateMedia({media:'print'});
    assert.equal(await page.locator('.no-print').first().isVisible(), false); checks++;
    await page.pdf({path:path.join(output,'reference-letter.pdf'), format:'Letter', printBackground:true, preferCSSPageSize:true});
    await page.pdf({path:path.join(output,'reference-a4.pdf'), format:'A4', printBackground:true, preferCSSPageSize:true});
    console.log(`${checks} local Chrome layout/offline checks passed; Letter and A4 reference PDFs generated. Hosted acceptance deferred.`);
  } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
