# Display article fields in Joomla

Use one module to display a different set of values on each article. For example, select Price, Version and Video once. Each article supplies its own price, version number and YouTube link.

[Download the 0.2.1 installer](https://github.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/releases/download/v0.2.1/mod_bredceasyfields-0.2.1.zip) · [Live test results](testing.md)

> **Editing rows in 0.2.1**  
> If you remove a row, choose **Save & Close** and reopen the module before adding another. Removing and adding in the same edit can overwrite another selection. To replace a field, change the dropdown in the existing row. Dragging rows alone worked in testing.

## 1. Install and prepare an article

1. In the Joomla administrator open **System → Install → Extensions** and upload the installer ZIP. For upgrades, back up your settings and install over the existing module.
2. In **Content → Fields**, create or publish article fields. Check each field's category, language, access level and group. For ACF Video, enable the ACF Video plugin, select the YouTube provider and save a YouTube URL in the article.
3. Open the article, enter the field values and save. If a field appears twice, set its **Automatic Display** to **Do not automatically display** and let the module position it.
4. Open **Content → Site Modules** and create or edit **BREDC Easy Custom Fields Display**.

## 2. Select and order fields

![Joomla field list showing Members, Price, Version and ACF Video with Add, Remove and Move controls](images/fields.jpg)

- **Green plus** adds a row. Select a field by its title, provider, plugin type and ID. The example IDs belong to the demo site.
- **Blue arrows** move a row. Drag the handle, save, then reopen to check the order.
- **Red minus** removes an individual selection. Follow the save-and-reopen precaution above.
- **Also include field groups** adds eligible group members after the individual rows in Joomla order. Removing a row does not exclude the field from a selected group. Duplicate selections appear once.

In the screenshot, Members is restricted. Guests see Price, Version and Video. The price can be zero. No selected fields or groups means no output.

## 3. Choose a display layout

| Layout | Best for |
| --- | --- |
| Vertical | A narrow sidebar with labels above values |
| Horizontal | Short labels beside values, wrapping on narrow screens |
| Table | Comparing specifications with row headings |
| Cards | Separating each field with a padded border |
| Grid | Responsive columns without card borders |

**Show field labels** affects every row in this module. The standard **Advanced → Layout** option selects a template override independently.

## 4. Publish in a position or inside the article

For a sidebar, choose a visible template position such as `sidebar-right` in Cassiopeia. Publish the module, assign the relevant menu items and check the article in single-article view. Category blogs and article edit forms are excluded.

For inline placement, use a position your template does not render, such as `bredc-inline`, and hide the module title. Enable **Content - Load Modules**. In the article editor choose **CMS Content → Module** or insert this tag on its own line, replacing 128 with your module ID.

```text
{loadmoduleid 128}
```

Use the same tag in other articles. If a sidebar and an inline copy appear together, check the module position.

## 5. Style this module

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
| A field is missing | Confirm the saved row, article value, category, access, language, publication status and field plugin. Reopen the module if you removed and added rows together. |
| A removed row still appears | Check **Also include field groups** and Joomla's automatic field display. |
| A video has no player | Check the provider and URL in the article, then check whether the browser or consent settings block the embed. |
| A literal module tag appears | Check the Load Modules plugin and module ID. |
| Nothing appears | Check the single article view, position, menu assignment, module access and selected fields or groups. |
