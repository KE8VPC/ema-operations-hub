(() => {
    'use strict';
    const form = document.querySelector('[data-application-update]');
    if (!form) return;
    const status = form.querySelector('[data-update-status]');
    const button = form.querySelector('button');
    const spinner = form.querySelector('[data-update-spinner]');
    let busy = false;
    let needsReview = false;
    async function advance() {
        if (busy) return;
        if (needsReview) { location.reload(); return; }
        busy = true; button.hidden = true; button.disabled = true;
        spinner.hidden = false; form.setAttribute('aria-busy', 'true');
        try {
          while (true) {
            const response = await fetch(form.action, {method:'POST', body:new FormData(form), credentials:'same-origin', headers:{Accept:'application/json'}});
            const result = await response.json();
            if (!response.ok || result.error) throw new Error(result.error || 'Update stopped. Refresh to review its status.');
            status.textContent = `${result.phase}: ${result.files}/${result.total} files; ${result.migrations} database updates finished.`;
            if (result.phase === 'complete') { location.reload(); return; }
            if (!['backup','copy','migrate','health'].includes(result.phase)) throw new Error('Update needs review. Refresh the page.');
            await new Promise(resolve => setTimeout(resolve, 250));
          }
        } catch (error) {
            status.textContent = `${error.message} No automatic retry was made. Refresh to inspect the recorded state.`;
            needsReview = true; busy = false;
            spinner.hidden = true; form.setAttribute('aria-busy', 'false');
            button.textContent = 'Review update status'; button.disabled = false; button.hidden = false;
        }
    }
    form.addEventListener('submit', event => {event.preventDefault(); advance();});
    advance();
})();
