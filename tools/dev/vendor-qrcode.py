"""Vendor official qrcode-generator 2.0.4, preserving the enrollment page's pinned SRI."""
import base64
import hashlib
import io
import json
from pathlib import Path
import tarfile
import urllib.request

VERSION = '2.0.4'
ROOT = Path(__file__).resolve().parents[2]
SRI = 'sha384-e9EFD6BGC90bkW9aDV5xbbBfzwN7G8YImHao2lfLVKV/hPB0E0go+H3I64h7oHtA'
COMMIT = '83b7e8fe3fddd3b0368dbafd6ce56995bd25e3c8'
LICENSE_URL = f'https://raw.githubusercontent.com/kazuhikoarase/qrcode-generator/{COMMIT}/LICENSE'


def download(url, limit):
    with urllib.request.urlopen(url, timeout=30) as response:
        data = response.read(limit + 1)
        if len(data) > limit:
            raise RuntimeError('Download exceeds the reviewed size limit')
        return data


url = f'https://registry.npmjs.org/qrcode-generator/-/qrcode-generator-{VERSION}.tgz'
metadata = json.loads(download('https://registry.npmjs.org/qrcode-generator/' + VERSION, 300000))
if metadata['name'] != 'qrcode-generator' or metadata['version'] != VERSION or metadata['dist']['tarball'] != url or metadata['gitHead'] != COMMIT:
    raise RuntimeError('Unexpected upstream package identity')
archive = download(url, 5000000)
integrity = 'sha512-' + base64.b64encode(hashlib.sha512(archive).digest()).decode()
if metadata['dist']['integrity'] != integrity:
    raise RuntimeError('Official npm archive integrity mismatch')
files = {}
with tarfile.open(fileobj=io.BytesIO(archive), mode='r:gz') as package:
    for destination, source in {'qrcode.js': 'package/dist/qrcode.js'}.items():
        member = package.getmember(source)
        if not member.isfile() or member.size > 500000:
            raise RuntimeError('Unexpected archive member: ' + source)
        files[destination] = package.extractfile(member).read()
actual_sri = 'sha384-' + base64.b64encode(hashlib.sha384(files['qrcode.js']).digest()).decode()
if actual_sri != SRI:
    raise RuntimeError('JavaScript differs from the existing pinned enrollment SRI')
# npm omits the license file; retain the notice from its exact published source commit.
files['LICENSE.txt'] = download(LICENSE_URL, 20000)
if hashlib.sha256(files['LICENSE.txt']).hexdigest() != '3a850fa5f08101db6f40676c2786e10bd2cd5fff7b12ffdf1e0c434d4e49d90c':
    raise RuntimeError('Pinned upstream MIT notice mismatch')
output = ROOT / 'public/assets/vendor' / ('qrcode-generator-' + VERSION.replace('.', '-'))
output.mkdir(parents=True, exist_ok=True)
for name, data in files.items():
    (output / name).write_bytes(data)
manifest = {'name': 'qrcode-generator', 'version': VERSION, 'source': url, 'source_commit': COMMIT, 'license_source': LICENSE_URL, 'registry_integrity': integrity,
            'script_sri': SRI, 'files': {name: hashlib.sha256(data).hexdigest() for name, data in files.items()}}
(output / 'manifest.json').write_bytes((json.dumps(manifest, indent=2) + '\n').encode('utf-8'))
print('Vendored qrcode-generator 2.0.4; official npm SHA-512, existing enrollment SRI and MIT notice verified.')
