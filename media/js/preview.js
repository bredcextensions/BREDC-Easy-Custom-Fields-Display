(() => {
  'use strict';
  const presets = {
    plum: ['#faf5ff', '#6b21a8', '#3b185c', '#d8b4fe', '#9333ea'],
    sand: ['#fff7e6', '#854d0e', '#422006', '#f3cc87', '#a16207'],
    slate: ['#152c32', '#99f6e4', '#ecfeff', '#376067', '#5eead4'],

    paper: ['#fff','#334155','#182235','#d7dde5','#475569'],
    ocean: ['#eff7ff','#075985','#102a43','#a8cee9','#0369a1'],
    forest: ['#edf8f2','#116149','#16352b','#afd8c3','#127356'],
    midnight: ['#172338','#93c5fd','#f1f5f9','#435471','#fbbf24'],
  };
  const icons = { info:'ⓘ', star:'★', tag:'🏷', check:'✓', video:'▶', link:'↗', calendar:'📅' };
  const pixels = (v, fallback = '') => /^\d+$/.test(v) ? v + 'px' : fallback;
  const make = (text = '') => {
    const el = document.createElement('div');
    el.textContent = text;
    return el;
  };
  // Keep free-form positioning, URLs and external assets outside the admin preview.
  function declarations(el, css) {
    for (const part of (css || '').split(';')) {
      const [name, value] = part.split(':').map(s => s.trim());
      if (/^(color|background-color|border(-[a-z]+)?|padding(-[a-z]+)?|margin(-[a-z]+)?|font-(weight|size|style)|text-align|line-height|gap)$/.test(name)
          && value && /^[\w .#%,-]+$/.test(value)) el.style.setProperty(name, value);
    }
  }

  for (const root of document.querySelectorAll('[data-bredc-rows]')) {
    const form = root.closest('form');
    const panel = root.querySelector('#bredc-live');
    const open = root.querySelector('[data-bredc-open]');
    if (!panel || !form) continue;
    document.body.append(panel);
    const canvas = panel.querySelector('.bredc-canvas');
    const device = panel.querySelector('select');
    const param = key => form.elements.namedItem('jform[params][' + key + ']')?.value || '';
    const design = key => param('design_' + key);
    let queued = false;
    function schedule() {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => {
        queued = false;
        render();
      });
    }
    function render() {
      if (panel.hidden) return;
      const palette = presets[design('preset')];
      const mode = param('presentation');
      const grid = ['grid','cards'].includes(mode);
      const count = Number(design(device.value)) || (device.value === 'mobile' ? 1 : 2);
      const wrap = make();
      canvas.replaceChildren(wrap);
      Object.assign(wrap.style, {
        display: grid ? 'grid' : 'block', gridTemplateColumns: 'repeat(' + count + ', minmax(0,1fr))',
        gap: pixels(design('gap'), '1rem'), backgroundColor: design('background') || palette?.[0] || '',
        padding: pixels(design('padding'), palette ? '16px' : ''), margin: pixels(design('margin')),
        borderStyle: design('border_style') || (palette ? 'solid' : ''),
        borderWidth: pixels(design('border_width'), palette ? '1px' : ''),
        borderColor: design('border_color') || palette?.[3] || '',
        borderRadius: pixels(design('radius'), palette ? '10px' : ''),
      });
      for (const kind of ['padding','margin']) {
        for (const side of ['top','right','bottom','left']) {
          const v = pixels(design(kind + '_' + side));
          if (v) wrap.style.setProperty(kind + '-' + side, v);
        }
      }
      declarations(wrap, param('container_css'));
      const seen = new Set();
      let previousGroup;
      for (const row of root.querySelectorAll('.subform-repeatable-group')) {
        const field = row.querySelector('select[name$="[field_id]"]');
        if (!field || !Number(field.value) || seen.has(field.value)) continue;
        seen.add(field.value);
        const get = key => row.querySelector('[name$="[' + key + ']"]')?.value || '';
        if (get('row_status') === 'paused' || get('on_' + device.value) === 'hide') continue;
        const group = get('group_heading').trim();
        if (group && group !== previousGroup) {
          const title = make(group);
          title.style.cssText = 'grid-column:1/-1;font-weight:bold;font-size:1.2em';
          wrap.append(title);
        }
        previousGroup = group;
        const heading = get('section_title');
        const line = get('separator');
        if (heading || (line && line !== 'none')) {
          const section = make(heading);
          section.style.cssText = 'grid-column:1/-1;font-size:1.1em;font-weight:600;margin:.45rem 0';
          if (line && line !== 'none') section.style.borderTop = '1px ' + line;
          wrap.append(section);
        }
        const item = make();
        wrap.append(item);
        if (mode === 'cards') item.style.cssText = 'border:1px solid #ccc;border-radius:8px;padding:1rem';
        if (mode === 'table') item.style.cssText = 'border-bottom:1px solid #ccc;padding:.5rem';
        const across = ['table','horizontal'].includes(mode);
        item.style.display = 'flex';
        item.style.flexDirection = across ? 'row' : 'column';
        if (across) item.style.gap = '.8rem';
        const y = { top:'flex-start', middle:'center', bottom:'flex-end' }[get('align_y')];
        if (y) item.style[across ? 'alignItems' : 'justifyContent'] = y;
        if (grid) item.style.gridColumn = get('column_span') === 'full' ? '1/-1'
          : 'span ' + Math.min(count, Number(get('column_span')) || 1);
        if (get('edge') && get('edge') !== 'inherit') item.style.border = '1px ' + get('edge');
        if (get('edge_color')) item.style.borderColor = get('edge_color');
        if (get('edge_size')) item.style.borderWidth = pixels(get('edge_size'));
        if (get('edge_radius')) item.style.borderRadius = pixels(get('edge_radius'));
        if (get('field_bg')) item.style.backgroundColor = get('field_bg');
        const width = Number(get('width_percent'));
        if (width && mode !== 'table') {
          item.style.width = width + '%';
          if (get('align_x') === 'center') item.style.marginInline = 'auto';
          if (get('align_x') === 'end') item.style.marginInlineStart = 'auto';
        }
        declarations(item, get('row_css'));
        const show = get('label_mode') === 'show' || (get('label_mode') !== 'hide' && param('show_labels') !== '0');
        const label = make(get('custom_label') || field.selectedOptions[0]?.textContent.split(' — ')[0]);
        const value = make(get('prefix') + (get('preview_value') || root.dataset.sample) + get('suffix'));
        if (show) item.append(label);
        item.append(value);
        if (across) {
          label.style.flex = '0 1 ' + (mode === 'table' && width ? width : 40) + '%';
          value.style.flex = '1';
        }
        for (const [el, name, i] of [[label,'label',1],[value,'value',2]]) {
          el.style.color = design(name + '_color') || palette?.[i] || '';
          el.style.fontSize = pixels(design(name + '_size_' + device.value) || design(name + '_size'));
          el.style.fontWeight = design(name + '_weight') || (el === label && (palette || mode !== 'vertical') ? '600' : '');
          el.style.textAlign = design(name + '_align');
          declarations(el, param(name + '_css'));
          if (get('align_x') !== 'inherit' && get('align_x')) el.style.textAlign = get('align_x');
          declarations(el, get(name + '_css'));
        }
        if (icons[get('icon')]) {
          const icon = document.createElement('span');
          icon.textContent = icons[get('icon')];
          icon.style.color = design('icon_color') || palette?.[4] || '';
          icon.style.fontSize = pixels(design('icon_size_' + device.value) || design('icon_size'));
          const position = design('icon_position') || 'before_label';
          const target = show && position.endsWith('label') ? label : value;
          if (position.startsWith('before')) target.prepend(icon, ' ');
          else target.append(' ', icon);
        }
      }
      if (!wrap.childElementCount) wrap.textContent = root.dataset.empty;
    }
    function toggle(visible) {
      panel.hidden = !visible;
      open.setAttribute('aria-expanded', String(visible));
      render();
    }
    open.addEventListener('click', () => {toggle(panel.hidden); if (!panel.hidden) device.focus();});
    panel.querySelector('button').addEventListener('click', () => {toggle(false);open.focus();});
    panel.addEventListener('keydown',event=>{
      if (event.key === 'Escape') {
        toggle(false);
        open.focus();
      }
    });
    device.addEventListener('change', schedule);
    form.addEventListener('input', schedule);
    form.addEventListener('change', schedule);
    new MutationObserver(schedule).observe(root, {childList:true, subtree:true});
  }
})();
