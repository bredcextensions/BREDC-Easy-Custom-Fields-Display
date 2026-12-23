# Publishing a Joomla module update

1. Update the manifest version, [user guide](https://docs.bredc.com/extensions/extensions-modules/bredc-easy-custom-fields-display) and test report. Keep the update site URL stable.
2. From a clean checkout run `python3 tools/package.py v1.0.0` with the intended tag. This creates a reproducible installer and a local preview of the feed. Test on staging. Do not commit the ZIP or the preview before the release.
3. Publish a stable GitHub release from main with a matching version tag. The packaging workflow runs PHP and JavaScript tests, uploads the installer and verifies the downloaded bytes.
4. The workflow updates only the root `updates.xml` on main, and only for the current latest stable release. If publication fails, check the Actions log and confirm the asset before retrying. Never replace an installer already advertised through the feed.
5. Compare the SHA-256 in the [public feed](https://raw.githubusercontent.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/main/updates.xml) with the release ZIP. Check the module update site in Joomla. Versions through 0.2.2 need one manual installation of 0.2.3 or later.

The installer includes the GPL text and notice. The repository's documentation, workflows and tests stay out of the installation directory.

## Compatibility checks

Before publishing, review the [compatibility workflow](../.github/workflows/compatibility.yml). It runs on code changes and can also be dispatched manually. Its temporary Joomla sites use synthetic articles. The script removes only the module installed in each runner. Never point this test at a real database.

Use `php -d zend.assertions=1 -d assert.exception=1 tests/benchmark.php` for a repeatable template measurement. Inspect the percentile results for unexpected changes on the same host. Verify the actual frontend separately because CMS queries, plugin preparation and embeds are outside the benchmark.
