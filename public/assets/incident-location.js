(() => {
    'use strict';
    const panel = document.querySelector('[data-incident-geolocation]');
    if (!panel) return;
    const form = panel.closest('form');
    const latitude = form.querySelector('[name="latitude"]');
    const longitude = form.querySelector('[name="longitude"]');
    const request = panel.querySelector('[data-location-request]');
    const status = panel.querySelector('[data-location-status]');
    const preview = panel.querySelector('[data-location-preview]');
    const result = panel.querySelector('[data-location-result]');
    let candidate = null;
    function done() {
        request.disabled = false;
        request.textContent = 'Use my location';
        panel.removeAttribute('aria-busy');
    }
    function apply() {
        if (!candidate) return;
        latitude.value = candidate.latitude;
        longitude.value = candidate.longitude;
        for (const input of [latitude, longitude]) {
            input.dispatchEvent(new Event('input', { bubbles: true }));
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }
        status.textContent = `Device coordinates filled. ${candidate.accuracy} Review and edit them before saving; your location may differ from the incident location.`;
        preview.hidden = true;
        candidate = null;
    }
    panel.querySelector('[data-location-apply]').addEventListener('click', apply);
    panel.querySelector('[data-location-cancel]').addEventListener('click', () => {
        candidate = null;
        preview.hidden = true;
        status.textContent = 'Entered coordinates kept. You can continue with manual entry.';
    });
    request.addEventListener('click', () => {
        preview.hidden = true;
        candidate = null;
        if (!window.isSecureContext) {
            status.textContent = 'Device location requires HTTPS. Enter latitude and longitude manually.';
            return;
        }
        if (!navigator.geolocation) {
            status.textContent = 'Device location is unavailable in this browser. Enter coordinates manually.';
            return;
        }
        const original = [latitude.value, longitude.value];
        request.disabled = true;
        request.textContent = 'Getting location…';
        panel.setAttribute('aria-busy', 'true');
        status.textContent = 'Waiting for device location. You can continue entering coordinates manually.';
        const failed = error => {
            done();
            const messages = {
                1: 'Location permission was denied. Enter coordinates manually or allow location for this site and try again.',
                2: 'Your device could not determine its location. Enter coordinates manually or try again.',
                3: 'The location request timed out. Enter coordinates manually or try again.'
            };
            status.textContent = messages[error?.code] || 'Device location is unavailable. Enter coordinates manually.';
        };
        try {
            navigator.geolocation.getCurrentPosition(position => {
                done();
                const coords = position.coords;
                if (!Number.isFinite(coords.latitude) || !Number.isFinite(coords.longitude) || Math.abs(coords.latitude) > 90 || Math.abs(coords.longitude) > 180) {
                    status.textContent = 'The device returned invalid coordinates. Existing entries were kept; enter coordinates manually.';
                    return;
                }
                candidate = {
                    latitude: coords.latitude.toFixed(7),
                    longitude: coords.longitude.toFixed(7),
                    accuracy: Number.isFinite(coords.accuracy) && coords.accuracy >= 0 ? `Reported accuracy: approximately ±${Math.ceil(coords.accuracy)} m.` : 'Location accuracy was not reported.'
                };
                if (original.some(value => value !== '') || latitude.value !== original[0] || longitude.value !== original[1]) {
                    result.textContent = `Device location: ${candidate.latitude}, ${candidate.longitude}. ${candidate.accuracy} Your entered coordinates have not been replaced.`;
                    preview.hidden = false;
                    status.textContent = 'Review the device location. Use these coordinates only if they identify the incident.';
                } else {
                    apply();
                }
            }, failed, { enableHighAccuracy: true, timeout: 12000, maximumAge: 0 });
        } catch (_) {
            failed(null);
        }
    });
})();
