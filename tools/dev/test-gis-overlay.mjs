import fs from 'node:fs';
import vm from 'node:vm';
import assert from 'node:assert/strict';
const controls=Object.fromEntries(['select','status','refresh','fit'].map(key=>['gis-overlay-'+key,{value:'',disabled:true,listeners:{},addEventListener(type,fn){this.listeners[type]=fn;}}]));
const sources=new Map(),layers=new Map(),events={},layerEvents={};let requests=0,mode='ok',release,fitCount=0,lastUrl,lastPopup;
const map={
 getLayer:id=>layers.get(id),removeLayer:id=>layers.delete(id),getSource:id=>sources.get(id),removeSource:id=>sources.delete(id),
 addSource:(id,source)=>sources.set(id,{...source,setData(data){this.data=data;}}),addLayer:layer=>layers.set(layer.id,layer),fitBounds(){++fitCount;},on(type,layer,fn){if(typeof layer==='function')events[type]=layer;else layerEvents[type+':'+layer]=fn;},getCanvas:()=>({style:{}}),
 getBounds:()=>({getWest:()=>-200,getSouth:()=>39.5,getEast:()=>200,getNorth:()=>41.5})
};
class Bounds {constructor(sw,ne){this.sw=sw;this.ne=ne;}}
class Popup {setLngLat(value){this.lngLat=value;return this}setHTML(value){this.html=value;return this}addTo(){lastPopup=this;return this}}
const payload={snapshot:{id:1,attribution:'gis.example.org',name:'Townships',completed_at:'2026-09-16 12:00:00',approved_at:'2026-09-16 13:00:00',feature_count:25,bounds:[-84.5,40,-84,41]},viewport:{bounds:[-180,39.5,180,41.5],returned:1,truncated:false},geojson:{type:'FeatureCollection',features:[{type:'Feature',geometry:{type:'Point',coordinates:[-84,40]},properties:{source_id:1}}]}};
const response=()=>({ok:mode!=='error',headers:{get:()=> 'application/json'},json:async()=>mode==='error'?{error:'No approved snapshot'}:payload});
const sandbox={window:{location:{href:'https://example.test/sub/operational-map'},emaGisOverlayEndpoint:'/sub/operational-map/gis/data'},document:{getElementById:id=>controls[id]},maplibregl:{LngLatBounds:Bounds,Popup},AbortController,URL,setTimeout,clearTimeout,fetch:async(url,options)=>{++requests;lastUrl=url;assert.equal(url.origin,'https://example.test');assert.equal(url.pathname,'/sub/operational-map/gis/data');assert.equal(options.cache,'no-store');if(mode==='pending')return new Promise(resolve=>release=()=>resolve(response()));return response();}};
vm.runInNewContext(fs.readFileSync(new URL('../../public/assets/gis-overlay.js',import.meta.url),'utf8'),sandbox);
sandbox.window.emaMountGisOverlay(map);const select=controls['gis-overlay-select'],refresh=controls['gis-overlay-refresh'],fit=controls['gis-overlay-fit'],status=controls['gis-overlay-status'];
assert.equal(requests,0);assert.equal(select.disabled,false);assert.equal(typeof events.moveend,'function');
select.value='townships';await select.listeners.change();assert.equal(sources.size,1);assert.equal(layers.size,3);assert.match(status.textContent,/1 visible feature/);assert.match(status.textContent,/25 in approved snapshot/);assert.equal(fit.disabled,false);assert.equal(fitCount,1);
layerEvents['click:county-gis-point']({features:[payload.geojson.features[0]],lngLat:{lng:-84,lat:40}});assert.match(lastPopup.html,/Townships/);assert.match(lastPopup.html,/Source record 1/);assert.match(lastPopup.html,/snapshot 1/);
assert.equal(lastUrl.searchParams.get('west'),'-180');assert.equal(lastUrl.searchParams.get('east'),'180');assert.equal(lastUrl.searchParams.get('south'),'39.5');assert.equal(lastUrl.searchParams.get('north'),'41.5');
fit.listeners.click();assert.equal(fitCount,2);
payload.geojson.features=[];payload.viewport.returned=0;await refresh.listeners.click();assert.equal(sources.get('county-gis-snapshot').data.features.length,0);assert.equal(fitCount,2);
select.value='';await select.listeners.change();assert.equal(sources.size,0);assert.equal(fit.disabled,true);assert.equal(requests,2);
select.value='roads';mode='error';await select.listeners.change();assert.equal(sources.size,0);assert.match(status.textContent,/No approved snapshot/);
mode='pending';const pending=select.listeners.change();await Promise.resolve();select.value='';await select.listeners.change();mode='ok';release();await pending;assert.equal(sources.size,0);assert.match(status.textContent,/Overlay off/);
select.value='townships';payload.viewport.returned=1500;payload.viewport.truncated=true;await refresh.listeners.click();assert.match(status.textContent,/display limit reached; zoom in/);
assert.equal(sources.get('county-gis-snapshot').attribution,'gis.example.org');assert.match(status.textContent,/Source: gis\.example\.org/);
payload.snapshot.attribution='another.example.org <provider>';await refresh.listeners.click();assert.equal(sources.get('county-gis-snapshot').attribution,'another.example.org &lt;provider&gt;');assert.match(status.textContent,/Source: another\.example\.org/);
events.remove();
console.log('PASS: default off, bounded viewport parameters, world-bound clamping, host-local subfolder fetch, rendering/update, totals, truncation guidance, fit, clearing, failure, stale response suppression, and reload. Mock map; not browser rendering acceptance.');
