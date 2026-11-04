"""Build the initial manual updater upload from immutable committed Git bytes."""
import argparse
import hashlib
import json
from pathlib import Path
import re
import subprocess
import zipfile

ROOT = Path(__file__).resolve().parents[2]


def git(*args):
    return subprocess.check_output(['git', '-C', str(ROOT), *args])


def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--base', default='4860aaf')
    parser.add_argument('--commit', default='HEAD')
    args = parser.parse_args()
    for ref in (args.base, args.commit):
        if not re.fullmatch(r'HEAD|[a-f0-9]{7,40}', ref):
            raise ValueError('Use HEAD or a commit hash.')
    base = git('rev-parse', '--verify', args.base + '^{commit}').decode().strip()
    commit = git('rev-parse', '--verify', args.commit + '^{commit}').decode().strip()
    changed = git('diff', '--name-status', '--no-renames', base, commit).decode().splitlines()
    special = {
        'config/defaults.php', 'docs/APPLICATION-UPDATES.md',
        'docs/UPGRADING.md', 'docs/DISTRIBUTION-UPGRADING.md',
        'tools/run-application-update.php', 'tools/recover-application-update.php',
        'docs/EPCR-REMOVAL.md',
        'docs/WIND-LOCATION-SETUP.md',
        'docs/HELP-WORKFLOW-CONSISTENCY-20261104.md',
        'docs/WIND-MAPS-RADAR-VIEWPORT.md',
        'docs/UPDATE-ROLLOUT-HANDOFF.md',
    }
    files = {'app/Views/auth/login.php', 'app/Views/installer.php'}
    for line in changed:
        status, path = line.split('\t')
        # Legacy server files are inert through registry/route retirement; never delete them here.
        if path.startswith('modules/epcr/'):
            continue
        if path in special or path.startswith(('app/', 'modules/', 'plugins/', 'themes/', 'public/', 'database/migrations/')):
            if status == 'D':
                raise ValueError('Manual review required for deleted runtime file: ' + path)
            files.add(path)
    for path in files:
        if '..' in path or '\\' in path or path.startswith('/') or any(
            part.startswith('.') or part.lower() in {'storage', 'uploads', 'backups', 'logs'}
            for part in path.split('/')
        ) or path == 'config/app.php':
            raise ValueError('Protected package path: ' + path)
    required = {'app/Updates/Gate.php', 'app/Updates/Engine.php', 'app/release.json',
                'app/bootstrap.php', 'database/migrations/115_application_release_check.sql',
                'tools/recover-application-update.php', 'docs/APPLICATION-UPDATES.md'}
    if not required.issubset(files):
        raise ValueError('Bootstrap inventory is incomplete.')
    output = ROOT / 'outputs'
    output.mkdir(exist_ok=True)
    label = 'opshub-combined-update-20261104-' + commit[:7]
    archive = output / (label + '.zip')
    entries = []
    payload = {path: git('show', commit + ':' + path) for path in sorted(files)}
    with zipfile.ZipFile(archive, 'x', compression=zipfile.ZIP_DEFLATED) as package:
        for path, data in payload.items():
            package.writestr(path, data)
            entries.append({'path': path, 'bytes': len(data), 'sha256': hashlib.sha256(data).hexdigest()})
    with zipfile.ZipFile(archive) as package:
        assert len(package.infolist()) == len(entries)
        assert package.testzip() is None
        for entry in entries:
            data = package.read(entry['path'])
            assert len(data) == entry['bytes'] and hashlib.sha256(data).hexdigest() == entry['sha256']
    manifest = {'format': 'manual-bootstrap-upload', 'source_commit': commit,
                'base_commit': base, 'files': entries}
    archive.with_suffix('.manifest.json').write_text(json.dumps(manifest, indent=2), encoding='utf-8')
    digest = hashlib.sha256(archive.read_bytes()).hexdigest()
    Path(str(archive) + '.sha256').write_text(digest + '  ' + archive.name + '\n', encoding='ascii')
    (output / (label + '-INSTALL.txt')).write_text(
        'OPSHUB updater bootstrap - MANUAL UPLOAD, not a signed future release.\n\n'
        'Back up the site and database. In a quiet window, extract the ZIP into the existing site root, '
        'preserving paths. Keep config/app.php, storage, all .htaccess files and server-only data. '
        'Let pre-existing requests/CLI workers finish. Apply pending Core migrations 115 and 116 in System > Updates. '
        'These add a disabled metadata-check job and retire ePCR activation flags. No operational data is deleted.\n\n'
        'Read docs/APPLICATION-UPDATES.md and docs/UPDATE-ROLLOUT-HANDOFF.md. The public publisher '
        'verification key is included; its private key stays on the publishing workstation. '
        'Open Application release updates and use Prepare private update storage once on supported '
        'hosting, using the signed-in administrator session without extra credential prompts. Local development '
        'uses signed /updates/release.zip with release-server checks off. The future planned feed is '
        'https://ke8vpc.net/hub/updates/stable.json; no endpoint was created or enabled.\n\n'
        'Future publisher-signed releases can be placed at updates/release.zip and inspected in '
        'System > Updates > Application release updates. Approval and verified database/site backups '
        'are required before file changes. This bootstrap ZIP itself cannot use that workflow.\n\n'
        'Includes the prior installer Select all and default login-description fixes. '
        'ePCR is removed from module discovery, navigation, setup, Help and agency settings. '
        'Existing drafts, identifiers and audit records are retained. Old server files need not be deleted. '
        'Wind monitoring settings now offer online U.S. ZIP lookup and an explicit device location button. '
        'Review and apply a proposed location, then save settings. No new schema is needed for location lookup. '
        'Help now reflects the current single-agency, monitoring, passkey and signed-update workflows. '
        'Maps includes monitored Wind stations for authorized users. Manual wind entry/readout is retired without deleting legacy evidence. Radar adds viewport fitting, expanded viewing and full screen. '
        'No automatic deployment or migration has occurred. Local checks passed; isolated hosted '
        'MySQL, backup/recovery and full update acceptance remain required before operational use.\n'
        'Source commit: ' + commit + '\n', encoding='utf-8')
    print(f'PACKAGE={archive}\nFILES={len(entries)}\nSHA256={digest}')


if __name__ == '__main__':
    main()
