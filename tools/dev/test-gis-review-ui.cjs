const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,args:['--no-sandbox']});
 const page=await browser.newPage({viewport:{width:1300,height:1000}});const errors=[];page.on('pageerror',e=>errors.push(e.message));
 const fixture=fs.readFileSync('outputs/gis-review-fixture.html','utf8');
 const features=[{type:'Feature',id:34,review:{primary:null,secondary:null},properties:{NAME:'Township A',source_id:34},geometry:{type:'Polygon',coordinates:[[[-84.5,40.5],[-84.4,40.5],[-84.4,40.6],[-84.5,40.6],[-84.5,40.5]]]}},{type:'Feature',id:35,review:{primary:null,secondary:null},properties:{NAME:'Township B'},geometry:{type:'Polygon',coordinates:[[[-84.4,40.5],[-84.3,40.5],[-84.3,40.6],[-84.4,40.6],[-84.4,40.5]]]}}];
 await page.route('http://gis-review.test/**',async route=>{const url=route.request().url();if(url.includes('review-data')){const id=Number(new URL(url).searchParams.get('object_id'));await route.fulfill({contentType:'application/json',body:JSON.stringify({bounds:[-84.5,40.5,-84.3,40.6],truncated:false,geojson:{type:'FeatureCollection',features:id?features.filter(f=>f.id===id):features}})});}else if(url.includes('gis-review.js'))await route.fulfill({contentType:'text/javascript; charset=utf-8',body:fs.readFileSync('public/assets/gis-review.js','utf8')});else await route.fulfill({contentType:'text/html; charset=utf-8',body:fixture});});
 // Preserve the real MapLibre renderer, but use a plain background for this isolated UI test.
 await page.route('https://unpkg.com/maplibre-gl@5.12.0/dist/maplibre-gl.js',async route=>{const response=await route.fetch();const body=await response.text();await route.fulfill({response,body:body+'\nconst OriginalMap=maplibregl.Map;maplibregl.Map=class extends OriginalMap{constructor(options){super({...options,style:{version:8,sources:{},layers:[{id:"background",type:"background",paint:{"background-color":"#eef3f6"}}]}});window.reviewTestMap=this;}};'});});
 await page.goto('http://gis-review.test/review');await page.waitForFunction(()=>window.reviewTestMap?.getSource('review')&&document.querySelector('#gis-review-status').textContent.includes('features loaded'));
 await page.waitForTimeout(800);
 const clickFeature=async lon=>{const xy=await page.evaluate(lon=>{const p=reviewTestMap.project([lon,40.55]);return {x:p.x,y:p.y};},lon);await page.locator('#gis-review-map').click({position:xy});};
 await clickFeature(-84.45);await page.waitForFunction(()=>document.getElementById('gis-review-object').value==='34');
 assert((await page.locator('#gis-review-card').innerText()).includes('Township A'));
 await page.locator('#gis-review-manual-primary').fill('Actual township');assert((await page.locator('#gis-review-card').innerText()).includes('Actual township'));
 assert.deepEqual(await page.evaluate(()=>reviewTestMap.getFilter('selected-line')),['==',['id'],34]);
 await clickFeature(-84.45);assert.equal(await page.locator('#gis-review-manual-primary').inputValue(),'Actual township');
 await clickFeature(-84.35);assert.equal(await page.locator('#gis-review-object').inputValue(),'34');assert((await page.locator('#gis-review-status').innerText()).includes('discard'));
 await page.getByRole('button',{name:'Discard unsaved feature changes'}).click();await clickFeature(-84.35);await page.waitForFunction(()=>document.getElementById('gis-review-object').value==='35');
 await page.locator('#gis-review-manual-primary').fill('<img src=x onerror=alert(1)>');assert.equal(await page.locator('#gis-review-card img').count(),0);
 await page.evaluate(()=>{document.getElementById('gis-review-manual').addEventListener('submit',e=>e.preventDefault());document.getElementById('gis-review-manual').requestSubmit();});assert.equal(await page.locator('#gis-review-manual input[name="primary_label_field"]').inputValue(),'NAME');
 await page.screenshot({path:'outputs/gis-review-desktop.png',fullPage:true});await page.setViewportSize({width:390,height:844});await page.screenshot({path:'outputs/gis-review-mobile.png',fullPage:true});assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));assert.deepEqual(errors,[]);
 console.log('GIS review UI passed: real polygon selection, live labels, selection highlight, unsaved edit protection, safe text, combined save values and mobile width. Basemap/provider/authentication are not tested.');await browser.close();
})().catch(e=>{console.error(e);process.exit(1)});
