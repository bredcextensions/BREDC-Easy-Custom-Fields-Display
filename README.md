# BREDC Easy Custom Fields Display

A Joomla site module for the current single article. Target versions are Joomla 5.4 and 6.x.

## Version 0.2.0

Choose Vertical, Horizontal, Table, Cards or Grid under Display layout. The Advanced layout setting remains available for template overrides. Existing modules default to Vertical.

Select individual fields, groups or both. Groups automatically include newly added eligible fields. Overlapping selections appear once. To change the order, add rows under Field order and drag them into place. Fields listed there appear first if eligible. Remaining fields follow Joomla order. Ordering alone never selects a field.

Run `php -d zend.assertions=1 tests/render.php` to test the dispatcher and layouts using synthetic data. Version 0.1.0 was tested on JoomlaDemo.xyz with Joomla 6.2.2 and PHP 8.5.14. The settings saved and guest output included the zero price and custom CSS while omitting a registered-only field. Version 0.2.0 needs a live upgrade and save/reopen test.

## Release checklist

1. Use Joomla's standard Site Modules form for publishing, access, languages, menu assignment, layouts and module class.
2. Let editors choose article fields by title. Display only selected, accessible fields in Joomla order, using Joomla's field plugin output. Preserve zero values and omit empty rows.
3. Support native article insertion and per-instance CSS declarations for the container, labels and values.
4. Before release, test on both target versions with two articles, restricted fields, guest and registered views, empty values, media, multiple module instances and template overrides.

## Installation and use

Download the repository ZIP from Code → Download ZIP and install via System → Install → Extensions. Alternatively zip the XML, services, src, tmpl and language folders together with the manifest at the archive root.

1. Under Content → Site Modules create **BREDC Easy Custom Fields Display**. Select fields or groups. Leaving both fields and groups empty displays nothing.
2. Publish with title hidden, assign the relevant menus and use a position your template does not render, e.g. `bredc-inline`.
3. Enable **Content - Load Modules**. In the article editor use CMS Content → Module or place `{loadmoduleid 123}` on its own line, replacing 123 with your saved module ID. Reuse that ID in other articles.
4. Set each field's Automatic Display to **Do not automatically display** if Joomla already shows it elsewhere.

For example enter `padding: 1rem; border: 1px solid #ddd; border-radius: .5rem;` under Container CSS and `font-weight: 700; color: #175783;` under Label CSS. Enter declarations only. For complex rules use your template stylesheet with .bredc-fields, .bredc-row, .bredc-label and .bredc-value. Only trusted editors should manage CSS.

Single article views only. Blog listings, article edit forms and unrelated components are excluded. Module caching is disabled. This is a development build pending live Joomla testing.
