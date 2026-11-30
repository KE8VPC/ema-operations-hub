(() => {
    'use strict';
    const controls = document.querySelector('[data-report-link]');
    if (!controls) return;
    const button = controls.querySelector('[data-copy-report-link]');
    const status = controls.querySelector('[data-report-link-status]');
    const fallback = controls.querySelector('[data-report-link-fallback]');
    const input = fallback.querySelector('input');
    // Use the rendered form, not arbitrary URL parameters or unsaved edits.
    const form = document.querySelector('form[id$="-report-filters"]');
    if (!form) { controls.hidden = true; return; }
    const initial = Array.from(new FormData(form).entries());
    button.addEventListener('click', async () => {
        const url = new URL(form.action, location.href);
        url.search = '';
        url.hash = '';
        initial.forEach(([name, value]) => {
            if (typeof value === 'string') url.searchParams.append(name, value);
        });
        // Chart selection changes the presentation of the current result immediately.
        const chart = form.querySelector('[name="chart_style"]');
        if (chart) url.searchParams.set('chart_style', chart.value);
        button.disabled = true;
        try {
            await navigator.clipboard.writeText(url.href);
            fallback.hidden = true;
            status.textContent = 'Report link copied. Sign-in and report permissions are still required.';
        } catch (error) {
            input.value = url.href;
            fallback.hidden = false;
            input.focus();
            input.select();
            status.textContent = 'Select and copy the link below.';
        } finally {
            button.disabled = false;
        }
    });
})();
