/* Staged, permission-filtered file data only. Approval uses the existing form. */
(()=>{
 'use strict';
 const root=document.getElementById('file-review');if(!root)return;
 const el=key=>document.getElementById('file-review-'+key),status=el('status'),baseStatus=status.textContent;
 if(!window.maplibregl){status.textContent='Map preview could not load. Use the review table below or reload when the map library is available.';return;}
 let data;try{data=JSON.parse(el('data').textContent);}catch{status.textContent='Map preview data could not be read. The review table remains available.';return;}
 const form=root.closest('form'),features=data.features,byId=new Map(features.map(f=>[String(f.id),f]));
 const main=document.getElementById('primary-label-field'),secondary=document.getElementById('secondary-label-field');
 const text=v=>v==null||typeof v==='object'?'':(typeof v==='boolean'?(v?'Yes':'No'):String(v)).trim().slice(0,190);
 const rowInput=(key,id)=>form.querySelector(`[name="${key}[${id}]"]`);
 const checkbox=id=>form.querySelector(`input[name="rows[]"][value="${id}"]`);
 const sourceValue=(f,field)=>text(field==='__source_name'?f.properties.source_name:f.properties.source_values[field]);
 const labels=f=>{
  const name=text(rowInput('row_labels',f.id)?.value)||sourceValue(f,main?.value||'__source_name')||text(f.properties.source_name)||'Untitled feature';
  const detail=text(rowInput('row_details',f.id)?.value)||(secondary?.value?sourceValue(f,secondary.value):'');
  const extra=[];for(let slot=0;slot<2;slot++){const key=form.querySelector(`[name="row_custom_fields[${f.id}][${slot}][key]"]`)?.value.trim(),value=form.querySelector(`[name="row_custom_fields[${f.id}][${slot}][value]"]`)?.value.trim();if(key&&value)extra.push(`${key}: ${value}`);}
  return [name,[detail,...extra].filter(Boolean).join('\n')];
 };
 const coordinates=(geometry,visit)=>{if(geometry.type==='GeometryCollection'){geometry.geometries.forEach(child=>coordinates(child,visit));return;}const walk=value=>{if(Array.isArray(value)&&typeof value[0]==='number'){visit(value);return;}if(Array.isArray(value))value.forEach(walk);};walk(geometry.coordinates);};
 const bounds=list=>{const b=new maplibregl.LngLatBounds();list.forEach(f=>coordinates(f.geometry,c=>b.extend(c)));return b;};
 const map=new maplibregl.Map({container:'file-review-map',style:{version:8,glyphs:'https://tiles.openfreemap.org/fonts/{fontstack}/{range}.pbf',sources:{basemap:{type:'raster',tiles:['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],tileSize:256,maxzoom:19,attribution:'© <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap contributors</a>'}},layers:[{id:'basemap',type:'raster',source:'basemap'}]},center:[0,0],zoom:1});
 map.addControl(new maplibregl.NavigationControl());if(window.ResizeObserver)new ResizeObserver(()=>map.resize()).observe(el('map'));
 let selected=null,popup=null,ready=false;
 const card=f=>{const node=document.createElement('div'),[name,detail]=labels(f);const title=document.createElement('strong');title.textContent=name;node.append(title);if(detail){const line=document.createElement('div');line.style.whiteSpace='pre-wrap';line.textContent=detail;node.append(line);}const source=document.createElement('div');source.className='small';source.textContent=`Source row ${f.properties.row} · ${checkbox(f.id)?.checked?'Selected for import':'Unchecked: will be skipped'}`;node.append(source);return node;};
 const editingLabel=()=>{const active=document.activeElement;return active===el('main')||active===el('detail')||active?.matches?.('[data-import-manual-primary],[data-import-manual-secondary],[data-manual-primary],[data-manual-secondary]')===true;};
 const paint=()=>{if(!ready)return;map.getSource('file-review').setData({type:'FeatureCollection',features:features.map(f=>({...f,properties:{preview_name:labels(f)[0],included:!!checkbox(f.id)?.checked}}))});if(selected){el('card').replaceChildren(card(selected));if(!editingLabel())popup?.setDOMContent(card(selected));}};
 const select=(id,lngLat)=>{const f=byId.get(String(id));if(!f)return;selected=f;el('select').value=String(f.id);el('main').value=rowInput('row_labels',f.id)?.value||'';el('detail').value=rowInput('row_details',f.id)?.value||'';el('editor').disabled=root.dataset.editable!=='1';el('row').disabled=false;el('fields').replaceChildren();for(const [key,value] of Object.entries(f.properties.source_values)){const term=document.createElement('dt'),description=document.createElement('dd');term.textContent=key;description.textContent=value==null?'Missing value':typeof value==='object'?JSON.stringify(value):String(value);el('fields').append(term,description);}if(!Object.keys(f.properties.source_values).length)el('fields').textContent='No additional fields in the original file.';if(ready){map.setFilter('selected-line',['all',['!=',['geometry-type'],'Point'],['==',['id'],f.id]]);map.setFilter('selected-point',['all',['==',['geometry-type'],'Point'],['==',['id'],f.id]]);if(!lngLat){const b=bounds([f]);map.fitBounds(b,{padding:45,maxZoom:17,duration:300});lngLat=b.getCenter();}popup?.remove();popup=new maplibregl.Popup({closeButton:true}).setLngLat(lngLat).setDOMContent(card(f)).addTo(map);}paint();};
 const inputChanged=()=>{if(selected){el('main').value=rowInput('row_labels',selected.id)?.value||'';el('detail').value=rowInput('row_details',selected.id)?.value||'';}paint();};
 form.addEventListener('input',inputChanged);form.addEventListener('change',inputChanged);
 for(const [key,input] of [['row_labels',el('main')],['row_details',el('detail')]])input.addEventListener('input',()=>{if(!selected)return;const target=rowInput(key,selected.id);if(target)target.value=input.value;});
 form.addEventListener('focusout',event=>{if(event.target?.matches?.('#file-review-main,#file-review-detail,[data-import-manual-primary],[data-import-manual-secondary],[data-manual-primary],[data-manual-secondary]')&&selected)popup?.setDOMContent(card(selected));});
 el('select').addEventListener('change',()=>select(el('select').value));el('row').addEventListener('click',()=>{if(!selected)return;const target=checkbox(selected.id);const row=target?.closest('tr');row?.querySelectorAll('details').forEach(detail=>{if(detail.querySelector('input'))detail.open=true;});row?.scrollIntoView({behavior:'smooth',block:'center'});target?.focus({preventScroll:true});});
 el('fit').addEventListener('click',()=>{if(features.length)map.fitBounds(bounds(features),{padding:45,maxZoom:16,duration:300});});
 el('names').addEventListener('change',()=>{if(ready)map.setLayoutProperty('names','visibility',el('names').checked?'visible':'none');});
 map.on('error',()=>{status.textContent=(ready?baseStatus.replace('Loading','Showing'):baseStatus)+' Some map background or font resources could not load; review the feature shapes and table.';});
 map.on('load',()=>{
  map.addSource('file-review',{type:'geojson',data:{type:'FeatureCollection',features:[]}});
  const color=['case',['get','included'],'#0d6efd','#777777'];
  map.addLayer({id:'areas',type:'fill',source:'file-review',filter:['==',['geometry-type'],'Polygon'],paint:{'fill-color':color,'fill-opacity':0.2}});
  map.addLayer({id:'lines',type:'line',source:'file-review',filter:['!=',['geometry-type'],'Point'],paint:{'line-color':color,'line-width':3}});
  map.addLayer({id:'points',type:'circle',source:'file-review',filter:['==',['geometry-type'],'Point'],paint:{'circle-color':color,'circle-radius':7,'circle-stroke-color':'#fff','circle-stroke-width':2}});
  map.addLayer({id:'selected-line',type:'line',source:'file-review',filter:['==',['id'],-1],paint:{'line-color':'#ff8c00','line-width':5}});
  map.addLayer({id:'selected-point',type:'circle',source:'file-review',filter:['all',['==',['geometry-type'],'Point'],['==',['id'],-1]],paint:{'circle-color':'#ff8c00','circle-radius':10}});
  map.addLayer({id:'names',type:'symbol',source:'file-review',layout:{'text-field':['get','preview_name'],'text-font':['Noto Sans Regular'],'text-size':12,'text-offset':[0,1.2],'text-allow-overlap':false},paint:{'text-color':'#111','text-halo-color':'#fff','text-halo-width':2}});
  ready=true;paint();status.textContent=baseStatus.replace('Loading','Showing');if(features.length)map.fitBounds(bounds(features),{padding:45,maxZoom:16,duration:0});
  map.on('click',event=>{const hits=map.queryRenderedFeatures(event.point,{layers:['points','lines','areas']});if(hits.length)select(hits[0].id,event.lngLat);});
  map.on('mousemove',event=>{map.getCanvas().style.cursor=map.queryRenderedFeatures(event.point,{layers:['points','lines','areas']}).length?'pointer':'';});
 });
})();
