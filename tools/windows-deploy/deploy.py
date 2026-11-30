"""Windows SSH deployment. No third-party Python packages required."""
import argparse, base64, datetime, hashlib, json, pathlib, subprocess, sys, tarfile, tempfile

HOST = 'ke8vpc@iad1-shared-b8-35.dreamhost.com'
TARGET = '/home/ke8vpc/ke8vpc.net/opshub'
HEALTH_URL = 'https://ke8vpc.net/opshub/login'
FINGERPRINT = 'SHA256:WS+44fp6yPWzY44zS3Ymp1IO0RgofkBjYE4yo0eOWuY'
ROOT = pathlib.Path(__file__).resolve().parents[2]

def allowed(name):
    p = pathlib.PurePosixPath(name)
    return (bool(p.parts) and not p.is_absolute() and '..' not in p.parts and
            p.parts[0] in {'app', 'config', 'modules', 'plugins', 'public', 'themes', 'index.php', 'robots.txt', 'site.webmanifest'} and
            p.parts[:2] not in {('modules', 'epcr'), ('modules', 'developer-example')} and
            not any(x.startswith('.') for x in p.parts) and name != 'config/app.php' and
            p.suffix.lower() not in {'.sql', '.sqlite', '.sqlite3', '.db', '.dump', '.bak', '.zip', '.gz', '.log'})

def run(args, **kw):
    return subprocess.run(args, check=True, **kw)

def validate_origin(origin):
    if origin not in {
        'git@github.com:KE8VPC/ema-operations-hub.git',
        'https://github.com/KE8VPC/ema-operations-hub.git',
        'https://github.com/KE8VPC/ema-operations-hub',
    }:
        raise RuntimeError('Unexpected repository origin')


def validate_schema(root, status):
    core = {path.name for path in (root / 'database/migrations').glob('*.sql')}
    applied = set(status['core_migrations'])
    if core != applied:
        raise RuntimeError('Core migration ledger differs; use a reviewed manual release')
    expected = {}
    for parent in ('modules', 'plugins'):
        for path in (root / parent).glob('*/migrations/*.sql'):
            expected[(path.parent.parent.name, path.name)] = path
    recorded = {(row['module_id'], row['migration']): row['checksum'] for row in status['module_migrations']}
    # Clean installs omit ePCR. Upgraded installs may retain this entry and its original file.
    retired = ('epcr', '001_epcr_drafts.sql')
    if retired not in recorded:
        expected.pop(retired, None)
    if set(expected) != set(recorded):
        raise RuntimeError('Module migration ledger differs; use a reviewed manual release')
    hosted_files = status.get('module_migration_files', {})
    for name, path in expected.items():
        proof = hosted_files.get('/'.join(name), {})
        if proof.get('checksum') != recorded[name]:
            raise RuntimeError('Hosted module migration checksum differs from its ledger: ' + str(name))
        normalized = path.read_bytes().replace(b'\r\n', b'\n')
        if hashlib.sha256(normalized).hexdigest() != proof.get('lf_checksum'):
            raise RuntimeError('Module migration content differs from source; use a reviewed manual release: ' + str(name))
    print('Hosted migration ledgers match source; no migrations will run.')


def main():
    ap = argparse.ArgumentParser(description=__doc__)
    ap.add_argument('--apply', action='store_true', help='Preview, then require typed approval and remote backups')
    ap.add_argument('--offline', action='store_true', help='Validate and list local payload only')
    ap.add_argument('--automation-policy', type=pathlib.Path, help='Previously approved private push-to-live policy; never enabled by default')
    ap.add_argument('--ssh-key', type=pathlib.Path, help='SSH identity file; defaults to the existing workstation key')
    ap.add_argument('--schema-check', action='store_true', help='Require matching hosted migration ledgers before any staging')
    ap.add_argument('--include', action='append', default=[], help='Limit a manual maintenance payload to these tracked eligible paths; repeat per file')
    args = ap.parse_args()
    automatic = False
    if args.automation_policy:
        if args.include:
            raise RuntimeError('Scoped maintenance payloads cannot use automatic publication')
        policy_path = args.automation_policy.resolve()
        if policy_path.is_relative_to(ROOT.resolve()):
            raise RuntimeError('Automation approval must be outside the source checkout')
        policy = json.loads(policy_path.read_text())
        automatic = policy.get('enabled') is True and policy.get('approval') == 'ENABLE OPSHUB PUSH TO LIVE'
        if not automatic or policy.get('target') != HOST + ':' + TARGET or policy.get('branch') != 'main' or policy.get('health_url') != HEALTH_URL:
            raise RuntimeError('Push-to-live activation approval missing or target differs')
        if not args.apply:
            raise RuntimeError('Automation policy is only valid with --apply')
    run(['git', '-C', str(ROOT), 'diff', '--quiet'])
    run(['git', '-C', str(ROOT), 'diff', '--cached', '--quiet'])
    origin = subprocess.check_output(['git', '-C', str(ROOT), 'remote', 'get-url', 'origin'], text=True).strip()
    validate_origin(origin)
    names = subprocess.check_output(['git', '-C', str(ROOT), 'ls-files', '-z']).decode().split('\0')
    files = {}
    for name in names:
        if name and allowed(name):
            path = ROOT / name
            if path.is_symlink() or not path.is_file():
                raise RuntimeError('Missing file or symlink: ' + name)
            files[name] = hashlib.sha256(path.read_bytes()).hexdigest()
    if args.include:
        if any(name not in files for name in args.include):
            raise RuntimeError('Maintenance paths must be tracked eligible application files')
        files = {name: files[name] for name in sorted(set(args.include))}
    if not files:
        raise RuntimeError('Empty payload')
    print(f'Payload: {len(files)} tracked files. Config, storage, database, hidden files and server-only files preserved.')
    if args.offline:
        print('Offline validation passed; SSH and production were not accessed.')
        return
    key = args.ssh_key or pathlib.Path.home() / '.ssh' / 'opshub_deploy'
    if not key.is_file():
        raise RuntimeError('Missing deployment key: ' + str(key))
    # Pin the user-supplied ED25519 fingerprint before trusting a scanned key.
    scan = subprocess.check_output(['ssh-keyscan', '-T', '10', '-t', 'ed25519', 'iad1-shared-b8-35.dreamhost.com'], stderr=subprocess.DEVNULL)
    with tempfile.TemporaryDirectory(prefix='opshub-deploy-') as tmp:
        tmp = pathlib.Path(tmp)
        known = tmp / 'known_hosts'
        known.write_bytes(scan)
        fingerprints = subprocess.check_output(['ssh-keygen', '-lf', str(known)], text=True)
        if not fingerprints.strip() or any(line.split()[1] != FINGERPRINT for line in fingerprints.splitlines()):
            raise RuntimeError('SSH host fingerprint does not match the supplied fingerprint')
        opts = ['-i', str(key), '-o', 'IdentitiesOnly=yes', '-o', 'BatchMode=yes', '-o', 'StrictHostKeyChecking=yes', '-o', 'ConnectTimeout=15', '-o', 'UserKnownHostsFile=' + str(known)]
        helper = pathlib.Path(__file__).with_name('remote.py').read_bytes()
        command = "python3 -c \"import base64;exec(base64.b64decode('" + base64.b64encode(helper).decode() + "'))\""
        def remote(request):
            result = subprocess.check_output(['ssh', *opts, HOST, command], input=json.dumps(request).encode())
            response = json.loads(result)
            if request['mode'] not in {'plan', 'schema', 'health'}:
                print(json.dumps(response, indent=2))
            return response
        if args.schema_check:
            validate_schema(ROOT, remote({'mode': 'schema'}))
            remote({'mode': 'health'})
            print('Canonical HTTPS login preflight passed.')
        plan = remote({'mode': 'plan', 'files': files})
        reports = ROOT / 'outputs' / 'windows-deploy'
        reports.mkdir(parents=True, exist_ok=True)
        report = reports / ('plan-' + datetime.datetime.now().strftime('%Y%m%d-%H%M%S') + '.json')
        report.write_text(json.dumps({'host': HOST, 'target': TARGET, 'payload': files, **plan}, indent=2))
        print(f"Changed or new files: {len(plan['changes'])}. Full plan: {report}")
        for name in plan['changes'][:30]:
            print('  ' + name)
        if len(plan['changes']) > 30:
            print('  ...see the full plan for remaining files.')
        if not args.apply or (not plan['changes'] and not automatic):
            print('Dry run complete. No remote files changed.' if not args.apply else 'No changes needed.')
            return
        print('Target: ' + HOST + ':' + TARGET)
        if not automatic and input('Type DEPLOY OPSHUB to back up and apply this exact plan: ') != 'DEPLOY OPSHUB':
            raise RuntimeError('Approval not given; cancelled')
        archive = tmp / 'payload.tar'
        with tarfile.open(archive, 'w') as tar:
            for name in files:
                if hashlib.sha256((ROOT / name).read_bytes()).hexdigest() != files[name]:
                    raise RuntimeError('Local payload changed since preview')
                tar.add(ROOT / name, arcname=name, recursive=False)
        stage = remote({'mode': 'stage'})['stage']
        run(['scp', *opts, str(archive), HOST + ':' + stage + '/payload.tar'])
        remote({'mode': 'apply', 'files': files, 'before': plan['before'], 'stage': stage, 'health_url': policy['health_url'] if automatic else None, 'commit': subprocess.check_output(['git','-C',str(ROOT),'rev-parse','HEAD'],text=True).strip()})
        print('Deployment finished. Perform browser acceptance checks before declaring the release accepted.')

if __name__ == '__main__':
    try:
        main()
    except (Exception, KeyboardInterrupt) as exc:
        print('STOPPED: ' + str(exc), file=sys.stderr)
        sys.exit(1)
