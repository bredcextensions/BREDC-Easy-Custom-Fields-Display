// Retain readable, labelled rows when JavaScript is unavailable.
(() => {
  let serial = 0;
  for (const box of document.querySelectorAll('.bredc-fields.bredc-tabs')) {
    if (box.querySelector(':scope > [role="tablist"]')) continue;
    const list = document.createElement('div');
    list.setAttribute('role','tablist');
    list.setAttribute('aria-label','Article fields');
    box.prepend(list);
    const pairs = [];
    function select(pair, focus = false) {
      for (const current of pairs) {
        const active = current === pair;
        current.button.tabIndex = active ? 0 : -1;
        current.button.setAttribute('aria-selected',String(active));
        current.row.hidden = !active;
      }
      if (focus) pair.button.focus();
    }
    for (const row of box.querySelectorAll(':scope > .bredc-row')) {
      const label = row.querySelector(':scope > .bredc-label');
      if (!label) continue;
      const button = document.createElement('button');
      button.type = 'button';
      button.id = 'bredc-tab-' + (++serial);
      button.setAttribute('role','tab');
      button.setAttribute('aria-controls',button.id + '-panel');
      for (const name of row.classList) if (name.startsWith('bredc-hide-')) button.classList.add(name);
      button.append(label);
      list.append(button);
      row.id = button.id + '-panel';
      row.tabIndex = 0;
      row.setAttribute('role','tabpanel');
      row.setAttribute('aria-labelledby',button.id);
      const pair = {button,row};
      pairs.push(pair);
      button.addEventListener('click',()=>select(pair));
      button.addEventListener('keydown',event=>{
        const visible = pairs.filter(p=>getComputedStyle(p.button).display !== 'none');
        const index = visible.indexOf(pair);
        if (!visible.length) return;
        const next = {ArrowLeft:index-1,ArrowRight:index+1,Home:0,End:visible.length-1}[event.key];
        if (!Number.isInteger(next)) return;
        event.preventDefault();
        select(visible[(next+visible.length)%visible.length],true);
      });
    }
    function sync() {
      const visible = pairs.filter(p=>getComputedStyle(p.button).display !== 'none');
      select(visible.find(p=>p.button.getAttribute('aria-selected') === 'true') || visible[0]);
    }
    sync();
    for (const width of [768,992]) matchMedia('(min-width:'+width+'px)').addEventListener('change',sync);
  }
})();
