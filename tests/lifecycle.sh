#!/usr/bin/env bash
# Disposable GitHub-hosted runner and database only.
set -euo pipefail
[[ "$GITHUB_ACTIONS" == true && "$RUNNER_ENVIRONMENT" == github-hosted ]]
root="$PWD"
site=$(mktemp -d)
cd "$site"
curl -fsSL --retry 2 "https://github.com/joomla/joomla-cms/releases/download/$CMS/Joomla_${CMS}-Stable-Full_Package.zip" -o cms.zip
unzip -q cms.zip
php8.3 installation/joomla.php install --no-interaction --site-name=Fixture --admin-user=Tester --admin-username=fixtureadmin \
  --admin-password="$(openssl rand -hex 18)Aa1!" --admin-email=test@example.org --db-type=mysqli --db-host=127.0.0.1 \
  --db-user=fixture --db-pass=local_fixture --db-name=fixture --db-prefix=demo_
rm -rf "$site/installation"
sql() { MYSQL_PWD=local_fixture mysql -h127.0.0.1 -ufixture -N -B fixture -e "$1"; }
ext="type='module' AND element='mod_bredceasyfields' AND client_id=0"
cli() { php8.3 cli/joomla.php "$@" --no-interaction; }
install_zip() {
  cli extension:install --path="$1"
  test "$(sql "SELECT COUNT(*) FROM demo_extensions WHERE $ext AND enabled=1")" = 1
  test "$(php8.3 -r 'echo simplexml_load_file("modules/mod_bredceasyfields/mod_bredceasyfields.xml")->version;')" = "$2"
  test -s media/mod_bredceasyfields/js/editor.js
}
remove_module() {
  local id
  id=$(sql "SELECT extension_id FROM demo_extensions WHERE $ext")
  [[ "$id" =~ ^[0-9]+$ ]]
  cli extension:remove "$id"
  test "$(sql "SELECT COUNT(*) FROM demo_extensions WHERE $ext")" = 0
  test ! -e modules/mod_bredceasyfields
  test ! -e media/mod_bredceasyfields/js/editor.js
}
zip="$root/mod_bredceasyfields-$VERSION.zip"
install_zip "$zip" "$VERSION"
remove_module
echo 'Fresh installation and removal passed'
curl -fsSL --retry 2 https://github.com/bredcextensions/BREDC-Easy-Custom-Fields-Display/releases/download/v0.9.1/mod_bredceasyfields-0.9.1.zip -o previous.zip
echo '072287b8f56e91d6d5b70e73702460c784f5da93087fe39d289b50f4c7988eb0  previous.zip' | sha256sum -c -
install_zip "$site/previous.zip" 0.9.1
sql "UPDATE demo_modules SET params=JSON_OBJECT('presentation','tabs','display_fields',JSON_ARRAY(JSON_OBJECT('field_id',1))) WHERE module='mod_bredceasyfields'"
before=$(sql "SELECT id,params FROM demo_modules WHERE module='mod_bredceasyfields'")
test -n "$before"
install_zip "$zip" "$VERSION"
test "$before" = "$(sql "SELECT id,params FROM demo_modules WHERE module='mod_bredceasyfields'")"
echo 'Upgrade and parameter preservation passed'
php8.3 -S 127.0.0.1:8077 >server.log 2>&1 &
server=$!
trap 'kill "$server" || true' EXIT
curl -fsS --retry 3 --retry-connrefused http://127.0.0.1:8077/ -o home.html
grep -q Fixture home.html
sql "$(cat "$root/tests/fixture.sql")"
article='http://127.0.0.1:8077/index.php?option=com_content&view=article&id=101'
curl -fsS "$article" -o article.html || { tail -20 server.log; exit 1; }
echo "Checking article, module and value"
grep -E "Article body|bredc-tabs|FieldValue101|<title>" article.html | cut -c1-180 || true
grep -q 'Article body' article.html
grep -q 'bredc-tabs' article.html
grep -q 'FieldValue101' article.html
sql "UPDATE demo_modules SET published=0 WHERE module='mod_bredceasyfields'"
curl -fsS "$article" -o unpublished.html
if grep -q 'bredc-tabs' unpublished.html; then exit 1; fi
echo 'Article field rendering and unpublishing passed'

remove_module
test "$(sql "SELECT COUNT(*) FROM demo_modules WHERE module='mod_bredceasyfields'")" = 0
curl -fsS "$article" -o after.html
echo "Checking article after removal"
grep -q 'Article body' after.html
curl -fsS http://127.0.0.1:8077/administrator/ -o admin.html
grep -qi '<form' admin.html
echo "Joomla $CMS lifecycle passed"
