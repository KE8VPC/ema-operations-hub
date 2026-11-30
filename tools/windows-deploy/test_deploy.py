"""Offline safety checks; uses a disposable site and never opens SSH."""
import contextlib, importlib.util, io, json, pathlib, sys, tarfile, tempfile, types, unittest
from unittest.mock import patch
import deploy

sys.modules.setdefault('fcntl', types.SimpleNamespace(LOCK_EX=1, LOCK_NB=2, flock=lambda *a: None))
spec = importlib.util.spec_from_file_location('remote', pathlib.Path(__file__).with_name('remote.py'))
remote = importlib.util.module_from_spec(spec)
spec.loader.exec_module(remote)

class SafetyTests(unittest.TestCase):
    def test_apply_refuses_bootstrap_before_backup_or_public_writes(self):
        with tempfile.TemporaryDirectory() as tmp:
            target=pathlib.Path(tmp)/'hub';base=pathlib.Path(tmp)/'private';stage=base/'run-test'
            (target/'app').mkdir(parents=True);(target/'config').mkdir();(target/'config/app.php').write_text('synthetic configuration');stage.mkdir(parents=True)
            current=target/'app/release.json';current.write_text(json.dumps({'build':2026113002,'version':'1.3.57'}))
            original=current.read_bytes();old=json.dumps({'build':2026110401,'version':'1.3.57'}).encode()
            with tarfile.open(stage/'payload.tar','w') as archive:
                member=tarfile.TarInfo('app/release.json');member.size=len(old);archive.addfile(member,io.BytesIO(old))
            request={'mode':'apply','stage':str(stage),'files':{'app/release.json':remote.hashlib.sha256(old).hexdigest()},'before':{'app/release.json':remote.digest(current)}}
            with patch.object(remote,'TARGET',target),patch.object(remote,'BASE',base),patch.object(sys,'stdin',io.StringIO(json.dumps(request))),patch.object(remote.subprocess,'run') as execute,patch.object(remote.subprocess,'check_output') as query:
                with self.assertRaisesRegex(RuntimeError,'Release identity would regress'):
                    remote.main()
                execute.assert_not_called();query.assert_not_called()
            self.assertEqual(current.read_bytes(),original)
            self.assertFalse((stage/'database.sql').exists());self.assertFalse((stage/'site-before.tar.gz').exists())

    def test_release_identity_guard(self):
        with tempfile.TemporaryDirectory() as tmp:
            target=pathlib.Path(tmp)/'hub';payload=pathlib.Path(tmp)/'payload'
            (target/'app').mkdir(parents=True);(payload/'app').mkdir(parents=True)
            current=target/'app/release.json';candidate=payload/'app/release.json'
            current.write_text(json.dumps({'build':2026113002,'version':'1.3.57'}))
            original=current.read_bytes()
            with patch.object(remote,'TARGET',target):
                for value in [{'build':2026110401,'version':'1.3.57'},{'build':2026113003,'version':'1.3.56'},{'build':2026113002,'version':'1.3.58'}]:
                    candidate.write_text(json.dumps(value))
                    with self.subTest(value=value),self.assertRaisesRegex(RuntimeError,'regress or conflict'):
                        remote.validate_release_identity(payload)
                for value in [{'build':True,'version':'1.3.57'},{'build':0,'version':'1.3.57'},{'build':2026113003,'version':'invalid'},[]]:
                    candidate.write_text(json.dumps(value))
                    with self.subTest(value=value),self.assertRaisesRegex(RuntimeError,'Invalid release identity'):
                        remote.validate_release_identity(payload)
                for value in [{'build':2026113002,'version':'1.3.57'},{'build':2026113003,'version':'1.3.57'}]:
                    candidate.write_text(json.dumps(value));remote.validate_release_identity(payload)
                candidate.unlink();remote.validate_release_identity(payload)
            self.assertEqual(current.read_bytes(),original)

    def test_protection(self):
        blocked = ['config/app.php', 'storage/a', 'database/migrations/a.sql', '.htaccess', 'public/.htaccess', '../app/x', '/app/x', 'app/a.db', 'app/.env', 'tools/restore-site-backup.php']
        for name in blocked:
            self.assertFalse(deploy.allowed(name), name)
            self.assertFalse(remote.allowed(name), name)
        for name in ['app/Core/Config.php', 'index.php', 'public/assets/main.css']:
            self.assertTrue(deploy.allowed(name))
            self.assertTrue(remote.allowed(name))

    def test_preview_and_backup_failure(self):
        with tempfile.TemporaryDirectory() as tmp:
            target = pathlib.Path(tmp) / 'hub'
            (target / 'config').mkdir(parents=True)
            (target / 'config/app.php').write_text('secret')
            (target / 'index.php').write_text('old')
            base = pathlib.Path(tmp) / 'private'
            files = {'index.php': remote.hashlib.sha256(b'new').hexdigest()}
            with patch.object(remote, 'TARGET', target), patch.object(remote, 'BASE', base):
                def call(req):
                    output = io.StringIO()
                    with patch('sys.stdin', io.StringIO(json.dumps(req))), contextlib.redirect_stdout(output):
                        remote.main()
                    return json.loads(output.getvalue())
                plan = call({'mode': 'plan', 'files': files})
                self.assertFalse(base.exists(), 'Dry run must not create staging or backups')
                stage = pathlib.Path(call({'mode': 'stage'})['stage'])
                src = pathlib.Path(tmp) / 'index.php'
                src.write_text('new')
                with tarfile.open(stage / 'payload.tar', 'w') as tar:
                    tar.add(src, arcname='index.php')
                req = {'mode': 'apply', 'files': files, 'before': plan['before'], 'stage': str(stage), 'commit': 'a'*40}
                db = {'host': 'localhost', 'name': 'test', 'user': 'test', 'password': 'secret'}
                non_innodb = {'db': db, 'non_innodb_tables': ['legacy_table']}
                with patch.object(remote.shutil, 'which', return_value='/fake/bin'), patch.object(remote.subprocess, 'check_output', return_value=json.dumps(non_innodb).encode()), patch.object(remote.subprocess, 'run') as run_command:
                    with self.assertRaisesRegex(RuntimeError, 'requires InnoDB tables'):
                        call(req)
                    self.assertFalse(any('--single-transaction' in call.args[0] for call in run_command.call_args_list))
                self.assertEqual((target / 'index.php').read_text(), 'old')
                engine_stage = pathlib.Path(call({'mode': 'stage'})['stage'])
                remote.shutil.copyfile(stage / 'payload.tar', engine_stage / 'payload.tar')
                stage = engine_stage
                req['stage'] = str(stage)
                def fail_dump(args, **kwargs):
                    if '--single-transaction' in args:
                        self.assertIn('--no-tablespaces', args)
                        self.assertNotIn('--events', args)
                        raise RuntimeError('simulated backup failure')
                backup_info = {'db': db, 'non_innodb_tables': []}
                with patch.object(remote.shutil, 'which', return_value='/fake/bin'), patch.object(remote.subprocess, 'check_output', return_value=json.dumps(backup_info).encode()), patch.object(remote.subprocess, 'run', side_effect=fail_dump):
                    with self.assertRaisesRegex(RuntimeError, 'backup failure'):
                        call(req)
                self.assertEqual((target / 'index.php').read_text(), 'old')
                self.assertEqual((target / 'config/app.php').read_text(), 'secret')
                self.assertFalse((stage / 'mysql.cnf').exists())
                fresh = pathlib.Path(call({'mode': 'stage'})['stage'])
                remote.shutil.copyfile(stage / 'payload.tar', fresh / 'payload.tar')
                stage = fresh
                req['stage'] = str(stage)
                def successful_backup(args, **kwargs):
                    if '--single-transaction' in args:
                        self.assertIn('--no-tablespaces', args)
                        self.assertNotIn('--events', args)
                        kwargs['stdout'].write(b'-- synthetic SQL backup\n')
                with patch.object(remote.shutil, 'which', return_value='/fake/bin'), patch.object(remote.subprocess, 'check_output', return_value=json.dumps(backup_info).encode()), patch.object(remote.subprocess, 'run', side_effect=successful_backup):
                    result = call(req)
                self.assertEqual(result['applied'], 1)
                self.assertEqual(json.loads((base / 'current.json').read_text())['commit'], 'a'*40)
                self.assertEqual((target / 'index.php').read_text(), 'new')
                self.assertEqual((target / 'config/app.php').read_text(), 'secret')
                self.assertTrue((stage / 'site-before.tar.gz').is_file())
                self.assertTrue((stage / 'database.sql').is_file())
                # A failed HTTP health check after copying must restore only this run's code.
                (target / 'index.php').write_text('old')
                failed_stage = pathlib.Path(call({'mode': 'stage'})['stage'])
                remote.shutil.copyfile(stage / 'payload.tar', failed_stage / 'payload.tar')
                req['stage'] = str(failed_stage)
                req['health_url'] = 'https://ke8vpc.net/opshub/login'
                req['commit'] = 'b'*40
                with patch.object(remote.shutil, 'which', return_value='/fake/bin'), patch.object(remote.subprocess, 'check_output', return_value=json.dumps(backup_info).encode()), patch.object(remote.subprocess, 'run', side_effect=successful_backup), patch.object(remote.urllib.request, 'urlopen', side_effect=RuntimeError('synthetic unhealthy login')):
                    with self.assertRaisesRegex(RuntimeError, 'previous code restored'):
                        call(req)
                self.assertEqual((target / 'index.php').read_text(), 'old')
                self.assertEqual((target / 'config/app.php').read_text(), 'secret')
                self.assertEqual(json.loads((failed_stage / 'manifest.json').read_text())['status'], 'rolled_back')
                self.assertEqual(json.loads((base / 'current.json').read_text())['commit'], 'a'*40)
                (target / 'index.php').write_text('concurrent change')
                with self.assertRaisesRegex(RuntimeError, 'changed since preview'):
                    call(req)

if __name__ == '__main__':
    unittest.main()
