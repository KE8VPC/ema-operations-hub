(() => {
    'use strict';
    const badge = document.querySelector('[data-application-update-notice]');
    if (!badge) return;
    let running = false;
    let checkedAt = 0;
    const check = async () => {
        if (document.hidden || running || Date.now() - checkedAt < 60000) return;
        running = true;
        checkedAt = Date.now();
        const controller = new AbortController();
        const timeout = setTimeout(() => controller.abort(), 15000);
        try {
            const response = await fetch(badge.dataset.applicationUpdateNotice, {
                credentials: 'same-origin', cache: 'no-store',
                headers: {Accept: 'application/json'}, signal: controller.signal
            });
            if (!response.ok) throw new Error('Update status unavailable');
            const notice = await response.json();
            badge.textContent = Number.isSafeInteger(notice.count) && notice.count > 1 ? `${notice.count} updates available` : 'Update available';
            badge.hidden = notice.available !== true;
        } catch (_) {
            badge.hidden = true;
        } finally {
            clearTimeout(timeout);
            running = false;
        }
    };
    check();
    setInterval(check, 60000);
    document.addEventListener('visibilitychange', check);
})();
