(() => {
    'use strict';
    const viewer = document.querySelector('[data-radar-viewer]');
    if (!viewer) return;
    const expand = viewer.querySelector('[data-radar-expand]');
    const fullscreen = viewer.querySelector('[data-radar-fullscreen]');
    const expandedInput = viewer.querySelector('[data-radar-expanded]');
    const status = viewer.querySelector('[data-radar-status]');
    let inert = [];
    let oldOverflow = '';
    function resize() {
        if (viewer.classList.contains('is-expanded') || document.fullscreenElement === viewer) return;
        const height = window.visualViewport?.height || window.innerHeight;
        viewer.style.height = Math.max(360, height - viewer.getBoundingClientRect().top - 12) + 'px';
    }
    function setExpanded(value) {
        if (value === viewer.classList.contains('is-expanded')) return;
        viewer.classList.toggle('is-expanded', value);
        expand.textContent = value ? 'Restore view' : 'Expand radar';
        expand.setAttribute('aria-pressed', String(value));
        expandedInput.value = value ? '1' : '0';
        if (value) {
            oldOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            let node = viewer;
            while (node.parentElement) {
                for (const sibling of node.parentElement.children) if (sibling !== node) {
                    inert.push([sibling, sibling.inert]); sibling.inert = true;
                }
                node = node.parentElement;
                if (node === document.body) break;
            }
            expand.focus();
        } else {
            for (const [node, previous] of inert) node.inert = previous;
            inert = [];
            document.body.style.overflow = oldOverflow;
        }
        resize();
    }
    expand.hidden = false;
    expand.addEventListener('click', async () => {
        if (document.fullscreenElement === viewer) await document.exitFullscreen();
        setExpanded(!viewer.classList.contains('is-expanded'));
    });
    fullscreen.hidden = !viewer.requestFullscreen;
    fullscreen.addEventListener('click', async () => {
        try {
            if (document.fullscreenElement === viewer) await document.exitFullscreen();
            else { setExpanded(true); await viewer.requestFullscreen(); }
        } catch (_) { setExpanded(true); status.textContent = 'Browser full screen is unavailable. Expanded radar is active.'; }
    });
    document.addEventListener('fullscreenchange', () => {
        fullscreen.textContent = document.fullscreenElement === viewer ? 'Exit full screen' : 'Full screen';
        resize();
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !document.fullscreenElement) setExpanded(false);
    });
    window.addEventListener('resize', resize);
    window.visualViewport?.addEventListener('resize', resize);
    document.querySelector('.weather-radar > details')?.addEventListener('toggle', resize);
    if (new URL(window.location.href).searchParams.get('expanded') === '1') setExpanded(true);
    resize();
})();
