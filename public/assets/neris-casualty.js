'use strict';
const personList = document.querySelector('[data-person-list]');
const personTemplate = document.querySelector('#casualty-person-template');
let personIndex = personList?.querySelectorAll('[data-person-entry]').length ?? 0;
function refreshPeople() {
 personList?.querySelectorAll('[data-person-entry]').forEach((person, index) => {
  person.querySelector('[data-person-number]').textContent = String(index + 1);
  const role = person.querySelector('select[name$="[type]"]')?.value ?? '';
  person.querySelectorAll('[data-person-role]').forEach(el => { el.hidden = !!el.dataset.personRole && el.dataset.personRole !== role; });
  person.querySelectorAll('.protection-choice').forEach(group => {
   const select = Array.from(group.children).find(el => el.tagName === 'LABEL')?.querySelector('[data-protection-select]');
   if (!select) return;
   Array.from(group.children).filter(el => el.hasAttribute('data-protection-branch')).forEach(branch => { branch.hidden = branch.dataset.protectionBranch !== select.value; });
  });
  person.querySelectorAll('input,select,textarea').forEach(field => { field.disabled = !!field.closest('[hidden]') || !!field.closest('fieldset[disabled]'); });
 });
 const add = document.querySelector('[data-add-person]');
 if (add) add.disabled = personList.querySelectorAll('[data-person-entry]').length >= 25;
}
document.addEventListener('click', event => {
 const add = event.target.closest('[data-add-person]');
 if (add && !add.disabled && personTemplate) {
  personList.insertAdjacentHTML('beforeend', personTemplate.innerHTML.replaceAll('__INDEX__', String(personIndex++)));
  document.querySelector('#casualty-status').value = 'entries';refreshPeople();
 }
 const remove = event.target.closest('[data-remove-person]');
 if (remove && !remove.closest('fieldset[disabled]')) { remove.closest('[data-person-entry]').remove();refreshPeople(); }
});
document.addEventListener('change', event => { if (event.target.closest('[data-person-entry]')) refreshPeople(); });
refreshPeople();
