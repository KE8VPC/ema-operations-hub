(() => {
  'use strict';
  const root = document.getElementById('neris-actions');
  if (!root) return;
  const data = JSON.parse(document.getElementById('neris-actions-data').textContent);
  const byCode = new Map(data.catalog.map(action => [action.code, action]));
  const currentTypes = new Set(data.currentTypes);
  const selected = new Set([...root.querySelectorAll('input[name="response_actions[]"]')].map(input => input.value));
  const get = id => document.getElementById(id);
  const picker = get('neris-action-picker');
  const decision = () => root.querySelector('[name="action_status"]:checked')?.value || '';
  const message = text => { get('neris-action-status').textContent = text; };
  const lookup = code => byCode.get(code) || { code, short: code, category: 'Previous value — review and remove' };
  const matches = term => {
    const words = term.trim().toLowerCase().split(/\s+/).filter(Boolean);
    return data.catalog.filter(action => words.every(word => (action.label + ' ' + action.code).toLowerCase().includes(word)));
  };
  function syncDecision() {
    const value = decision();
    get('neris-actions-taken-panel').hidden = value !== 'taken';
    get('neris-no-action-panel').hidden = value !== 'none';
    get('neris-no-action-panel').disabled = value !== 'none';
    get('neris-actions-unknown-panel').hidden = value !== '';
    get('neris-actions-retained-note').hidden = value === 'taken' || !selected.size;
    for (const input of get('neris-action-inputs').querySelectorAll('input')) input.disabled = value !== 'taken';
  }
  function renderSelected() {
    get('neris-action-selected').replaceChildren();
    get('neris-action-inputs').replaceChildren();
    for (const code of selected) {
      const action = lookup(code), li = document.createElement('li'), text = document.createElement('div');
      const label = document.createElement('span'), category = document.createElement('small'), remove = document.createElement('button');
      label.textContent = action.short; category.textContent = action.category; text.append(label, category);
      remove.type = 'button'; remove.className = 'btn btn-sm btn-outline-secondary'; remove.textContent = 'Remove';
      remove.setAttribute('aria-label', 'Remove ' + action.short);
      remove.addEventListener('click', () => { selected.delete(code); renderSelected(); renderSuggestions(); renderResults(); message(action.short + ' removed. Save draft to keep this change.'); });
      li.append(text, remove); get('neris-action-selected').append(li);
      const input = document.createElement('input'); input.type = 'hidden'; input.name = 'response_actions[]'; input.value = code;
      get('neris-action-inputs').append(input);
    }
    get('neris-action-empty').hidden = selected.size > 0;
    get('neris-action-count').textContent = selected.size + ' selected';
    get('neris-action-picker-count').textContent = selected.size + ' selected';
    syncDecision();
  }
  function suggestionCodes() {
    const codes = [...document.querySelectorAll('.neris-type-select')].map(select => select.value).filter(code => currentTypes.has(code));
    const lists = codes.map(code => data.rules.find(rule => rule.prefix && code.startsWith(rule.prefix))?.actions || []);
    if (!codes.length) lists.push(data.rules.find(rule => rule.prefix === '').actions);
    const result = []; const seen = new Set();
    for (let index = 0; index < Math.max(0, ...lists.map(list => list.length)); index++) {
      for (const list of lists) {
        const code = list[index];
        if (code && byCode.has(code) && !seen.has(code)) { seen.add(code); result.push(code); }
        if (result.length === 8) return { codes: result, basedOnTypes: codes.length > 0 };
      }
    }
    return { codes: result, basedOnTypes: codes.length > 0 };
  }
  function renderSuggestions() {
    get('neris-action-suggestions').replaceChildren();
    const suggestions = suggestionCodes();
    get('neris-action-suggestion-note').textContent = suggestions.basedOnTypes
      ? 'Based on the final reporting types currently selected above. Choose only what was actually done.'
      : 'General shortcuts. Select final reporting types above for more relevant suggestions.';
    for (const code of suggestions.codes) {
      const action = byCode.get(code), button = document.createElement('button');
      button.type = 'button'; button.className = 'btn btn-outline-secondary';
      button.textContent = action.short + (selected.has(code) ? ' ✓' : ''); button.disabled = selected.has(code);
      button.dataset.actionCode = code;
      button.addEventListener('click', () => add(code)); get('neris-action-suggestions').append(button);
    }
  }
  function add(code) {
    if (selected.has(code)) return;
    selected.add(code); renderSelected(); renderSuggestions(); renderResults();
    message(lookup(code).short + ' added. Save draft to keep this change.');
  }
  function renderResults() {
    const query = get('neris-action-search').value.trim();
    const results = get('neris-action-results'); results.replaceChildren(); results.hidden = !query;
    if (!query) return;
    const found = matches(query).filter(action => !selected.has(action.code));
    for (const action of found.slice(0, 6)) {
      const button = document.createElement('button'), label = document.createElement('span'), category = document.createElement('small');
      button.type = 'button'; button.className = 'neris-action-result'; label.textContent = action.short; category.textContent = action.category;
      button.append(label, category); button.addEventListener('click', () => add(action.code)); results.append(button);
    }
    if (!found.length) { const p = document.createElement('p'); p.className = 'small text-secondary m-3'; p.textContent = 'No additional matching actions. Try another name or open All actions.'; results.append(p); }
    if (found.length > 6) { const button = document.createElement('button'); button.type = 'button'; button.className = 'neris-action-result'; button.textContent = 'See all ' + found.length + ' matches'; button.addEventListener('click', () => openPicker(query)); results.append(button); }
  }
  function renderCatalog() {
    const catalog = get('neris-action-catalog'); catalog.replaceChildren();
    const found = matches(get('neris-action-picker-search').value);
    for (const action of found) {
      const label = document.createElement('label'), input = document.createElement('input'), text = document.createElement('span');
      label.className = 'neris-picker-option'; input.type = 'checkbox'; input.checked = selected.has(action.code); input.dataset.actionCode = action.code;
      text.textContent = action.label;
      input.addEventListener('change', () => { input.checked ? selected.add(action.code) : selected.delete(action.code); renderSelected(); renderSuggestions(); renderResults(); message('Action selections changed. Save draft to keep your changes.'); });
      label.append(input, text); catalog.append(label);
    }
    if (!found.length) { const p = document.createElement('p'); p.className = 'text-secondary'; p.textContent = 'No matching actions. Try a different word.'; catalog.append(p); }
  }
  function openPicker(query = '') {
    get('neris-action-picker-search').value = query; renderCatalog(); picker.showModal(); get('neris-action-picker-search').focus();
  }
  function closePicker() { picker.close(); get('neris-all-actions').focus(); }
  get('neris-action-search').addEventListener('input', renderResults);
  get('neris-action-search').addEventListener('keydown', event => { if (event.key === 'Enter') { event.preventDefault(); get('neris-action-results').querySelector('button')?.click(); } });
  get('neris-action-picker-search').addEventListener('input', renderCatalog);
  get('neris-all-actions').addEventListener('click', () => openPicker());
  get('neris-action-picker-close').addEventListener('click', closePicker);
  get('neris-action-picker-done').addEventListener('click', closePicker);
  picker.addEventListener('keydown', event => { if (event.key === 'Escape') { event.preventDefault(); closePicker(); } else if (event.key === 'Enter' && event.target.matches('input')) event.preventDefault(); });
  for (const radio of root.querySelectorAll('[name="action_status"]')) radio.addEventListener('change', () => { syncDecision(); message(''); });
  const types = document.getElementById('neris-types');
  types?.addEventListener('change', renderSuggestions);
  types?.addEventListener('click', event => { if (event.target.closest('#neris-use-suggestion')) renderSuggestions(); });
  renderSelected(); renderSuggestions();
})();
