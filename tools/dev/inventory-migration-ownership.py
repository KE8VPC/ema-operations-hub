"""Inventory tracked SQL identities and byte-identical copies; never rewrite SQL."""
from pathlib import Path
from collections import defaultdict
import hashlib
import json
import subprocess

root = Path(__file__).resolve().parents[2]
paths = subprocess.check_output(['git', 'ls-files', '--', 'database/migrations/*.sql',
                                 'modules/*/migrations/*.sql', 'plugins/*/migrations/*.sql'],
                                cwd=root, text=True).splitlines()
groups = defaultdict(list)
records = []
for name in sorted(paths):
    file = root / name
    data = file.read_bytes()
    sha = hashlib.sha256(data).hexdigest()
    parts = file.relative_to(root).parts
    owner = 'core' if parts[0] == 'database' else parts[1]
    record = {'path': name, 'ledger_owner': owner, 'migration': file.name,
              'bytes': len(data), 'sha256': sha, 'crlf': data.count(b'\r\n'),
              'lf_only': data.count(b'\n') - data.count(b'\r\n')}
    records.append(record)
    groups[sha].append(name)
duplicates = [{'sha256': sha, 'paths': names} for sha, names in groups.items() if len(names) > 1]
output = root / 'outputs' / 'migration-ownership.json'
output.parent.mkdir(parents=True, exist_ok=True)
output.write_text(json.dumps({'warning': 'Distinct ledger identities must remain on disk even when SQL bytes match. This inventory never authorizes removal, renaming or checksum changes.',
                             'records': records, 'byte_identical_groups': duplicates}, indent=2) + '\n')
print(f'{len(records)} tracked migrations inventoried; {len(duplicates)} byte-identical groups. No SQL or ledger changed.')
print(output)
