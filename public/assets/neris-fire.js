(() => {
  'use strict';
  const update = () => {
    const kind = document.querySelector('[name="fire_location_type"]:checked')?.value || '';
    document.getElementById('fire-structure-fields').hidden = kind !== 'STRUCTURE';
    document.getElementById('fire-outside-fields').hidden = kind !== 'OUTSIDE';
  };
  document.querySelectorAll('[name="fire_location_type"]').forEach(input => input.addEventListener('change', update));
  update();
  document.querySelectorAll('[data-fire-exclusive]').forEach(group => {
    group.addEventListener('change', event => {
      if (!event.target.matches('input[type="checkbox"]') || !event.target.checked) return;
      group.querySelectorAll('input[type="checkbox"]').forEach(input => {
        if (input !== event.target && (event.target.value === 'NONE' || input.value === 'NONE')) input.checked = false;
      });
    });
  });
})();
