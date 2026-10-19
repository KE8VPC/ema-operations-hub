"""Executed over SSH stdin protocol; never placed in the public site."""
import fcntl, hashlib, json, os, pathlib, shutil, subprocess, sys, tarfile, tempfile

TARGET = pathlib.Path('/home/dh_2xwy54/auglaize.co/hub')
BASE = pathlib.Path('/home/dh_2xwy54/.opshub-deploy')

def allowed(name):
    p = pathlib.PurePosixPath(name)
    return (bool(p.parts) and not p.is_absolute() and '..' not in p.parts and
            p.parts[0] in {'app', 'config', 'modules', 'plugins', 'public', 'themes', 'index.php', 'robots.txt', 'site.webmanifest'} and
            not any(x.startswith('.') for x in p.parts) and name != 'config/app.php' and
            p.suffix.lower() not in {'.sql', '.sqlite', '.sqlite3', '.db', '.dump', '.bak', '.zip', '.gz', '.log'})

def safe(name):
    if not allowed(name):
        raise RuntimeError('Protected path: ' + name)
    dest = TARGET / name
    for part in [dest, *dest.parents]:
        if part.is_symlink():
            raise RuntimeError('Symlink in destination: ' + name)
        if part == TARGET:
            break
    if dest.exists() and not dest.is_file():
        raise RuntimeError('Destination is not a regular file')
    return dest

def digest(path):
    return hashlib.sha256(path.read_bytes()).hexdigest() if path.exists() else None

def make_public_parents(directory):
    missing = []
    while not directory.exists():
        missing.append(directory)
        directory = directory.parent
    for directory in reversed(missing):
        directory.mkdir(mode=0o755)
        os.chmod(directory, 0o755)

def main():
    os.umask(0o077)
    req = json.load(sys.stdin)
    if TARGET.is_symlink() or TARGET.resolve() != TARGET or not (TARGET / 'config/app.php').is_file():
        raise RuntimeError('Expected installed target missing or redirected')
    if req['mode'] == 'plan':
        before = {name: digest(safe(name)) for name in req['files']}
        changes = [name for name, value in req['files'].items() if before[name] != value]
        print(json.dumps({'changes': changes, 'before': before}, indent=2))
        return
    if BASE.is_symlink():
        raise RuntimeError('Backup base is a symlink')
    BASE.mkdir(mode=0o700, exist_ok=True)
    if req['mode'] == 'stage':
        print(json.dumps({'stage': tempfile.mkdtemp(prefix='run-', dir=BASE)}))
        return
    if req['mode'] != 'apply':
        raise RuntimeError('Unknown mode')
    stage = pathlib.Path(req['stage'])
    if stage.parent != BASE or not stage.name.startswith('run-') or stage.is_symlink() or not stage.is_dir():
        raise RuntimeError('Invalid staging directory')
    with open(BASE / 'deploy.lock', 'a') as lock:
        fcntl.flock(lock, fcntl.LOCK_EX | fcntl.LOCK_NB)
        for name in req['files']:
            if digest(safe(name)) != req['before'][name]:
                raise RuntimeError('Production changed since preview; run again')
        payload = stage / 'files'
        payload.mkdir(mode=0o700)
        with tarfile.open(stage / 'payload.tar') as tar:
            members = tar.getmembers()
            if len(members) != len(req['files']) or {m.name for m in members} != set(req['files']):
                raise RuntimeError('Archive manifest mismatch')
            for member in members:
                if not member.isfile() or not allowed(member.name):
                    raise RuntimeError('Unsafe archive member')
                dest = payload / member.name
                dest.parent.mkdir(parents=True, exist_ok=True)
                with tar.extractfile(member) as src, open(dest, 'wb') as out:
                    shutil.copyfileobj(src, out)
                if digest(dest) != req['files'][member.name]:
                    raise RuntimeError('Payload hash mismatch')
        php = shutil.which('php')
        dump = shutil.which('mysqldump')
        if not php or not dump:
            raise RuntimeError('PHP and mysqldump required before deployment')
        for path in payload.rglob('*.php'):
            subprocess.run([php, '-l', str(path)], check=True, stdout=subprocess.DEVNULL)
        # Load configuration only; do not bootstrap the app or run migrations.
        code = '$d=require $argv[1];$l=require $argv[2];$c=array_replace_recursive($d,$l);$db=$c["db"];'
        code += '$p=new PDO("mysql:host=".$db["host"].";port=".($db["port"]??3306).";dbname=".$db["name"].";charset=utf8mb4",$db["user"],$db["password"],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);'
        code += '$q=$p->prepare("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_TYPE=? AND (ENGINE IS NULL OR ENGINE<>?)");'
        code += '$q->execute(["BASE TABLE","InnoDB"]);echo json_encode(["db"=>$db,"non_innodb_tables"=>$q->fetchAll(PDO::FETCH_COLUMN)]);'
        backup_info = json.loads(subprocess.check_output([php, '-r', code, str(TARGET / 'config/defaults.php'), str(TARGET / 'config/app.php')]))
        db = backup_info['db']
        if backup_info['non_innodb_tables']:
            raise RuntimeError('Consistent no-lock backup requires InnoDB tables; non-InnoDB tables: ' + ', '.join(backup_info['non_innodb_tables']))
        def quoted(value):
            return '"' + str(value).replace('\\', '\\\\').replace('"', '\\"').replace('\n', '\\n').replace('\r', '\\r') + '"'
        credentials = stage / 'mysql.cnf'
        try:
            credentials.write_text('[client]\n' + ''.join(k + '=' + quoted(v) + '\n' for k, v in {'host': db['host'], 'port': db.get('port', 3306), 'user': db['user'], 'password': db['password']}.items()))
            with open(stage / 'database.sql', 'wb') as out:
                # Shared-hosting DB users may lack PROCESS and EVENT. OPSHUB
                # schedules jobs from tables; it does not create native events
                # or custom tablespaces. Preserve routines and triggers.
                subprocess.run([dump, '--defaults-extra-file=' + str(credentials), '--single-transaction', '--skip-lock-tables', '--no-tablespaces', '--routines', '--triggers', '--hex-blob', '--', db['name']], stdout=out, check=True)
        finally:
            credentials.unlink(missing_ok=True)
        if (stage / 'database.sql').stat().st_size == 0:
            raise RuntimeError('Empty database backup')
        with tarfile.open(stage / 'site-before.tar.gz', 'w:gz') as tar:
            tar.add(TARGET, arcname='hub', recursive=True)
        with tarfile.open(stage / 'site-before.tar.gz') as tar:
            for member in tar:
                if member.isfile():
                    with tar.extractfile(member) as stream:
                        while stream.read(1024 * 1024):
                            pass
        journal = {'before': req['before'], 'after': req['files'], 'target': str(TARGET)}
        (stage / 'manifest.json').write_text(json.dumps(journal, indent=2))
        for name in req['files']:
            if digest(safe(name)) != req['before'][name]:
                raise RuntimeError('Production changed during backup; run again')
        changed = []
        try:
            for name, value in req['files'].items():
                dest = safe(name)
                if digest(dest) == value:
                    continue
                make_public_parents(dest.parent)
                fd, temp = tempfile.mkstemp(prefix='.opshub-', dir=dest.parent)
                try:
                    with os.fdopen(fd, 'wb') as out:
                        out.write((payload / name).read_bytes())
                    os.chmod(temp, dest.stat().st_mode & 0o777 if dest.exists() else 0o644)
                    os.replace(temp, dest)
                finally:
                    if os.path.exists(temp): os.unlink(temp)
                changed.append(name)
            for name, value in req['files'].items():
                if digest(safe(name)) != value:
                    raise RuntimeError('Post-copy verification failed: ' + name)
        finally:
            (stage / 'applied.json').write_text(json.dumps(changed))
        print(json.dumps({'applied': len(changed), 'backup': str(stage), 'database_modified': False}))

if __name__ == '__main__':
    main()
