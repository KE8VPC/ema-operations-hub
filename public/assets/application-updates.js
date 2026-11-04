(() => {
    'use strict';
    const form = document.querySelector('[data-application-update]');
    if (!form) return;
    const status = form.querySelector('[data-update-status]');
    const button = form.querySelector('button');
    let busy = false;
    async function advance() {
        if (busy) return;
        busy = true; button.disabled = true;
        try {
            const response = await fetch(form.action, {method:'POST', body:new FormData(form), credentials:'same-origin', headers:{Accept:'application/json'}});
            const result = await response.json();
            if (!response.ok || result.error) throw new Error(result.error || 'Update stopped. Refresh to review its status.');
            status.textContent = `${result.phase}: ${result.files}/${result.total} files; ${result.migrations} database updates finished.`;
            if (result.phase === 'complete') { location.reload(); return; }
            if (!['backup','copy','migrate','health'].includes(result.phase)) throw new Error('Update needs review. Refresh the page.');
            busy = false; setTimeout(advance, 250);
        } catch (error) {
            status.textContent = `${error.message} No automatic retry was made. Refresh to inspect the recorded state.`;
            button.disabled = false; busy = false;
        }
    }
    form.addEventListener('submit', event => {event.preventDefault(); advance();});
    advance();
})();
