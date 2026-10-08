'use strict';
function refreshPrimaryUse() {
 const details = document.querySelector('[data-primary-use-details]');
 const intended = document.querySelector('[data-primary-intended]');
 if (details) details.hidden = document.querySelector('#primary-use-status').value !== 'recorded';
 if (intended) intended.hidden = document.querySelector('#primary-in-use').value !== 'yes';
}
document.addEventListener('change', event => { if (event.target.matches('#primary-use-status,#primary-in-use')) refreshPrimaryUse(); });
refreshPrimaryUse();
