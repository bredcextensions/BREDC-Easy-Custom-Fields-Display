const { test } = require('node:test');
const assert = require('node:assert/strict');
const vm = require('node:vm');
const fs = require('node:fs');

test('remove, re-add, reorder and submit keep distinct Joomla controls', () => {
  const make = (n, value) => {
    const id = 'jform_params__display_fields__display_fields' + n + '__field_id';
    const label = { htmlFor: id };
    const row = { dataset: {}, querySelectorAll: () => [label] };
    return { id, value, label, row, closest: () => row,
      name: 'jform[params][display_fields][display_fields' + n + '][field_id]' };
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
      assert.equal(f.label.htmlFor, f.id);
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
