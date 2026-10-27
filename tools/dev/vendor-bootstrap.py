"""Vendor pinned official Bootstrap files; verify registry integrity and existing app SRI."""
import base64, hashlib, io, json, pathlib, tarfile, urllib.request
VERSION = '5.3.8'
ROOT = pathlib.Path(__file__).resolve().parents[2]
SRI = {
 'bootstrap.min.css': 'sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB',
 'bootstrap.bundle.min.js': 'FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI',
}
def download(url, limit):
 with urllib.request.urlopen(url, timeout=45) as response:
  data = response.read(limit + 1)
  if len(data) > limit: raise RuntimeError('Download size limit exceeded')
  return data
metadata = json.loads(download('https://registry.npmjs.org/bootstrap/' + VERSION, 200000))
url = 'https://registry.npmjs.org/bootstrap/-/bootstrap-' + VERSION + '.tgz'
if metadata['dist']['tarball'] != url: raise RuntimeError('Unexpected package URL')
archive = download(url, 12000000)
expected = 'sha512-' + base64.b64encode(hashlib.sha512(archive).digest()).decode()
if metadata['dist']['integrity'] != expected: raise RuntimeError('Package integrity mismatch')
sources = {'bootstrap.min.css':'package/dist/css/bootstrap.min.css', 'bootstrap.min.css.map':'package/dist/css/bootstrap.min.css.map', 'bootstrap.bundle.min.js':'package/dist/js/bootstrap.bundle.min.js', 'bootstrap.bundle.min.js.map':'package/dist/js/bootstrap.bundle.min.js.map', 'LICENSE.txt':'package/LICENSE'}
files = {}
with tarfile.open(fileobj=io.BytesIO(archive), mode='r:gz') as package:
 for name, source in sources.items():
  member = package.getmember(source)
  if not member.isfile() or member.size > 5000000: raise RuntimeError('Unexpected archive member')
  files[name] = package.extractfile(member).read()
for name, integrity in SRI.items():
 if base64.b64encode(hashlib.sha384(files[name]).digest()).decode() != integrity: raise RuntimeError('Pinned application SRI mismatch: ' + name)
# Bootstrap's official bundle includes Popper; retain its complete MIT notice as well.
POPPER_VERSION = '2.11.8'
if metadata.get('peerDependencies', {}).get('@popperjs/core') != '^' + POPPER_VERSION: raise RuntimeError('Unexpected Bootstrap Popper dependency')
popper_meta = json.loads(download('https://registry.npmjs.org/@popperjs/core/' + POPPER_VERSION, 200000))
popper_url = 'https://registry.npmjs.org/@popperjs/core/-/core-' + POPPER_VERSION + '.tgz'
if popper_meta['dist']['tarball'] != popper_url: raise RuntimeError('Unexpected Popper URL')
popper_archive = download(popper_url, 5000000)
popper_integrity = 'sha512-' + base64.b64encode(hashlib.sha512(popper_archive).digest()).decode()
if popper_meta['dist']['integrity'] != popper_integrity: raise RuntimeError('Popper integrity mismatch')
with tarfile.open(fileobj=io.BytesIO(popper_archive), mode='r:gz') as package:
 member = package.getmember('package/LICENSE.md')
 if not member.isfile() or member.size > 100000: raise RuntimeError('Unexpected Popper license member')
 files['POPPER-LICENSE.txt'] = package.extractfile(member).read()
output = ROOT / 'public/assets/vendor' / ('bootstrap-' + VERSION)
output.mkdir(parents=True, exist_ok=True)
for name, data in files.items(): (output/name).write_bytes(data)
manifest = {'version':VERSION,'source':url,'registry_integrity':expected,'popper_notice':{'version':POPPER_VERSION,'source':popper_url,'registry_integrity':popper_integrity},'files':{name:hashlib.sha256(data).hexdigest() for name,data in files.items()}}
(output/'manifest.json').write_bytes((json.dumps(manifest, indent=2) + '\n').encode('utf-8'))
print('Vendored Bootstrap', VERSION, 'from official npm distribution; registry SHA512 and pinned CSS/JS SRI verified.')
