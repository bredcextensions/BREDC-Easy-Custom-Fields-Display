# BREDC Easy Custom Fields Display

A Joomla site module for the current single article. Targets Joomla 5.4 and 6.x.

[Download installer](https://github.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/releases/latest) · [Illustrated user guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display) · [Live test results](docs/testing.md)

![Version 1.0.0 layout selector in Joomla with Cards selected](docs/images/light100.jpg)

## Version 1.0.0

Version 1.0.0 keeps the 0.9.1 settings format. Choose a field, select its layout and publish the module on a single article. For an inline example, use `{loadmoduleid 128}` with your own module ID. Start with [the illustrated guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display), [troubleshooting](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#troubleshooting) or the [JED listing draft](docs/jed.md).

## Version 0.9.1

Improves the contrast of layout tiles, preview controls and the field picker in Joomla administrator themes. Existing module settings and frontend output are unchanged. [Editor guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#editor-contrast-in-091)

## Version 0.9.0

[Choose multiple fields, duplicate a row and preview an article](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#editing-in-090). The editor adapts to the selected format and includes eight illustrated layout choices. Value templates support simple inline HTML and placeholders. Keyboard focus is clearer, editor refreshes are batched and fully paused lists can skip article processing.

## Version 0.8.0

[Format field values](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#formatting-and-links) as dates, numbers, currency, percentages, links, buttons or images. Insert accessible values into captions with `{field:2}`. Combine two pairs of conditions and choose Accordion, Tabs or Definition list alongside the five existing layouts. Existing rows keep Joomla and plugin output by default.

## Version 0.7.0

[Transfer settings and reuse field templates](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#settings-and-field-templates), reset a single field with confirmation and check for conflicts as you edit. Add collapsible groups, select Plum, Sand or Slate, adjust spacing on each side and set different text sizes for phones, tablets and desktops.

## Version 0.6.0

Filter rows by field, type, ID, heading or label. Expand and collapse the visible options, spot duplicate selections and pause a field without losing its settings. Copy presentation settings between rows and undo the last paste per row. Try realistic sample values in Live preview. [Row management guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#manage-rows).

## Version 0.5.0

Show a field by device or by up to two conditions on other accessible article fields. Add headings, separators, custom widths, responsive column spans, alignment, backgrounds and borders. Use **Live preview** for a sample of unsaved styles. [Visibility, layout and preview guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#visibility-and-conditions).

Device visibility is presentational. Use Joomla permissions to protect content.

Choose Paper, Ocean, Forest or Midnight in **Design**, or leave the template defaults unchanged. Set colours, spacing, borders and responsive columns, then tune **Text & icons**. Reset clears these visual overrides without deleting custom CSS or field choices. [Design guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#section-5-style-this-module)

Expand **Field options** in an individual row to override the label and its visibility, add an icon, prefix or suffix, choose what happens when a value is empty, and customise the row, label and value with CSS. Leave the options unchanged to inherit the existing settings. [See examples](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display#per-field-options).

Use Joomla’s extension updater from 0.2.3 onward. Install the current release ZIP over 0.2.2 or earlier to register the [Joomla update site](https://raw.githubusercontent.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/main/updates.xml). For future releases use **System → Update → Extensions → Check for Updates**. See [release packaging and verification](docs/releases.md).

Removing and adding rows in one edit now keeps the controls distinct. After upgrading, reopen the module editor and check selections previously saved with 0.2.1. Missing selections must be added again.

1. For a new site, install the release ZIP through System → Install → Extensions. To upgrade, install over the previous version. Do not uninstall first.
2. Under Content → Site Modules open **BREDC Easy Custom Fields Display**. In **Fields to display**, add a row, choose a field and drag the handle to set its position. Removing a row removes that individual selection. A field appears once, at its first position.
3. The picker shows the title, provider, plugin type and field ID. For example, Video — ACF (acfvideo) #4. Plugins must be installed and enabled. The module uses Joomla's prepared field output.
4. Optionally select whole groups. Their remaining fields follow the individual rows in Joomla order. Removing a row does not exclude that field from a selected group. Leave both controls empty to display nothing.
5. Choose Vertical, Horizontal, Table, Cards, Grid, Tabs, Accordion or Definition list. Use Advanced for template overrides. Save and reopen to check the order.

### Upgrades

During an update the installer converts existing individual selections and their explicit order. Previously unordered individual selections follow in field catalogue order. Old ordering rows that were never individually selected do not become individual selections. Group-only fields follow their group membership in Joomla order. Existing layout, CSS, access and assignment settings are retained. Back up the module settings before upgrading. Older versions cannot read the new list format.

## Inserting in an article

Publish with the title hidden, assign relevant menus and use a position your template does not render, e.g. `bredc-inline`. Enable **Content - Load Modules**. In the article editor choose CMS Content → Module or place `{loadmoduleid 123}` on its own line with your saved module ID. Reuse that ID in other articles. Set the fields' Automatic Display to **Do not automatically display** if Joomla already shows them.

For example enter `padding: 1rem; border: 1px solid #ddd; border-radius: .5rem;` under Container CSS and `font-weight: 700; color: #175783;` under Label CSS. Enter declarations only. For complex rules use your template stylesheet with .bredc-fields, .bredc-row, .bredc-label and .bredc-value. Only trusted editors should manage CSS.

Single article views only. Module caching is disabled. Test with `php -d zend.assertions=1 tests/render.php`. Run `node --test tests/rows.test.cjs` for the row regression. These are simulated tests. On a staging site also verify upgrade, drag/save/reopen, group-only selection, guest versus registered access and ACF output.

## Licence

BREDC's original code and documentation are licensed under the [GNU General Public License version 2](LICENSE) or, at your option, any later version (GPL-2.0-or-later). See [NOTICE.txt](NOTICE.txt). The extension is supplied without warranty.
