// Keep every option with its field through remove, insert and drag operations.
(() => {
  'use strict';

  function bind(root) {
    if (root.dataset.bredcBound) return;
    root.dataset.bredcBound = '1';

    function renumber() {
      root.querySelectorAll('select[name$="[field_id]"]').forEach((field, index) => {
        const row = field.closest('.subform-repeatable-group');
        if (!row) return;
        const group = 'display_fields' + index;
        row.dataset.group = group;
        const rename = text => text.replace(/display_fields\d+(?=__|\])/, group);
        row.querySelectorAll('[name], [id], label[for], [aria-describedby], [aria-labelledby]').forEach(el => {
          for (const attr of ['name', 'id', 'for', 'aria-describedby', 'aria-labelledby']) {
            const before = el.getAttribute(attr);
            if (before && rename(before) !== before) el.setAttribute(attr, rename(before));
          }
        });

        if (!row.querySelector('details.bredc-options')) {
          const controls = [...row.querySelectorAll('.control-group')].filter(el => !el.contains(field));
          if (!controls.length) return;
          const details = document.createElement('details');
          details.className = 'bredc-options mb-3';
          const summary = document.createElement('summary');
          summary.className = 'mb-2 fw-semibold';
          summary.textContent = root.dataset.bredcRows;
          details.append(summary, ...controls);
          row.append(details);
        }
      });
    }

    new MutationObserver(renumber).observe(root, { childList: true, subtree: true });
    root.closest('form')?.addEventListener('submit', renumber, true);
    renumber();
  }

  document.querySelectorAll('[data-bredc-rows]').forEach(bind);
})();
