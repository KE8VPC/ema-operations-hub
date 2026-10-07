/* Administrator-only host-local snapshot preview; source attributes are never rewritten. */
(()=>{
 'use strict';
 const root=document.getElementById('gis-review');if(!root)return;
 const el=id=>document.getElementById('gis-review-'+id),status=el('status');
 if(!window.maplibregl){status.textContent='The map library could not load. Check your connection and reload.';return;}
 const main=el('primary'),detail=el('secondary'),localMain=el('manual-primary'),localDetail=el('manual-secondary');
 const map=new maplibregl.Map({container:'gis-review-map',style:'https://tiles.openfreemap.org/styles/liberty',center:[-84.2,40.55],zoom:9});
 map.addControl(new maplibregl.NavigationControl());
 if(window.ResizeObserver)new ResizeObserver(()=>map.resize()).observe(el('map'));
 let features=[],selected=null,bounds=null,popup=null,request=null,generation=0,timer=null,manualDirty=false;
 const text=(value)=>value===null||value===undefined||typeof value==='object'?'':String(value).trim().slice(0,190);
 const labels=f=>[text(f.id===selected?.id?localMain.value:f.review?.primary)||text(f.properties?.[main.value]),text(f.id===selected?.id?localDetail.value:f.review?.secondary)||text(f.properties?.[detail.value])];
 const card=f=>{const node=document.createElement('div');const values=labels(f);const title=document.createElement('strong');title.textContent=values[0]||root.dataset.name;node.append(title);if(values[1]){const p=document.createElement('div');p.textContent=values[1];node.append(p);}const source=document.createElement('div');source.textContent='Source record '+f.id;node.append(source);return node;};
 const paint=()=>{
  const data={type:'FeatureCollection',features:features.map(f=>({...f,properties:{...f.properties,review_name:labels(f)[0]||String(f.id)}}))};
  map.getSource('review')?.setData(data);
  if(selected){el('card').replaceChildren(card(selected));if(popup)popup.setDOMContent(card(selected));}
 };
 const select=(feature,lngLat)=>{
  if(manualDirty&&feature.id===selected?.id)return;
  if(manualDirty&&feature.id!==selected?.id){status.textContent='Save this feature’s names or discard your changes before selecting another feature.';return;}
  selected=feature;manualDirty=false;localMain.value=feature.review?.primary||'';localDetail.value=feature.review?.secondary||'';
  el('object').value=String(feature.id);el('field-object').value=String(feature.id);el('record').value=String(feature.id);el('editor').disabled=false;el('selection').textContent='Editing source record '+feature.id;
  el('properties').replaceChildren();Object.entries(feature.properties||{}).forEach(([key,value])=>{const dt=document.createElement('dt'),dd=document.createElement('dd');dt.textContent=key;dd.textContent=value===null?'Not provided':typeof value==='object'?JSON.stringify(value):String(value);el('properties').append(dt,dd);});
  for(const [selectEl,type] of [[main,'main'],[detail,'detail']])for(const option of selectEl.options)if(option.value){option.textContent=option.value+' — '+(text(feature.properties?.[option.value])||'No value for this feature');}
  for(const id of ['selected-line','selected-point'])map.setFilter(id,id==='selected-point'?['all',['==',['geometry-type'],'Point'],['==',['id'],feature.id]]:['==',['id'],feature.id]);
  popup?.remove();popup=new maplibregl.Popup().setLngLat(lngLat||map.getCenter()).setDOMContent(card(feature)).addTo(map);paint();
 };
 const fitFeature=f=>{const b=new maplibregl.LngLatBounds();const visit=c=>{if(Array.isArray(c)&&typeof c[0]==='number')b.extend(c);else if(Array.isArray(c))c.forEach(visit);};visit(f.geometry.coordinates);if(!b.isEmpty())map.fitBounds(b,{padding:45,maxZoom:15,duration:0});};
 const load=async(objectId=0)=>{
  const ticket=++generation;request?.abort();request=new AbortController();const timeout=setTimeout(()=>request?.abort(),20000);
  try{
   const area=map.getBounds(),url=new URL(root.dataset.endpoint,location.href);
   for(const [k,v] of Object.entries({west:Math.max(-180,area.getWest()),east:Math.min(180,area.getEast()),south:Math.max(-90,area.getSouth()),north:Math.min(90,area.getNorth()),object_id:objectId}))url.searchParams.set(k,String(v));
   status.textContent='Loading saved geometry from the Hub…';
   const response=await fetch(url,{credentials:'same-origin',cache:'no-store',redirect:'error',signal:request.signal});
   if(!(response.headers.get('content-type')||'').includes('application/json'))throw Error('Sign in again or check the protected system log.');
   const data=await response.json();if(ticket!==generation)return;if(!response.ok)throw Error(data.error||'Could not load snapshot.');
   if(!Array.isArray(data.geojson?.features))throw Error('Unexpected map response.');
   features=data.geojson.features;if(selected&&!features.some(f=>f.id===selected.id))features.push(selected);paint();
   if(!bounds&&data.bounds){bounds=data.bounds;map.fitBounds([[bounds[0],bounds[1]],[bounds[2],bounds[3]]],{padding:35,maxZoom:14,duration:0});}
   status.textContent=data.geojson.features.length+' features loaded'+(data.truncated?' — zoom in to see more.':'. Click a feature to edit its names.');
   if(objectId&&data.geojson.features[0]){const f=data.geojson.features[0];select(f);fitFeature(f);}
  }catch(error){if(ticket===generation)status.textContent=error.name==='AbortError'?'Map request timed out. Move the map or find a source record to retry.':error.message;}
  finally{clearTimeout(timeout);}
 };
 map.on('load',()=>{
  map.addSource('review',{type:'geojson',data:{type:'FeatureCollection',features:[]}});
  map.addLayer({id:'review-fill',type:'fill',source:'review',filter:['==',['geometry-type'],'Polygon'],paint:{'fill-color':'#25638a','fill-opacity':0.15}});
  map.addLayer({id:'review-line',type:'line',source:'review',paint:{'line-color':'#25638a','line-width':2}});
  map.addLayer({id:'review-point',type:'circle',source:'review',filter:['==',['geometry-type'],'Point'],paint:{'circle-color':'#25638a','circle-radius':5}});
  map.addLayer({id:'selected-line',type:'line',source:'review',filter:['==',['id'],-1],paint:{'line-color':'#d97706','line-width':5}});
  map.addLayer({id:'selected-point',type:'circle',source:'review',filter:['all',['==',['geometry-type'],'Point'],['==',['id'],-1]],paint:{'circle-color':'#d97706','circle-radius':8}});
  map.addLayer({id:'review-names',type:'symbol',source:'review',layout:{'text-field':['get','review_name'],'text-size':13},paint:{'text-color':'#172554','text-halo-color':'#fff','text-halo-width':2}});
  for(const id of ['review-fill','review-line','review-point']){map.on('click',id,event=>{const f=features.find(f=>f.id===event.features?.[0]?.id);if(f)select(f,event.lngLat);});map.on('mouseenter',id,()=>map.getCanvas().style.cursor='pointer');map.on('mouseleave',id,()=>map.getCanvas().style.cursor='');}
  map.on('moveend',()=>{clearTimeout(timer);timer=setTimeout(()=>load(),350);});load(Number(root.dataset.object)||0);
 });
 for(const input of [main,detail])input.addEventListener('change',paint);
 for(const input of [localMain,localDetail])input.addEventListener('input',()=>{manualDirty=true;paint();});
 const discard=document.createElement('button');discard.type='button';discard.className='btn btn-outline-secondary mt-2';discard.textContent='Discard unsaved feature changes';discard.addEventListener('click',()=>{manualDirty=false;if(selected)select(selected);});el('editor').append(discard);
 el('find').addEventListener('submit',event=>{event.preventDefault();if(manualDirty){status.textContent='Save or discard this feature’s names first.';return;}const id=Number(el('record').value);if(Number.isSafeInteger(id)&&id>0)load(id);});
 el('fit').addEventListener('click',()=>{if(bounds)map.fitBounds([[bounds[0],bounds[1]],[bounds[2],bounds[3]]],{padding:35,maxZoom:14});});
 el('show-names').addEventListener('change',event=>{if(map.getLayer('review-names'))map.setLayoutProperty('review-names','visibility',event.target.checked?'visible':'none');});
 el('manual').addEventListener('submit',()=>{for(const [key,value] of [['primary_label_field',main.value],['secondary_label_field',detail.value]]){let input=el('manual').querySelector('input[name="'+key+'"]');if(!input){input=document.createElement('input');input.type='hidden';input.name=key;el('manual').append(input);}input.value=value;}});
 el('fields').addEventListener('submit',event=>{if(manualDirty){event.preventDefault();status.textContent='Save or discard the local feature changes before saving field choices.';}});
})();
