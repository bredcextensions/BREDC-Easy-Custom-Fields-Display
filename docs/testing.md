# Joomla 0.2.1 verification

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

**Workaround** — Save and close after removing a row. Reopen before adding. For a simple replacement, change the existing dropdown.

Regression criteria for a fix include unique names and IDs after repeated removal and insertion, and unchanged selections and order after saving and reopening. Test the sequence on a disposable module.

[Back to the user guide](README.md)
