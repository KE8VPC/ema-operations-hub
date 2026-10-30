const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const net = require('node:net');
const crypto = require('node:crypto');
const { spawn } = require('node:child_process');
const { chromium } = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
const output = path.join(root, 'outputs/passkey-checks');
const origin = 'https://opshub.test';
let checks = 0;
function check(value, message) { assert(value, message); checks++; }
(async () => {
    fs.mkdirSync(output, { recursive: true });
    const nonce = crypto.randomBytes(24).toString('hex');
    const probe = net.createServer(); await new Promise(resolve => probe.listen(0, '127.0.0.1', resolve));
    const port = probe.address().port; await new Promise(resolve => probe.close(resolve));
    const server = spawn('C:/Program Files/PHP/current/php.exe', ['-d','extension=openssl','-d','extension=pdo_sqlite','-d','extension=mbstring','-d','extension=sodium','-S',`127.0.0.1:${port}`,path.join(root,'tools/dev/passkey-fixture-router.php')], {
        cwd: root, windowsHide: true, stdio: ['ignore','ignore','pipe'],
        env: { ...process.env, OPENSSL_CONF: process.env.OPENSSL_CONF || 'C:/Program Files/PHP/current/extras/ssl/openssl.cnf', OPSHUB_PASSKEY_FIXTURE:'1', OPSHUB_PASSKEY_FIXTURE_NONCE:nonce, OPSHUB_PASSKEY_FIXTURE_DB:path.join(output,`browser-${nonce}.sqlite`) }
    });
    let serverErrors = ''; server.stderr.on('data', bytes => { serverErrors = (serverErrors + bytes).slice(-12000); });
    const browser = await chromium.launch({ executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true });
    try {
        for (let n=0; n<30; n++) {
            const listening = await new Promise(resolve => { const socket=net.connect(port,'127.0.0.1'); socket.once('connect',()=>{socket.destroy();resolve(true);});socket.once('error',()=>resolve(false)); });
            if(listening)break;
            if(n===29)throw new Error('Local fixture PHP server did not start');
            await new Promise(resolve=>setTimeout(resolve,50));
        }
        async function contextFor() {
            const context = await browser.newContext();
            await context.route('**/*', async route => {
                const request = route.request(); const url = new URL(request.url());
                assert.equal(url.origin, origin, 'No external requests are allowed');
                const assets = ['/hub/public/assets/passkeys.js','/hub/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'];
                if(assets.includes(url.pathname))return route.fulfill({path:path.join(root,url.pathname.slice(5)),contentType:url.pathname.endsWith('.js')?'text/javascript':'text/css'});
                const headers = await request.allHeaders();
                const response = await route.fetch({url:`http://127.0.0.1:${port}${url.pathname}${url.search}`,headers:{...headers,'x-opshub-fixture':nonce},maxRedirects:0});
                // Browser interception does not re-route an HTTP redirect's
                // network continuation. Preserve its cookies and destination,
                // then start a fresh intercepted navigation instead of DNS.
                if(response.status()>=300 && response.status()<400) {
                    const redirect=new URL(response.headers().location,origin);assert.equal(redirect.origin,origin);
                    const nextHeaders={...response.headers(),'content-type':'text/html; charset=utf-8'};delete nextHeaders['content-length'];delete nextHeaders.location;
                    return route.fulfill({response,status:200,headers:nextHeaders,body:`<!doctype html><script>location.replace(${JSON.stringify(redirect.href)})</script>`});
                }
                return route.fulfill({response});
            });
            return context;
        }
        const context = await contextFor();const page = await context.newPage();await page.setViewportSize({width:1366,height:900});
        const errors=[];page.on('pageerror',error=>errors.push(error.message));
        const cdp=await context.newCDPSession(page);await cdp.send('WebAuthn.enable');
        await cdp.send('WebAuthn.addVirtualAuthenticator',{options:{protocol:'ctap2',transport:'internal',hasResidentKey:true,hasUserVerification:true,isUserVerified:true,automaticPresenceSimulation:true}});
        await page.goto(origin+'/hub/login');
        check(await page.getByRole('button',{name:'Sign in with a passkey or security key',exact:true}).isVisible(),'Passkey login control missing');
        const rejected = await page.evaluate(async()=>{
            const results=[];
            for(const endpoint of ['passkeys/authenticate/options','passkeys/authenticate/finish','account/passkeys/options','account/passkeys/register','account/passkeys/revoke']){
                const response=await fetch('/hub/'+endpoint,{method:'POST',body:new URLSearchParams({_csrf:'invalid-fixture-token'})});
                results.push({status:response.status,body:await response.json(),cache:response.headers.get('cache-control')});
            }
            return results;
        });
        for(const result of rejected){check(result.status===419&&!result.body.ok,'Passkey endpoint accepted invalid CSRF');check(result.cache.includes('no-store'),'Passkey endpoint omitted no-store');}
        const malformed=await page.evaluate(async()=>{const response=await fetch('/hub/passkeys/authenticate/finish',{method:'POST',body:new URLSearchParams({_csrf:document.querySelector('[data-passkeys]').dataset.csrf,credential:'invalid-json'})});return{status:response.status,body:await response.json()};});
        check(malformed.status===422&&!malformed.body.ok,'Malformed credential did not fail cleanly');
        await page.locator('[name=email]').fill('fixture-1@example.invalid');await page.locator('[name=password]').fill('Synthetic fixture password 123!');await page.getByRole('button',{name:'Sign in',exact:true}).click();
        await page.waitForURL(origin+'/hub/account/security');
        await page.goto(origin+'/hub/dashboard');await page.waitForURL(origin+'/hub/account/security');checks++;
        await page.getByText('Add a passkey or security key',{exact:true}).click();
        await page.locator('#passkey-label').fill('Virtual laptop');await page.locator('#passkey-password').fill('Synthetic fixture password 123!');
        await page.getByRole('button',{name:'Register passkey or security key',exact:true}).click();
        await page.getByRole('heading',{name:'Virtual laptop',exact:true}).waitFor({state:'visible'});checks++;
        await page.goto(origin+'/hub/dashboard');await page.getByRole('heading',{name:'Verified fixture dashboard',exact:true}).waitFor();checks++;
        await page.goto(origin+'/hub/account/security');await page.getByRole('button',{name:'Fixture sign out',exact:true}).click();await page.waitForURL(origin+'/hub/login');
        await page.locator('[name=email]').fill('fixture-1@example.invalid');await page.locator('[name=password]').fill('Synthetic fixture password 123!');await page.getByRole('button',{name:'Sign in',exact:true}).click();
        await page.waitForURL(origin+'/hub/two-factor/challenge');
        check(await page.locator('input[name=code]').count()===0,'Key-only account exposed an authenticator-only challenge');
        await page.getByRole('button',{name:'Sign in with a passkey or security key',exact:true}).click();await page.waitForURL(origin+'/hub/dashboard');checks++;
        for(const width of [1366,768,390]) {
            await page.setViewportSize({width,height:900});await page.goto(origin+'/hub/account/security');
            check(await page.getByRole('heading',{name:'Virtual laptop',exact:true}).isVisible(),'Registered passkey not visible');
            check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'Security page overflows at '+width);
            await page.screenshot({path:path.join(output,`account-${width}.png`),fullPage:true});
            await page.getByRole('button',{name:'Fixture sign out',exact:true}).click();await page.waitForURL(origin+'/hub/login');
            check(await page.locator('[name=email]').inputValue()==='' && await page.locator('[name=password]').inputValue()==='','Passwordless test must not supply a password');
            check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'Login page overflows at '+width);
            await page.screenshot({path:path.join(output,`login-${width}.png`),fullPage:true});
            await page.getByRole('button',{name:'Sign in with a passkey or security key',exact:true}).click();await page.waitForURL(origin+'/hub/dashboard');checks++;
        }
        check(errors.length===0,errors.join('\n'));
        const cancelContext=await contextFor();await cancelContext.addInitScript(()=>{navigator.credentials.get=()=>Promise.reject(new DOMException('Synthetic cancellation','NotAllowedError'));});const cancel=await cancelContext.newPage();await cancel.goto(origin+'/hub/login');
        await cancel.getByRole('button',{name:'Sign in with a passkey or security key',exact:true}).click();await cancel.locator('[data-passkey-status]').filter({hasText:'cancelled'}).waitFor();
        check(cancel.url()===origin+'/hub/login','Cancelled passkey acquired navigation authority');check(await cancel.getByRole('button',{name:'Sign in',exact:true}).isEnabled(),'Cancellation disabled password fallback');await cancelContext.close();
        const unsupportedContext=await contextFor();await unsupportedContext.addInitScript(()=>{Object.defineProperty(window,'PublicKeyCredential',{value:undefined});});const unsupported=await unsupportedContext.newPage();await unsupported.goto(origin+'/hub/login');
        check(await unsupported.getByRole('button',{name:'Sign in with a passkey or security key',exact:true}).isDisabled(),'Unsupported browser control remains active');check(await unsupported.getByRole('button',{name:'Sign in',exact:true}).isEnabled(),'Unsupported browser lost password fallback');await unsupportedContext.close();
        fs.writeFileSync(path.join(output,'browser-results.json'),JSON.stringify({checks,source:'Local PHP/SQLite adapter and isolated Chrome CTAP2 virtual authenticator',hardwareAcceptance:false},null,2)+'\n');
        console.log(`${checks} local WebAuthn browser checks passed: real App gates, registration, passwordless/pending login, registered sessions, cancellation, fallback and three layouts. No production credentials or real-device enrollment.`);
    } catch(error) { console.error(serverErrors.slice(-3500)); throw error; }
    finally { await browser.close();server.kill(); }
})().catch(error=>{console.error(error);process.exitCode=1;});
