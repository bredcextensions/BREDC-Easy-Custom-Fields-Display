(() => {
  'use strict';
  // Only presentation controls. Never copy a field, its content or its access rules.
  const keys = ['width_percent','column_span','align_x','align_y','field_bg','edge',
    'edge_color','edge_size','edge_radius','row_css','label_css','value_css','separator'];
  const control = (row, key) => row.querySelector('[name$="[' + key + ']"]');
  const capture = row => keys.map(key => control(row, key)?.value ?? '');
  function apply(row, values) {
    keys.forEach((key, i) => {
      const input = control(row, key);
      if (!input || input.value === values[i]) return;
      input.value = values[i];
      input.dispatchEvent(new Event('change', {bubbles:true}));
      const swatch = input.closest('.minicolors')?.querySelector('.minicolors-swatch-color');
      if (swatch) swatch.style.backgroundColor = input.value;
    });
  }
  for (const root of document.querySelectorAll('[data-bredc-rows]')) {
    const bar = root.querySelector('.bredc-manager');
    if (!bar) continue;
    const labels = bar.dataset;
    const search = bar.querySelector('input');
    const history = new WeakMap();
    let clipboard;
    const rows = () => [...root.querySelectorAll('.subform-repeatable-group')]
      .filter(row => control(row, 'field_id'));
    function actions(row) {
      const group = document.createElement('div');
      group.className = 'bredc-actions';
      for (const key of ['copy','paste','undo']) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-sm btn-outline-secondary';
        button.dataset.action = key;
        button.textContent = labels[key];
        group.append(button);
      }
      group.append(document.createElement('strong'));
      const first = row.querySelector('details');
      if (first) first.before(group);
      else row.append(group);
      return group;
    }
    let queued = false;
    function schedule() {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => {
        queued = false;
        refresh();
      });
    }
    function refresh() {
      const query = search.value.trim().toLowerCase();
      const seen = new Set();
      const list = rows();
      let visible = 0;
      for (const row of list) {
        const field = control(row, 'field_id');
        const text = [field.selectedOptions[0]?.text, control(row,'custom_label')?.value,
          control(row,'section_title')?.value, control(row,'group_heading')?.value].join(' ').toLowerCase();
        const hide = Boolean(Number(field.value)) && !text.includes(query);
        row.classList.toggle('bredc-filtered', hide);
        if (!hide) visible++;
        const group = row.querySelector('.bredc-actions') || actions(row);
        group.querySelector('[data-action="paste"]').disabled = !clipboard;
        group.querySelector('[data-action="undo"]').hidden = !history.has(row);
        const badge = group.querySelector('strong');
        const duplicate = Number(field.value) && seen.has(field.value);
        const status = duplicate ? labels.duplicate :
          control(row, 'row_status')?.value === 'paused' ? labels.paused : '';
        if (badge.textContent !== status) badge.textContent = status;
        seen.add(field.value);
      }
      const count = visible + ' / ' + list.length + (clipboard ? ' · ' + labels.copied : '');
      const output = bar.querySelector('small');
      if (output.textContent !== count) output.textContent = count;
    }
    search.addEventListener('input', schedule);
    search.addEventListener('keydown', event => {
      if (event.key === 'Enter') event.preventDefault();
    });
    root.addEventListener('change', schedule);
    root.addEventListener('click', event => {
      const button = event.target.closest('button');
      if (!button) return;
      if (bar.contains(button)) {
        for (const row of rows()) {
          if (!row.classList.contains('bredc-filtered')) {
            row.querySelectorAll('details.bredc-options').forEach(el => el.open = button.hasAttribute('data-expand'));
          }
        }
        return;
      }
      const row = button.closest('.subform-repeatable-group');
      if (!row || !button.closest('.bredc-actions')) return;
      switch (button.dataset.action) {
        case 'copy': clipboard = capture(row); break;
        case 'paste':
          if (clipboard) {
            history.set(row, capture(row));
            apply(row, clipboard);
          }
          break;
        case 'undo':
          if (history.has(row)) apply(row, history.get(row));
          history.delete(row);
      }
      refresh();
    });
    new MutationObserver(schedule).observe(root, {childList:true, subtree:true});
    refresh();
  }
})();
