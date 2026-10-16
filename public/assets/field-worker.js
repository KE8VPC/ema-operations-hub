/* Personalized offline shells are selected only for the latest browser context. */
const FIELD_META=FIELD_APP+'?offline_meta=1';
const fieldKey=scope=>FIELD_APP+'?offline_scope='+scope;
const validScope=scope=>typeof scope==='string'&&/^[a-f0-9]{64}$/.test(scope);
async function fieldContext(){const cache=await caches.open(FIELD_CACHE);const response=await cache.match(FIELD_META);return response?response.json():null;}
self.addEventListener('install',event=>event.waitUntil(self.skipWaiting()));
self.addEventListener('activate',event=>event.waitUntil((async()=>{for(const key of await caches.keys())if(/^ema-field-v[1-5]$/.test(key))await caches.delete(key);await self.clients.claim();})()));
let contextWrites=Promise.resolve();
self.addEventListener('message',event=>{
 if(event.data?.type==='cache-field-shell'){
  const expected=event.data.scope;if(!validScope(expected))return;
  event.waitUntil((async()=>{try{const response=await fetch(FIELD_APP,{credentials:'same-origin',cache:'no-store',redirect:'error'});if(response.ok&&response.headers.get('X-OPSHUB-Field-Scope')===expected){const cache=await caches.open(FIELD_CACHE);await cache.put(fieldKey(expected),response);const base=FIELD_APP.replace(/field-assessment\/?$/,'');for(const path of ['public/assets/field-context.js?v=1','public/assets/field-queue.js?v=1','public/assets/app.css','public/assets/navigation.css','public/assets/appearance.css','public/assets/appearance.js?v=4']){try{const asset=await fetch(base+path);if(asset.ok)await cache.put(base+path,asset);}catch{}}}}catch{}})());return;
 }
 if(event.data?.type!=='field-context')return;
 const next=event.data.context;if(!next||!Number.isFinite(next.stamp)||(next.scope!==null&&!validScope(next.scope)))return;
 event.waitUntil(contextWrites=contextWrites.then(async()=>{const old=await fieldContext();if(!old||old.stamp<=next.stamp){const cache=await caches.open(FIELD_CACHE);await cache.put(FIELD_META,new Response(JSON.stringify({scope:next.scope,stamp:next.stamp}),{headers:{'Content-Type':'application/json'}}));}}));
});
self.addEventListener('fetch',event=>{
 if(event.request.method!=='GET')return;
 const url=new URL(event.request.url),app=new URL(FIELD_APP);
 const shell=url.origin===app.origin&&url.pathname===app.pathname;
 const assets=new URL('public/assets/',FIELD_APP.replace(/field-assessment\/?$/,''));
 const asset=url.origin===assets.origin&&url.pathname.startsWith(assets.pathname);
 const bootstrap=url.origin==='https://cdn.jsdelivr.net'&&url.pathname.startsWith('/npm/bootstrap@5.3.8/');
 if(!shell&&!asset&&!bootstrap)return;
 event.respondWith((async()=>{
  const cache=await caches.open(FIELD_CACHE);
  try{
   const response=await fetch(event.request);
   if(shell){const scope=response.headers.get('X-OPSHUB-Field-Scope');if(response.ok&&!response.redirected&&validScope(scope))await cache.put(fieldKey(scope),response.clone());}
   else if(response.ok||response.type==='opaque')await cache.put(event.request,response.clone());
   return response;
  }catch(error){
   if(!shell){const saved=await cache.match(event.request,{ignoreSearch:asset});if(saved)return saved;throw error;}
   const context=await fieldContext();if(validScope(context?.scope)){const saved=await cache.match(fieldKey(context.scope));if(saved)return saved;}
   return new Response('<!doctype html><meta charset="utf-8"><title>Field workspace unavailable offline</title><h1>Connect online to open this field workspace</h1><p>No offline page is available for the current account and agency. Saved drafts and photos are preserved on this device.</p>',{status:503,headers:{'Content-Type':'text/html; charset=utf-8'}});
  }
 })());
});
self.addEventListener('sync',event=>{if(event.tag==='damage-sync')event.waitUntil(self.clients.matchAll().then(clients=>clients.forEach(client=>client.postMessage({type:'sync-requested'}))));});
