(() => {
    'use strict';
    const form = document.querySelector('[data-wind-location]');
    if (!form) return;
    const find = name => form.querySelector(`[data-wind-${name}]`);
    const latitude = form.querySelector('[name=latitude]');
    const longitude = form.querySelector('[name=longitude]');
    const zip = find('zip');
    const zipRequest = find('zip-request');
    const gpsRequest = find('gps-request');
    const status = find('location-status');
    const preview = find('location-preview');
    const result = find('location-result');
    const choice = find('place-choice');
    const select = find('place');
    let candidates = [];
    let source = '';
    let detail = '';

    function busy(value) {
        zipRequest.disabled = gpsRequest.disabled = value;
        if (value) form.setAttribute('aria-busy', 'true');
        else form.removeAttribute('aria-busy');
    }
    function clear() {
        candidates = [];
        preview.hidden = true;
        select.replaceChildren();
    }
    function valid(place) {
        return place && Number.isFinite(place.latitude) && Number.isFinite(place.longitude)
            && Math.abs(place.latitude) <= 90 && Math.abs(place.longitude) <= 180
            && !(place.latitude === 0 && place.longitude === 0);
    }
    function describe() {
        const place = candidates[select.selectedIndex < 0 ? 0 : select.selectedIndex];
        if (place) result.textContent = `${place.label}: ${place.latitude.toFixed(7)}, ${place.longitude.toFixed(7)}. ${detail} Entered coordinates have not been replaced.`;
    }
    function show(places, kind, message) {
        if (!Array.isArray(places) || !places.length || places.length > 30 || !places.every(valid)) throw new Error('The location result is invalid. Existing coordinates were kept.');
        candidates = places;
        source = kind;
        detail = message;
        select.replaceChildren(...places.map(place => new Option(place.label, '')));
        select.selectedIndex = 0;
        choice.hidden = places.length < 2;
        preview.hidden = false;
        describe();
        status.textContent = 'Review the result, then choose Use this location. Nothing has been saved.';
    }
    select.addEventListener('change', describe);
    zip.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            event.preventDefault();
            if (!zipRequest.disabled) zipRequest.click();
        }
    });
    find('location-cancel').addEventListener('click', () => {
        clear();
        status.textContent = 'Entered coordinates kept. You can use manual entry.';
    });
    find('location-apply').addEventListener('click', () => {
        const place = candidates[select.selectedIndex < 0 ? 0 : select.selectedIndex];
        if (!valid(place)) return;
        latitude.value = place.latitude.toFixed(7);
        longitude.value = place.longitude.toFixed(7);
        for (const input of [latitude, longitude]) {
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
        status.textContent = `${source} location filled: ${place.label}. ${detail} Review the coordinates and save location and settings to keep them.`;
        clear();
    });
    zipRequest.addEventListener('click', async () => {
        clear();
        const requested = zip.value.trim();
        if (!/^\d{5}$/.test(requested)) {
            status.textContent = 'Enter a five-digit U.S. ZIP code.';
            zip.focus();
            return;
        }
        busy(true);
        status.textContent = 'Looking up ZIP code…';
        const controller = new AbortController();
        const timer = setTimeout(() => controller.abort(), 12000);
        try {
            const data = new FormData();
            data.set('_csrf', form.querySelector('[name=_csrf]').value);
            data.set('organization_id', form.querySelector('[name=organization_id]').value);
            data.set('zip', requested);
            const response = await fetch(form.dataset.zipUrl, { method: 'POST', body: data, credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal });
            const json = await response.json().catch(() => null);
            if (!response.ok || !json) throw new Error(json?.error || 'ZIP lookup is unavailable. Use device location or manual coordinates.');
            if (zip.value.trim() !== requested) {
                status.textContent = 'ZIP code changed during lookup. Search again; entered coordinates were kept.';
                return;
            }
            show(json.places, 'ZIP', 'Approximate ZIP area location, not a device or street address.');
        } catch (error) {
            status.textContent = error.name === 'AbortError' ? 'ZIP lookup timed out. Existing coordinates were kept.' : error.message;
        } finally {
            clearTimeout(timer);
            busy(false);
        }
    });
    gpsRequest.addEventListener('click', () => {
        clear();
        if (!window.isSecureContext || !navigator.geolocation) {
            status.textContent = 'Device location requires HTTPS and a supported browser. Use ZIP lookup or manual coordinates.';
            return;
        }
        busy(true);
        status.textContent = 'Waiting for device location…';
        const failed = error => {
            busy(false);
            const messages = { 1: 'Location permission was denied.', 2: 'Your device could not determine its location.', 3: 'Device location timed out.' };
            status.textContent = `${messages[error?.code] || 'Device location is unavailable.'} Use ZIP lookup or manual coordinates.`;
        };
        try {
            navigator.geolocation.getCurrentPosition(position => {
                busy(false);
                const coordinates = position.coords;
                const accuracy = Number.isFinite(coordinates.accuracy) && coordinates.accuracy >= 0 ? `Reported accuracy: approximately ±${Math.ceil(coordinates.accuracy)} m.` : 'Location accuracy was not reported.';
                try { show([{ label: 'Device location', latitude: coordinates.latitude, longitude: coordinates.longitude }], 'Device', accuracy); }
                catch (error) { status.textContent = error.message; }
            }, failed, { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 });
        } catch (_) { failed(null); }
    });
})();
