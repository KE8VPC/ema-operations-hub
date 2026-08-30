<?php
use App\Core\Csrf;
use App\Core\Url;
use App\Core\View;
?>
<link rel="manifest" href="<?= Url::to('field-assessment/manifest.webmanifest') ?>">
<meta name="theme-color" content="#0d6efd">
<style>
.field-capture .form-control,.field-capture .form-select,.field-capture .btn{min-height:44px}
.field-capture .field-section{scroll-margin-top:1rem}
.field-queue-item{border-left:4px solid var(--bs-warning)}
.field-queue-item[data-status="error"],.field-queue-item[data-status="conflict"]{border-left-color:var(--bs-danger)}
@media(max-width:767.98px){.field-action-bar{position:sticky;bottom:0;z-index:10;background:rgba(248,249,250,.96);box-shadow:0 -.25rem .75rem rgba(0,0,0,.08);padding:1rem;margin-inline:-.75rem}.field-action-bar .btn{width:100%}.field-status-badges{position:sticky;top:.5rem;z-index:9}.field-capture textarea{min-height:6rem}}
</style>

<div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-3">
    <div><h1 class="h2">Offline field assessment</h1><p class="text-secondary mb-0">Capture a minimized field record and photos while disconnected, then synchronize when authorized connectivity returns.</p></div>
    <div class="field-status-badges align-self-start"><span id="network" class="badge text-bg-secondary">Checking network</span> <span id="queue-count" class="badge text-bg-warning">0 pending</span></div>
</div>
<div class="alert alert-warning"><strong>Device data warning:</strong> unsynchronized assessments and photos remain in this browser profile. Use only an agency-controlled, screen-locked device. Do not enter unnecessary medical, identity, or other sensitive information. Do not clear browser data until the queue reports zero pending records.</div>
<?php if (!$devices): ?><div class="alert alert-danger"><strong>No active field-device enrollment.</strong> An administrator must enroll this browser/device for your account before it can synchronize. You may draft locally, but synchronization will be refused.</div><?php endif; ?>

<form id="field-form" class="field-capture">
    <?= Csrf::field() ?>
    <section class="card shadow-sm mb-3 field-section" aria-labelledby="assignment-heading">
        <div class="card-header"><h2 id="assignment-heading" class="h5 mb-0">1. Assignment</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-lg-6"><label class="form-label">Enrolled device</label><select class="form-select" name="device_uuid" required><option value="">Select this device</option><?php foreach ($devices as $device): ?><option value="<?= View::e($device['device_uuid']) ?>"><?= View::e($device['label'] . ' · authorized through ' . $device['offline_authorized_until']) ?></option><?php endforeach; ?></select></div>
            <div class="col-lg-6"><label class="form-label">Assigned/accessible incident</label><select class="form-select" name="incident_id" required><option value="">Select incident</option><?php foreach ($incidents as $incident): ?><option value="<?= (int) $incident['id'] ?>"><?= View::e($incident['incident_number'] . ' · ' . $incident['name'] . ' · ' . $incident['organization_name']) ?></option><?php endforeach; ?></select></div>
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
        <button id="clear-local" type="button" class="btn btn-outline-danger">Remove all local field data</button>
        <div class="d-flex flex-column flex-md-row gap-2"><button id="sync" type="button" class="btn btn-outline-primary">Sync pending</button><button class="btn btn-primary">Save to device queue</button></div>
    </div>
</form>

<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center"><span class="fw-semibold">Device queue</span><small class="text-secondary">Newest first</small></div>
    <div id="queue" class="list-group list-group-flush"><div class="list-group-item text-secondary">Loading local queue…</div></div>
</div>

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
    let selectedPhotos = [];
    let db;
    const open = indexedDB.open('ema-field-assessment', 1);
    open.onupgradeneeded = event => event.target.result.createObjectStore('records', {keyPath: 'assessment_uuid'});
    open.onsuccess = event => { db = event.target.result; render(); };
    open.onerror = () => alert('Offline storage could not be opened. Do not use this device for offline work.');
    const tx = (mode = 'readonly') => db.transaction('records', mode).objectStore('records');
    const uuid = () => crypto.randomUUID();
    const hash = async text => Array.from(new Uint8Array(await crypto.subtle.digest('SHA-256', new TextEncoder().encode(text)))).map(byte => byte.toString(16).padStart(2, '0')).join('');
    const escapeHtml = value => String(value).replace(/[&<>"']/g, character => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[character]));
    const photoCategories = ['', 'overview', 'front', 'rear', 'side', 'interior', 'utility', 'roadway', 'debris', 'hazard', 'other'];
    const localDateTime = value => {
        const date = new Date(value);
        const pad = number => String(number).padStart(2, '0');
        return `${date.getFullYear()}-${pad(date.getMonth() + 1)}-${pad(date.getDate())} ${pad(date.getHours())}:${pad(date.getMinutes())}:${pad(date.getSeconds())}`;
    };
    function all() { return new Promise((resolve, reject) => { const request = tx().getAll(); request.onsuccess = () => resolve(request.result); request.onerror = () => reject(request.error); }); }
    function get(id) { return new Promise((resolve, reject) => { const request = tx().get(id); request.onsuccess = () => resolve(request.result); request.onerror = () => reject(request.error); }); }
    function put(value) { return new Promise((resolve, reject) => { const request = tx('readwrite').put(value); request.onsuccess = resolve; request.onerror = () => reject(request.error); }); }
    function remove(id) { return new Promise((resolve, reject) => { const request = tx('readwrite').delete(id); request.onsuccess = resolve; request.onerror = () => reject(request.error); }); }
    function renderSelectedPhotos() {
        const totalBytes = selectedPhotos.reduce((total, item) => total + item.file.size, 0);
        selectedPhotoSummary.textContent = selectedPhotos.length ? `${selectedPhotos.length} photo(s) selected · ${(totalBytes / 1048576).toFixed(1)} MB total` : 'No photos selected.';
        selectedPhotoList.hidden = selectedPhotos.length === 0;
        selectedPhotoList.innerHTML = selectedPhotos.map((item, index) => `<div class="list-group-item"><div class="d-flex justify-content-between align-items-center gap-3 mb-2"><div class="text-truncate"><strong class="d-block text-truncate">${escapeHtml(item.file.name || `Photo ${index + 1}`)}</strong><small class="text-secondary">${(item.file.size / 1048576).toFixed(1)} MB · captured ${escapeHtml(item.captured_at)}</small></div><button class="btn btn-sm btn-outline-danger flex-shrink-0" type="button" data-remove-photo="${index}" aria-label="Remove ${escapeHtml(item.file.name || `photo ${index + 1}`)}">Remove</button></div><div class="row g-2"><div class="col-sm-4"><label class="visually-hidden" for="photo-category-${index}">Photo category</label><select id="photo-category-${index}" class="form-select form-select-sm" data-photo-category="${index}">${photoCategories.map(category => `<option value="${category}"${item.view_category === category ? ' selected' : ''}>${category ? category.charAt(0).toUpperCase() + category.slice(1) : 'Uncategorized'}</option>`).join('')}</select></div><div class="col-sm-8"><label class="visually-hidden" for="photo-caption-${index}">Photo caption</label><input id="photo-caption-${index}" class="form-control form-control-sm" maxlength="500" data-photo-caption="${index}" value="${escapeHtml(item.caption)}" placeholder="Caption or observation"></div></div></div>`).join('');
    }
    photoInput.addEventListener('change', () => {
        const incoming = Array.from(photoInput.files || []);
        const accepted = incoming.filter(photo => {
            if (photo.size <= 10485760) return true;
            alert(`${photo.name || 'A photo'} is larger than 10 MB and was not added.`);
            return false;
        });
        selectedPhotos.push(...accepted.map(photo => ({
            file: photo,
            caption: '',
            view_category: '',
            captured_at: localDateTime(photo.lastModified || Date.now()),
        })));
        photoInput.value = '';
        renderSelectedPhotos();
    });
    selectedPhotoList.addEventListener('click', event => {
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
        const rows = await all();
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
            latitude,
            longitude,
        }));
        const record = {
            assessment_uuid: id, device_uuid: selectedDevice, incident_id: Number(selectedIncident), record_version: 1,
            status: formData.get('status'), assessment_type: formData.get('assessment_type'), severity: formData.get('severity'),
            address: formData.get('address'), location_description: formData.get('location_description'), latitude,
            longitude, gps_accuracy_meters: rounded(formData.get('gps_accuracy_meters'), 2), property_use: formData.get('property_use'),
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
        form.elements.device_uuid.value = selectedDevice;
        form.elements.incident_id.value = selectedIncident;
        await render();
        if (navigator.onLine) syncAll();
    });
    async function syncAll() {
        if (!navigator.onLine || !db || syncButton.disabled) return;
        syncButton.disabled = true;
        syncButton.textContent = 'Synchronizing…';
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
        syncButton.disabled = false;
        syncButton.textContent = 'Sync pending';
        await render();
    }
    syncButton.addEventListener('click', syncAll);
    document.getElementById('gps').addEventListener('click', () => navigator.geolocation ? navigator.geolocation.getCurrentPosition(position => {
        form.elements.latitude.value = position.coords.latitude.toFixed(7);
        form.elements.longitude.value = position.coords.longitude.toFixed(7);
        form.elements.gps_accuracy_meters.value = position.coords.accuracy.toFixed(2);
    }, error => alert(error.message), {enableHighAccuracy: true, timeout: 15000}) : alert('GPS is unavailable.'));
    document.getElementById('clear-local').addEventListener('click', async () => {
        const rows = await all();
        if (rows.length && !confirm(`Remove ${rows.length} local record(s), including unsynchronized photos? This cannot be recovered.`)) return;
        db.close();
        indexedDB.deleteDatabase('ema-field-assessment');
        location.reload();
    });
    if ('serviceWorker' in navigator) navigator.serviceWorker.register('<?= Url::to('field-assessment/service-worker.js') ?>', {scope: '<?= Url::to('field-assessment') ?>'}).then(registration => registration.sync && registration.sync.register('damage-sync')).catch(() => {});
    navigator.serviceWorker?.addEventListener('message', event => { if (event.data?.type === 'sync-requested') syncAll(); });
})();
</script>
