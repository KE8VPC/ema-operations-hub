(() => {
    document.querySelectorAll('[data-saw-display]').forEach(display => {
        const grid = display.querySelector('.saw-grid');
        if (!grid) return;
        const densityButton = display.querySelector('[data-saw-density]');
        const fitButton = display.querySelector('[data-saw-fit]');
        const overflowNotice = display.querySelector('[data-saw-overflow]');
        const wallboard = display.classList.contains('saw-display-wallboard');
        const key = 'opshub:dashboard-display:' + location.pathname.replace(/\/wallboard\/?$/, '') + ':' + display.dataset.dashboardId + (wallboard ? ':wallboard' : ':page');
        let compact = true;
        let fit = wallboard;
        try {
            const saved = JSON.parse(localStorage.getItem(key));
            if (typeof saved?.compact === 'boolean') compact = saved.compact;
            if (typeof saved?.fit === 'boolean') fit = saved.fit;
        } catch { /* Storage may be unavailable; presentation still works. */ }

        const layout = () => {
            display.dataset.density = compact ? 'compact' : 'comfortable';
            densityButton?.setAttribute('aria-pressed', String(compact));
            fitButton?.setAttribute('aria-pressed', String(fit));
            const active = wallboard && fit && matchMedia('(min-width:651px)').matches;
            display.dataset.fitActive = active ? '1' : '0';
            grid.style.removeProperty('--saw-tile-height');
            if (overflowNotice) overflowNotice.hidden = true;
            if (!active) return;
            const count = grid.querySelectorAll(':scope > [data-saw-tile]').length;
            if (!count) return;
            const style = getComputedStyle(grid);
            const columns = style.gridTemplateColumns.split(' ').filter(Boolean).length;
            const rows = Math.ceil(count / Math.max(1, columns));
            const gap = parseFloat(style.rowGap) || 0;
            const viewport = window.visualViewport?.height || innerHeight;
            const available = Math.max(0, viewport - grid.getBoundingClientRect().top - scrollY - 10);
            const minimum = compact ? 144 : 208;
            const height = Math.max(minimum, Math.floor((available - gap * (rows - 1)) / rows));
            grid.style.setProperty('--saw-tile-height', height + 'px');
            if (overflowNotice) overflowNotice.hidden = height * rows + gap * (rows - 1) <= available;
            if (overflowNotice && !overflowNotice.hidden) {
                // The notice may wrap the toolbar; recalculate available height next frame.
                const corrected = Math.max(minimum, Math.floor((viewport - grid.getBoundingClientRect().top - scrollY - 10 - gap * (rows - 1)) / rows));
                grid.style.setProperty('--saw-tile-height', corrected + 'px');
            }
        };
        const save = () => {
            try { localStorage.setItem(key, JSON.stringify({compact, fit})); } catch {}
            layout();
        };
        densityButton?.addEventListener('click', () => { compact = !compact; save(); });
        fitButton?.addEventListener('click', () => { fit = !fit; save(); });
        let frame;
        const schedule = () => { cancelAnimationFrame(frame); frame = requestAnimationFrame(layout); };
        addEventListener('resize', schedule);
        window.visualViewport?.addEventListener('resize', schedule);
        addEventListener('load', schedule);
        document.fonts?.ready.then(schedule);
        layout();
    });
})();
