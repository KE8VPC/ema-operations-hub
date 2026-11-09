"""Offline tests for rollback and activation gates; no production access."""
import hashlib, importlib.util, pathlib, tarfile, tempfile, unittest
from unittest.mock import patch
from test_deploy import remote
import watch_push

class RecoveryTests(unittest.TestCase):
    def test_restore_only_changed_code(self):
        with tempfile.TemporaryDirectory() as tmp:
            root = pathlib.Path(tmp)/'hub'; root.mkdir()
            (root/'index.php').write_bytes(b'old')
            (root/'config').mkdir(); (root/'config/app.php').write_bytes(b'secret')
            stage=pathlib.Path(tmp)/'stage';stage.mkdir()
            with tarfile.open(stage/'site-before.tar.gz','w:gz') as archive: archive.add(root,arcname='hub')
            (root/'index.php').write_bytes(b'new');(root/'public').mkdir();(root/'public/new.php').write_bytes(b'new')
            before={'index.php':hashlib.sha256(b'old').hexdigest(),'public/new.php':None}
            after={name:hashlib.sha256(b'new').hexdigest() for name in before}
            with patch.object(remote,'TARGET',root):
                remote.restore_code(stage,list(before),before,after)
                remote.restore_code(stage,list(before),before,after)
            self.assertEqual((root/'index.php').read_bytes(),b'old')
            self.assertFalse((root/'public/new.php').exists())
            self.assertEqual((root/'config/app.php').read_bytes(),b'secret')
            (root/'index.php').write_bytes(b'concurrent')
            with patch.object(remote,'TARGET',root),self.assertRaisesRegex(RuntimeError,'concurrent'):
                remote.restore_code(stage,['index.php'],before,after)
            self.assertEqual((root/'index.php').read_bytes(),b'concurrent')

    def test_release_boundaries(self):
        watch_push.validate_delta(['app/Core/Example.php','public/assets/app.css'])
        for name in ['database/migrations/123.sql','modules/weather/migrations/1.php','app/Updates/Engine.php','tools/windows-deploy/remote.py','modules/weather/module.json','plugins/pager-audio/plugin.json']:
            with self.assertRaisesRegex(RuntimeError,'Manual release review'): watch_push.validate_delta([name])

    def test_default_inactive(self):
        import json,sys
        policy=pathlib.Path(__file__).with_name('push-policy.example.json')
        self.assertFalse(json.loads(policy.read_text())['enabled'])
        with patch.object(sys,'argv',['watch_push.py','--policy',str(policy),'--checkout',str(policy.parent/'unused')]),self.assertRaisesRegex(RuntimeError,'inactive'):
            watch_push.main()

if __name__=='__main__': unittest.main()
