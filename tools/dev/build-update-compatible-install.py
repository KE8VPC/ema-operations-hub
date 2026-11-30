"""Preserve verified release-stream text bytes without changing committed program content.

Inputs are local artifacts only. Original ZIPs are immutable; output must be new.
"""
import argparse
import hashlib
import json
from pathlib import Path
import subprocess
import zipfile

ROOT = Path(__file__).resolve().parents[2]
VERIFY = r'''
require 'app/Updates/Trust.php';require 'app/Updates/Package.php';
$defaults=require 'config/defaults.php';$key=base64_decode($defaults['updates']['public_key'],true);
$envelope=App\Updates\Trust::json(file_get_contents($argv[1].'/stable.json'));
$offer=App\Updates\Trust::signed(base64_decode($envelope['payload'],true),base64_decode($envelope['signature'],true),$key);
App\Updates\Trust::offer($offer,0,min(time(),$offer['expires']));
$manifest=App\Updates\Package::inspect($argv[1].'/release.zip',$key,$offer);
echo json_encode(['offer'=>$offer,'manifest'=>$manifest],JSON_THROW_ON_ERROR);
'''

def digest(data):
    return hashlib.sha256(data).hexdigest()

def inventory(archive):
    entries = json.loads(Path(str(archive)+'.manifest.json').read_text(encoding='utf-8-sig'))
    build = json.loads(Path(str(archive)+'.build.json').read_text(encoding='utf-8-sig'))
    with zipfile.ZipFile(archive) as package:
        names = package.namelist()
        if len(names) != len(set(names)) or set(names) != {e['path'] for e in entries}:
            raise RuntimeError('Archive inventory differs')
        data = {}
        for entry in entries:
            name = entry['path']
            if name.startswith('/') or ':' in name or '\\' in name or '..' in name.split('/'):
                raise RuntimeError('Unsafe archive path')
            value = package.read(name)
            if digest(value) != entry['sha256'] or len(value) != entry['bytes']:
                raise RuntimeError('Archive content differs: '+name)
            data[name] = value
    return entries, build, data

def compatible_text(source, historical):
    source.decode('utf-8');historical.decode('utf-8')
    if b'\0' in source or b'\0' in historical or source.replace(b'\r\n',b'\n') != historical.replace(b'\r\n',b'\n'):
        raise RuntimeError('Compatibility cannot change program content')
    return historical

def updatable(name):
    return (name.startswith(('app/','modules/','plugins/','public/','themes/'))
            and not name.startswith(('app/Updates/','modules/epcr/','modules/developer-example/'))
            and name != 'app/bootstrap.php' and '/.' not in name)

def main():
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('canonical',type=Path);parser.add_argument('baseline',type=Path)
    parser.add_argument('release_root',type=Path);parser.add_argument('output',type=Path)
    args=parser.parse_args()
    output=args.output.resolve();stage=output.with_name(output.stem+'-files')
    if output.exists() or stage.exists() or any(Path(str(output)+suffix).exists() for suffix in ['.manifest.json','.build.json','.sha256','.compatibility.json']):
        raise RuntimeError('Choose a new output; existing distributions are immutable')
    entries,build,canonical=inventory(args.canonical)
    _,base,history=inventory(args.baseline)
    current=base['build'];receipts=[];candidates=[]
    for manifest in args.release_root.glob('opshub-github-preview-*/manifest.json'):
        if not (manifest.parent/'stable.json').is_file() or not (manifest.parent/'release.zip').is_file():continue
        item=json.loads(manifest.read_text())
        if item['base_build']>=current and item['build']<=build['build']:
            candidates.append((item['base_build'],item['build'],manifest.parent))
    while current<build['build']:
        possible=sorted((c for c in candidates if c[0]==current and c[1]>current),key=lambda c:c[1],reverse=True)
        if not possible:raise RuntimeError('Missing signed predecessor after build '+str(current))
        old,new,folder=possible[0]
        verified=json.loads(subprocess.check_output(['php','-d','extension=zip','-d','extension=sodium','-r',VERIFY,str(folder.resolve())],cwd=ROOT))
        if (verified['offer']['base_build'],verified['offer']['build'])!=(old,new):raise RuntimeError('Release metadata differs from signed offer')
        with zipfile.ZipFile(folder/'release.zip') as package:
            for entry in verified['manifest']['files']:
                name=entry['path'];prior=digest(history[name]) if name in history else None
                if prior!=entry['previous_sha256']:raise RuntimeError('Historical baseline conflict: '+name)
                data=package.read('payload/'+name)
                if digest(data)!=entry['sha256']:raise RuntimeError('Historical payload differs')
                history[name]=data
        receipts.append({'build':new,'archive_sha256':digest((folder/'release.zip').read_bytes())});current=new
    if json.loads(history['app/release.json'])!={'build':build['build'],'version':build['version']}:raise RuntimeError('Historical identity differs')
    transformed={}
    for entry in entries:
        name=entry['path'];data=canonical[name]
        if updatable(name) and (name not in history or data.replace(b'\r\n',b'\n')!=history[name].replace(b'\r\n',b'\n')):
            raise RuntimeError('Committed runtime differs from the released stream: '+name)
        if name in history and history[name]!=data and data.replace(b'\r\n',b'\n')==history[name].replace(b'\r\n',b'\n'):
            canonical[name]=compatible_text(data,history[name]);transformed[name]=digest(data)
            entry['source_sha256']=digest(data);entry['sha256']=digest(canonical[name]);entry['bytes']=len(canonical[name])
    # No source-content substitution: only a reviewed CRLF/LF representation changes.
    stage.mkdir(parents=True)
    with zipfile.ZipFile(args.canonical) as original,zipfile.ZipFile(output,'x',compression=zipfile.ZIP_DEFLATED) as package:
        for entry in original.infolist():
            data=canonical[entry.filename];package.writestr(entry,data)
            dest=stage/entry.filename;dest.parent.mkdir(parents=True,exist_ok=True);dest.write_bytes(data)
    build['format_compatibility']=output.name+'.compatibility.json'
    Path(str(output)+'.manifest.json').write_text(json.dumps(entries,indent=2))
    Path(str(output)+'.build.json').write_text(json.dumps(build,indent=2))
    Path(str(output)+'.sha256').write_text(digest(output.read_bytes())+'  '+output.name+'\n')
    receipt={'baseline_build':base['build'],'baseline_sha256':digest(args.baseline.read_bytes()),'target_build':current,'releases':receipts,'source_sha256':transformed}
    Path(str(output)+'.compatibility.json').write_text(json.dumps(receipt,indent=2))
    print(f'Built {output}: {len(transformed)} verified text-format restorations, {len(receipts)} signed predecessors. No installation, SQL or network.')

if __name__=='__main__':main()
