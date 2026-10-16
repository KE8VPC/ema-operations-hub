<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
?>
<style>
.field-capture .form-control,.field-capture .form-select,.field-capture .btn{min-height:44px}
.field-capture .field-section{scroll-margin-top:1rem}
.field-capture,.field-capture .row,.field-capture [class*="col-"]{min-width:0;max-width:100%}.field-capture input,.field-capture textarea,.field-capture select{max-width:100%}.field-queue-item{overflow-wrap:anywhere}
.field-queue-item{border-left:4px solid var(--bs-warning)}
.field-queue-item[data-status="error"],.field-queue-item[data-status="conflict"]{border-left-color:var(--bs-danger)}
@media(max-width:767.98px){.field-action-bar{position:sticky;bottom:0;z-index:10;background:rgba(248,249,250,.96);box-shadow:0 -.25rem .75rem rgba(0,0,0,.08);padding:1rem;margin-inline:-.75rem}.field-action-bar .btn{width:100%}.field-status-badges{position:sticky;top:.5rem;z-index:9}.field-capture textarea{min-height:6rem}}
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
    <div><h1 class="h2">Offline field assessment</h1><p class="text-secondary mb-0">Capture a minimized field record and photos while disconnected, then synchronize when authorized connectivity returns. Use the agency workspace that enrolled your device when synchronizing its pending records.</p></div>
    <div class="d-flex flex-wrap gap-2 align-self-start"><?php if(isset(\App\Core\ModuleRegistry::available()['help-center']) && \App\Core\Auth::can('help-center.view')):?><a class="btn btn-outline-secondary" href="<?=Url::to('help?q='.rawurlencode('Field assessments and offline work'))?>">Help</a><?php endif;?><div class="field-status-badges"><span id="network" class="badge text-bg-secondary">Checking network</span> <span id="queue-count" class="badge text-bg-warning">0 pending</span></div></div>
</div>
<div class="alert alert-warning"><strong>Device data warning:</strong> unsynchronized assessments and photos remain in this browser profile. Use only an agency-controlled, screen-locked device. Do not enter unnecessary medical, identity, or other sensitive information. Do not clear browser data until the queue reports zero pending records.</div>
<?php if (!$devices): ?><div class="alert alert-danger"><strong>No active field-device enrollment.</strong> An administrator must enroll this browser/device for your account before it can synchronize. You may draft locally, but synchronization will be refused.</div><?php endif; ?>

<form id="field-form" class="field-capture">
    <?= Csrf::field() ?>
    <section class="card shadow-sm mb-3 field-section" aria-labelledby="assignment-heading">
        <div class="card-header"><h2 id="assignment-heading" class="h5 mb-0">1. Assignment</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-lg-6"><label class="form-label">Enrolled device</label><select class="form-select" name="device_uuid" required><option value="">Select this device</option><?php foreach ($devices as $device): ?><option value="<?= View::e($device['device_uuid']) ?>"><?= View::e($device['label'] . ' · authorized through ' . $device['offline_authorized_until']) ?></option><?php endforeach; ?></select></div>
            <div class="col-lg-6"><label class="form-label">Assigned/accessible incident</label><select class="form-select" name="incident_id" required><option value="">Select incident</option><?php foreach ($incidents as $incident): ?><option value="<?= (int) $incident['id'] ?>"><?=View::e(View::incidentLabel($incident['incident_number'],$incident['name']).' · '.$incident['organization_name'])?></option><?php endforeach; ?></select></div>
        </div></div>
    </section>

    <section class="card shadow-sm mb-3 field-section" aria-labelledby="classification-heading">
        <div class="card-header"><h2 id="classification-heading" class="h5 mb-0">2. Classification and location</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label">Type</label><select class="form-select" name="assessment_type"><?php foreach (['structure', 'infrastructure', 'roadway', 'utility', 'agriculture', 'debris', 'other'] as $value): ?><option value="<?= $value ?>"><?= ucfirst($value) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label">Severity</label><select class="form-select" name="severity"><?php foreach (['undetermined', 'affected', 'minor', 'major', 'destroyed', 'inaccessible'] as $value): ?><option value="<?= $value ?>"><?= ucfirst($value) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label">Save as</label><select class="form-select" name="status"><option value="draft">Draft</option><option value="submitted">Submit for review on sync</option></select></div>
            <div class="col-lg-8"><label class="form-label">Address</label><input class="form-control" name="address" maxlength="255" autocomplete="street-address"></div>
            <div class="col-lg-4"><label class="form-label">Location description</label><input class="form-control" name="location_description" maxlength="255" placeholder="Landmark or access point"></div>
            <div class="col-sm-6 col-lg-3"><label class="form-label">Latitude</label><input class="form-control" name="latitude" type="number" step="any" min="-90" max="90" inputmode="decimal"></div>
            <div class="col-sm-6 col-lg-3"><label class="form-label">Longitude</label><input class="form-control" name="longitude" type="number" step="any" min="-180" max="180" inputmode="decimal"></div>
            <div class="col-sm-6 col-lg-3"><label class="form-label">Accuracy, meters</label><input class="form-control" name="gps_accuracy_meters" type="number" step="any" min="0" max="100000" inputmode="decimal"><div class="form-text">Raw phone GPS values are accepted and rounded when queued.</div></div>
            <div class="col-sm-6 col-lg-3 d-flex align-items-end"><button id="gps" class="btn btn-outline-primary w-100" type="button">Use current GPS</button></div>
            <input type="hidden" name="location_source" value="unknown"><input type="hidden" name="location_captured_at" value="">
            <div class="col-12"><div id="location-status" class="alert alert-secondary py-2 mb-0" aria-live="polite">No coordinates captured. You may use live GPS, enter coordinates manually, or use GPS metadata from a selected JPEG when available.</div></div>
        </div></div>
    </section>

    <section class="card shadow-sm mb-3 field-section" aria-labelledby="impact-heading">
        <div class="card-header"><h2 id="impact-heading" class="h5 mb-0">3. Conditions and impact</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label">Property/use</label><input class="form-control" name="property_use" maxlength="100"></div>
            <div class="col-md-4"><label class="form-label">Occupancy status</label><input class="form-control" name="occupancy_status" maxlength="60"></div>
            <div class="col-md-4"><label class="form-label">Access status</label><input class="form-control" name="access_status" maxlength="60"></div>
            <div class="col-md-6"><label class="form-label">Immediate hazards</label><textarea class="form-control" name="immediate_hazards" rows="3" maxlength="5000"></textarea></div>
            <div class="col-md-6"><label class="form-label">Utility conditions</label><textarea class="form-control" name="utility_conditions" rows="3" maxlength="5000"></textarea></div>
            <div class="col-sm-6 col-md-3"><label class="form-label">Affected units</label><input class="form-control" name="affected_units" type="number" min="0" max="1000000" inputmode="numeric"></div>
            <div class="col-sm-6 col-md-3"><label class="form-label">Affected people</label><input class="form-control" name="affected_people" type="number" min="0" max="1000000" inputmode="numeric"></div>
            <div class="col-md-6"><label class="form-label">Needs/referrals</label><textarea class="form-control" name="needs_referrals" rows="3" maxlength="5000"></textarea></div>
            <div class="col-12"><label class="form-label">Field notes</label><textarea class="form-control" name="field_notes" rows="4" maxlength="20000"></textarea></div>
        </div></div>
    </section>

    <section class="card shadow-sm mb-3 field-section" aria-labelledby="photos-heading">
        <div class="card-header"><h2 id="photos-heading" class="h5 mb-0">4. Photos and queue</h2></div>
        <div class="card-body">
            <label class="form-label" for="field-photos">Add photos</label>
            <input id="field-photos" class="form-control" name="photos" type="file" accept="image/jpeg,image/png" capture="environment" multiple aria-describedby="field-photo-help">
            <div id="field-photo-help" class="form-text">Capture or select photos repeatedly; each selection is added to this assessment. Maximum 10 MB per image.</div>
            <div id="selected-photo-summary" class="small fw-semibold mt-3">No photos selected.</div>
            <div id="selected-photos" class="list-group list-group-flush border rounded mt-2" hidden></div>
        </div>
    </section>

    <div class="field-action-bar d-flex flex-column-reverse flex-md-row justify-content-between gap-2 mb-4">
        <button id="clear-local" type="button" class="btn btn-outline-danger">Remove this workspace’s local drafts</button>
        <div class="d-flex flex-column flex-md-row gap-2"><button id="sync" type="button" class="btn btn-outline-primary">Sync pending</button><button class="btn btn-primary">Save to device queue</button></div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center"><span class="fw-semibold">Device queue</span><small class="text-secondary">Newest first</small></div>
    <div id="queue" class="list-group list-group-flush"><div class="list-group-item text-secondary">Loading local queue…</div></div>
</div>

<div class="alert alert-secondary mt-3" id="legacy-recovery" hidden><strong>Older unassigned drafts are preserved.</strong> <span id="legacy-count"></span><p class="mb-2">Recovery requires an online check of devices currently enrolled to your account and agency. Only matching-device drafts can be moved; other drafts and photos stay untouched. Confirm ownership before recovering.</p><button type="button" class="btn btn-outline-primary" id="recover-legacy">Review recovery for this account and agency</button><p id="legacy-result" class="mt-2 mb-0"></p></div>
<script src="<?=View::e(Url::to('public/assets/field-queue.js?v=1'))?>"></script>
<script>
(() => {
    'use strict';
    const form = document.getElementById('field-form');
    const queue = document.getElementById('queue');
    const badge = document.getElementById('queue-count');
    const network = document.getElementById('network');
    const syncButton = document.getElementById('sync');
    const photoInput = document.getElementById('field-photos');
    const selectedPhotoSummary = document.getElementById('selected-photo-summary');
    const selectedPhotoList = document.getElementById('selected-photos');
    const locationStatus = document.getElementById('location-status');
    let selectedPhotos = [];
    let db;
    let locked=false;
    const owner=<?=json_encode(\App\Core\FieldBrowserContext::current(),JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_THROW_ON_ERROR)?>;
    const guard=()=>{if(locked)throw new Error('Reopen Field assessment in the current workspace. Pending drafts were preserved.');window.OPSHUBFieldContext.check(owner);};
    function lock(error){
        locked=true;
        queue.textContent=error.message||'Reopen this field page in the current workspace. Drafts were preserved.';
        form.reset();selectedPhotos=[];selectedPhotoList.innerHTML='';selectedPhotoSummary.textContent='';
        form.querySelectorAll('input,select,textarea,button').forEach(input=>{input.disabled=true;if(input.tagName==='SELECT')input.replaceChildren();});
        syncButton.disabled=true;document.getElementById('clear-local').disabled=true;badge.textContent='Workspace changed';
        document.getElementById('legacy-recovery').hidden=true;
    }
    addEventListener('opshub-field-context-changed',()=>{try{guard();}catch(error){lock(error);}});
    (async()=>{try{db=await new OPSHUBFieldQueue(owner,guard).open();await render();const count=await db.legacyCount();document.getElementById('legacy-count').textContent=count+' draft(s) remain in this browser.';document.getElementById('legacy-recovery').hidden=count===0;}catch(error){lock(error);}})();
    async function onlineContext(){
        guard();if(!navigator.onLine)throw new Error('Connect online before checking this account and agency. Drafts were preserved.');
        const body=new FormData();body.append('_csrf',form.elements._csrf.value);
        const response=await fetch('<?=Url::to('field-assessment/context')?>',{method:'POST',body,credentials:'same-origin',cache:'no-store',redirect:'error'});
        if(!response.ok)throw new Error('The field session could not be verified. Reopen this page online. Drafts were preserved.');
        const current=await response.json();guard();
        if(current.scope!==owner.scope||current.user_id!==owner.user_id||current.organization_id!==owner.organization_id){try{const active=window.OPSHUBFieldContext.read();if(!active||current.stamp>=active.stamp)localStorage.setItem(owner.key,JSON.stringify({...owner,scope:current.scope,user_id:current.user_id,organization_id:current.organization_id,stamp:current.stamp}));window.OPSHUBFieldContext.send();dispatchEvent(new Event('opshub-field-context-changed'));}catch{}lock(new Error('Your account or agency changed. Reopen Field assessment.'));throw new Error('Workspace changed. Drafts were preserved.');}
        return current;
    }
    document.getElementById('recover-legacy').addEventListener('click',async()=>{
        const result=document.getElementById('legacy-result');
        try{const current=await onlineContext();const rows=await db.legacyFor(current.devices);guard();
            if(!rows.length){result.textContent='No older drafts match your currently authorized devices. Other drafts remain preserved; ask an administrator to renew the original device enrollment if needed.';return;}
            const photos=rows.reduce((n,row)=>n+(Array.isArray(row.photos)?row.photos.length:0),0);
            if(!confirm('I confirm these '+rows.length+' draft(s), with '+photos+' photo(s), belong to my current account and agency. Recover them into this workspace queue?'))return;
            await db.recover(rows.map(row=>row.assessment_uuid),current.devices);guard();await render();
            const remaining=await db.legacyCount();document.getElementById('legacy-count').textContent=remaining+' unassigned draft(s) remain in this browser.';
            result.textContent=rows.length+' draft(s) recovered with their photos and identifiers. Review before synchronizing. Other legacy drafts were preserved.';
        }catch(error){result.textContent='Recovery stopped. Legacy drafts were preserved. '+error.message;}
    });
    const uuid = () => crypto.randomUUID();
    const hash = async text => Array.from(new Uint8Array(await crypto.subtle.digest('SHA-256', new TextEncoder().encode(text)))).map(byte => byte.toString(16).padStart(2, '0')).join('');
    const escapeHtml = value => String(value).replace(/[&<>"']/g, character => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character]));
    const photoCategories = ['', 'overview', 'front', 'rear', 'side', 'interior', 'utility', 'roadway', 'debris', 'hazard', 'other'];
    const localDateTime = value => {
        const date = new Date(value);
        const pad = number => String(number).padStart(2, '0');
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
    };
    const setAssessmentLocation = (latitude, longitude, accuracy, source, capturedAt, message) => {
        guard();
        form.elements.latitude.value = Number(latitude).toFixed(7);
        form.elements.longitude.value = Number(longitude).toFixed(7);
        form.elements.gps_accuracy_meters.value = accuracy === null || accuracy === '' ? '' : Number(accuracy).toFixed(2);
        form.elements.location_source.value = source;
        form.elements.location_captured_at.value = capturedAt || localDateTime(Date.now());
        locationStatus.className = 'alert alert-success py-2 mb-0';
        locationStatus.textContent = message;
    };
    const parseExifLocation = async file => {
        if (file.type !== 'image/jpeg') return null;
        const buffer = await file.slice(0, 1048576).arrayBuffer();
        const view = new DataView(buffer);if(view.byteLength<12||view.getUint16(0)!==0xFFD8)return null;
        let marker=2;
        while(marker+4<view.byteLength){if(view.getUint8(marker)!==0xFF)break;const code=view.getUint8(marker+1);const length=view.getUint16(marker+2);if(code===0xE1&&marker+2+length<=view.byteLength){const data=marker+4;if(String.fromCharCode(...new Uint8Array(buffer,data,6))!=='Exif\0\0')return null;const tiff=data+6;const little=view.getUint16(tiff)===0x4949;const u16=offset=>view.getUint16(offset,little);const u32=offset=>view.getUint32(offset,little);if(u16(tiff+2)!==42)return null;
                const entries=offset=>{const result=new Map();const count=u16(offset);for(let i=0;i<count&&offset+2+i*12+12<=view.byteLength;i++){const pos=offset+2+i*12;result.set(u16(pos),{type:u16(pos+2),count:u32(pos+4),pos});}return result;};
                const valueOffset=entry=>{const bytes=entry.count*({1:1,2:1,3:2,4:4,5:8,7:1,9:4,10:8}[entry.type]||1);return bytes<=4?entry.pos+8:tiff+u32(entry.pos+8);};
                const ascii=entry=>{if(!entry)return'';const start=valueOffset(entry);return new TextDecoder('ascii').decode(new Uint8Array(buffer,start,Math.min(entry.count,view.byteLength-start))).replace(/\0.*$/,'').trim();};
                const first=entries(tiff+u32(tiff+4));const gpsPointer=first.get(0x8825);const exifPointer=first.get(0x8769);let captured='';if(exifPointer){const exif=entries(tiff+u32(exifPointer.pos+8));captured=ascii(exif.get(0x9003)||exif.get(0x9004));if(/^\d{4}:\d{2}:\d{2} \d{2}:\d{2}:\d{2}$/.test(captured))captured=captured.replace(/^(\d{4}):(\d{2}):(\d{2})/,'$1-$2-$3');else captured='';}
                if(!gpsPointer)return captured?{captured_at:captured}:null;const gps=entries(tiff+u32(gpsPointer.pos+8));const rationalTriplet=entry=>{if(!entry||entry.type!==5||entry.count<3)return null;const start=valueOffset(entry);const values=[];for(let i=0;i<3;i++){const numerator=u32(start+i*8),denominator=u32(start+i*8+4);if(!denominator)return null;values.push(numerator/denominator);}return values[0]+values[1]/60+values[2]/3600;};
                let latitude=rationalTriplet(gps.get(2)),longitude=rationalTriplet(gps.get(4));if(latitude===null||longitude===null)return captured?{captured_at:captured}:null;if(ascii(gps.get(1)).toUpperCase()==='S')latitude=-latitude;if(ascii(gps.get(3)).toUpperCase()==='W')longitude=-longitude;return {latitude,longitude,captured_at:captured||localDateTime(file.lastModified||Date.now())};
            }marker+=2+length;
        }return null;
    };
    function all(){return db.all();}
    function get(id){return db.get(id);}
    function put(value){return db.put(value);}
    function remove(id){return db.remove(id);}
    function renderSelectedPhotos() {
        guard();
        const totalBytes = selectedPhotos.reduce((total, item) => total + item.file.size, 0);
        selectedPhotoSummary.textContent = selectedPhotos.length ? `${selectedPhotos.length} photo(s) selected · ${(totalBytes / 1048576).toFixed(1)} MB total` : 'No photos selected.';
        selectedPhotoList.hidden = selectedPhotos.length === 0;
        selectedPhotoList.innerHTML = selectedPhotos.map((item, index) => `<div class="list-group-item"><div class="d-flex justify-content-between align-items-center gap-3 mb-2"><div class="text-truncate"><strong class="d-block text-truncate">${escapeHtml(item.file.name || `Photo ${index + 1}`)}</strong><small class="text-secondary">${(item.file.size / 1048576).toFixed(1)} MB · captured ${escapeHtml(item.captured_at)}</small>${item.location_source==='photo_exif'?`<small class="d-block text-success">JPEG GPS: ${Number(item.latitude).toFixed(7)}, ${Number(item.longitude).toFixed(7)} · accuracy not supplied by EXIF</small>`:'<small class="d-block text-secondary">No JPEG GPS metadata found.</small>'}</div><button class="btn btn-sm btn-outline-danger flex-shrink-0" type="button" data-remove-photo="${index}" aria-label="Remove ${escapeHtml(item.file.name || `photo ${index + 1}`)}">Remove</button></div>${item.location_source==='photo_exif'?`<button class="btn btn-sm btn-outline-success mb-2" type="button" data-use-photo-location="${index}">Use photo location for assessment</button>`:''}<div class="row g-2"><div class="col-sm-4"><label class="visually-hidden" for="photo-category-${index}">Photo category</label><select id="photo-category-${index}" class="form-select form-select-sm" data-photo-category="${index}">${photoCategories.map(category => `<option value="${category}"${item.view_category === category ? ' selected' : ''}>${category ? category.charAt(0).toUpperCase() + category.slice(1) : 'Uncategorized'}</option>`).join('')}</select></div><div class="col-sm-8"><label class="visually-hidden" for="photo-caption-${index}">Photo caption</label><input id="photo-caption-${index}" class="form-control form-control-sm" maxlength="500" data-photo-caption="${index}" value="${escapeHtml(item.caption)}" placeholder="Caption or observation"></div></div></div>`).join('');
    }
    photoInput.addEventListener('change', async () => {
        const incoming = Array.from(photoInput.files || []);
        const accepted = incoming.filter(photo => {
            if (photo.size <= 10485760) return true;
            alert(`${photo.name || 'A photo'} is larger than 10 MB and was not added.`);
            return false;
        });
        for(const photo of accepted){let metadata=null;try{metadata=await parseExifLocation(photo);}catch(error){metadata=null;}selectedPhotos.push({file:photo,caption:'',view_category:'',captured_at:metadata?.captured_at||localDateTime(photo.lastModified||Date.now()),latitude:metadata?.latitude??null,longitude:metadata?.longitude??null,location_source:metadata?.latitude!==undefined?'photo_exif':'unknown',gps_accuracy_meters:null});}
        photoInput.value = '';
        renderSelectedPhotos();
    });
    selectedPhotoList.addEventListener('click', event => {
        const useLocation = event.target.closest('[data-use-photo-location]');
        if(useLocation){const item=selectedPhotos[Number(useLocation.dataset.usePhotoLocation)];setAssessmentLocation(item.latitude,item.longitude,null,'photo_exif',item.captured_at,'Assessment location copied from JPEG EXIF metadata. Accuracy is unknown; verify before operational use.');return;}
        const button = event.target.closest('[data-remove-photo]');
        if (!button) return;
        selectedPhotos.splice(Number(button.dataset.removePhoto), 1);
        renderSelectedPhotos();
    });
    selectedPhotoList.addEventListener('input', event => {
        const caption = event.target.closest('[data-photo-caption]');
        if (caption) selectedPhotos[Number(caption.dataset.photoCaption)].caption = caption.value;
    });
    selectedPhotoList.addEventListener('change', event => {
        const category = event.target.closest('[data-photo-category]');
        if (category) selectedPhotos[Number(category.dataset.photoCategory)].view_category = category.value;
    });
    async function render() {
        const rows = await all();guard();
        const pending = rows.filter(row => row.sync_status !== 'synced').length;
        badge.textContent = pending + ' pending';
        badge.className = 'badge text-bg-' + (pending ? 'warning' : 'success');
        queue.innerHTML = rows.length ? rows.sort((a, b) => b.client_updated_at.localeCompare(a.client_updated_at)).map(row => {
            const label = row.sync_status === 'syncing' ? 'Synchronizing' : row.sync_status.charAt(0).toUpperCase() + row.sync_status.slice(1);
            const color = row.sync_status === 'synced' ? 'success' : ['conflict', 'error'].includes(row.sync_status) ? 'danger' : row.sync_status === 'syncing' ? 'info' : 'warning';
            const photos = Array.isArray(row.photos) ? row.photos : [];
            const bytes = photos.reduce((total, photo) => total + (photo.size || 0), 0);
            const retry = row.sync_status === 'error' ? `<button class="btn btn-sm btn-outline-primary" type="button" data-retry-record="${escapeHtml(row.assessment_uuid)}">Retry</button>` : '';
            const removeLocal = row.sync_status === 'syncing' ? '' : `<button class="btn btn-sm btn-outline-danger" type="button" data-remove-record="${escapeHtml(row.assessment_uuid)}">Remove local copy</button>`;
            return `<div class="list-group-item field-queue-item py-3" data-status="${escapeHtml(row.sync_status)}"><div class="d-flex justify-content-between align-items-start gap-2"><div><strong>${escapeHtml(row.address || row.location_description || 'Unnamed assessment')}</strong><small class="d-block text-secondary">${escapeHtml(row.assessment_uuid.slice(0, 8))} · ${escapeHtml(row.severity)} · ${photos.length} photo(s) · ${(bytes / 1048576).toFixed(1)} MB</small><small class="d-block text-secondary">Saved ${escapeHtml(row.client_updated_at)}</small></div><span class="badge text-bg-${color}">${escapeHtml(label)}</span></div>${row.sync_message ? `<div class="small mt-2 text-${['conflict', 'error'].includes(row.sync_status) ? 'danger' : 'secondary'}">${escapeHtml(row.sync_message)}</div>` : ''}${retry || removeLocal ? `<div class="d-flex flex-wrap gap-2 mt-2">${retry}${removeLocal}</div>` : ''}</div>`;
        }).join('') : '<div class="list-group-item text-secondary py-4 text-center">No local records.</div>';
    }
    queue.addEventListener('click', async event => {
        const retryButton = event.target.closest('[data-retry-record]');
        if (retryButton) {
            const record = await get(retryButton.dataset.retryRecord);
            if (!record) return;
            record.sync_status = 'pending';
            record.sync_message = '';
            await put(record);
            await render();
            if (navigator.onLine) syncAll();
            return;
        }
        const removeButton = event.target.closest('[data-remove-record]');
        if (!removeButton || !confirm('Remove this local assessment and its queued photos? Unsynchronized data cannot be recovered.')) return;
        await remove(removeButton.dataset.removeRecord);
        await render();
    });
    function updateNetwork() {
        network.textContent = navigator.onLine ? 'Online' : 'Offline';
        network.className = 'badge text-bg-' + (navigator.onLine ? 'success' : 'danger');
    }
    addEventListener('online', () => { updateNetwork(); syncAll(); });
    addEventListener('offline', updateNetwork);
    updateNetwork();
    form.addEventListener('submit', async event => {
        event.preventDefault();
        if (!db || !form.reportValidity()) return;
        const formData = new FormData(form);
        const selectedDevice = formData.get('device_uuid');
        const selectedIncident = formData.get('incident_id');
        const now = new Date().toISOString().slice(0, 19).replace('T', ' ');
        const id = uuid();
        const rounded = (value, places) => value === '' ? '' : Number(value).toFixed(places);
        const latitude = rounded(formData.get('latitude'), 7);
        const longitude = rounded(formData.get('longitude'), 7);
        const photos = selectedPhotos.map(item => item.file);
        const photoMetadata = selectedPhotos.map(item => ({
            caption: item.caption,
            view_category: item.view_category,
            captured_at: item.captured_at,
            latitude: item.location_source==='photo_exif'?Number(item.latitude).toFixed(7):latitude,
            longitude: item.location_source==='photo_exif'?Number(item.longitude).toFixed(7):longitude,
            location_source: item.location_source==='photo_exif'?'photo_exif':formData.get('location_source'),
            gps_accuracy_meters: item.location_source==='photo_exif'?'':rounded(formData.get('gps_accuracy_meters'),2),
        }));
        guard();
        const record = {
            owner_user_id:owner.user_id,owner_organization_id:owner.organization_id,owner_scope:owner.scope,
            assessment_uuid: id, device_uuid: selectedDevice, incident_id: Number(selectedIncident), record_version: 1,
            status: formData.get('status'), assessment_type: formData.get('assessment_type'), severity: formData.get('severity'),
            address: formData.get('address'), location_description: formData.get('location_description'), latitude,
            longitude, gps_accuracy_meters: rounded(formData.get('gps_accuracy_meters'), 2), location_source: formData.get('location_source'), location_captured_at: formData.get('location_captured_at'), property_use: formData.get('property_use'),
            occupancy_status: formData.get('occupancy_status'), access_status: formData.get('access_status'), immediate_hazards: formData.get('immediate_hazards'),
            utility_conditions: formData.get('utility_conditions'), affected_units: formData.get('affected_units'), affected_people: formData.get('affected_people'),
            needs_referrals: formData.get('needs_referrals'), field_notes: formData.get('field_notes'), client_created_at: now, client_updated_at: now,
            photos, photo_metadata: photoMetadata, sync_status: 'pending', sync_message: ''
        };
        record.idempotency_key = await hash(id + '|' + now);
        await put(record);
        form.reset();
        selectedPhotos = [];
        renderSelectedPhotos();
        locationStatus.className='alert alert-secondary py-2 mb-0';locationStatus.textContent='No coordinates captured. You may use live GPS, enter coordinates manually, or use GPS metadata from a selected JPEG when available.';
        form.elements.device_uuid.value = selectedDevice;
        form.elements.incident_id.value = selectedIncident;
        await render();
        if (navigator.onLine) syncAll();
    });
    async function syncAll() {
        if (!navigator.onLine || !db || syncButton.disabled) return;
        syncButton.disabled = true;
        syncButton.textContent = 'Synchronizing…';
        try{await onlineContext();
        for (const record of await all()) {
            if (!['pending', 'error', 'syncing'].includes(record.sync_status)) continue;
            record.sync_status = 'syncing';
            record.sync_message = '';
            await put(record);
            await render();
            const formData = new FormData();
            formData.append('_csrf', form.elements._csrf.value);
            const payload = {...record};
            delete payload.photos;
            delete payload.sync_status;
            delete payload.sync_message;
            formData.append('payload', JSON.stringify(payload));
            record.photos.forEach((photo, index) => formData.append('photos[]', photo, photo.name || `field-${index}.jpg`));
            try {
                const response = await fetch('<?= Url::to('field-assessment/sync') ?>', {method: 'POST', body: formData, credentials: 'same-origin'});
                guard();
                const contentType = response.headers.get('content-type') || '';
                const result = contentType.includes('json')
                    ? await response.json()
                    : {status: 'error', message: `Server returned ${response.status} instead of a sync response. Reload the field app while online, then retry. The local record is preserved.`};
                if (response.ok && result.status === 'synced') {
                    await remove(record.assessment_uuid);
                } else {
                    record.sync_status = result.status === 'conflict' ? 'conflict' : 'error';
                    record.sync_message = result.message || 'Synchronization failed.';
                    await put(record);
                }
            } catch (error) {
                record.sync_status = 'error';
                record.sync_message = 'Sync could not complete. Confirm connectivity, reload online if the session expired, then retry. The local record is preserved.';
                await put(record);
            }
        }
        guard();syncButton.disabled = false;
        syncButton.textContent = 'Sync pending';
        await render();}catch(error){try{guard();syncButton.disabled=false;syncButton.textContent='Sync pending';network.textContent=error.message;}catch(changed){lock(changed);}}
    }
    syncButton.addEventListener('click', syncAll);
    document.getElementById('gps').addEventListener('click', () => {
        if(!navigator.geolocation){locationStatus.className='alert alert-danger py-2 mb-0';locationStatus.textContent='GPS is unavailable in this browser. Try JPEG location metadata or manual coordinates.';return;}
        const button=document.getElementById('gps');button.disabled=true;button.textContent='Acquiring GPS…';locationStatus.className='alert alert-info py-2 mb-0';locationStatus.textContent='Requesting a high-accuracy device location. This may take up to 30 seconds outdoors.';
        navigator.geolocation.getCurrentPosition(position=>{setAssessmentLocation(position.coords.latitude,position.coords.longitude,position.coords.accuracy,'device_gps',localDateTime(position.timestamp||Date.now()),`Live device GPS captured with reported accuracy ±${Number(position.coords.accuracy).toFixed(1)} meters.`);button.disabled=false;button.textContent='Refresh current GPS';},error=>{const reasons={1:'Location permission was denied. Allow location access in browser/site settings, or use JPEG metadata/manual coordinates.',2:'The device could not determine a location. Move to an area with a clearer sky view or use JPEG metadata/manual coordinates.',3:'GPS timed out after 30 seconds. Try again outdoors or use JPEG metadata/manual coordinates.'};locationStatus.className='alert alert-danger py-2 mb-0';locationStatus.textContent=reasons[error.code]||`GPS failed: ${error.message}`;button.disabled=false;button.textContent='Retry current GPS';},{enableHighAccuracy:true,timeout:30000,maximumAge:0});
    });
    ['latitude','longitude'].forEach(name=>form.elements[name].addEventListener('input',()=>{if(form.elements.latitude.value!==''&&form.elements.longitude.value!==''){form.elements.location_source.value='manual';form.elements.location_captured_at.value=localDateTime(Date.now());locationStatus.className='alert alert-warning py-2 mb-0';locationStatus.textContent='Coordinates were entered or edited manually. Verify them before synchronization.';}}));
    document.getElementById('clear-local').addEventListener('click', async () => {
        const rows = await all();
        if (rows.length && !confirm(`Remove ${rows.length} local record(s) from THIS account and agency, including unsynchronized photos? This cannot be recovered.`)) return;
        await db.clear();
        await render();
    });
    if ('serviceWorker' in navigator) navigator.serviceWorker.register('<?= Url::to('field-assessment/service-worker.js') ?>', {scope: '<?= Url::to('field-assessment') ?>'}).then(async registration => {await navigator.serviceWorker.ready;window.OPSHUBFieldContext.send();registration.active?.postMessage({type:'cache-field-shell',scope:owner.scope});return registration.sync && registration.sync.register('damage-sync');}).catch(() => {});
    navigator.serviceWorker?.addEventListener('message', event => { if (event.data?.type === 'sync-requested') syncAll(); });
})();
</script>
