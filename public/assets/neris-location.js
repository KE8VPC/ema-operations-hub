(() => {
  'use strict';
  const panel = document.getElementById('dispatch-location-fields');
  const choices = document.querySelectorAll('[name="dispatch_location_mode"]');
  const update = () => { panel.hidden = document.querySelector('[name="dispatch_location_mode"]:checked')?.value !== 'separate'; };
  choices.forEach(choice => choice.addEventListener('change', update));
  update();
  document.getElementById('use-incident-point')?.addEventListener('click', event => {
    const button = event.currentTarget;
    document.getElementById('incident-latitude').value = button.dataset.latitude;
    document.getElementById('incident-longitude').value = button.dataset.longitude;
  });
})();
