"""Build a reproducible installer and a matching Joomla update feed."""
from hashlib import sha256
from pathlib import Path
import re
import sys
import xml.etree.ElementTree as ET
from zipfile import ZipFile, ZipInfo

element = 'mod_bredceasyfields'
manifest = Path(element + '.xml')
root = ET.parse(manifest)
version = root.findtext('version')
if not re.fullmatch(r'[0-9]+\.[0-9]+\.[0-9]+', version) or sys.argv[1:] != ['v' + version]:
    raise SystemExit('Supply a stable vMAJOR.MINOR.PATCH tag matching the manifest')
tag = 'v' + version
repo = 'bredcextensions/BREDC-Easy-Custom-Fields-Display'
url = f'https://github.com/{repo}/releases'
if root.findtext('updateservers/server') != f'https://raw.githubusercontent.com/{repo}/main/updates.xml':
    raise SystemExit('Unexpected update site')
archive = Path(f'{element}-{version}.zip')
paths = [manifest, Path(root.findtext('scriptfile'))]
for entry in root.find('files'):
    paths.append(Path(entry.text))
paths.append(Path(root.find('media').get('folder')))
with ZipFile(archive, 'w') as package:
    for path in paths:
        for file in sorted(path.rglob('*')) if path.is_dir() else [path]:
            if file.is_dir():
                continue
            if file.is_symlink() or file.suffix not in {'.php', '.xml', '.js', '.css', '.ini', '.txt', ''}:
                raise ValueError(file)
            info = ZipInfo(file.as_posix())
            info.external_attr = 0o100644 << 16
            package.writestr(info, file.read_bytes())
with ZipFile(archive) as package:
    if package.testzip() or not {'LICENSE', 'NOTICE.txt', 'media/js/rows.js', 'src/Field/BredcRowsField.php'} <= set(package.namelist()):
        raise SystemExit('Invalid installer')
digest = sha256(archive.read_bytes()).hexdigest()
Path('updates.xml').write_text(f'''<?xml version="1.0" encoding="utf-8"?>
<updates>
  <update>
    <name>BREDC Easy Custom Fields Display</name>
    <description>Display custom fields from the current Joomla article</description>
    <element>{element}</element>
    <type>module</type>
    <client>site</client>
    <version>{version}</version>
    <infourl title="Release notes">{url}/tag/{tag}</infourl>
    <downloads>
      <downloadurl type="full" format="zip">{url}/download/{tag}/{archive.name}</downloadurl>
    </downloads>
    <sha256>{digest}</sha256>
    <tags><tag>stable</tag></tags>
    <maintainer>BREDC Extensions</maintainer>
    <maintainerurl>https://bredc.com</maintainerurl>
    <targetplatform name="joomla" version="(5[.]4|6[.])" />
    <php_minimum>8.1.0</php_minimum>
  </update>
</updates>
''', encoding='utf-8')
ET.parse('updates.xml')
print(archive, digest)
