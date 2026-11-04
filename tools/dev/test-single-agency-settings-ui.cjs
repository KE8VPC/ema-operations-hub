const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require(process.env.OPSHUB_PLAYWRIGHT_PATH || 'C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
(async () => {
    const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
    let checks = 0;
    try {
        for (const width of [1366, 768, 390]) {
            const page = await browser.newPage({ viewport: { width, height: 900 } });
            const errors = [];
            page.on('pageerror', error => errors.push(error.message));
            await page.route('**/*', async route => {
                const pathname = new URL(route.request().url()).pathname;
                if (pathname === '/hub/agency-admin/weather/areas') return route.fulfill({ json: { areas: [{ id: 'OHC011', name: 'Auglaize' }] } });
                const asset = pathname === '/hub/public/assets/installer.js' ? 'public/assets/installer.js'
                    : pathname.endsWith('bootstrap-5.3.8-ui-test.css') ? 'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'
                    : /^\/(installer|wind|weather|alerts|cocorahs|utility|scheduler|directory|participation|links|agency-field|search|eoc-resource|pager-identities|document-review|agency-admin)\.html$/.test(pathname) ? `outputs/single-agency-settings-fixtures${pathname}` : null;
                if (!asset) return route.abort();
                return route.fulfill({ path: path.join(root, asset), contentType: asset.endsWith('.css') ? 'text/css' : asset.endsWith('.js') ? 'text/javascript' : 'text/html' });
            });
            for (const name of ['installer', 'wind', 'weather', 'alerts', 'cocorahs', 'utility', 'scheduler', 'directory', 'participation', 'links', 'agency-field', 'search', 'eoc-resource', 'pager-identities', 'document-review', 'agency-admin']) {
                await page.goto(`http://opshub.test/${name}.html`);
                assert.equal(await page.evaluate(() => document.documentElement.scrollWidth > innerWidth), false, `${name} overflows at ${width}`); checks++;
                assert.equal(await page.locator('select[name=organization_id]').count(), 0); checks++;
                if (name === 'agency-admin') {
                    assert.equal(await page.getByText('NERIS Entity ID', { exact: true }).count(), 1); checks++;
                    assert.equal(await page.locator('[name=epcr_agency_id]').count(), 0); checks++;
                    assert.equal(/epcr/i.test(await page.locator('body').innerText()), false); checks++;
                }
                if (name === 'installer') {
                    assert.equal(await page.locator('[name=installation_mode]').count(), 0); checks++;
                    await page.locator('#select-all-extensions').click();
                    assert.equal(await page.locator('.extension-choice:enabled:not(:checked)').count(), 0); checks++;
                    assert.equal(await page.locator('#extension-incompatible').isChecked(), false); checks++;
                    await page.locator('#custom-extensions').click();
                    assert.equal(await page.locator('.extension-choice:enabled:checked').count(), 0); checks++;
                    assert.equal(await page.locator('#extension-help-center').isChecked(), true); checks++;
                    await page.locator('#extension-incident-tool').check();
                    assert.equal(await page.locator('#extension-weather').isChecked(), true); checks++;
                    await page.locator('#extension-weather').uncheck();
                    assert.equal(await page.locator('#extension-incident-tool').isChecked(), false); checks++;
                }
                if (name === 'wind' || name === 'utility') {
                    assert.equal(await page.locator('[name=checks_enabled]').isChecked(), false); checks++;
                    assert.equal(await page.locator('[name=allow_pseudo_cron]').count(), 1); checks++;
                    assert.equal((await page.textContent('body')).includes('Site Administrator must also'), false); checks++;
                }
                if (name === 'search' || name === 'eoc-resource' || name === 'pager-identities') { assert.equal(await page.locator('select[name=agency], select[name=requesting_organization_id], select[name=supplying_organization_id], input[name=mode][value=new]').count(), 0); checks++; }
                if (name === 'document-review') { assert.equal(await page.getByRole('button', { name: 'Authorize replacement draft', exact: true }).count(), 1); assert.equal(await page.locator('select[name=reviewer_organization_id]').count(), 0); checks += 2; }
                if (name === 'agency-admin') { assert.equal(await page.locator('[name=allow_shared_dispatch_incident_creation]').count(), 0); assert.equal(await page.getByRole('link', { name: 'Manage dashboards', exact: true }).getAttribute('href'), '/hub/admin/situational-awareness'); assert.equal((await page.textContent('body')).includes('dashboards shared by the Site Administrator'), false); checks += 3; }
                if (name === 'links') { assert.equal(await page.getByRole('textbox', { name: 'Their OPSHUB installation URL' }).count(), 1); assert.equal((await page.textContent('body')).includes('data exchange is disabled'), true); checks += 2; }
                if (name === 'agency-field') { assert.equal(await page.locator('input[name=organization_id]').getAttribute('value'), '1'); checks++; }
                if (name === 'participation') { assert.equal(await page.locator('[name=grant_access], [name=access_level]').count(), 0); checks++; }
                if (name === 'scheduler') { assert.equal(await page.getByRole('link', { name: 'Job settings', exact: true }).count(), 3); checks++; }
                assert.equal(errors.length, 0, errors.join('\n')); checks++;
                await page.screenshot({ path: path.join(root, `outputs/single-agency-settings-fixtures/${name}-${width}.png`), fullPage: true });
            }
            await page.close();
        }
        console.log(`${checks} local Chrome interface checks passed at desktop, tablet and phone widths. No hosted writes or external providers.`);
    } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
