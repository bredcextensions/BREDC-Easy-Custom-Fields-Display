const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');

test('remove, re-add, reorder and submit keep distinct Joomla controls', () => {
  const make = (n, value) => {
    const id = 'jform_params__display_fields__display_fields' + n + '__field_id';
    const element = attrs => Object.assign(attrs, {
      getAttribute(key) { return this[key]; },
      setAttribute(key, val) { this[key] = val; },
    });
    const label = element({ for: id });
    const name = 'jform[params][display_fields][display_fields' + n + '][field_id]';
    const option = element({ name: name.replace('field_id','custom_label'), value: 'Caption ' + value });
    const row = { dataset: {}, querySelector: () => true, querySelectorAll: () => [field, label, option] };
    const field = element({ id, name, value, label, row, option, closest: () => row });
    return field;
  };
  const fields = [3, 2, 1, 4].map((v, i) => make(i, v));
  let changed, submit;
  const root = { dataset: {}, querySelectorAll: () => fields,
    closest: () => ({ addEventListener: (_, fn) => { submit = fn; } }) };
  const document = { querySelectorAll: () => [root] };
  class MutationObserver {
    constructor(fn) { changed = fn; }
    observe() {}
  }
  vm.runInNewContext(fs.readFileSync('media/js/rows.js', 'utf8'), { document, MutationObserver });
  const verify = values => {
    const posted = Object.fromEntries(fields.map(f => [f.name, f.value]));
    assert.deepEqual(Object.values(posted), values);
    fields.forEach((f, i) => {
      assert.equal(f.id, make(i).id);
      assert.equal(f.name, make(i).name);
      assert.equal(f.label.for, f.id);
      assert.equal(f.option.name, make(i).option.name);
      assert.equal(f.option.value, 'Caption ' + f.value);
      assert.equal(f.row.dataset.group, 'display_fields' + i);
    });
  };
  fields.shift();
  fields.push(make(3, 3));
  changed();
  verify([2, 1, 4, 3]);
  fields.splice(1, 1);
  changed();
  fields.splice(1, 0, make(3, 1));
  changed();
  verify([2, 1, 4, 3]);
  fields.unshift(fields.pop());
  submit();
  verify([3, 2, 1, 4]);
  fields.length = 0;
  changed();
  fields.push(make(0, 4));
  changed();
  verify([4]);
});

test('visual reset leaves field options and advanced CSS untouched', () => {
  const controls = ['design_preset', 'design_margin', 'design_label_color', 'container_css',
    'display_fields][display_fields0][label_css'].map(key => ({
    name: 'jform[params][' + key + ']', value: 'saved', closest: () => null, dispatchEvent() {},
  }));
  let reset;
  const button = { closest: () => ({querySelectorAll: () => controls}), addEventListener: (_, fn) => {reset=fn;} };
  vm.runInNewContext(fs.readFileSync('media/js/design.js', 'utf8'), {
    document: {querySelectorAll: () => [button]}, Event: class {},
  });
  reset();
  assert.deepEqual(controls.map(el => el.value), ['', '', '', 'saved', 'saved']);
});
