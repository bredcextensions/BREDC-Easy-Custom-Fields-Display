// Standalone local DOM fixture. Run with Node, Playwright and Chromium.
const { chromium } = require('playwright');
const assert = require('node:assert/strict');
const fs = require('node:fs');
(async()=>{
  const browser = await chromium.launch({executablePath:process.env.CHROMIUM});
  try {
    const page = await browser.newPage();
    const errors=[];
    page.on('pageerror',e=>errors.push(e.message));
    page.setDefaultTimeout(2500);
    const defaults = JSON.parse(fs.readFileSync('media/js/transfer.js','utf8').split('const defaults = ')[1].split(';')[0]);
    const controls = Object.entries({field_id:'0',...defaults}).map(([key,val])=>{
      const attr='name="jform[params][display_fields][display_fields0]['+key+']"';
      return '<div class="control-group">'+(key==='field_id'?'<select '+attr+'><option value="0">Select</option><option value="1">Price</option><option value="2">Version</option><option value="3">Video</option></select>':'<input '+attr+' value="'+val+'">')+'</div>';
    }).join('');
    await page.route('**/*',route=>route.fulfill({contentType:'text/html',body:'<b>Article fixture</b>'}));
    await page.setContent('<form><div data-site="https://example.invalid/index.php" data-bredc-rows="Options"><button type="button" data-bredc-open>Sample</button><div class="bredc-manager" data-copy="Copy" data-paste="Paste" data-undo="Undo"><input><small></small></div><joomla-field-subform><div class="btn-toolbar"><button class="group-add" type="button">+</button></div><template><div class="subform-repeatable-group">'+controls+'</div></template></joomla-field-subform></div><select name="jform[params][presentation]">'+['vertical','horizontal','table','grid','cards','tabs','definition','accordion'].map(v=>'<option>'+v+'</option>').join('')+'</select></form>');
    await page.evaluate(()=>document.querySelector('.group-add').onclick=()=>document.querySelector('joomla-field-subform').append(document.querySelector('template').content.cloneNode(true)));
    await page.addStyleTag({path:'media/css/preview.css'});
    for (const file of ['rows','manager','transfer','editor']) await page.addScriptTag({path:'media/js/'+file+'.js'});
    const click=name=>page.getByRole('button',{name,exact:true}).first().click();
    await click('Add multiple fields');
    await page.getByLabel('Price').check();
    await page.getByLabel('Version').check();
    await click('Add selected');
    const rows=page.locator('.subform-repeatable-group');
    assert.equal(await rows.count(),2);
    const field=(i,key)=>rows.nth(i).locator('[name$="['+key+']"]');
    await rows.first().locator('summary').first().click();
    await field(0,'custom_label').fill('Retail');
    await rows.first().locator('summary').nth(1).click();
    assert.equal(await field(0,'currency').isVisible(),false);
    await field(0,'value_format').fill('money');
    await field(0,'value_format').dispatchEvent('change');
    assert.equal(await field(0,'currency').isVisible(),true);
    await click('Duplicate');
    await page.getByLabel('Video').check();
    await click('Duplicate field');
    assert.equal(await field(2,'field_id').inputValue(),'3');
    assert.equal(await field(2,'custom_label').inputValue(),'Retail');
    assert.equal(await field(2,'value_format').inputValue(),'money');
    assert.equal(await rows.locator('[name]').evaluateAll(nodes=>new Set(nodes.map(el=>el.name)).size),3*61);
    assert.equal(await page.locator('.bredc-gallery button').count(),8);
    await click('tabs');
    assert.equal(await page.locator('select[name$="[presentation]"]').inputValue(),'tabs');
    await click('Article preview');
    await page.getByLabel('Article ID').fill('2');
    await click('Load article');
    await page.frameLocator('iframe').getByText('Article fixture').waitFor();
    assert.match(await page.locator('iframe').getAttribute('src'),/view=article&id=2$/);
    await page.keyboard.press('Escape');
    assert.equal(await page.locator('.bredc-article').isVisible(),false);
    assert.equal(await page.evaluate(()=>document.activeElement.innerText),'Article preview');
    for (const scheme of ['light','dark']) {
      await page.emulateMedia({colorScheme:scheme});
      await page.addStyleTag({content:'body {color:#203449;background:#fff} @media(prefers-color-scheme:dark){body{color:#eee;background:#121820}}'});
      await page.mouse.move(1,1);
      const tile = page.locator('[data-layout=table]');
      const selected = page.locator('[data-layout=tabs]');
      assert.equal(await tile.evaluate(el=>getComputedStyle(el).color),scheme==='light'?'rgb(32, 52, 73)':'rgb(238, 238, 238)');
      assert.equal(await selected.getAttribute('aria-pressed'),'true');
      assert.equal(await selected.evaluate(el=>getComputedStyle(el).backgroundColor),'rgb(21, 89, 139)');
    }
    await page.setViewportSize({width:390,height:844});
    assert.equal(await page.locator('.bredc-gallery').evaluate(el=>el.scrollWidth<=el.clientWidth),true);
    const t0 = Date.now();
    for (let i=0;i<8;i++) await page.locator('.bredc-gallery button').nth(i).click();
    console.log('Eight layout selections in Chromium (ms, includes browser automation):',Date.now()-t0);

    assert.deepEqual(errors,[]);
    console.log('Editor DOM checks passed');
  } finally { await browser.close(); }
})().catch(e=>{console.error(e);process.exitCode=1});
