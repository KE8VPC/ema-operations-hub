(() => {
    'use strict';
    const form = document.querySelector('[data-application-update]');
    if (!form) return;
    const status = form.querySelector('[data-update-status]');
    const button = form.querySelector('button');
    const spinner = form.querySelector('[data-update-spinner]');
    const heading = form.closest('section').querySelector('[data-update-heading]');
    const migrationTotal = Number(form.dataset.updateTotalMigrations);
    const stages = {
        backup: ['Creating backups', 'Creating and verifying the required database and site-file backups.'],
        copy: ['Installing files', 'Installing the approved application files.'],
        migrate: ['Applying database updates', migrationTotal === 0 ? 'No database updates are included. Preparing final verification.' : 'Applying the approved database updates.'],
        health: ['Verifying installation', 'Verifying installed files, database updates and the sign-in page.'],
        complete: ['Update complete', 'Installation verified. Loading the completed update.']
    };
    function showStage(phase, result) {
        const stage = stages[phase];
        if (!stage) throw new Error('The update needs review.');
        heading.textContent = stage[0];
        status.textContent = phase === 'copy' && result
            ? `Installing files: ${result.files} of ${result.total} processed.`
            : phase === 'migrate' && result && migrationTotal > 0
                ? `Database updates: ${result.migrations} of ${migrationTotal} completed.`
                : stage[1];
    }
    let busy = false;
    let needsReview = false;
    async function advance() {
        if (busy) return;
        if (needsReview) { location.reload(); return; }
        busy = true; button.hidden = true; button.disabled = true;
        spinner.hidden = false; form.setAttribute('aria-busy', 'true');
        try {
            showStage(form.dataset.updatePhase);
            while (true) {
                let response;
                try {
                    response = await fetch(form.action, {method:'POST', body:new FormData(form), credentials:'same-origin', headers:{Accept:'application/json'}});
                } catch {
                    throw new Error('The connection was interrupted. The server may still be working.');
                }
                if ([401,403].includes(response.status)) throw new Error('Administrator verification is needed. Review the update status to sign in or approve resuming.');
                if (response.status === 419) throw new Error('This page has expired. Review the update status to refresh it.');
                let result;
                try { result = await response.json(); }
                catch { throw new Error('The server did not return an update status. It may still be working.'); }
                if (!response.ok || result?.error) throw new Error(result?.error || 'The update stopped.');
                if (!result || ![result.files,result.total,result.migrations].every(value => Number.isSafeInteger(value) && value >= 0)
                    || result.files > result.total || result.migrations > migrationTotal) throw new Error('The server returned an unexpected update status.');
                showStage(result.phase, result);
                if (result.phase === 'complete') { location.reload(); return; }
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
