// Settings are staged in the current form only. Joomla Save remains the commit point.
(() => {
  'use strict';
  const make = (tag, text, cls = '') => {
    const el = document.createElement(tag);
    el.className = cls;
    el.textContent = text;
    return el;
  };
  const button = (name, fn) => {
    const el = make('button', name, 'btn btn-sm btn-outline-secondary');
    el.type = 'button';
    el.addEventListener('click', fn);
    return el;
  };
  function confirmChange(message) {
    return new Promise(resolve => {
      const dialog = make('dialog','','bredc-confirm');
      dialog.setAttribute('aria-label',message);
      dialog.append(make('p',message),button('Cancel',()=>dialog.close('cancel')),
        button('Confirm',()=>dialog.close('yes')));
      dialog.addEventListener('close',()=>{dialog.remove(); resolve(dialog.returnValue === 'yes');},{once:true});
      document.body.append(dialog);
      dialog.showModal();
    });
  }
  const read = controls => Object.fromEntries([...controls].map(([k, el]) => [k, el.value]));
  const defaults = {
    "html_template": "",
    "row_status": "active",
    "preview_value": "",
    "custom_label": "",
    "label_mode": "inherit",
    "prefix": "",
    "suffix": "",
    "icon": "none",
    "empty_mode": "hide",
    "fallback": "",
    "row_class": "",
    "row_css": "",
    "label_css": "",
    "value_css": "",
    "value_format": "native",
    "decimals": "2",
    "notation": "dot",
    "currency": "USD",
    "date_order": "dmy",
    "link_target": "",
    "link_text": "",
    "link_style": "plain",
    "new_window": "no",
    "image_alt": "",
    "image_width": "",
    "image_height": "",
    "image_ratio": "auto",
    "image_fit": "cover",
    "image_load": "lazy",
    "on_mobile": "show",
    "on_tablet": "show",
    "on_desktop": "show",
    "match_rules": "all",
    "source_1": "0",
    "operator_1": "off",
    "expected_1": "",
    "source_2": "0",
    "operator_2": "off",
    "expected_2": "",
    "join_groups": "all",
    "match_second": "all",
    "source_3": "0",
    "operator_3": "off",
    "expected_3": "",
    "source_4": "0",
    "operator_4": "off",
    "expected_4": "",
    "group_heading": "",
    "group_display": "fixed",
    "section_title": "",
    "separator": "none",
    "width_percent": "auto",
    "column_span": "1",
    "align_x": "inherit",
    "align_y": "inherit",
    "field_bg": "",
    "edge": "inherit",
    "edge_color": "",
    "edge_size": "",
    "edge_radius": ""
};
  const additions = {"value_format": "native", "decimals": "2", "notation": "dot", "currency": "USD", "date_order": "dmy", "link_target": "", "link_text": "", "link_style": "plain", "new_window": "no", "image_alt": "", "image_width": "", "image_height": "", "image_ratio": "auto", "image_fit": "cover", "image_load": "lazy", "join_groups": "all", "match_second": "all", "source_3": "0", "operator_3": "off", "expected_3": "", "source_4": "0", "operator_4": "off", "expected_4": ""};
  const invalid = key => { throw Error('Invalid or unavailable setting: ' + key); };
  function plan(controls, data) {
    if (data && controls.has('html_template') && !Object.hasOwn(data,'html_template')) {
      data = {html_template:'',...data};
    }
    if (data && controls.has('value_format') && !Object.keys(additions).some(k => Object.hasOwn(data,k))) {
      data = {...additions,...data};
    }
    if (!data || typeof data !== 'object' || Array.isArray(data) || Object.keys(data).length !== controls.size) invalid('keys');
    return [...controls].map(([key, el]) => {
      const v = data[key];
      if (!Object.hasOwn(data,key) || typeof v !== 'string' || v.length > 50000 ||
          (el.maxLength > 0 && v.length > el.maxLength)) invalid(key);
      if (el.tagName === 'SELECT' && ![...el.options].some(o => o.value === v)) invalid(key);
      if (el.type === 'number' && v && (!/^\d+$/.test(v) || +v < +el.min || (el.max && +v > +el.max))) invalid(key);
      if (/(color|background|field_bg)$/.test(key) && v && !/^#(?:[a-f0-9]{3}|[a-f0-9]{6})$/i.test(v)) invalid(key);
      if (el.type === 'radio' && !['0','1'].includes(v)) invalid(key);
      return [el,v];
    });
  }
  function write(changes) {
    for (const [el,v] of changes) {
      if (el.type === 'radio') {
        if (el.value !== v) el.form.querySelector('[name="jform[params][show_labels]"][value="' + v + '"]').click();
        continue;
      }
      if (el.value === v) continue;
      el.value = v;
      if (el.closest('.minicolors') && window.jQuery?.fn?.minicolors) window.jQuery(el).minicolors('value',v);
      el.dispatchEvent(new Event('change',{bubbles:true}));
    }
  }
  function issues(data) {
    const seen = new Set(), warnings = [];
    let last;
    data.forEach((r,i) => {
      const warn = msg => warnings.push('Row ' + (i+1) + ' — ' + msg);
      if (!Number(r.field_id)) warn('Choose a field.');
      else if (seen.has(r.field_id)) warn('Duplicate field. Only the first row applies.');
      seen.add(r.field_id);
      if (r.group_heading && last?.group_heading === r.group_heading && last.group_display !== r.group_display)
        warn('Different group display modes. The first visible row wins.');
      if (!r.group_heading && r.group_display !== 'fixed') warn('Enter a group heading to enable folding.');
      last = r;
      if (r.html_template && (r.html_template.match(/\{value\}/gi) || []).length !== 1)
        warn('Include {value} exactly once in the HTML template.');
      if (r.row_status === 'paused') return;
      if (['mobile','tablet','desktop'].every(d => r['on_'+d] === 'hide')) warn('Hidden on every device.');
      if (r.value_format === 'image' && r.image_height && r.image_width && r.image_ratio !== 'auto')
        warn('Fixed width and height take priority over the image ratio.');
      if (r.empty_mode === 'fallback' && !r.fallback.trim()) warn('Fallback text is empty.');
      for (const n of [1,2,3,4]) {
        const op = r['operator_'+n], v = r['expected_'+n].trim();
        if (op === 'off') continue;
        if (!Number(r['source_'+n])) warn('Choose source field ' + n + '.');
        if (!['empty','filled'].includes(op) && !v) warn('Enter comparison ' + n + '.');
        else if (['lt','gt','lte','gte'].includes(op) && !Number.isFinite(Number(v))) warn('Comparison ' + n + ' must be numeric.');
      }
    });
    return warnings;
  }

  for (const root of document.querySelectorAll('[data-bredc-rows]')) {
    const form = root.closest('form');
    const bar = root.querySelector('.bredc-manager');
    const rows = () => [...root.querySelectorAll('.subform-repeatable-group')].map(row => {
      const map = new Map();
      for (const el of row.querySelectorAll('[name]')) {
        const key = el.name.match(/\[display_fields\d+\]\[(\w+)\]$/)?.[1];
        if (key && (key === 'field_id' || Object.hasOwn(defaults,key))) map.set(key,el);
      }
      return map;
    }).filter(map => map.has('field_id'));
    const globals = () => {
      const map = new Map();
      for (const el of form.elements) {
        const key = el.name?.match(/^jform\[params\]\[(design_\w+|presentation|show_labels|container_css|label_css|value_css)\]$/)?.[1];
        if (key && (el.type !== 'radio' || el.checked)) map.set(key,el);
      }
      return map;
    };
    const notice = make('div','','small mb-2');
    notice.setAttribute('role','status');
    const output = make('div','','small');
    output.setAttribute('role','status');
    const tools = make('details','','bredc-transfer mb-3');
    const line = make('div','','d-flex flex-wrap gap-2 my-2');
    const area = make('textarea','','form-control');
    area.placeholder = 'Export settings or paste trusted BREDC JSON here';
    area.setAttribute('aria-label','Settings JSON');
    area.rows = 5;
    const file = make('input','','form-control my-2');
    file.type = 'file';
    file.accept = '.json,application/json';
    file.setAttribute('aria-label','Load JSON file');
    file.addEventListener('change',async () => {
      const item = file.files[0];
      if (!item) return;
      area.value = '';
      if (item.size > 2000000) { output.textContent = 'File exceeds 2 MB.'; return; }
      area.value = await item.text();
      output.textContent = 'File loaded for review.';
    });
    const format = 'bredc-easy-fields/1';
    function exportData(map) {
      const data = map ? {format,template:read(map)} : {format,settings:read(globals()),rows:rows().map(read)};
      area.value = JSON.stringify(data,null,2);
      tools.open = true;
      output.textContent = map ? 'Field template ready. Choose Apply template on a target row.' : 'Settings ready for download.';
    }
    async function load(map) {
      try {
        if (area.value.length > 2000000) invalid('size');
        const data = JSON.parse(area.value);
        if (data?.format !== format) invalid('format');
        let changes;
        if (map) {
          changes = plan(map,data.template);
        } else {
          const targets = rows();
          if (!Array.isArray(data.rows) || data.rows.length !== targets.length)
            throw Error('Match the row count first. Required rows: ' + (data.rows?.length ?? 'unknown'));
          changes = [...plan(globals(),data.settings), ...targets.flatMap((target,i) => plan(target,data.rows[i]))];
        }
        if (!await confirmChange(map ? 'Apply template to this field?' : 'Replace current field rows and display settings?')) return;
        write(changes);
        output.textContent = 'Applied. Review the form and save to keep changes.';
        refresh();
      } catch (error) {
        tools.open = true;
        output.textContent = error.message;
      }
    }
    line.append(button('Export settings',()=>exportData()),button('Download JSON',()=>{
      if (!area.value.trim()) exportData();
      const link = document.createElement('a');
      link.href = URL.createObjectURL(new Blob([area.value],{type:'application/json'}));
      link.download = 'bredc-fields.json';
      link.click();
      setTimeout(()=>URL.revokeObjectURL(link.href),30000);
    }),button('Import settings',()=>load()));
    tools.append(make('summary','Settings & field templates','fw-semibold'),
      make('small','Use trusted JSON only. Match the row count before import. Joomla group selections, publishing and permissions stay unchanged.'),
      line,area,file,output);
    bar.before(tools,notice);
    // Let Joomla create each row, including its own field widgets and remove/move handlers.
    function pick(source) {
      const subform = root.querySelector('joomla-field-subform');
      const selector = 'select[name$="[field_id]"]';
      const list = subform.querySelector(selector) || subform.querySelector('template')?.content.querySelector(selector);
      const used = new Set(rows().map(map=>map.get('field_id').value));
      const dialog = make('dialog','','bredc-picker');
      const title = source ? 'Duplicate to another field' : 'Add multiple fields';
      dialog.setAttribute('aria-label',title);
      const search = make('input','','form-control');
      search.type = 'search';
      search.placeholder = 'Search available fields';
      search.setAttribute('aria-label',search.placeholder);
      const choices = make('div','','bredc-choices');
      for (const opt of list?.options || []) {
        if (!Number(opt.value) || used.has(opt.value) || opt.disabled) continue;
        const input = make('input','','form-check-input');
        input.type = source ? 'radio' : 'checkbox';
        input.name = 'field-choice';
        input.value = opt.value;
        const label = make('label',opt.text);
        label.prepend(input);
        choices.append(label);
      }
      if (!choices.childElementCount) choices.textContent = 'All available fields are already selected.';
      search.addEventListener('input',()=>{
        for (const label of choices.children) label.hidden = !label.textContent.toLowerCase().includes(search.value.toLowerCase());
      });
      const submit = button(source ? 'Duplicate field' : 'Add selected',()=>{
        const ids = [...choices.querySelectorAll('input:checked')].map(el=>el.value);
        if (!ids.length) return;
        const add = subform.querySelector(':scope > .btn-toolbar .group-add') || subform.querySelector('.group-add');
        const filter = bar.querySelector('input');
        filter.value = '';
        filter.dispatchEvent(new Event('input',{bubbles:true}));
        let added = 0, last;
        for (const id of ids) {
          const before = new Set(subform.querySelectorAll('.subform-repeatable-group'));
          add?.click();
          const row = [...subform.querySelectorAll('.subform-repeatable-group')].find(el=>!before.has(el));
          if (!row) break;
          const field = row.querySelector(selector);
          if (source) {
            const changes = [];
            for (const [key,el] of source) {
              const target = row.querySelector('[name$="['+key+']"]');
              if (target && key !== 'field_id') changes.push([target,el.value]);
            }
            write(changes);
          }
          write([[field,id]]);
          last = field;
          added++;
        }
        dialog.close();
        last?.focus();
        feedback.textContent = added + ' of ' + ids.length + ' fields added.' + (added < ids.length ? ' Check the row limit.' : '');
      });
      submit.disabled = true;
      choices.addEventListener('change',()=>{submit.disabled = !choices.querySelector('input:checked');});
      dialog.append(make('h3',title),search,choices,make('small','Already selected fields are excluded.'),
        make('div','','mb-2'),button('Cancel',()=>dialog.close()),submit);
      dialog.addEventListener('close',()=>dialog.remove(),{once:true});
      document.body.append(dialog);
      dialog.showModal();
    }
    const feedback = make('div','','small');
    feedback.setAttribute('role','status');
    const bulk = button('Add multiple fields',()=>pick(null));
    bar.before(bulk,feedback);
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
      const all = rows();
      const warnings = issues(all.map(read));
      const msg = warnings.length ? warnings.join(' ') : 'No row conflicts detected.';
      if (notice.textContent !== msg) notice.textContent = msg;
      notice.classList.toggle('text-warning',!!warnings.length);
      for (const map of all) {
        const actions = map.get('field_id').closest('.subform-repeatable-group').querySelector('.bredc-actions');
        if (!actions || actions.querySelector('.bredc-extra')) continue;
        const target = new Map(map);
        target.delete('field_id');
        const save = button('Export template',()=> exportData(target));
        save.classList.add('bredc-extra');
        actions.append(button('Duplicate',()=>pick(target)),save,button('Apply template',()=>load(target)),button('Reset field',async ()=>{
          if (await confirmChange('Reset all options for this row and keep its field selection?')) {
            write(plan(target,defaults));
            refresh();
          }
        }));
      }
    }
    const preset = globals().get('design_preset');
    if (preset) {
      const gallery = make('div','','d-flex flex-wrap gap-2 mt-2');
      for (const [name,bg,fg] of [['plum','#faf5ff','#6b21a8'],['sand','#fff7e6','#854d0e'],['slate','#152c32','#99f6e4']]) {
        const swatch = button(preset.querySelector('[value="'+name+'"]').textContent,()=>{
          preset.value = name;
          preset.dispatchEvent(new Event('change',{bubbles:true}));
        });
        Object.assign(swatch.style,{backgroundColor:bg,color:fg,borderColor:fg,padding:'.65rem 1rem'});
        gallery.append(swatch);
      }
      preset.after(gallery);
    }
    root.addEventListener('change',schedule);
    root.addEventListener('input',event=>{if (event.target.name) schedule();});
    new MutationObserver(schedule).observe(root,{childList:true,subtree:true});
    refresh();
  }
})();
