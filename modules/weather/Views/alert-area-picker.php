<?php
$alertAreaId=$alertAreaId??'weather-alert-areas';
$alertStateId=$alertStateId??'weather-alert-state';
$alertCodesField=$alertCodesField??'ugc';
$alertCodesValue=(string)($alertCodesValue??'');
$alertAreasUrl=$alertAreasUrl??'agency-admin/weather/areas';
?>
<div class="col-sm-9" id="<?=$alertAreaId?>">
    <label class="form-label w-100" for="<?=$alertAreaId?>-manual">Counties monitored for NWS alerts</label>
    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" id="<?=$alertAreaId?>-statewide" <?=$alertCodesValue===''?'checked':''?>><label class="form-check-label" for="<?=$alertAreaId?>-statewide">Monitor all NWS alerts in this state</label></div>
    <input type="hidden" name="<?=$alertCodesField?>" id="<?=$alertAreaId?>-codes" value="<?=\App\Core\View::e($alertCodesValue)?>">
    <input class="form-control mb-2" id="<?=$alertAreaId?>-manual" value="<?=\App\Core\View::e($alertCodesValue)?>" placeholder="Leave blank for the whole state" autocomplete="off" aria-describedby="<?=$alertAreaId?>-help">
    <div class="d-flex flex-wrap align-items-center gap-2 mb-2"><button type="button" class="btn btn-outline-primary btn-sm" id="<?=$alertAreaId?>-load">Load county choices</button><span class="small text-secondary" id="<?=$alertAreaId?>-status" aria-live="polite"></span></div>
    <div id="<?=$alertAreaId?>-list" class="border rounded p-2 mb-2" role="group" aria-label="NWS county choices" hidden></div>
    <p class="form-text mb-0" id="<?=$alertAreaId?>-help">The app matches county UGC codes against incoming NWS alerts. Ohio county choices use a bundled NWS reference list; other states may use a live lookup. Public forecast and fire-weather zones are not used for this alert match. You can also enter county codes manually. Blank monitors the full state.</p>
</div>
<script>
(()=>{
 const root=document.getElementById(<?=json_encode($alertAreaId)?>),state=document.getElementById(<?=json_encode($alertStateId)?>),manual=document.getElementById(<?=json_encode($alertAreaId.'-manual')?>),codes=document.getElementById(<?=json_encode($alertAreaId.'-codes')?>),whole=document.getElementById(<?=json_encode($alertAreaId.'-statewide')?>),button=document.getElementById(<?=json_encode($alertAreaId.'-load')?>),list=document.getElementById(<?=json_encode($alertAreaId.'-list')?>),status=document.getElementById(<?=json_encode($alertAreaId.'-status')?>);
 if(!root||!state||!manual||!codes||!whole||!button||!list)return;
 let loaded=[];
 const selected=()=>manual.value.toUpperCase().split(/[\s,]+/).filter(Boolean);
 const syncFromChecks=()=>{const known=new Set(loaded.map(area=>area.id));const retained=selected().filter(code=>!known.has(code));const values=[...list.querySelectorAll('input[data-ugc]:checked')].map(item=>item.value);manual.value=[...retained,...values].join(',');codes.value=manual.value;whole.checked=false;};
 const syncFromManual=()=>{codes.value=manual.value.trim();whole.checked=manual.value.trim()==='';if(loaded.length){const chosen=new Set(selected());list.querySelectorAll('input[data-ugc]').forEach(item=>item.checked=chosen.has(item.value));}};
 whole.addEventListener('change',()=>{if(whole.checked){manual.value='';codes.value='';list.querySelectorAll('input[data-ugc]').forEach(item=>item.checked=false);}});
 manual.addEventListener('input',syncFromManual);
 state.addEventListener('input',()=>{loaded=[];list.replaceChildren();list.hidden=true;status.textContent='Load the areas for the selected state.';});
 const loadAreas=async()=>{const stateCode=state.value.trim().toUpperCase();if(!/^[A-Z]{2}$/.test(stateCode)){status.textContent='Enter a two-letter state code first.';return;}button.disabled=true;status.textContent='Loading county choices…';
  try{const url=new URL(<?=json_encode(\App\Core\Url::to($alertAreasUrl))?>,window.location.href);url.searchParams.set('state',stateCode);const org=document.querySelector('input[name="organization_id"]');if(org?.value)url.searchParams.set('organization_id',org.value);const response=await fetch(url,{headers:{Accept:'application/json'},credentials:'same-origin'});const body=await response.json();if(!response.ok)throw new Error(body.error||'NWS area list unavailable.');loaded=Array.isArray(body.areas)?body.areas:[];list.replaceChildren();if(!loaded.length)throw new Error('No counties or zones were returned for that state.');
   let currentType=null,grid;
   const chosen=selected(),checkedCodes=new Set(chosen);
   for(const area of loaded){
    if(!grid||area.type!==currentType){
     currentType=area.type;
     const heading=document.createElement('h3');
     heading.className='h6 mt-2';
     heading.textContent=currentType;
     grid=document.createElement('div');
     grid.className='row row-cols-1 row-cols-md-2 row-cols-xl-3 gx-3 gy-1';
     list.append(heading,grid);
    }
    const cell=document.createElement('div');
    cell.className='col';
    const label=document.createElement('label');
    label.className='form-check d-block mb-0';
    const checkbox=document.createElement('input');
    checkbox.type='checkbox';
    checkbox.className='form-check-input';
    checkbox.value=area.id;
    checkbox.dataset.ugc='1';
    checkbox.checked=checkedCodes.has(area.id);
    checkbox.addEventListener('change',syncFromChecks);
    const text=document.createElement('span');
    text.className='form-check-label';
    text.textContent=`${area.name} (${area.id})`;
    label.append(checkbox,text);
    cell.append(label);
    grid.append(cell);
   }
   list.hidden=false;const unmatched=chosen.filter(code=>!loaded.some(area=>area.id===code));status.textContent=unmatched.length?`Loaded ${loaded.length} counties. Saved code(s) not in this state’s current list remain in the manual field: ${unmatched.join(', ')}.`:`Loaded ${loaded.length} official counties.`;
  }catch(error){status.textContent=error.message||'NWS area list unavailable. You can enter UGC codes manually.';}finally{button.disabled=false;}
 };
 button.addEventListener('click',loadAreas);
 loadAreas();
})();
</script>
