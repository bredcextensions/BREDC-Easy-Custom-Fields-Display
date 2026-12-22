// Joomla can reuse a surviving index when a non-final row is removed.
(() => {
  'use strict';

  function bind(root) {
    if (root.dataset.bredcBound) return;
    root.dataset.bredcBound = '1';

    function renumber() {
      // Read live controls in visual order. Template contents remain untouched.
      const fields = root.querySelectorAll('select[name$="[field_id]"]');
      fields.forEach((field, index) => {
        const row = field.closest('.subform-repeatable-group');
        if (!row || !/\[display_fields\d+\]\[field_id\]$/.test(field.name)) return;
        const group = 'display_fields' + index;
        const oldId = field.id;
        const newId = oldId.replace(/display_fields\d+(?=__field_id$)/, group);
        field.name = field.name.replace(/display_fields\d+(?=\]\[field_id\]$)/, group);
        row.dataset.group = group;
        if (oldId && oldId !== newId) {
          field.id = newId;
          row.querySelectorAll('label[for]').forEach(label => {
            if (label.htmlFor === oldId) label.htmlFor = newId;
          });
        }
      });
    }

    new MutationObserver(renumber).observe(root, { childList: true, subtree: true });
    root.closest('form')?.addEventListener('submit', renumber, true);
    renumber();
  }

  document.querySelectorAll('[data-bredc-rows]').forEach(bind);
})();
