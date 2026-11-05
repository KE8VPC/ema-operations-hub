(() => {
    'use strict';
    const form = document.querySelector('[data-update-queue]');
    if (!form) return;
    const status = form.querySelector('[data-queue-status]');
    const review = form.querySelector('[data-queue-review]');
    const count = Number(form.dataset.queueCount);
    const labels = {backup:'Creating backups',copy:'Installing files',migrate:'Applying database updates',health:'Verifying installation',complete:'Completed'};
    let busy = false;
    const advance = async () => {
        if (busy) return;
        busy = true;
        form.setAttribute('aria-busy', 'true');
        try {
            while (true) {
                const response = await fetch(form.action, {method:'POST', body:new FormData(form), credentials:'same-origin', headers:{Accept:'application/json'}});
                if ([401,403,419].includes(response.status)) throw new Error('Refresh and approve resuming this sequence.');
                let result;
                try {result = await response.json();} catch {throw new Error('The server did not return an update status. It may still be working.');}
                if (!response.ok || result?.error) throw new Error(result?.error || 'The sequence stopped.');
                if (!result || !['running','next','complete'].includes(result.phase) || result.count !== count
                    || ![result.index,result.files,result.total].every(value=>Number.isSafeInteger(value)&&value>=0)
                    || result.index > count || result.files > result.total) throw new Error('Unexpected queue status.');
                status.textContent = result.phase === 'next' || result.phase === 'complete'
                    ? `Completed ${result.index} of ${count} updates.`
                    : `Update ${result.index+1} of ${count}: ${labels[result.release_phase] || 'Working'}. Files ${result.files} of ${result.total}.`;
                // A fresh request boots the newly installed code/modules before the next release.
                if (result.phase === 'next' || result.phase === 'complete') {location.reload();return;}
                await new Promise(resolve=>setTimeout(resolve,250));
            }
        } catch (error) {
            status.textContent = `${error.message} No automatic retry was made. Review the recorded state before continuing.`;
            form.setAttribute('aria-busy','false');review.hidden = false;
        }
    };
    review.addEventListener('click',()=>location.reload());
    form.addEventListener('submit',event=>{event.preventDefault();advance();});
    advance();
})();
