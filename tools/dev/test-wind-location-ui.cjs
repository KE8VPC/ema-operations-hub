const assert = require('node:assert/strict');
const path = require('node:path');
const fs = require('node:fs');
const { chromium } = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
const place = { label: 'Fictional place, OH 45895', latitude: 40.57, longitude: -84.19 };
(async () => {
    const browser = await chromium.launch({ executablePath: 'C:/Program Files/Google/Chrome/Application/chrome.exe', headless: true });
    let checks = 0;
    const check = (ok, label) => { assert(ok, label); checks++; };
    async function pageFor(width = 390, mode = 'success', postal = 'success', secure = true) {
        const page = await browser.newPage({ viewport: { width, height: 900 } });
        const requests = []; const errors = [];
        page.on('pageerror', error => errors.push(error.message));
        await page.addInitScript(mode => {
            window.gpsCalls = 0; window.watchCalls = 0;
            Object.defineProperty(navigator, 'geolocation', { configurable: true, value: mode === 'unsupported' ? undefined : {
                watchPosition() { window.watchCalls++; },
                getCurrentPosition(success, failed, options) {
                    window.gpsCalls++; window.gpsOptions = options;
                    if (mode === 'throw') throw new Error('Injected device failure');
                    if (['denied', 'unavailable', 'timeout'].includes(mode)) return failed({ code: { denied: 1, unavailable: 2, timeout: 3 }[mode] });
                    const deliver = () => success({ coords: { latitude: mode === 'invalid' ? 100 : mode === 'zero' ? 0 : 40.1234567, longitude: -84.7654321, accuracy: 12.1 } });
                    if (mode === 'pending') window.releaseGps = deliver;
                    else deliver();
                }
            } });
        }, mode);
        await page.route('**/*', async route => {
            const url = new URL(route.request().url());
            assert.equal(url.hostname, 'opshub.test', 'Browser must not contact postal provider directly');
            if (url.pathname.endsWith('/wind-monitoring/zip')) {
                requests.push(route.request());
                if (postal === 'pending') {
                    await new Promise(resolve => { page.releasePostal = resolve; });
                }
                if (postal === 'html') return route.fulfill({ contentType: 'text/html', body: '<form>Sign in</form>' });
                if (postal === 'error') return route.fulfill({ status: 422, json: { error: 'That ZIP code was not found.' } });
                if (postal === 'invalid') return route.fulfill({ json: { places: [{ ...place, latitude: 999 }] } });
                return route.fulfill({ json: { places: postal === 'multiple' ? [place, { label: '<script>not markup</script>', latitude: 41.25, longitude: -85.5 }] : [place] } });
            }
            if (route.request().method() === 'POST') throw new Error('Lookup must never submit settings or select stations');
            if (url.pathname.endsWith('bootstrap-5.3.8-ui-test.css')) return route.fulfill({ path: path.join(root, 'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'), contentType: 'text/css' });
            if (url.pathname.startsWith('/hub/public/assets/')) return route.fulfill({ path: path.join(root, url.pathname.slice(5)) });
            return route.fulfill({ path: path.join(root, 'outputs/single-agency-settings-fixtures/wind.html'), contentType: 'text/html' });
        });
        await page.goto(`${secure ? 'https' : 'http'}://opshub.test/wind`);
        check(await page.evaluate(() => window.gpsCalls === 0), 'No location request on load');
        const unchanged = async () => {
            check(await page.locator('[name=latitude]').inputValue() === '40.5', 'Existing latitude retained');
            check(await page.locator('[name=longitude]').inputValue() === '-84.2', 'Existing longitude retained');
        };
        return { page, requests, errors, unchanged };
    }
    try {
        for (const width of [1366, 768, 390]) {
            const { page, requests, errors, unchanged } = await pageFor(width);
            check(await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth), 'Responsive Wind settings');
            await page.locator('[data-wind-zip]').fill('45895');
            await page.locator('[data-wind-zip]').press('Enter');
            await page.locator('[data-wind-location-preview]:visible').waitFor();
            await unchanged();
            check(requests.length === 1 && requests[0].method() === 'POST', 'Explicit lookup POST');
            const body = requests[0].postData();
            check(body.includes('45895') && body.includes('_csrf') && body.includes('organization_id') && !body.includes('latitude'), 'ZIP lookup sends token/agency/ZIP only');
            check((await page.locator('[data-wind-location-result]').innerText()).includes('Approximate ZIP area'), 'ZIP is labelled approximate');
            await page.getByRole('button', { name: 'Use this location', exact: true }).click();
            check(await page.locator('[name=latitude]').inputValue() === '40.5700000', 'ZIP applied explicitly');
            check((await page.locator('[data-wind-location-status]').innerText()).includes('save location and settings'), 'Save remains explicit');
            const output = path.join(root, 'outputs/wind-location'); fs.mkdirSync(output, { recursive: true });
            await page.screenshot({ path: path.join(output, `settings-${width}.png`), fullPage: true });
            check(errors.length === 0, 'No browser errors'); await page.close();
        }
        {
            const { page, requests, unchanged } = await pageFor();
            await page.locator('[data-wind-zip]').fill('1234'); await page.getByText('Find ZIP', { exact: true }).click();
            check(requests.length === 0, 'Invalid ZIP does not contact server'); await unchanged(); await page.close();
        }
        for (const postal of ['error', 'html', 'invalid', 'pending', 'multiple']) {
            const { page, requests, errors, unchanged } = await pageFor(390, 'success', postal);
            await page.locator('[data-wind-zip]').fill('00501'); await page.getByText('Find ZIP', { exact: true }).click();
            if (postal === 'pending') {
                await page.waitForFunction(() => document.querySelector('[data-wind-zip-request]').disabled);
                await page.waitForTimeout(50); await page.locator('[data-wind-zip]').fill('45895');
                while (!page.releasePostal) await new Promise(resolve => setTimeout(resolve, 10));
                page.releasePostal();
            }
            await page.waitForFunction(() => !document.querySelector('[data-wind-zip-request]').disabled);
            await unchanged(); check(requests.length === 1, 'One lookup request only');
            if (postal === 'multiple') {
                await page.locator('[data-wind-place]').selectOption({ index: 1 });
                check(await page.locator('[data-wind-location-result] script').count() === 0, 'Provider text cannot inject markup');
                await page.getByText('Use this location', { exact: true }).click();
                check(await page.locator('[name=latitude]').inputValue() === '41.2500000', 'Selected ZIP place applied');
            } else check(await page.locator('[data-wind-location-preview]').isHidden(), 'Failed/stale lookup has no applicable result');
            check(errors.length === 0, 'Lookup failure handled'); await page.close();
        }
        for (const mode of ['success', 'pending', 'zero', 'denied', 'unavailable', 'timeout', 'unsupported', 'invalid', 'throw', 'insecure']) {
            const { page, requests, errors, unchanged } = await pageFor(390, mode, 'success', mode !== 'insecure');
            await page.getByText('Use my location', { exact: true }).click();
            if (mode === 'pending') {
                await page.locator('[name=latitude]').fill('42'); await page.evaluate(() => window.releaseGps());
                check(await page.locator('[name=latitude]').inputValue() === '42', 'GPS does not overwrite concurrent typing');
            } else await unchanged();
            if (['success', 'pending', 'zero'].includes(mode)) {
                check((await page.locator('[data-wind-location-result]').innerText()).includes('±13 m'), 'Reported GPS accuracy shown');
                await page.getByText('Use this location', { exact: true }).click();
                check(await page.locator('[name=latitude]').inputValue() === (mode === 'zero' ? '0.0000000' : '40.1234567'), 'GPS requires explicit use');
            } else check(await page.locator('[data-wind-location-preview]').isHidden(), 'GPS failure preserves manual entry');
            check(requests.length === 0, 'GPS sends no ZIP request');
            check(await page.evaluate(() => window.watchCalls === 0), 'No continuous device tracking');
            check(errors.length === 0, 'GPS failure handled'); await page.close();
        }
        console.log(`PASS ${checks} local Wind ZIP/device-location UI checks, responsive layouts, permission failures, explicit coordinate replacement, stale responses and simulated device cases. Real device GPS/hosted acceptance remains separate.`);
    } finally { await browser.close(); }
})().catch(error => { console.error(error); process.exitCode = 1; });
