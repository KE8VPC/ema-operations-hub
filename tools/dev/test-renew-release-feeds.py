import importlib.util
from pathlib import Path
import subprocess
import tempfile
from types import SimpleNamespace

spec=importlib.util.spec_from_file_location('renew',Path(__file__).with_name('renew-release-feeds.py'))
module=importlib.util.module_from_spec(spec);spec.loader.exec_module(module)
with tempfile.TemporaryDirectory() as tmp:
    key=Path(tmp)/'fixture.key';key.write_text('not a real key')
    calls=[]
    def run(command,**kwargs):
        calls.append((command,kwargs))
        return SimpleNamespace(returncode=1 if len(calls)==1 else 0,stdout='fixture',stderr='')
    results=module.renew({'key':str(key)},run)
    assert len(calls)==2 and [r['success'] for r in results]==[False,True]
    for command,kwargs in calls:
        assert '--refresh' in command and '--apply' in command and '--bridge' not in command
        assert kwargs['timeout']==1800 and kwargs['env']['GCM_INTERACTIVE']=='Never'
    def timeout(*args,**kwargs):raise subprocess.TimeoutExpired('fixture',1)
    assert all(not r['success'] for r in module.renew({'key':str(key)},timeout))
    try:module.renew({'key':str(Path(__file__).resolve())},run);raise AssertionError('Repository key accepted')
    except RuntimeError:pass
print('Renewal orchestration checks passed: both channels, failure isolation, timeout, noninteractive credentials and key boundary; no network.')
