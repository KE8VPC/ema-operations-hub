'use strict';
const hazardCounters = {};
for (const kind of ['electric','powergen']) {
 hazardCounters[kind] = document.querySelector(`[data-hazard-list="${kind}"]`)?.querySelectorAll('[data-hazard-row]').length ?? 0;
}
function refreshHazards() {
 for (const kind of ['electric','powergen']) {
  const list = document.querySelector(`[data-hazard-list="${kind}"]`);
  list?.querySelectorAll('[data-hazard-row]').forEach((row, index) => {
   row.querySelector('[data-row-number]').textContent = String(index + 1);
   if (kind === 'electric') row.querySelector('[data-electric-crash]').hidden = !row.querySelector('[data-electric-type]').value.startsWith('ELECTRIC_VEHICLE||');
   else row.querySelector('[data-pv-details]').hidden = row.querySelector('[data-powergen-type]').value !== 'PHOTOVOLTAICS';
  });
  const add = document.querySelector(`[data-add-hazard="${kind}"]`);
  if (add) add.disabled = list.querySelectorAll('[data-hazard-row]').length >= 25;
 }
 const csst = document.querySelector('[data-csst-details]');
 if (csst) csst.hidden = document.querySelector('#csst-status').value !== 'present';
 const oxygen = document.querySelector('[data-oxygen-details]');
 if (oxygen) oxygen.hidden = document.querySelector('#oxygen-presence').value !== 'PRESENT';
}
document.addEventListener('click', event => {
 const add = event.target.closest('[data-add-hazard]');
 if (add && !add.disabled) {
  const kind = add.dataset.addHazard;
  if (!['electric','powergen'].includes(kind)) return;
  const template = document.querySelector(`#${kind}-hazard-template`);
  document.querySelector(`[data-hazard-list="${kind}"]`).insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(hazardCounters[kind]++)));
  document.querySelector(`#${kind}-status`).value = 'entries';refreshHazards();
 }
 const remove = event.target.closest('[data-remove-hazard]');
 if (remove && !remove.closest('fieldset[disabled]')) { remove.closest('[data-hazard-row]').remove();refreshHazards(); }
});
document.addEventListener('change', event => { if (event.target.matches('[data-electric-type],[data-powergen-type],#csst-status,#oxygen-presence')) refreshHazards(); });
refreshHazards();
