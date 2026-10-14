'use strict';
document.querySelectorAll('[data-wind-monitor]').forEach(element => {
 const grid = element.closest('.saw-grid');
 if (grid?.dataset.sawAutoRefresh !== '1') return;
 const content = element.querySelector('[data-wind-content]');
 const seconds = Math.max(15, Math.min(86400, Number(element.closest('[data-saw-tile]')?.dataset.refresh) || 60));
 let busy = false;
 setInterval(async () => {
  if (busy || document.hidden || !element.isConnected) return;
  busy = true;
  try {
   const response = await fetch(element.dataset.windUrl, {credentials: 'same-origin', cache: 'no-store'});
   if (!response.ok || response.redirected) throw new Error('Unavailable');
   content.innerHTML = await response.text();
  } catch {
   content.textContent = 'Wind readings are unavailable. Refresh the dashboard or review your workspace access.';
  } finally { busy = false; }
 }, seconds * 1000);
});
