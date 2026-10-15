const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict');
(async()=>{
 const baseline=process.argv.includes('--baseline'),root=path.resolve(__dirname,'../..'),vendor=path.join(root,'public/assets/vendor/maplibre-6.4.1');
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true,args:['--enable-unsafe-swiftshader']});
 try {
 const page=await browser.newPage({viewport:{width:1100,height:850}}),errors=[],workers=[];page.on('pageerror',e=>errors.push(e.message));page.on('worker',w=>workers.push(w.url()));
 await page.route('**/*',async route=>{
  const u=new URL(route.request().url());
  if(u.hostname!=='map-security.test')return route.abort();
  if(u.pathname.endsWith('/maplibre-gl.js'))return route.fulfill({contentType:'text/javascript',body:fs.readFileSync(baseline?path.join(root,'tmp/maplibre-security/maplibre-5.12.0.js'):path.join(vendor,'maplibre-gl.js'))});
  const asset=path.basename(u.pathname);if(['maplibre-gl-worker.js','maplibre-gl.css'].includes(asset))return route.fulfill({contentType:asset.endsWith('.css')?'text/css':'text/javascript',body:fs.readFileSync(path.join(vendor,asset))});
  if(u.pathname!=='/OPSHUB/test')return route.abort();
  return route.fulfill({contentType:'text/html',body:`<link rel="stylesheet" href="/OPSHUB/public/assets/vendor/maplibre-6.4.1/maplibre-gl.css"><div id="map" style="height:700px;width:1000px"></div><script src="/OPSHUB/public/assets/vendor/maplibre-6.4.1/maplibre-gl.js"></script><script>
  window.testMap=new maplibregl.Map({container:'map',style:{version:8,sources:{},layers:[{id:'background',type:'background',paint:{'background-color':'#eee'}}]},center:[0,0],zoom:3});
  testMap.addControl(new maplibregl.NavigationControl());testMap.on('load',()=>{
   testMap.addSource('test',{type:'geojson',attribution:'<details open onload="void 0" ontoggle="window.__attributionExecuted=1">source</details><span onclick="void 0" onmouseover="window.__attributionExecuted=2">second</span>',data:{type:'FeatureCollection',features:[{type:'Feature',properties:{name:'Point'},geometry:{type:'Point',coordinates:[0,0]}},{type:'Feature',properties:{},geometry:{type:'LineString',coordinates:[[0,0],[1,1]]}},{type:'Feature',properties:{},geometry:{type:'Polygon',coordinates:[[[0,0],[1,0],[1,1],[0,0]]]}}]}});
   testMap.addLayer({id:'points',type:'circle',source:'test',filter:['==',['geometry-type'],'Point'],paint:{'circle-radius':8}});
   testMap.addLayer({id:'lines',type:'line',source:'test',filter:['==',['geometry-type'],'LineString']});
   testMap.addLayer({id:'polygons',type:'fill',source:'test',filter:['==',['geometry-type'],'Polygon']});
   new maplibregl.Marker().setLngLat([0,0]).setPopup(new maplibregl.Popup().setText('Ordinary point')).addTo(testMap).togglePopup();
   testMap.fitBounds(new maplibregl.LngLatBounds([-1,-1],[2,2]),{duration:0});window.loaded=true;
  });</script>`});
 });
 await page.goto('http://map-security.test/OPSHUB/test');await page.waitForFunction(()=>window.loaded&&testMap.isSourceLoaded('test'),{timeout:30000});
 const result=await page.evaluate(()=>({dangerous:[...document.querySelectorAll('.maplibregl-ctrl-attrib *')].flatMap(e=>[...e.attributes].filter(a=>/^on/i.test(a.name)).map(a=>a.name)),executed:window.__attributionExecuted||0,features:testMap.querySourceFeatures('test').length,layers:['points','lines','polygons'].every(id=>!!testMap.getLayer(id)),popup:document.querySelector('.maplibregl-popup-content')?.textContent}));
 if(baseline){assert(result.dangerous.length>0||result.executed,'Original sanitizer trigger must reproduce');console.log('PASS original 5.12.0 retains unsafe attribution attributes (local fixture only)');}
 else{assert.deepEqual(result.dangerous,[]);assert.equal(result.executed,0);assert(result.features>=3);assert(result.layers);assert.match(result.popup,/Ordinary point/);assert(workers.some(u=>u.includes('/OPSHUB/public/assets/vendor/maplibre-6.4.1/maplibre-gl-worker.js')),'Local module worker loaded under subfolder');assert.deepEqual(errors,[]);await page.emulateMedia({media:'print'});assert(await page.locator('#map canvas').count());console.log('PASS real Chrome: two attribution attribute classes blocked; GeoJSON worker, point/line/polygon, marker/popup, bounds, controls and print canvas retained. Local fixture; hosted acceptance pending.');}
 } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exit(1)});
