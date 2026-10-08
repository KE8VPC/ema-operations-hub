(() => {
  const section = document.getElementById('neris-response-details');
  if (!section) return;
  const limits = { units: 50, aid: 25 };
  const counters = {};
  for (const kind of Object.keys(limits)) {
    const list = section.querySelector(`[data-response-list="${kind}"]`);
    if (list) counters[kind] = list.children.length;
  }
  section.addEventListener('click', event => {
    const add = event.target.closest('[data-add-response]');
    const remove = event.target.closest('[data-remove-response]');
    if (add) {
      const kind = add.dataset.addResponse;
      const list = section.querySelector(`[data-response-list="${kind}"]`);
      if (list.children.length >= limits[kind]) {
        section.querySelector('#response-entry-status').textContent = `This draft supports up to ${limits[kind]} ${kind} entries.`;
        return;
      }
      const template = section.querySelector(`#response-template-${kind}`);
      const wrapper = document.createElement('div');
      wrapper.innerHTML = template.innerHTML.replaceAll('__INDEX__', String(counters[kind]++));
      list.append(wrapper.firstElementChild);
      list.lastElementChild.querySelector('input').focus();
      section.querySelector('#response-entry-status').textContent = 'Entry added. Save the draft to keep your changes.';
    } else if (remove) {
      remove.closest('.response-entry').remove();
      section.querySelector('#response-entry-status').textContent = 'Entry removed from this form. Save the draft to keep your changes.';
    }
  });
})();
