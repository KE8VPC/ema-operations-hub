"""Disposable Git repository and ephemeral signing key; no network or deployment."""
from pathlib import Path
import tempfile,subprocess,shutil,json,base64,hashlib,zipfile
root=Path(__file__).resolve().parents[2]
with tempfile.TemporaryDirectory(prefix='opshub-publisher-test-') as temp:
    task=Path(temp).resolve();repo=task/'source';repo.mkdir();(repo/'app/Updates').mkdir(parents=True);(repo/'app/Core').mkdir();(repo/'tools/dev').mkdir(parents=True)
    for name in ['Trust.php','Package.php']:shutil.copyfile(root/'app/Updates'/name,repo/'app/Updates'/name)
    shutil.copyfile(root/'tools/dev/publish-application-release.php',repo/'tools/dev/publish-application-release.php')
    (repo/'app/Core/Migrations.php').write_text("<?php class Migrations {const APP_VERSION = '1.3.57';}",encoding='utf-8')
    (repo/'app/release.json').write_text('{"build":1,"version":"1.3.57"}',encoding='utf-8');(repo/'app/example.php').write_text('<?php // old',encoding='utf-8')
    def git(*args):return subprocess.check_output(['git','-c','core.autocrlf=false','-C',str(repo),*args],stderr=subprocess.DEVNULL).decode().strip()
    git('init','-q');git('config','user.name','Updater Fixture');git('config','user.email','updater@example.invalid');git('config','core.hooksPath',str(task/'no-hooks'));git('add','.');git('commit','-qm','baseline');base=git('rev-parse','HEAD')
    (repo/'app/example.php').write_text('<?php // new',encoding='utf-8');(repo/'app/Core/FixtureDependency.php').write_text('<?php // new dependency',encoding='utf-8');git('add','.');git('commit','-qm','candidate')
    command=['php','-d','extension=zip','-d','extension=sodium',str(repo/'tools/dev/publish-application-release.php')]
    key=task/'ephemeral.key';subprocess.check_output(command+['--create-key='+str(key)],stderr=subprocess.STDOUT)
    out=task/'release';subprocess.check_output(command+['--key='+str(key),'--base-ref='+base,'--base-build=1','--base-version=1.3.57','--build=2','--version=1.3.57','--package-url=https://updates.provider.org/release.zip','--output='+str(out)],stderr=subprocess.STDOUT)
    envelope=json.loads((out/'stable.json').read_text());feed=json.loads(base64.b64decode(envelope['payload']));assert feed['package_sha256']==hashlib.sha256((out/'release.zip').read_bytes()).hexdigest()
    with zipfile.ZipFile(out/'release.zip') as z:
        assert z.testzip() is None;assert z.read('payload/app/example.php')==b'<?php // new';assert json.loads(z.read('payload/app/release.json'))['build']==2
    assert (out/'opshub-update-1-to-2.zip').read_bytes()==(out/'release.zip').read_bytes()
    manifest=json.loads((out/'manifest.json').read_text());assert manifest['files'][0]['path']=='app/Core/FixtureDependency.php' and manifest['files'][0]['previous_sha256'] is None
    old_inventory=task/'old.json';old_inventory.write_text(json.dumps([{'path':'app/example.php','sha256':hashlib.sha256(b'old baseline').hexdigest()}]))
    deployed_hash=hashlib.sha256(b'<?php // old\r\n').hexdigest();overlay=task/'overlay.json';overlay.write_text(json.dumps({'files':[{'path':'app/example.php','sha256':deployed_hash}]}))
    alternate=task/'deployed-baseline';subprocess.check_output(command+['--key='+str(key),'--base-ref='+base,'--base-build=1','--base-version=1.3.57','--build=2','--version=1.3.57','--package-url=https://updates.provider.org/release.zip','--output='+str(alternate),'--baseline-manifest='+str(old_inventory),'--baseline-manifest='+str(overlay)],stderr=subprocess.STDOUT)
    with zipfile.ZipFile(alternate/'release.zip') as z:
        manifest=json.loads(z.read('manifest.json'));assert next(f for f in manifest['files'] if f['path']=='app/example.php')['previous_sha256']==deployed_hash
    refreshed=task/'refresh';subprocess.check_output(command+['--key='+str(key),'--refresh-feed='+str(out/'stable.json'),'--output='+str(refreshed)],stderr=subprocess.STDOUT)
    newfeed=json.loads(base64.b64decode(json.loads((refreshed/'stable.json').read_text())['payload']));assert newfeed['package_sha256']==feed['package_sha256'];assert newfeed['package_url']==feed['package_url']
    local=task/'local-release';subprocess.check_output(command+['--local','--key='+str(key),'--base-ref='+base,'--base-build=1','--base-version=1.3.57','--build=2','--version=1.3.57','--output='+str(local)],stderr=subprocess.STDOUT)
    assert (local/'release.zip').is_file() and not (local/'stable.json').exists();assert json.loads((local/'publication.json').read_text())['workflow']=='local'
    original=hashlib.sha256((local/'release.zip').read_bytes()).hexdigest();promoted=task/'server-feed'
    subprocess.check_output(command+['--feed-for='+str(local/'release.zip'),'--key='+str(key),'--package-url=https://updates.provider.org/releases/2/release.zip','--output='+str(promoted)],stderr=subprocess.STDOUT)
    promoted_feed=json.loads(base64.b64decode(json.loads((promoted/'stable.json').read_text())['payload']));assert promoted_feed['package_sha256']==original;assert hashlib.sha256((local/'release.zip').read_bytes()).hexdigest()==original
    assert promoted_feed['package_url']=='https://updates.provider.org/releases/2/release.zip'
    print('PASS offline publisher: ephemeral key, isolated Git diff, signed ZIP/feed self-verification, exact deployed baseline overlays, target bytes and feed refresh without package mutation. No network/deployment.')
