"""Offline GitHub event, credential, schema and stale-commit safety checks."""
import contextlib, hashlib, io, json, os, pathlib, sys, tempfile, unittest
from unittest.mock import patch
import deploy
import github_actions as actions
from test_deploy import remote


class GitHubTests(unittest.TestCase):
    def environment(self, **updates):
        env={'GITHUB_ACTIONS':'true','GITHUB_REPOSITORY':actions.REPOSITORY,'GITHUB_REF':actions.REF,'GITHUB_EVENT_NAME':'push','GITHUB_SHA':'a'*40,'OPSHUB_DREAMHOST_AUTO_DEPLOY':'true'}
        env.update(updates)
        return env

    def test_context_guards(self):
        actions.check_context(self.environment(),True)
        for changes in [{'GITHUB_ACTIONS':'false'},{'GITHUB_REPOSITORY':'other/repo'},{'GITHUB_REF':'refs/heads/test'},{'GITHUB_EVENT_NAME':'pull_request'},{'GITHUB_SHA':'bad'},{'OPSHUB_DREAMHOST_AUTO_DEPLOY':'false'}]:
            with self.subTest(changes=changes),self.assertRaises(RuntimeError):actions.check_context(self.environment(**changes),True)
        actions.check_context(self.environment(OPSHUB_DREAMHOST_AUTO_DEPLOY=''),False)

    def test_exact_repository_url_forms(self):
        for origin in ['git@github.com:KE8VPC/ema-operations-hub.git','https://github.com/KE8VPC/ema-operations-hub.git','https://github.com/KE8VPC/ema-operations-hub']:
            deploy.validate_origin(origin)
        for origin in ['https://github.com/other/ema-operations-hub','https://github.com/KE8VPC/ema-operations-hub/extra','https://github.com.evil.example/KE8VPC/ema-operations-hub','https://user@github.com/KE8VPC/ema-operations-hub','']:
            with self.subTest(origin=origin),self.assertRaisesRegex(RuntimeError,'repository origin'):deploy.validate_origin(origin)

    def test_manual_approval(self):
        env=self.environment(GITHUB_EVENT_NAME='workflow_dispatch',OPSHUB_DREAMHOST_AUTO_DEPLOY='false')
        actions.check_context(env,False)
        with self.assertRaisesRegex(RuntimeError,'approval input'):actions.check_context(env,True)
        env['OPSHUB_MANUAL_DEPLOY_APPROVAL']='DEPLOY OPSHUB'
        actions.check_context(env,True)

    def test_stale_source(self):
        env=self.environment()
        with patch.object(actions.subprocess,'check_output',side_effect=['b'*40,'a'*40+' refs/heads/main']):
            with self.assertRaisesRegex(RuntimeError,'triggering commit'):actions.check_checkout(pathlib.Path('.'),env)
        with patch.object(actions.subprocess,'check_output',side_effect=['a'*40,'b'*40+' refs/heads/main']):
            with self.assertRaisesRegex(RuntimeError,'stale run'):actions.check_checkout(pathlib.Path('.'),env)
        with patch.object(actions.subprocess,'check_output',side_effect=['a'*40,'a'*40+' refs/heads/main']):actions.check_checkout(pathlib.Path('.'),env)

    def test_schema_matching_and_drift(self):
        with tempfile.TemporaryDirectory() as tmp:
            root=pathlib.Path(tmp);(root/'database/migrations').mkdir(parents=True);(root/'database/migrations/001.sql').write_text('SELECT 1;')
            module=root/'modules/weather/migrations';module.mkdir(parents=True);(module/'001.sql').write_bytes(b'SELECT 1;\n')
            status={'core_migrations':['001.sql'],'module_migrations':[{'module_id':'weather','migration':'001.sql','checksum':hashlib.sha256(b'SELECT 1;\r\n').hexdigest()}]}
            status['module_migration_files']={'weather/001.sql':{'checksum':status['module_migrations'][0]['checksum'],'lf_checksum':hashlib.sha256(b'SELECT 1;\n').hexdigest()}}
            deploy.validate_schema(root,status)
            with self.assertRaisesRegex(RuntimeError,'Core migration'):deploy.validate_schema(root,{**status,'core_migrations':[]})
            with self.assertRaisesRegex(RuntimeError,'Module migration ledger'):deploy.validate_schema(root,{**status,'module_migrations':[]})
            status['module_migrations'][0]['checksum']='0'*64
            with self.assertRaisesRegex(RuntimeError,'checksum'):deploy.validate_schema(root,status)

    def test_retired_epcr_schema_on_fresh_and_upgraded_sites(self):
        with tempfile.TemporaryDirectory() as tmp:
            root=pathlib.Path(tmp)
            migration=root/'modules/epcr/migrations/001_epcr_drafts.sql'
            migration.parent.mkdir(parents=True)
            migration.write_bytes(b'SELECT 1;\n')
            status={'core_migrations':[],'module_migrations':[],'module_migration_files':{}}
            deploy.validate_schema(root,status)
            checksum=hashlib.sha256(migration.read_bytes()).hexdigest()
            status['module_migrations']=[{'module_id':'epcr','migration':migration.name,'checksum':checksum}]
            status['module_migration_files']['epcr/'+migration.name]={'checksum':checksum,'lf_checksum':checksum}
            deploy.validate_schema(root,status)
            status['module_migration_files'].clear()
            with self.assertRaisesRegex(RuntimeError,'checksum'):deploy.validate_schema(root,status)
            for name in ('modules/epcr/routes.php','modules/developer-example/routes.php'):
                self.assertFalse(deploy.allowed(name))
                self.assertFalse(remote.allowed(name))

    def test_key_policy_and_apply_arguments(self):
        env=self.environment()
        env['RUNNER_TEMP']=tempfile.gettempdir()
        env.update(OPSHUB_DEPLOY_MODE='deploy', DREAMHOST_SSH_KEY='-----BEGIN OPENSSH PRIVATE KEY-----\nfixture-not-a-real-key\n-----END OPENSSH PRIVATE KEY-----')
        seen={}
        def call_deploy():
            seen['args']=list(sys.argv)
            key=pathlib.Path(sys.argv[sys.argv.index('--ssh-key')+1])
            seen['key']=key
            self.assertTrue(key.is_file())
            policy=pathlib.Path(sys.argv[sys.argv.index('--automation-policy')+1])
            self.assertFalse(policy.is_relative_to(deploy.ROOT))
            approval=json.loads(policy.read_text())
            self.assertTrue(approval['enabled'])
            self.assertEqual(approval['target'],'ke8vpc@iad1-shared-b8-35.dreamhost.com:/home/ke8vpc/ke8vpc.net/opshub')
            self.assertEqual(approval['health_url'],'https://ke8vpc.net/opshub/login')
            self.assertEqual(approval['health_url'],deploy.HEALTH_URL)
        with patch.dict(os.environ,env,clear=True),patch.object(sys,'argv',['github_actions.py']),patch.object(actions,'check_checkout'),patch.object(actions.subprocess,'run') as key_check,patch.object(deploy,'main',side_effect=call_deploy):
            key_check.return_value.returncode=0
            actions.main()
        self.assertIn('--schema-check',seen['args']);self.assertIn('--apply',seen['args']);self.assertFalse(seen['key'].exists())
        env.pop('DREAMHOST_SSH_KEY')
        with patch.dict(os.environ,env,clear=True),patch.object(sys,'argv',['github_actions.py']),patch.object(actions,'check_checkout'),self.assertRaisesRegex(RuntimeError,'repository secret'):actions.main()

    def test_canonical_health_and_failure_guards(self):
        from unittest.mock import MagicMock
        response=MagicMock();response.status=200;response.geturl.return_value='https://ke8vpc.net/opshub/login';response.read.return_value=b'<input name="password">'
        with patch.object(remote.urllib.request,'urlopen') as request:
            request.return_value.__enter__.return_value=response
            remote.check_health()
            self.assertEqual(request.call_args.args[0],deploy.HEALTH_URL)
            response.geturl.return_value='https://other.example/login'
            with self.assertRaisesRegex(RuntimeError,'health check'):remote.check_health()
            response.geturl.return_value=deploy.HEALTH_URL;response.read.return_value=b'error page'
            with self.assertRaisesRegex(RuntimeError,'health check'):remote.check_health()
        for invalid in ['http://ke8vpc.net/opshub/login','https://www.auglaize.co/hub/login','https://ke8vpc.net/login']:
            with self.subTest(url=invalid),self.assertRaisesRegex(RuntimeError,'Unexpected health URL'):remote.check_health(invalid)

    def test_remote_schema_does_not_stage_or_bootstrap(self):
        with tempfile.TemporaryDirectory() as tmp:
            target=pathlib.Path(tmp)/'hub';(target/'config').mkdir(parents=True);(target/'config/app.php').write_text('private fixture')
            base=pathlib.Path(tmp)/'private';out=io.StringIO()
            status={'core_migrations':[],'module_migrations':[],'module_migration_files':{}}
            with patch.object(remote,'TARGET',target),patch.object(remote,'BASE',base),patch('sys.stdin',io.StringIO('{"mode":"schema"}')),patch.object(remote.subprocess,'check_output',return_value=json.dumps(status).encode()) as query,contextlib.redirect_stdout(out):remote.main()
            self.assertEqual(json.loads(out.getvalue()),status)
            self.assertFalse(base.exists())
            code=query.call_args.args[0][2]
            self.assertIn('READ ONLY',code);self.assertNotIn('bootstrap',code);self.assertNotIn('password',out.getvalue())


if __name__=='__main__':unittest.main()
