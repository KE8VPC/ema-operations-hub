"""Inspect an already built customer ZIP without installing it or opening a database."""
import concurrent.futures
import hashlib
import io
import json
from pathlib import Path, PurePosixPath
import subprocess
import sys
import zipfile

archive = Path(sys.argv[1]).resolve()
root = Path(__file__).resolve().parents[2]
manifest = json.loads(Path(str(archive) + '.manifest.json').read_text(encoding='utf-8-sig'))
build = json.loads(Path(str(archive) + '.build.json').read_text(encoding='utf-8-sig'))
source = subprocess.check_output(['git', '-C', str(root), 'archive', '--format=zip', build['source_commit']])
overrides = {'README.md': 'docs/DISTRIBUTION-README.md', 'docs/UPGRADING.md': 'docs/DISTRIBUTION-UPGRADING.md'}
checks = 0


def check(condition, message):
    global checks
    if not condition:
        raise AssertionError(message)
    checks += 1


with zipfile.ZipFile(archive) as package, zipfile.ZipFile(io.BytesIO(source)) as committed:
    names = package.namelist()
    check(len(names) > 250 and len(names) == len(set(n.lower() for n in names)), 'Incomplete or duplicate package')
    check(set(names) == {entry['path'] for entry in manifest}, 'Inventory differs from ZIP')
    for entry in manifest:
        name = entry['path']
        data = package.read(name)
        check(not PurePosixPath(name).is_absolute() and '..' not in PurePosixPath(name).parts and '\\' not in name and ':' not in name, 'Unsafe path: ' + name)
        check(hashlib.sha256(data).hexdigest() == entry['sha256'] and len(data) == entry['bytes'], 'Payload digest mismatch: ' + name)
        check(not name.startswith(('.git/', 'outputs/', '.codex', 'tools/dev/')) and name not in ('config/app.php', 'storage/installed.lock'), 'Private/developer file: ' + name)
        if name.startswith('storage/'):
            check(name in ('storage/.htaccess', 'storage/cache/.gitkeep', 'storage/logs/.gitkeep', 'storage/uploads/.gitkeep'), 'Runtime data: ' + name)
        if name.endswith(('.sqlite', '.db')):
            check(name in ('modules/weather/data/weather-resources.sqlite', 'modules/hazmat/data/epa-list-of-lists.sqlite'), 'Unexpected database: ' + name)
        check(not name.startswith(('modules/epcr/', 'modules/developer-example/')), 'Retired/developer module: ' + name)
        if name == 'app/release.json':
            expected = json.dumps({'build': build['build'], 'version': build['version']}, separators=(',', ':')).encode()
            check(data == expected, 'Release identity does not match selected customer build')
        else:
            original = committed.read(overrides.get(name, name))
            if 'source_sha256' in entry:
                receipt = json.loads(archive.with_name(build['format_compatibility']).read_text())
                data.decode('utf-8');original.decode('utf-8')
                check(b'\0' not in data and data.replace(b'\r\n',b'\n') == original.replace(b'\r\n',b'\n')
                      and hashlib.sha256(original).hexdigest() == entry['source_sha256'] == receipt['source_sha256'][name]
                      and receipt['target_build'] == build['build'], 'Invalid signed-stream text-format compatibility: '+name)
            else:
                check(data == original, 'Committed bytes changed, possibly line endings: ' + name)
    check('docs/UPDATE-QUEUE.md' in names, 'Queue operating guide missing')
    php_paths = [archive.with_name(archive.stem + '-files') / name for name in names if name.endswith('.php')]


def lint(path):
    result = subprocess.run(['php', '-l', str(path)], capture_output=True, text=True)
    return path, result


with concurrent.futures.ThreadPoolExecutor(max_workers=4) as pool:
    for path, result in pool.map(lint, php_paths):
        check(result.returncode == 0, 'Packaged PHP syntax: ' + str(path) + '\n' + result.stdout + result.stderr)

check(Path(str(archive) + '.sha256').read_text().split()[0] == hashlib.sha256(archive.read_bytes()).hexdigest(), 'ZIP hash receipt mismatch')
print(f'PASS {checks} clean-package content/committed-byte/privacy/identity checks, including {len(php_paths)} PHP files. No installer, database, upload or deployment executed.')
