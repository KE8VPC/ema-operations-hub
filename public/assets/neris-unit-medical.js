'use strict';
const unitMedicalList = document.querySelector('[data-unit-medical-list]');
const unitMedicalTemplate = document.querySelector('#unit-medical-template');
let unitMedicalIndex = unitMedicalList?.querySelectorAll('[data-unit-medical-row]').length ?? 0;
function refreshUnitMedical() {
 unitMedicalList?.querySelectorAll('[data-unit-medical-row]').forEach((row, index) => { row.querySelector('[data-unit-medical-number]').textContent = String(index + 1); });
 const add = document.querySelector('[data-add-unit-medical]');
 if (add) add.disabled = unitMedicalList.querySelectorAll('[data-unit-medical-row]').length >= 25;
}
document.addEventListener('click', event => {
 const add = event.target.closest('[data-add-unit-medical]');
 if (add && !add.disabled && unitMedicalTemplate) {
  unitMedicalList.insertAdjacentHTML('beforeend', unitMedicalTemplate.innerHTML.replaceAll('__INDEX__', String(unitMedicalIndex++)));
  document.querySelector('#unit-medical-status').value = 'entries';refreshUnitMedical();
 }
 const remove = event.target.closest('[data-remove-unit-medical]');
 if (remove && !remove.closest('fieldset[disabled]')) { remove.closest('[data-unit-medical-row]').remove();refreshUnitMedical(); }
});
refreshUnitMedical();
