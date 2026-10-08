'use strict';
const exposureList = document.querySelector('[data-exposure-list]');
const exposureTemplate = document.querySelector('#exposure-entry-template');
let exposureIndex = exposureList?.querySelectorAll('[data-exposure-entry]').length ?? 0;
function refreshExposures() {
 exposureList?.querySelectorAll('[data-exposure-entry]').forEach((row, index) => {
  row.querySelector('[data-exposure-number]').textContent = String(index + 1);
  row.querySelector('[data-external-only]').hidden = row.querySelector('[data-exposure-type]').value !== 'EXTERNAL_EXPOSURE';
  row.querySelector('[data-intended-use]').hidden = row.querySelector('[data-location-in-use]').value !== 'yes';
 });
 const add = document.querySelector('[data-add-exposure]');
 if (add) add.disabled = exposureList.querySelectorAll('[data-exposure-entry]').length >= 25;
}
document.addEventListener('click', event => {
 const add = event.target.closest('[data-add-exposure]');
 if (add && !add.disabled && exposureTemplate) {
  exposureList.insertAdjacentHTML('beforeend', exposureTemplate.innerHTML.replaceAll('__INDEX__', String(exposureIndex++)));
  document.querySelector('#exposure-status').value = 'entries';refreshExposures();
 }
 const remove = event.target.closest('[data-remove-exposure]');
 if (remove && !remove.closest('fieldset[disabled]')) { remove.closest('[data-exposure-entry]').remove();refreshExposures(); }
});
document.addEventListener('change', event => { if (event.target.matches('[data-exposure-type],[data-location-in-use]')) refreshExposures(); });
refreshExposures();
