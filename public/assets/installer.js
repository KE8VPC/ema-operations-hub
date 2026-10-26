(() => {
    'use strict';
    const choices = [...document.querySelectorAll('.extension-choice')];
    const byId = new Map(choices.map(choice => [choice.value, choice]));
    const dependencies = choice => (choice.dataset.dependencies || '').split(',').filter(Boolean);
    const select = (choice, seen = new Set()) => {
        if (seen.has(choice.value)) return;
        seen.add(choice.value);
        if (!choice.disabled) choice.checked = true;
        dependencies(choice).forEach(id => {
            const dependency = byId.get(id);
            if (dependency) select(dependency, seen);
        });
    };
    choices.forEach(choice => choice.addEventListener('change', () => {
        if (choice.checked) select(choice);
        else {
            let changed;
            do {
                changed = false;
                choices.forEach(item => {
                    if (!item.disabled && item.checked && dependencies(item).some(id => !byId.get(id)?.checked)) {
                        item.checked = false;
                        changed = true;
                    }
                });
            } while (changed);
        }
    }));
    document.getElementById('select-all-extensions')?.addEventListener('click', () => {
        choices.filter(choice => !choice.disabled).forEach(choice => select(choice));
    });
    document.getElementById('custom-extensions')?.addEventListener('click', () => {
        choices.filter(choice => !choice.disabled).forEach(choice => { choice.checked = false; });
    });
})();
