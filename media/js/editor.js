(() => {
  'use strict';
  function element(tag, text, cls = '') {
    const el = document.createElement(tag);
    el.className = cls;
    el.textContent = text;
    return el;
  }
  function button(text, handler) {
    const el = element('button', text, 'btn btn-outline-primary');
    el.type = 'button';
    el.addEventListener('click',handler);
    return el;
  }
  function smart(row) {
    const get = key => row.querySelector('[name$="[' + key + ']"]');
    const format = get('value_format')?.value;
    if (!format) return;
    const numeric = ['money','number','percent'].includes(format);
    const link = ['url','phone','email'].includes(format);
    const visible = {
      decimals:numeric, notation:numeric, currency:format === 'money', date_order:format === 'date',
      link_target:link, link_text:link, link_style:link, new_window:format === 'url',
      fallback:get('empty_mode')?.value === 'fallback',
    };
    for (const suffix of ['alt','width','height','ratio','fit','load']) visible['image_'+suffix] = format === 'image';
    for (let n = 1; n <= 4; n++) {
      const op = get('operator_'+n)?.value;
      visible['expected_'+n] = !['off','empty','filled'].includes(op);
    }
    for (const [key,show] of Object.entries(visible)) {
      const group = get(key)?.closest('.control-group');
      if (group) group.classList.toggle('bredc-inactive',!show);
    }
  }

  // Each tile is a compact schematic. Joomla's native selector remains the saved control.
  const diagrams = {
    vertical:'M3 5h14 M3 10h25 M3 18h14 M3 23h25',
    horizontal:'M2 7h11 M18 7h16 M2 18h11 M18 18h16',
    table:'M2 3h32v22H2z M2 14h32 M15 3v22',
    grid:'M2 4h13v7H2z M21 4h13v7H21z M2 17h13v7H2z M21 17h13v7H21z',
    cards:'M2 3h14v22H2z M20 3h14v22H20z M6 9h6 M24 9h6 M6 15h4 M24 15h4',
    definition:'M3 4h12 M9 10h22 M3 18h12 M9 24h22',
    tabs:'M2 9h32v16H2z M2 9V3h11v6 M18 5h5 M28 5h5 M8 16h15',
    accordion:'M2 4h32v8H2z M2 17h32v8H2z M6 7l2 2 2-2 M6 20l2 2 2-2'
  };
  for (const root of document.querySelectorAll('[data-bredc-rows]')) {
    const form = root.closest('form');
    const layout = form?.querySelector('select[name="jform[params][presentation]"]');
    if (layout) {
      const gallery = element('div','','bredc-gallery');
      gallery.setAttribute('role','group');
      gallery.setAttribute('aria-label','Display layout');
      for (const option of layout.options) {
        if (!Object.hasOwn(diagrams,option.value)) continue;
        const tile = button(option.text,()=>{
          layout.value = option.value;
          layout.dispatchEvent(new Event('change',{bubbles:true}));
        });
        const svg = document.createElementNS('http://www.w3.org/2000/svg','svg');
        svg.setAttribute('viewBox','0 0 36 28');
        svg.setAttribute('aria-hidden','true');
        const path = document.createElementNS(svg.namespaceURI,'path');
        path.setAttribute('d',diagrams[option.value]);
        svg.append(path);
        tile.prepend(svg);
        tile.dataset.layout = option.value;
        gallery.append(tile);
      }
      const sync = () => {
        for (const tile of gallery.children) tile.setAttribute('aria-pressed',String(tile.dataset.layout === layout.value));
      };
      layout.addEventListener('change',sync);
      layout.after(gallery);
      sync();
    }
    const initialise = () => {
      for (const row of root.querySelectorAll('.subform-repeatable-group')) {
        if (row.dataset.bredcSmart) continue;
        row.dataset.bredcSmart = '1';
        smart(row);
      }
    };
    root.addEventListener('change',e=>{
      const row = e.target.closest('.subform-repeatable-group');
      if (row && /\[(value_format|empty_mode|operator_[1-4])\]$/.test(e.target.name)) smart(row);
    });
    new MutationObserver(initialise).observe(root,{subtree:true,childList:true});
    initialise();

    const modal = element('dialog','','bredc-article');
    modal.setAttribute('aria-label','Article preview');
    const header = element('div','','d-flex flex-wrap gap-2 align-items-center mb-2');
    const id = element('input','','form-control');
    id.type='number';
    id.min='1';
    id.required=true;
    id.placeholder='Article ID';
    id.setAttribute('aria-label','Article ID');
    const frame = element('iframe','');
    frame.title='Saved frontend article';
    frame.hidden=true;
    const full = element('a','Open article in new tab');
    full.hidden=true;
    full.target='_blank';
    full.rel='noopener noreferrer';
    const load = () => {
      if (!id.reportValidity()) return;
      const url = new URL(root.dataset.site,document.baseURI);
      url.search = new URLSearchParams({option:'com_content',view:'article',id:id.value});
      full.href=frame.src=url.href;
      frame.hidden=full.hidden=false;
    };
    id.addEventListener('keydown',e=>{if (e.key==='Enter') {e.preventDefault();load();}});
    header.append(id,button('Load article',load),full,button('Close preview',()=>modal.close()));
    modal.append(header,element('p','Shows saved settings and plugin output using the current frontend session. Check module assignment and access if a field is missing.'),frame);
    document.body.append(modal);
    const trigger = button('Article preview',()=>{modal.showModal();id.focus();});
    trigger.classList.add('mb-3','ms-2');
    root.querySelector('[data-bredc-open]').after(trigger);
    modal.addEventListener('close',()=>{frame.removeAttribute('src');frame.hidden=full.hidden=true;trigger.focus();});
  }
})();
