"""Offline immutable-archive and text-only compatibility guards; no signing/deployment."""
import hashlib,importlib.util,json,sys,tempfile,unittest,zipfile
from pathlib import Path
from unittest.mock import patch
spec=importlib.util.spec_from_file_location('builder',Path(__file__).with_name('build-update-compatible-install.py'))
builder=importlib.util.module_from_spec(spec);spec.loader.exec_module(builder)

class CompatibilityTests(unittest.TestCase):
    def test_text_only(self):
        self.assertEqual(builder.compatible_text(b'a\nb\n',b'a\r\nb\r\n'),b'a\r\nb\r\n')
        for source,target in [(b'a',b'b'),(b'a\0',b'a\0'),(b'valid',b'\xff')]:
            with self.subTest(target=target),self.assertRaises((RuntimeError,UnicodeError)):
                builder.compatible_text(source,target)

    def fixture(self,folder,name,data):
        archive=folder/(name+'.zip');items={'app/release.json':b'{"build":9,"version":"1.3.57"}','app/Example.php':data}
        with zipfile.ZipFile(archive,'w') as z:
            for path,value in items.items():z.writestr(path,value)
        Path(str(archive)+'.manifest.json').write_text(json.dumps([{'path':p,'bytes':len(v),'sha256':builder.digest(v)} for p,v in items.items()]))
        Path(str(archive)+'.build.json').write_text(json.dumps({'build':9,'version':'1.3.57','source_commit':'fixture'}))
        return archive

    def test_new_output_preserves_inputs_and_records_source_bytes(self):
        with tempfile.TemporaryDirectory() as temp:
            root=Path(temp);canonical=self.fixture(root,'canonical',b'<?php\n// same\n');baseline=self.fixture(root,'baseline',b'<?php\r\n// same\r\n');out=root/'compatible.zip'
            original={p:p.read_bytes() for p in [canonical,baseline]}
            args=['builder',str(canonical),str(baseline),str(root),str(out)]
            with patch.object(sys,'argv',args):builder.main()
            with zipfile.ZipFile(out) as z:self.assertEqual(z.read('app/Example.php'),b'<?php\r\n// same\r\n')
            entry=next(e for e in json.loads(Path(str(out)+'.manifest.json').read_text()) if e['path']=='app/Example.php')
            self.assertEqual(entry['source_sha256'],builder.digest(b'<?php\n// same\n'))
            for path,value in original.items():self.assertEqual(path.read_bytes(),value)
            with patch.object(sys,'argv',args),self.assertRaisesRegex(RuntimeError,'immutable'):builder.main()

    def test_code_difference_stops_before_output(self):
        with tempfile.TemporaryDirectory() as temp:
            root=Path(temp);canonical=self.fixture(root,'canonical',b'<?php // changed');baseline=self.fixture(root,'baseline',b'<?php // original');out=root/'out.zip'
            with patch.object(sys,'argv',['builder',str(canonical),str(baseline),str(root),str(out)]),self.assertRaisesRegex(RuntimeError,'runtime differs'):builder.main()
            self.assertFalse(out.exists());self.assertFalse((root/'out-files').exists())

if __name__=='__main__':unittest.main()
