/* Approved, host-local county geometry. No county requests are made by this viewer. */
window.emaMountGisOverlay = function(map) {
 'use strict';
 const select=document.getElementById('gis-overlay-select'),status=document.getElementById('gis-overlay-status'),refresh=document.getElementById('gis-overlay-refresh'),fit=document.getElementById('gis-overlay-fit');
 if(!select||!status)return;
 const layerIds=['county-gis-fill','county-gis-line','county-gis-point'],sourceId='county-gis-snapshot';
 let request=null,generation=0,currentBounds=null;
 const clear=()=>{for(const id of layerIds)if(map.getLayer(id))map.removeLayer(id);if(map.getSource(sourceId))map.removeSource(sourceId);currentBounds=null;fit.disabled=true;};
 const coordinates=(value,bounds)=>{if(!Array.isArray(value))return;if(value.length===2&&typeof value[0]==='number'&&typeof value[1]==='number'){bounds.extend(value);return;}for(const child of value)coordinates(child,bounds);};
 const load=async()=>{
  const ticket=++generation;request?.abort();request=null;clear();refresh.disabled=!select.value;
  if(!select.value){status.textContent='Overlay off. Attribution: Auglaize County GIS.';return;}
  const controller=new AbortController();request=controller;
  const timer=setTimeout(()=>controller.abort(),20000);
  status.textContent='Loading the approved snapshot from this application host…';
  try{
   const endpoint=new URL(window.emaGisOverlayEndpoint,window.location.href);endpoint.searchParams.set('layer',select.value);
   const response=await fetch(endpoint,{credentials:'same-origin',cache:'no-store',redirect:'error',signal:controller.signal});
   if(!(response.headers.get('content-type')||'').includes('application/json'))throw new Error('Sign in again or check the application log.');
   const body=await response.json();if(ticket!==generation)return;
   if(!response.ok)throw new Error(body.error||'The approved snapshot could not be loaded.');
   if(body.geojson?.type!=='FeatureCollection'||!Array.isArray(body.geojson.features))throw new Error('Unexpected snapshot response.');
   const before=map.getLayer('operational-feature-points')?'operational-feature-points':undefined;
   map.addSource(sourceId,{type:'geojson',data:body.geojson,attribution:'Auglaize County GIS'});
   map.addLayer({id:layerIds[0],type:'fill',source:sourceId,filter:['==',['geometry-type'],'Polygon'],paint:{'fill-color':'#427b9f','fill-opacity':0.12}},before);
   map.addLayer({id:layerIds[1],type:'line',source:sourceId,filter:['in',['geometry-type'],['literal',['LineString','Polygon']]],paint:{'line-color':'#25638a','line-width':1.5}},before);
   map.addLayer({id:layerIds[2],type:'circle',source:sourceId,filter:['==',['geometry-type'],'Point'],paint:{'circle-color':'#25638a','circle-radius':4}},before);
   const bounds=new maplibregl.LngLatBounds();for(const feature of body.geojson.features)coordinates(feature.geometry?.coordinates,bounds);
   currentBounds=bounds.isEmpty()?null:bounds;fit.disabled=!currentBounds;
   status.textContent=body.snapshot.name+' · '+body.geojson.features.length+' features · Snapshot completed '+body.snapshot.completed_at+' · Approved '+body.snapshot.approved_at+' · Source: Auglaize County GIS. Host-local reference, not live county data.';
  }catch(error){if(ticket!==generation)return;clear();status.textContent=error.name==='AbortError'?'Snapshot request timed out. Use Reload to retry.':error.message;}
  finally{clearTimeout(timer);if(ticket===generation)request=null;}
 };
 select.disabled=false;select.addEventListener('change',load);refresh.addEventListener('click',load);
 fit.addEventListener('click',()=>{if(currentBounds)map.fitBounds(currentBounds,{padding:40,maxZoom:14,duration:0});});
 map.on('remove',()=>{++generation;request?.abort();});
};
