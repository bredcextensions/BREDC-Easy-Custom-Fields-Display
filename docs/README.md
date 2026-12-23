# Display article fields in Joomla

[Read the illustrated guide on docs.bredc.com](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display)

Use one module to display a different set of values on each article. For example, select Price, Version and Video once. Each article supplies its own price, version number and YouTube link.

[Download the 1.0.0 installer](https://github.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/releases/download/v1.0.0/mod_bredceasyfields-1.0.0.zip) · [Live test results](testing.md)

> **Editing rows in 1.0.0**  
> Remove, add and drag rows in one edit. Save and reopen to verify the sequence. If upgrading from 0.2.1, reload any open editor first. The update cannot reconstruct selections overwritten in a previous save.

## Quick start for 1.0.0

1. Install the module ZIP. Open a published article with at least one populated custom field.
2. Add a site module, choose **BREDC Easy Custom Fields Display**, then select **Add multiple fields**. Tick the desired fields and select **Add selected**.
3. Choose Vertical for a sidebar or Grid for a wider area. Save, publish and assign the appropriate menu items.
4. Open **Article preview**, enter the article ID and load it. Check a guest view separately when fields have access restrictions.

[Field selection](#2-select-and-order-fields) · [Layouts](#3-choose-a-display-layout) · [Inline placement](#4-publish-in-a-position-or-inside-the-article) · [Troubleshooting](#troubleshooting) · [Upgrade and removal](#6-receive-updates)

### Version 1.0.0 in both administrator themes

The highlighted tile follows the Display layout selector. The two screenshots show different selections. Changing the administrator theme does not change the saved layout.

![Light theme with Cards selected on Joomla 6.2.2](images/light100.jpg)

![Dark theme with Vertical selected on Joomla 6.2.2](images/dark100.jpg)

## 1. Install and prepare an article

1. In the Joomla administrator open **System → Install → Extensions** and upload the installer ZIP. For upgrades, back up your settings and install over the existing module.
2. In **Content → Fields**, create or publish article fields. Check each field's category, language, access level and group. For ACF Video, enable the ACF Video plugin, select the YouTube provider and save a YouTube URL in the article.
3. Open the article, enter the field values and save. If a field appears twice, set its **Automatic Display** to **Do not automatically display** and let the module position it.
4. Open **Content → Site Modules** and create or edit **BREDC Easy Custom Fields Display**.

## 2. Select and order fields

![Joomla field list showing Members, Price, Version and ACF Video with Add, Remove and Move controls](images/fields.jpg)

- **Green plus** adds a row. Select a field by its title, provider, plugin type and ID. The example IDs belong to the demo site.
- **Blue arrows** move a row. Drag the handle, save, then reopen to check the order.
- **Red minus** removes an individual selection.
- **Also include field groups** adds eligible group members after the individual rows in Joomla order. Removing a row does not exclude the field from a selected group. Duplicate selections appear once.

In the screenshot, Members is restricted. Guests see Price, Version and Video. The price can be zero. No selected fields or groups means no output.

### Adding an ACF field

Choose **Add multiple fields**, find the provider and field ID, then tick the desired entry. The example shows Video as the only unselected field. Keep **Joomla / plugin output** to render the ACF player. Save and use **Article preview** to confirm the video on an article that has a value.

![ACF Video selected in the light-theme field picker on Joomla 6.2.2](images/acf100.jpg)

### Editor contrast in 0.9.1

Unselected layout tiles use the administrator theme's text colour. Selected tiles use white text on blue, with an inset border. Keyboard focus adds a separate outline. The article preview and field picker controls also follow the theme. Reload any editor tabs opened before the update.

![The Joomla dark theme shows Vertical selected and seven unselected layout options](images/layouts91.jpg)

Choose **Add multiple fields** to open the picker. Tick the fields you want, then choose **Add selected**. In the example, Version and the ACF Video field will be added together.

![Field picker in dark mode with Version and Video checked](images/picker91.jpg)

### Editing in 0.9.0

**Add multiple fields** opens a searchable list of unselected article fields. Tick the fields to add and choose **Add selected**. Clear any filters and drag the rows into your preferred order. **Duplicate** copies a row's settings, including its template, conditions and paused state, to one unused field. If all fields are already selected, remove an unused row or create another article field first.

**Formatting and links** shows controls relevant to the chosen format. Switching formats retains earlier settings. Comparison text appears only for operators that use it. Choose Fallback to reveal fallback text. The eight illustrated layout buttons and the standard Display layout selector edit the same setting.

![Currency format showing only the relevant numeric controls](images/smart90.jpg)

**Article preview** loads a real frontend page inside the module editor. Enter a positive article ID and select **Load article**. The page uses saved settings, normal frontend permissions and actual plugin output. Save first to check changes. Menu assignments, publishing, module position and article insertion still apply. If embedding is blocked, use **Open article in new tab**. **Live preview** remains the quick sample for unsaved settings. Escape closes either preview.

**Value HTML template** in Field options controls the contents of the value area. Use exactly one `{value}`, which preserves prepared plugin or formatted output. Include `{prefix}`, `{suffix}`, `{label}` or `{field:2}` where needed. These tokens supply escaped text. Hide the normal label when you put it inside the value. An example follows.

```html
<strong>{prefix}{value}</strong> <small>{suffix}</small>
```

Supported tags are strong, em, span, small, b, i, mark, code, sup, sub and br without attributes. Unsupported markup is shown as text. Unbalanced supported tags, missing or repeated value tokens and oversized templates fall back to standard output. Use the row CSS controls for styling. Existing 0.7.0 and 0.8.0 JSON exports receive an empty template when imported.

### Settings and field templates

![Joomla settings transfer panel with a JSON export ready to download](images/transfer70.jpg)

1. Open **Settings & field templates** above the row filter. Click **Export settings** to capture the current form, including unsaved changes. **Download JSON** saves the contents of the text box. Store the file privately if your sample text, CSS or conditions contain internal information.
2. In the destination module, create the same number of rows with Joomla's add and remove buttons. Load the file or paste JSON into the box. Use only trusted exports from compatible versions. Check that field IDs refer to the same fields on both sites.
3. Click **Import settings** and confirm. This replaces the rows in order, layout, label switch, design, typography and module CSS. Joomla field group selections, module position, permissions, language, menu assignments and publishing settings stay local. Review before saving. Close without saving to discard changes.
4. To reuse one row, choose **Export template** on it. Download the JSON for later or choose **Apply template** on a different row and confirm. This keeps the destination field ID and replaces its other options, including conditions and paused status. **Reset field** restores the defaults after confirmation and keeps the ID.

Warnings above the filter flag duplicates, empty fallback text, missing sources, invalid comparisons, conflicting group modes and rows hidden on all devices. These are advisory. Import validation rejects incompatible keys, row counts, unavailable choices and out-of-range numbers before applying any settings.

### Group headings

![Product details configured as a collapsible group that starts closed](images/group70.jpg)

Under **Layout & decoration**, enter the same group heading on consecutive rows and select **Heading only**, **Collapsible, initially open** or **Collapsible, initially closed**. The first eligible row sets the mode. A blank heading ends the group. This is independent of Joomla field groups. Each run uses its own layout container, so a grid restarts at each heading. The preview shows headings expanded. Test the native disclosure on the article.

### Responsive design

![Plum palette with 8 px top padding and 24 px left padding](images/palette70.jpg)

In **Design**, try the Plum, Sand and Slate swatches. Explicit colours override the palette. Enter overall padding or margin and override any side individually in pixels. Zero removes the spacing on that side. Blank means inherit the overall setting. In **Text and icons**, set separate sizes for labels, values and icons below 768 px, from 768 through 991 px and from 992 px. An empty device size uses the base size or inherits the surrounding font. Explicit CSS can override these settings.

### Manage rows

Filter the list with a field name, type such as `acf`, ID such as `#2`, section heading or custom label. The count shows visible rows out of all rows. Blank rows stay visible. **Expand all** and **Collapse all** apply to visible rows. Clear the filter before dragging so you can see the full order. Filtering alone never changes the saved selection.

![Searching for acf shows the single Video row out of four configured fields](images/filter60.jpg)

Use **Field options → Row status → Paused** to omit a field while retaining its settings. Choose Active to bring it back. For duplicate IDs the first row wins, even when paused. An explicit pause also overrides a selected group. Pausing affects display only. Accessible source values remain available for conditions on other rows.

Choose **Copy style** on a source and **Paste style** on a target. This transfers width, span, alignment, separator, background, borders and the three CSS boxes. Labels, field IDs, headings, classes, icons, conditions and content stay with their own row. **Undo paste** restores the style immediately before the latest paste on that row, including overwriting any subsequent style edits. The copy and undo history disappear on reload.

![Version after a style paste, with Undo paste available](images/style60.jpg)

Use **Preview sample (editor only)** to try a value such as `49.90`. This plain text is saved in module settings and used in the sample panel only. Leave it blank for the default. Never enter private data.

![Live preview showing a sample Monthly price of 49.90 and matching Version border](images/preview60.jpg)

The editor above shows the sample price and a Members placeholder. On the test article, guests saw the actual price of `0` and no Members field.

### Per-field options

![Price field options with euro prefix, suffix, star, fallback text and CSS](images/field-options.jpg)

A zero price in this example displays as **€0/month**. Omit both affixes if you want the fallback text to appear by itself.

Expand **Field options** below a field selector. To customise a field included through a group, add it as an individual row. Only the first individual row for a field applies. It appears once, even when selected in a group too.

| Setting | How to use it |
| --- | --- |
| Custom label | Enter a replacement such as **Monthly price**. Leave blank for the Joomla label. |
| Label visibility | Inherit the module setting or force Show or Hide on this row. |
| Prefix and suffix | Add plain text around the value. For example, use **€** and **/month** to display **€0/month**. |
| Icon | Choose None, Information, Star, Tag, Check mark, Video, Link or Calendar. The decorative icon appears before the label or before the value when the label is hidden. |
| When empty | Hide the field by default, keep its row empty, or show replacement text such as **On request**. A zero counts as a value. |
| Row CSS classes | Enter space-separated names such as `price highlighted` without dots. |
| Row, label and value CSS | Enter declarations such as `font-weight: 700;`. Row-specific rules follow the layout and module styles. |

Replacement text is only available to viewers who may access the field. It cannot reveal a restricted field. Prefixes and suffixes also apply to replacement text. Plain text is escaped. Joomla field plugins supply the formatted value, including ACF Video. Use a text field for a price and leave affixes blank for a video embed.

### Formatting and links

Open **Formatting and links** on an individual row. Choose **Joomla / plugin output** for formatted HTML, ACF Video and other plugin embeds. Other formats use the original scalar value. Unsupported input falls back to prepared output. Verify the actual rendering on the article. The sample preview does not evaluate these formats or simulate interactive layouts.

| Format | Input and controls |
| --- | --- |
| Number, Currency, Percentage | Use a numeric value with a decimal point. Select 0–6 decimal places and a thousands separator style. Currency places a code or symbol before the value. Percentage appends % without multiplying by 100. |
| Date | Use YYYY-MM-DD or a timestamp starting with that date. Choose day, month or year first. The stored calendar date is preserved. |
| Website, Email, Telephone | Use an absolute HTTP(S) URL, email address or telephone number. Leave the destination blank to use the raw value or enter a destination override. Set the link text, button style and optional new tab for websites. Button appearance follows your template's Bootstrap styles. |
| Image | Use a local image path, a Joomla media value with imagefile or an HTTP(S) image URL. Add alt text, dimensions in pixels, ratio, Cover or Contain and Lazy or Eager loading. Leave height blank to use the ratio with a fixed width. |

**Placeholders.** In a custom label, prefix, suffix, link text, destination or alternative text, use `{field:1}` for field ID 1. For example, enter `Price for {field:1}` on the Price row. Values are inserted once as plain text. Missing, restricted and non-scalar sources become empty. A field can supply a value without appearing as a row. Use Joomla access levels to protect private data.

**Example with a dynamic button.** Select Website on the Version row, enter a destination and set the text to `Explore {field:1}`. Choose Primary button and enable the new tab option. Only settings for the chosen format affect the result.

![Website destination and dynamic link text in Joomla](images/links80.jpg)

![The Version tab shows the article version in the button label](images/button80.jpg)

### Visibility and conditions

Expand **Visibility & conditions** on an individual row. Mobile is below 768 px, tablet is 768–991 px, and desktop begins at 992 px. Choose Show or Hide independently. Device hiding uses CSS. Hidden content can still be in the HTML. Use Joomla access levels for private content.

Set up to four conditions. Conditions 1 and 2 form the first group. Under **Condition group 2**, configure conditions 3 and 4, then choose All or Any within the pair and between enabled groups. A group with no active tests is ignored. For example, show Video when Price is at least zero AND Version starts with Demo, OR when a separate featured flag equals 1.

Each condition uses a source field on the current article, an operator and, where needed, a comparison value. Choose **All enabled conditions** to require both or **Any enabled condition** to accept either. Disabled conditions are ignored. The source need not be displayed. A missing, inapplicable or inaccessible source fails its test, including negative and empty tests. Rules use original field values before presentation overrides. They do not depend on the order of rows.

| Operator | Behaviour |
| --- | --- |
| Equals / Does not equal | Case-sensitive, trimmed text. Multiple selections match if any equals the target. Does not equal requires a nonempty selection with no match. |
| Contains | Case-sensitive substring with a nonempty comparison. |
| Is empty / Is not empty | No comparison needed. Zero counts as a value. |
| Starts with / Ends with / Does not contain | Case-sensitive text. An empty source does not pass a negative test. |
| Greater than / Less than (including equality options) | Both sides must be numeric. Use a decimal point. |

**Example** — Show Video when Price equals `0` and Version contains `Demo`. Set both conditions on the Video row and select All. Use the stored list option value rather than the displayed label. No matching row means no heading or separator for that row.

![Video hidden on mobile and shown when Price is zero and Version contains Demo](images/vis50.jpg)

**Example with two groups.** Keep the first group set to Price greater than or equal to zero. In the second group require Version to start with `Demo` and end with `0.1`. Select All between groups to require all three checks.

![Second group using Starts with and Ends with on Version](images/rules80.jpg)

### Layout and decoration

![Price with a Product details heading, full row span and a rounded blue border](images/layout50.jpg)

- Enter a section heading and choose a solid, dotted or dashed separator above the field. Both follow that row's visibility.
- Choose a width within the available space. In Table, the percentage sets the label column. For Grid and Cards, set a numeric span or Full row. A numeric span is capped at the configured column count. Automatic columns use one track per numeric span to avoid overflow. Full row always spans the grid.
- Set horizontal and vertical alignment, background colour, border style, colour, width and corner radius. Vertical alignment is easiest to see when a neighbouring field is taller. Table rendering also depends on the template's cell and border rules. Advanced row CSS takes precedence.

### Live preview

Select **Live preview** above the list and leave the panel open while editing. Choose a device to check row visibility and configured column counts. Changes to individual rows, labels, affixes, icons, alignment, presets and colours appear without saving. Use the close button to dismiss the panel.

The preview uses sample values and explicitly selected rows. Article conditions, group expansion, plugin output, actual measurements and template styles must be verified on the site. The preview supports basic colour, spacing, font, alignment and border declarations. It skips external resources and unrestricted CSS. Automatic columns are approximated.

![Desktop preview showing the selected rows with sample values](images/preview50.jpg)

In this example, **Members** appears in the editor because the row is selected. Guests cannot see the restricted field on the article. The **Video** row disappears when you select Mobile. Its iframe can still load on the site because device visibility uses CSS.

## 3. Choose a display layout

| Layout | Best for |
| --- | --- |
| Vertical | A narrow sidebar with labels above values |
| Horizontal | Short labels beside values, wrapping on narrow screens |
| Table | Comparing specifications with row headings |
| Accordion | Expand each field with its summary. Browsers supporting named details keep one open per group. |
| Tabs | Select a label or use Left, Right, Home and End. Without JavaScript all visible rows remain readable. |
| Definition list | Semantic terms and descriptions. Hidden labels remain available to screen readers. |

| Cards | Separating each field with a padded border |
| Grid | Responsive columns without card borders |

![Price shown as EUR 0.00 with a suffix taken from the Version field](images/tabs80.jpg)

Accordion and Tabs require labels for navigation and show them even when the label switch is off. Each named group has its own controls.

**Show field labels** affects every row in this module. The standard **Advanced → Layout** option selects a template override independently.

## 4. Publish in a position or inside the article

For a sidebar, choose a visible template position such as `sidebar-right` in Cassiopeia. Publish the module, assign the relevant menu items and check the article in single-article view. Category blogs and article edit forms are excluded.

For inline placement, use a position your template does not render, such as `bredc-inline`, and hide the module title. Enable **Content - Load Modules**. In the article editor choose **CMS Content → Module** or insert this tag on its own line, replacing 128 with your module ID.

```text
{loadmoduleid 128}
```

Use the same tag in other articles. If a sidebar and an inline copy appear together, check the module position.

## 5. Style this module

Open **Design** for the module container and columns. Open **Text & icons** for typography. These settings apply to the current module instance. Existing installations use the template defaults until you choose a preset or set individual controls.

### Design

![Joomla Design tab showing Ocean, container controls and responsive columns](images/design-040.jpg)

This example sets padding to 18 px. If you still see 11 px, check the Container CSS example below. The existing declaration takes precedence.

| Preset | Appearance |
| --- | --- |
| Template defaults | Keep the template and layout styling |
| Paper | White surface with slate text |
| Ocean | Pale blue surface with dark blue labels |
| Forest | Soft green surface with evergreen labels |
| Plum | Light purple with violet labels |
| Sand | Warm cream with brown labels |
| Slate | Dark teal with pale text |
| Midnight | Dark navy surface with pale labels and gold icons |

Choose a background colour, padding and margin, then set the border style, width, colour and corner radius. Sizes are whole pixels. Leave a control blank to inherit its default. Set padding or margin to zero to remove it. Choose a visible border style as well as a width. Use **None** to remove a preset border.

For **Grid** and **Cards**, select Automatic or 1–6 columns at each viewport width. Mobile is below 768 px, tablet is 768–991 px and desktop starts at 992 px. Try 1, 2 and 3 for a wide article or 1 at every size for a narrow sidebar. Gap controls the space between items. Automatic fits columns to the space available. A viewport breakpoint measures the browser, not the module. In the demo sidebar at 1280 px, a three-column grid left only about 70 px for the video. Use Automatic or one column there.

### Text and icons

![Joomla Text and icons controls for labels, values and icon placement](images/text-icons-040.jpg)

Set the label and value colours, sizes, weights and alignment independently. Start and End follow the text direction. Pick an icon in the row's **Field options** first. Its colour, size and position apply across the module. Place icons before or after labels or values. A hidden label moves its icon to the same side of the value.

### Reset and custom CSS

**Reset visual settings** clears both design tabs in the open form. Save to apply or close without saving to cancel. Field order, layout, per-field options and custom CSS stay intact. If a style remains after reset, check your custom CSS and template.

The layout sets the starting styles. A preset supplies defaults, explicit controls override them, and the module's custom CSS and individual field CSS apply last, in that order. For example, existing Container CSS of `padding: 11px;` overrides the Padding box. Clear that declaration to let the visual control set padding.

![Custom CSS tab with separate declaration examples for the container, labels and values](images/styles.jpg)

Enter CSS declarations without selectors or braces. These examples apply to one module instance. Leave a box empty to use the layout defaults.

**Container CSS**

```css
padding: 1rem;
border: 1px solid #ccd5df;
border-radius: 8px;
```

**Label CSS**

```css
font-weight: 600;
color: #175783;
```

**Value CSS**

```css
margin-bottom: 0.75rem;
overflow-wrap: anywhere;
```

For media queries or hover styles, use your template stylesheet. Target a specific module and field with a selector such as `.bredc-fields-128 .bredc-field-4 .bredc-value`. Replace both IDs. Only trusted editors should manage CSS.

## Troubleshooting

| Symptom | Check |
| --- | --- |
| A field is missing | Confirm the saved row, article value, category, access, language, publication status and field plugin. If you used 0.2.1, check for a selection lost before upgrading and add it again. |
| A removed row still appears | Check **Also include field groups** and Joomla's automatic field display. |
| A video has no player | Check the provider and URL in the article, then check whether the browser or consent settings block the embed. |
| A literal module tag appears | Check the Load Modules plugin and module ID. |
| Nothing appears | Check the single article view, position, menu assignment, module access and selected fields or groups. |
| A preview differs from the article | Sample preview does not run plugins or access checks. Save and open Article preview. Check the active frontend session, template and caching. |
| Both the field and its module appear | Disable automatic display on the field. Use an unused module position if inserting inline. |
| A template is ignored | Include one `{value}` and balance the supported tags. Keep attributes in the CSS controls. |
| Formatting looks unchanged | Check for overriding custom CSS, template overrides or a cached administrator tab. Reopen the editor. |
| A row vanishes after saving a very long list | Inspect PHP input limits. Each 1.0.0 row has 61 named inputs in addition to Joomla form fields. Export the current settings before editing. Split large lists across modules if needed. |
| Updates are missing | Check the update site and outbound HTTPS. Recheck updates before manually installing the release ZIP over the existing version. |

## 6. Receive updates

If you have 0.2.2 or earlier, install the latest ZIP once. Version 0.2.3 and later register the update site. Keep **BREDC Easy Custom Fields Display** enabled under **System → Update → Update Sites**. For subsequent versions open **System → Update → Extensions**, check for updates, select the module and click **Update**. A current installation should have no pending update. Allow outbound HTTPS to GitHub, its raw content host and its release asset host.

## 7. Back up, recover or uninstall

Before an upgrade, back up the site and database. Export module settings and record positions, access, language, menu assignments and group selections separately. JSON transfers cover display settings only. Use a staging copy to rehearse changes.

To remove the extension, remove inline module tags from articles and record every module instance first. In **System → Manage → Extensions**, find the site module by its full name, select it and choose **Uninstall**. This removes its instances. Article custom fields are stored separately. Check the article and administrator after removal. To reverse an unsuccessful upgrade, restore the matching files and database from the same backup.

## 8. Keyboard and performance checks

Use Tab to reach the layout controls and Enter or Space to select a layout. In frontend tabs use arrow keys, Home and End. Escape closes the preview from its controls. Check focus and contrast in both administrator themes. Give informative images descriptive alt text.

On busy pages, select relevant fields and avoid loading the same module twice. Device visibility uses CSS and can still load media. For expensive embeds, use row conditions and test actual requests on a representative article. See the [verification record](testing.md) for the scope of performance testing.
