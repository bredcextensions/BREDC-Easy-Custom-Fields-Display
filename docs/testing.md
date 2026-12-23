# Version 1.0.0 verification

## Live upgrade on JoomlaDemo.xyz · 23 December 2026

Joomla 6.2.2 with PHP 8.5.14 installed the 1.0.0 release through Extensions Update over 0.9.1. Manage Extensions confirmed the enabled site module at ID 528. No further update remained. All 23 installer files matched the release tag. The local ZIP, GitHub asset and update feed agreed on SHA-256 `50389606c561ee17a7f522fa973c46f130107b99d24f30954b0df03d00ceede0`.

| Check | Observed result |
| --- | --- |
| Administrator | Four layout tiles were exercised in dark mode and four in light mode. Each updated the standard selector. The original dark theme was restored. |
| Row management | Removing and re-adding ACF Video retained the four original IDs in order and produced 244 unique control names. |
| Saved template | The Tabs layout, EUR formatting and placeholder template survived Save. Article 2 displayed EUR 0.00 and Version Demo-0.1. |
| Keyboard and plugin | ArrowRight selected Version, End reached the ACF YouTube player and Home returned to Price. Escape returned focus to Article preview. Playback was outside this check. |
| Restoration | Module 128 matched the entire pre-upgrade record and was unlocked. The guest article returned HTTP 200 with Vertical, 11 px padding, Price (0), Version and Video. The restricted value and temporary currency output were absent. |

## Compatibility and regression tests · 23 December 2026

The [hosted test run](https://github.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/actions/runs/51292146653) used isolated Joomla installations, PHP 8.3 and MariaDB 10.11. Both Joomla 5.4.0 and 6.0.0 passed each check below.

- Install 1.0.0 from the generated ZIP and check the enabled extension, installed manifest and editor asset.
- Remove it, verify the files and registration are gone, then install the checksum-verified 0.9.1 package.
- Upgrade to 1.0.0 and compare the module ID and stored parameters.
- Publish a fixture module, request an article with a populated text field and check for the Tabs markup and value. Unpublish it and confirm the module disappears.
- Remove the upgraded module and check the article and administrator login page still respond.

The Chromium editor fixture passed bulk add, duplication, conditional controls, unique names, all eight layout choices, light and dark text colours, 390 px gallery width, article preview and Escape focus return. The fixture intercepts article requests locally. PHP rendering and Node regressions also passed.

## Performance and accessibility review

On PHP 8.4.28 CLI with 50 synthetic rows per layout and 100 timed renders after warmup, median template times ranged from 0.575 to 0.693 ms across eight layouts. The 95th percentiles ranged from 0.804 to 1.871 ms. This measures template work including icons and placeholders, excluding CMS, database, network and field plugin time. See [benchmark.php](../tests/benchmark.php). The dispatcher skips fully paused individual lists without group selections. Eligible requests still prepare article fields via Joomla, so third-party plugins can dominate page times.

Keyboard checks cover dialog return focus and layout controls. The frontend tabs use a tab list, a single selected control and labelled panels. The accordion uses native disclosure controls. These checks do not constitute a full accessibility audit.

# Version 0.9.1 verification

## JoomlaDemo.xyz · 23 December 2026

Joomla Extensions Update installed 0.9.1 over 0.9.0. Manage Extensions confirmed enabled site module 528 at 0.9.1, with no further update pending. All 23 installer files matched the tag. The local build, GitHub asset and Joomla feed agreed on SHA-256 `072287b8f56e91d6d5b70e73702460c784f5da93087fe39d289b50f4c7988eb0`.

| Test | Observed result |
| --- | --- |
| Dark theme | Inactive tiles inherited white at 85% opacity over #0f151d, approximately 13.34 to 1 compared with 1.36 to 1 before the fix. Selected, hovered and keyboard-focused tiles used white on #15598b, approximately 7.41 to 1. Ratios use computed Chrome colours. |
| Layout controls | Each of the eight tiles updated the native selector and pressed state. Tab moved focus from Vertical to Horizontal with a visible outline. |
| Field picker | Removing Version and Video in the unsaved form and adding both together restored IDs 3, 2, 1 and 4. All 244 control names were unique. |
| Article preview | Article 2 showed zero, Demo-0.1 and the ACF YouTube iframe after lazy loading. Escape returned focus to Article preview. |
| Restoration | Closing without saving discarded all temporary edits. The complete module 128 record matched the original and was unlocked. A fresh HTTP 200 guest response contained fields 2, 1 and 4, the original 11 px padding and no restricted Members value. |

PHP and JavaScript syntax checks, rendering fixtures and three Node tests passed. Editor interactions were tested in connected Chrome because local Chromium was unavailable. These live checks covered the dark administrator theme. Video playback and other Joomla installations were outside the checks.

# Version 0.9.0 verification

Run the existing PHP and Node checks below. Template fixtures cover nesting, escaping, invalid markup, repeated tokens, inaccessible placeholders and preservation of prepared output. An optional local editor fixture runs with Playwright and Chromium using `node tests/editor.cjs`. Set CHROMIUM to a local executable if needed.

## JoomlaDemo.xyz · 22 December 2026

All 23 installer files matched the v0.9.0 tag. GitHub, the local ZIP and the Joomla update feed agreed on SHA-256 `75adbbe9d7827746a78f040d0ca4f12b907e320d7e01fffd9d257a42d0b999ed`. Joomla Extensions Update reported success. The local Chromium executable was unavailable, so the editor interactions below were exercised in connected Chrome on JoomlaDemo.

| Check | Observed result |
| --- | --- |
| Layout choice | Eight tiles rendered. Selecting Grid, Tabs and Vertical changed the corresponding Joomla selector. The dark theme exposed poor contrast on unselected tiles. |
| Duplication | With Video removed from the unsaved form, duplicating Price to Video preserved the custom label and HTML template while selecting ID 4. |
| Bulk selection | Starting with no rows, selecting all four fields produced IDs 3, 2, 1 and 4 with 244 distinct names for 244 controls. |
| Format controls | Image showed six image controls, Website showed four link controls, native output hid the format-specific controls and Currency showed decimals, number style and currency. |
| Article preview | Saving a Price template and loading article 2 showed EUR 0.00 in strong markup, Version Demo-0.1 and an ACF YouTube iframe. Escape returned focus to Article preview. Playback was outside this check. |
| Restoration | The full module 128 record matched the original, unlocked. A fresh guest request returned HTTP 200, Price (0), Version, Video and the original 11 px padding. Members and the temporary currency template were absent. |

# Version 0.8.0 verification

The PHP fixtures cover formatting, zero, invalid dates, image sizing, escaping, link targets, missing sources, operators, group logic and all three new layouts. Node tests check row actions, reset and transfer validation.

## JoomlaDemo.xyz · 22 December 2026

All 22 installer files matched the tag. Only en-GB language files were included. The GitHub asset, local ZIP and Joomla feed agreed on SHA-256 `7f4212137bdcb645b1d9bd8068e7fec5e0bc864097c7256913a063755acd5b1f`. Joomla Extensions Update upgraded 0.7.0 to 0.8.0. Manage Extensions showed enabled module 528 at 0.8.0 and no further package was pending.

| Check | Observed result |
| --- | --- |
| Editor and transfer | All four rows had 60 settings. Import and re-export matched exactly. The fourth condition persisted after reopening. |
| Article 2 | All eight layouts returned HTTP 200. Definition list emitted dt and dd. Opening Version in Accordion closed Price. |
| Tabs | Arrow keys, Home and End selected the expected panels. Video loaded the ACF YouTube iframe. At 391 px the hidden Video tab gave way to Price and keyboard navigation skipped Video. |
| Formatting | Guest output included EUR 0.00, 0.00% and 0.00. The suffix and button read the accessible Version value. The restricted Members placeholder resolved to empty and the restricted value was absent. |
| Links | Website button carried the expected URL, new-tab target and rel attributes. Telephone formatting removed spaces. Regular Labs Email Protector rewrote the server markup and Chrome confirmed the final mailto destination. No contact action was triggered. |
| Conditions | A failing second group removed Video under All and allowed it under Any when the first group passed. |
| Restoration | Module 128 matched the full pre-upgrade record and had no checkout lock. A fresh guest request showed Price (0), Version and ACF Video in order with the original 11 px padding. |

Date and image rendering were tested with PHP fixtures. The demo article was left unchanged. Video playback and other Joomla installations were outside the live checks.

# Version 0.7.0 verification

The PHP fixtures exercise grouped output in all five layouts with three new presets, escaped headings, responsive fallback and side spacing. Node tests cover transfer validation, invalid options, numeric boundaries, zero comparisons, warnings, row ordering and reset behaviour.

## JoomlaDemo.xyz · 22 December 2026

All 20 ZIP files matched the release tag. The local installer, GitHub asset and update feed agreed on SHA-256 `c93ab4538196a48db911b13242a0c8b86c6ec084cb9e02f960c25b706f68b066`. Joomla Extensions Update upgraded 0.6.0 to 0.7.0. Manage Extensions confirmed enabled site module 528 and a fresh update check returned no pending package.

| Check | Live result |
| --- | --- |
| Transfer | Cancel left the form intact. Incompatible JSON was rejected. Import and re-export through the text box reproduced four rows and 45 settings exactly. The operating system file picker and download destination were outside this test. |
| Templates and reset | Applying Price's template to Version retained ID 1. Cancel kept the group. Confirm restored the defaults and retained ID 1. A conflicting group mode produced a row 3 warning. |
| Design | All three swatches selected their corresponding preset. The public grid had 8 px top and 24 px left padding and a 12 px bottom margin with legacy CSS temporarily cleared. |
| Responsive text | At 1280, 820 and 391 CSS pixels the label measured 22, 16 and 13 px. Values measured 20, 17 and 14 px. The icon measured 19 px on desktop and inherited label sizes on smaller screens. |
| Groups | Product details started closed. Enter opened it and Space closed it. Full-page checks covered fixed, initially open and initially closed groups across Vertical, Horizontal, Table, Cards and Grid. |
| Guest output | All five requests returned HTTP 200 with Price (0), Version and the ACF Video embed in order. The video condition used Price equal to 0. Members stayed restricted. Playback was outside this check. |
| Restoration | The complete module 128 record matched the original with no checkout lock. A fresh guest request showed the original order, Video and 11 px padding. |

# Version 0.6.0 verification

The dispatcher fixtures verify paused rows, group inclusion, duplicate precedence and reactivation. The 0.5.0 rendering and row tests remain part of the release checks.

## JoomlaDemo.xyz · 22 December 2026

The 0.6.0 ZIP matched all 19 tagged installer files. The local build, published asset and Joomla feed agreed on SHA-256 `daa142d2fca08bb0ea884bee90d9c23de53575a2a91bce18c1790a32f0e77368`. Joomla Extensions Update upgraded the site from 0.5.0. Manage Extensions confirmed 0.6.0 enabled under ID 528. No further update remained.

| Test | Result |
| --- | --- |
| Row management | ACF, #2, custom label and heading filters each found one of four rows. Expand all opened only the visible row's three sections. Collapse all closed them. Selecting Price twice showed a duplicate warning. Saving with Version filtered in preserved all four rows in order. |
| Style transfer | Pasting Price onto Version changed only the four differing style values (alignment, border style, width and radius). Undo restored every control. Repeating the paste persisted both 10 px radii. |
| Preview and pause | The sample panel showed 49.90 and omitted paused Video. The guest article showed the real value 0 and omitted the Video embed. |
| Reactivation | With Price equals 0 enabled, Vertical, Horizontal, Grid, Cards and Table each returned HTTP 200 with Price, Version and the ACF YouTube embed. No restricted Members value or price sample appeared. Playback was outside this test. |
| Restoration | Module 128 matched its complete saved record with no checkout lock. A fresh guest request returned HTTP 200 with original order, zero, custom CSS and Video. |

# Version 0.5.0 verification

The PHP fixtures cover all five layouts, access-filtered comparisons, disabled rules, All and Any, empty and numeric zero values, list selections, alignment, headings, width, responsive span limits and decoration. Run `php -d zend.assertions=1 -d assert.exception=1 tests/render.php`. Run `node --test tests/rows.test.cjs` for row ordering and reset checks. Release packaging also checks JavaScript syntax.

## JoomlaDemo.xyz live checks · 22 December 2026

Joomla updated extension 528 from 0.4.0 through Extensions Update. Manage Extensions showed the enabled site module at 0.5.0. The release ZIP matched the update feed and all 18 installer files matched the tag. SHA-256 was `e9ba0be8467a893f17ad687e23b8f6747f3440731df22326c71737092fc7da4f`.

| Check | Observed result |
| --- | --- |
| Module 128 editor | Four rows had 132 distinct controls. Save & Close persisted both Video conditions, mobile visibility and the Price decoration. The sample preview hid Video on mobile and showed it on tablet and desktop. |
| Article 2 in Chrome | Price spanned the grid with a blue background, 12 px corners and Product details heading. Video rendered a YouTube iframe at 1280 and 820 px. At about 390 px it had no visible box but remained in the HTML. Playback was outside this check. |
| Rules and access | Price equal to zero and Version containing Demo passed together. Nine further guest requests covered all five layouts and returned HTTP 200. All rejected a failed second test, Any accepted a passing first test, and zero counted as filled. Numeric comparisons passed. An inaccessible Members field failed a negative test. Price could control Video even when omitted from the display list. No restricted value appeared. |
| Restoration | The entire module record matched the pre-upgrade copy with no checkout lock. Guests saw Price (0), Version and ACF Video in order with the original CSS. No update remained for extension 528. |

# Version 0.4.0 verification

The site owner installed 0.4.0. We verified the enabled site module in JoomlaDemo.xyz under Manage Extensions. The GitHub ZIP and Joomla feed matched the local SHA-256 `68b6d57330af01433b452911e31d5923e5ad073f096648d0c411da5dafb0da4f`.

| Check | Live result |
| --- | --- |
| Design and Text & icons | All 23 values saved exactly, including hex colours, font sizes, alignment and responsive choices. |
| Layouts and presets | All five layouts returned HTTP 200. Paper, Ocean, Forest and Midnight supplied the expected background colours. |
| Icon position | The star rendered before and after the label and before and after the value in separate runs. |
| Grid and Cards | Both produced 3 columns at 1280 px, 2 at 820 px and 1 at about 390 px. Scroll width matched client width in all six checks. |
| Custom CSS | Existing 11 px padding overrode 18 px visual padding. The ACF player retained its video ID. |
| Reset | After saving, all visual values were cleared. Cards, Price's star and the original custom CSS remained. |
| Restoration | The complete module record matched its pre-test snapshot, including order, assignment and empty editor lock. Guests saw Price, Version and Video, including the zero price. Members stayed hidden. |

The responsive test used Chrome and Cassiopeia on the demo site. Fixed columns can make a sidebar video impractically small even when there is no overflow. No Joomla 5.4 run or video playback test was performed.

## Automated checks for 0.4.0

Run `php -d zend.assertions=1 -d assert.exception=1 tests/render.php` and `node --test tests/rows.test.cjs`. The fixtures cover palette defaults, CSS precedence, numeric limits, class names, responsive column definitions, icon placement, reset isolation and the earlier row and rendering cases.

# Version 0.3.0 verification

On 22 December 2026, JoomlaDemo.xyz discovered 0.3.0 through the registered update site. Joomla’s **Extensions → Update** screen upgraded only BREDC Easy Custom Fields Display from 0.2.3. Manage Extensions then showed 0.3.0. A new check returned no pending update. Allow the XML cache to refresh after publication.

The release asset, feed and local build matched SHA-256 `0fb637551751554ce1ad5b14ca4506bf3f55c133c1eb93863006a8fde36487a9`.

| Live check | Result |
| --- | --- |
| Save and reopen | All 11 Price options persisted after dragging Price below Version, removing Members and adding Members back in the same edit. All 48 controls had distinct IDs and names. |
| Five layouts | Vertical, Horizontal, Table, Cards and Grid returned HTTP 200 with the expected labels, icons, affixes, classes and CSS. |
| Price and access | Chrome displayed **★ Monthly price** and **€0/month**. Members stayed hidden from guests. |
| Empty Version | Hide omitted the row, Keep retained it without affixes, and replacement mode displayed **[On request]** with test brackets. |
| ACF Video | The embed retained its YouTube ID. |
| Restoration | All module settings and article field values matched the original snapshots. The editor was unlocked. |

Tested on Joomla 6.2.2. Joomla 5.4, other ACF types, video playback and signed-in member output were not tested in this run.

## Automated checks

Run `php -d zend.assertions=1 -d assert.exception=1 tests/render.php` and `node --test tests/rows.test.cjs`. The fixtures cover the five layouts, label overrides, first-row precedence, text escaping, affixes, icons, CSS precedence, classes, zero and empty values, plugin markup, access filtering and row renumbering with a custom caption.

# Joomla 0.2.3 verification

On 22 December 2026, JoomlaDemo.xyz successfully installed the public release over 0.2.2. Manage Extensions showed the enabled site module at 0.2.3. The installer includes LICENSE and NOTICE.txt.

- The locally built installer, GitHub release asset and published feed matched SHA-256 `e692fa66db1abe8b1c375aa23198086a7a897b401a202262ec0e54f057db7307`.
- Joomla registered the enabled update site. A module-only update check recorded a successful fetch with no warning and no pending version.
- The module settings matched the pre-test snapshot, including field order. The guest page returned HTTP 200 with Price, Version and ACF Video, a visible zero price and no restricted member value.

The subsequent 0.3.0 upgrade verified the native updater. The 0.2.3 installation used Install from URL. The tests do not establish compatibility with every ACF plugin or Joomla 5.4.

# Joomla 0.2.2 verification

The editor keeps each dropdown name, ID and label aligned with the row order. This applies only to the BREDC field list.

Run `node --test tests/rows.test.cjs` to simulate a duplicate index, removal in the middle, reinsertion, moving a row and clearing the list. Run `php -d zend.assertions=1 tests/render.php` for field selection, upgrades and layouts.

## Live results on JoomlaDemo.xyz

The public 0.2.2 release ZIP installed over 0.2.1. In module 128, removing Members and appending it before saving produced four distinct dropdown names and IDs. After saving and reopening, Price, Version, Video and Members remained in that order.

Removing Version from the middle, adding it again and dragging it to the top also survived saving and reopening. Guest output showed Version, Price and Video with the original YouTube ID and zero price. Members remained hidden. The complete module configuration matched the original snapshot after restoration.

## Live regression procedure

1. Record the module settings. Start with Members, Price, Version and Video.
2. Remove Members, append it again, and check the four dropdowns have unique names and IDs.
3. Save and reopen. Confirm Price, Version, Video and Members remain in order.
4. Repeat with a middle row and drag it to another position. Verify guest output and restore the saved settings.

## Historical results for 0.2.1

Tested on JoomlaDemo.xyz with Joomla 6.2.2, Cassiopeia and a guest-facing single article. These results cover the installed upgrade and one ACF field type. Joomla 5.4, other ACF types, signed-in member output and video playback remain unverified.

| Check | Result |
| --- | --- |
| Upgrade from 0.2.0 | Members, Price, Version and Video retained their order and saved CSS. |
| Drag and save | Moving Video to the top persisted after reopening. The guest page showed Video, Price and Version. |
| Add on a freshly opened form | The new row had a unique name. Selecting Video twice rendered one player. |
| Remove then add before saving | **Failed.** See reproduction below. |
| Group only | Version, Price and Video appeared. Members remained hidden. |
| Empty selection and no group | No module output. |
| Layouts | Vertical, Horizontal, Table, Cards and Grid returned HTTP 200 with the expected layout markup. |
| Labels and style | Cards hid labels when disabled. Container padding and custom label colour appeared in the expected markup. |
| Field values | Zero remained visible. ACF Video rendered the saved YouTube ID. |
| Responsive player | Chrome loaded a 262 × 148 iframe on desktop and 288 × 162 at a 390 px viewport without horizontal module overflow. |
| Cleanup | Original module settings, order, assignment and public output restored. |

## Known issue with row names

1. Start with four or more saved rows.
2. Remove the first row, then add a row at the end without saving.
3. Inspect the final two dropdowns. On the test site they shared the same form name and ID.
4. Saving different selections in those rows retained only the later selection for that key.

**Workaround for 0.2.1 only** — Save and close after removing a row. Reopen before adding. For a simple replacement, change the existing dropdown.

Regression criteria for a fix include unique names and IDs after repeated removal and insertion, and unchanged selections and order after saving and reopening. Test the sequence on a disposable module.

[Back to the user guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display)
