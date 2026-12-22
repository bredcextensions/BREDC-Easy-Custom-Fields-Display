// Only touch the module's visual parameters. Joomla applies changes on Save.
document.querySelectorAll('[data-bredc-reset]').forEach(button => {
  button.addEventListener('click', () => {
    const form = button.closest('form');
    if (!form) return;
    for (const control of form.querySelectorAll('[name^="jform[params][design_"]')) {
      if (!/^jform\[params\]\[design_[a-z_]+\]$/.test(control.name)) continue;
      control.value = '';
      if (control.closest('.minicolors') && window.jQuery?.fn?.minicolors) {
        window.jQuery(control).minicolors('value', '');
      }
      control.dispatchEvent(new Event('input', { bubbles: true }));
      control.dispatchEvent(new Event('change', { bubbles: true }));
    }
  });
});
