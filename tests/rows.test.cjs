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

test('settings import checks every value before writing and preserves zero', () => {
  const source = fs.readFileSync('media/js/transfer.js','utf8');
  const api = {};
  vm.runInNewContext(source.replace('  for (const root of', '  Object.assign(api,{plan,issues,defaults}); for (const root of'),
    {api,document:{querySelectorAll:()=>[]}});
  const controls = new Map([['field_id',{tagName:'SELECT',options:[{value:'2'}]}],
    ['edge_size',{type:'number',min:'0',max:'20'}]]);
  const valid = {field_id:'2',edge_size:'0'};
  assert.equal(api.plan(controls,valid).length,2);
  for (const bad of [{edge_size:'21'},{field_id:'8'},{edge_size:[]},{other:'1'}])
    assert.throws(()=>api.plan(controls,{...valid,...bad}));
  const row = {...api.defaults,field_id:'2',operator_1:'gt',source_1:'1',expected_1:'0'};
  assert.equal(api.issues([row]).length,0);
  assert.equal(api.issues([row,row]).length,1);
  assert.equal(api.issues([{...row,source_1:'0',expected_1:'bad'}]).length,2);
  assert.equal(api.issues([{...row,on_mobile:'hide',on_desktop:'hide',on_tablet:'hide'}]).length,1);
  assert.equal(api.issues([{...row,group_display:'closed'}]).length,1);
  assert.equal('field_id' in api.defaults,false);
});
