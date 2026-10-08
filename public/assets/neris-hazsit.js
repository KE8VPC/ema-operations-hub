'use strict';
const materialList = document.querySelector('[data-material-list]');
const materialTemplate = document.querySelector('#hazsit-material-template');
let materialIndex = materialList?.querySelectorAll('[data-hazsit-material]').length ?? 0;
function refreshMaterials() {
 materialList?.querySelectorAll('[data-hazsit-material]').forEach((row, idx) => {
  row.querySelector('[data-material-number]').textContent = String(idx + 1);
  row.querySelector('[data-release-detail]').hidden = row.querySelector('[data-release-choice]').value !== 'yes';
 });
 const add = document.querySelector('[data-add-material]');
 if (add) add.disabled = materialList.querySelectorAll('[data-hazsit-material]').length >= 25;
}
document.addEventListener('click', event => {
 const add = event.target.closest('[data-add-material]');
 if (add && !add.disabled && materialTemplate) {
  materialList.insertAdjacentHTML('beforeend', materialTemplate.innerHTML.replaceAll('__INDEX__', String(materialIndex++)));
  refreshMaterials();
 }
 const remove = event.target.closest('[data-remove-material]');
 if (remove && !remove.closest('fieldset[disabled]')) {
  remove.closest('[data-hazsit-material]').remove();refreshMaterials();
 }
});
document.addEventListener('change', event => { if (event.target.matches('[data-release-choice]')) refreshMaterials(); });
refreshMaterials();
