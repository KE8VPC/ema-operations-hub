'use strict';
function refreshProtection() {
 document.querySelectorAll('.protection-choice').forEach(group => {
  const select = Array.from(group.children).find(el => el.tagName === 'LABEL')?.querySelector('[data-protection-select]');
  if (!select) return;
  Array.from(group.children).filter(el => el.hasAttribute('data-protection-branch')).forEach(branch => {
   branch.hidden = branch.dataset.protectionBranch !== select.value;
   branch.querySelectorAll('input,select,textarea').forEach(field => { field.disabled = !!field.closest('[hidden]') || !!field.closest('fieldset[disabled]'); });
  });
 });
}
document.addEventListener('change', event => { if (event.target.matches('[data-protection-select]')) refreshProtection(); });
refreshProtection();
