const fs = require('node:fs');
const path = require('node:path');
const assert = require('node:assert/strict');
const { chromium } = require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root = path.resolve(__dirname, '../..');
(async () => {
 const browser = await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0; const external=[]; const submits=[];
 async function pageFor(width, mode='success', scheme='https') {
  const page=await browser.newPage({viewport:{width,height:900}}); const errors=[];page.on('pageerror',e=>errors.push(e.message));
  await page.addInitScript(({mode})=>{
   window.__gpsCalls=0; window.__watchCalls=0;
   if(mode==='unsupported'){Object.defineProperty(navigator,'geolocation',{value:undefined});return;}
   Object.defineProperty(navigator,'geolocation',{value:{
    getCurrentPosition(success,failure,options){window.__gpsCalls++;window.__gpsOptions=options;const pos={coords:{latitude:40.123456789,longitude:-84.123456789,accuracy:17.2},timestamp:Date.now()};
     if(mode==='pending'){window.__releaseGps=()=>success(pos);return;}
     if(mode==='throw')throw new Error('Blocked');
     if(['denied','unavailable','timeout'].includes(mode)){failure({code:{denied:1,unavailable:2,timeout:3}[mode]});return;}
     if(mode==='invalid')pos.coords.latitude=95;
     if(mode==='zero')pos.coords={latitude:0,longitude:0,accuracy:0};
     success(pos);
    },watchPosition(){window.__watchCalls++;throw new Error('Tracking is forbidden');}
   }});
  },{mode});
  await page.route('**/*',async route=>{
   const u=new URL(route.request().url());
   if(u.hostname!=='opshub.test'){external.push(u.href);return route.abort();}
   if(route.request().method()!=='GET'){submits.push(u.pathname);return route.fulfill({status:400,body:'No test form submission expected'});}
   let rel=u.pathname.replace(/^\/hub\//,'/').slice(1);
   const file=rel.startsWith('public/assets/')?path.join(root,rel):path.join(root,'outputs/weather-gps-bootstrap-fixtures',path.basename(rel));
   if(rel==='public/assets/vendor/maplibre-6.4.1/maplibre-gl.js')return route.fulfill({contentType:'text/javascript',body:'/* Optional map engine excluded from these form/layout fixtures. */'});
   if(!fs.existsSync(file))return route.fulfill({status:404,body:''});
   const contentType=file.endsWith('.css')?'text/css':file.endsWith('.js')?'text/javascript':file.endsWith('.json')||file.endsWith('.map')?'application/json':file.endsWith('.png')?'image/png':file.endsWith('.webmanifest')?'application/manifest+json':'text/html; charset=utf-8';
   return route.fulfill({path:file,contentType});
  });
  return {page,errors,scheme};
 }
 try {
  for(const width of [1366,768,390]){
   console.log('Checking viewport',width);
   const {page,errors}=await pageFor(width);
   for(const [suffix,base] of [['root',''],['sub','/hub']]){
    for(const layout of ['app','guest','public','installer','print','embed','appearance-preview','wallboard']){
     await page.goto(`https://opshub.test${base}/${layout}-${suffix}.html`);
     assert.equal(await page.locator('link[href*="vendor/bootstrap-5.3.8/bootstrap.min.css"]').count(),1);checks++;
     const localCss=await page.locator('link[href*="vendor/bootstrap-5.3.8/bootstrap.min.css"]').getAttribute('href');assert.equal(localCss,`${base}/public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css`);checks++;
     assert.equal(await page.locator('.btn-primary').first().evaluate(e=>getComputedStyle(e).backgroundColor),'rgb(13, 110, 253)');checks++;
     assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false,`${layout}/${suffix}/${width} overflow`);checks++;
     if(['app','appearance-preview'].includes(layout)){
      assert.match(await page.locator('script[src*="appearance.js"]').getAttribute('src'),/appearance\.js\?v=1\.3\.57$/);checks++;
      await page.getByRole('button',{name:'Toggle sample panel',exact:true}).click();await page.locator('#fixture-collapse').waitFor({state:'visible'});checks++;
      await page.getByRole('button',{name:'Open sample dialog',exact:true}).click();await page.locator('#fixture-modal').waitFor({state:'visible'});await page.getByRole('button',{name:'Close sample dialog',exact:true}).click();await page.locator('#fixture-modal').waitFor({state:'hidden'});checks++;
     }
     if(layout==='app'){
      if(width<992)await page.getByRole('button',{name:'Toggle main pages',exact:true}).click();
      const nav=page.getByRole('navigation',{name:'Primary navigation',exact:true});await nav.getByRole('button',{name:'Weather',exact:true}).click();await nav.getByRole('link',{name:'Weather overview',exact:true}).waitFor({state:'visible'});checks++;
      if(width<992)await page.getByRole('button',{name:'Toggle administration',exact:true}).click();
      const admin=page.getByRole('navigation',{name:'Administration navigation',exact:true});await admin.getByRole('button',{name:'System',exact:true}).click();await admin.getByRole('link',{name:'Scheduled jobs',exact:true}).waitFor({state:'visible'});checks++;
     }
    }
    await page.goto(`https://opshub.test${base}/dashboard-${suffix}.html`);await page.getByRole('link',{name:'Active operational incidents 0',exact:true}).waitFor();checks++;
    assert.match(await page.locator('main').innerText(),/Test, Training and Exercise records are excluded/);checks++;
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);checks++;
    await page.screenshot({path:path.join(root,`outputs/weather-gps-bootstrap-fixtures/dashboard-${suffix}-${width}.png`),fullPage:true});
    await page.goto(`https://opshub.test${base}/incident-create-${suffix}.html`);assert.equal(await page.evaluate(()=>window.__gpsCalls),0);checks++;
    await page.getByRole('button',{name:'Use my location',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40.1234568');assert.equal(await page.locator('[name=longitude]').inputValue(),'-84.1234568');checks+=2;
    assert.match(await page.locator('[data-location-status]').innerText(),/±18 m/);checks++;
    assert.deepEqual(await page.evaluate(()=>window.__gpsOptions),{enableHighAccuracy:true,timeout:12000,maximumAge:0});checks++;
    await page.getByRole('button',{name:'Use my location',exact:true}).click();assert.equal(await page.locator('[data-location-preview]').isVisible(),true);checks++;
    await page.getByRole('button',{name:'Keep entered coordinates',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40.1234568');checks++;
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);checks++;
    await page.screenshot({path:path.join(root,`outputs/weather-gps-bootstrap-fixtures/gps-${suffix}-${width}.png`),fullPage:true});
    await page.goto(`https://opshub.test${base}/incident-edit-${suffix}.html`);assert.equal(await page.evaluate(()=>window.__gpsCalls),0);checks++;
    await page.getByRole('button',{name:'Use my location',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40');assert.equal(await page.locator('[name=longitude]').inputValue(),'-84');checks+=2;
    assert.equal(await page.locator('[data-location-preview]').isVisible(),true);checks++;
    await page.getByRole('button',{name:'Keep entered coordinates',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40');assert.equal(await page.locator('[name=longitude]').inputValue(),'-84');checks+=2;
    await page.getByRole('button',{name:'Use my location',exact:true}).click();await page.getByRole('button',{name:'Use these coordinates',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40.1234568');assert.equal(await page.locator('[name=longitude]').inputValue(),'-84.1234568');checks+=2;
    await page.locator('[name=latitude]').fill('');await page.locator('[name=longitude]').fill('');await page.getByRole('button',{name:'Use my location',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40.1234568');assert.equal(await page.locator('[name=longitude]').inputValue(),'-84.1234568');checks+=2;
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);checks++;
    await page.screenshot({path:path.join(root,`outputs/weather-gps-bootstrap-fixtures/gps-edit-${suffix}-${width}.png`),fullPage:true});
    await page.goto(`https://opshub.test${base}/wind-${suffix}.html`);await page.getByText('Save wind evidence for reports',{exact:true}).click();assert.equal(await page.locator('[name=include_forecast]').isChecked(),false);checks++;await page.locator('[name=include_forecast]').check();assert.equal(await page.locator('[name=include_forecast]').isChecked(),true);checks++;
    await page.getByText('Hourly forecast — not observed conditions',{exact:true}).click();
    for(const value of ['68 °F','0%','Cloudy']){assert.equal(await page.getByRole('cell',{name:value,exact:true}).count(),1);checks++;}
    assert.equal(await page.evaluate(()=>document.documentElement.scrollWidth>innerWidth),false);checks++;
    await page.screenshot({path:path.join(root,`outputs/weather-gps-bootstrap-fixtures/forecast-choice-${suffix}-${width}.png`),fullPage:true});
    await page.goto(`https://opshub.test${base}/forecast-report-${suffix}.html`);await page.getByRole('heading',{name:'Forecast — not observed conditions',exact:true}).waitFor();checks++;assert.match(await page.locator('.report-forecast').innerText(),/Issued \(UTC\).*Retrieved \(UTC\)/s);checks++;
    for(const value of ['68 °F','0%','Cloudy']){assert.equal(await page.getByRole('cell',{name:value,exact:true}).count(),1);checks++;}
    await page.screenshot({path:path.join(root,`outputs/weather-gps-bootstrap-fixtures/forecast-report-${suffix}-${width}.png`),fullPage:true});
   }
   assert.deepEqual(errors,[]);checks++;await page.close();
  }
  for(const mode of ['denied','unavailable','timeout','unsupported','throw','invalid','zero','pending','insecure']){
   const {page,errors}=await pageFor(390,mode==='insecure'?'success':mode);
   await page.goto(`${mode==='insecure'?'http':'https'}://opshub.test/hub/incident-create-sub.html`);
   assert.equal(await page.evaluate(()=>window.__gpsCalls),0);checks++;
   if(!['zero','pending'].includes(mode)){await page.locator('[name=latitude]').fill('41');await page.locator('[name=longitude]').fill('-85');}
   await page.getByRole('button',{name:'Use my location',exact:true}).click();
   if(mode==='pending'){
    await page.locator('[name=latitude]').fill('42');await page.evaluate(()=>window.__releaseGps());assert.equal(await page.locator('[name=latitude]').inputValue(),'42');assert.equal(await page.locator('[data-location-preview]').isVisible(),true);checks+=2;
    await page.getByRole('button',{name:'Use these coordinates',exact:true}).click();assert.equal(await page.locator('[name=latitude]').inputValue(),'40.1234568');checks++;
   }else if(mode==='zero'){assert.equal(await page.locator('[name=latitude]').inputValue(),'0.0000000');checks++;}
   else{assert.equal(await page.locator('[name=latitude]').inputValue(),'41');assert.equal(await page.locator('[name=longitude]').inputValue(),'-85');assert.equal(await page.getByRole('button',{name:'Use my location',exact:true}).isEnabled(),true);checks+=3;assert.match(await page.locator('[data-location-status]').innerText(),/manually|invalid coordinates/);checks++;}
   assert.equal(await page.evaluate(()=>window.__watchCalls),0);checks++;assert.deepEqual(errors,[]);checks++;await page.close();
  }
  assert.equal(external.some(url=>/bootstrap/i.test(url)),false,'Bootstrap must never request a CDN');checks++;
  assert.deepEqual(submits,[],'Location requests must not submit the incident');checks++;
  console.log(`${checks} local Chrome checks passed: pinned local Bootstrap/CDN-blocked layouts, root/subfolder paths, responsive menus, snapshot choices/reports and simulated GPS failures/races. Real mobile GPS remains unverified.`);
 }finally{await browser.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
