import json, urllib.request, hashlib
from pathlib import Path
raw = urllib.request.urlopen('https://api.neris.fsri.org/v1/openapi.json', timeout=30).read()
data = json.loads(raw)
schemas = data['components']['schemas']
names = ['DispatchUnitResponsePayload', 'IncidentUnitResponsePayload', 'ActionTacticPayload', 'ActionPayload', 'AidPayload', 'TypeAidValue', 'TypeAidDirectionValue', 'TypeActionValue', 'TypeActionTacticValue', 'TypeNoactionValue']
for name in list(names):
    for prop in schemas[name].get('properties', {}).values():
        for item in [prop] + prop.get('anyOf', []):
            ref = item.get('$ref', '')
            if ref and ref.split('/')[-1].startswith('Type'):
                names.append(ref.split('/')[-1])
excerpt = {name: schemas[name] for name in dict.fromkeys(names)}
Path('modules/neris-reporting/data/response-reference-1.5.1.json').write_text(json.dumps({'source':'https://api.neris.fsri.org/v1/openapi.json','checked':'2026-10-07','version':data['info']['version'],'source_sha256':hashlib.sha256(raw).hexdigest(),'schemas':excerpt}, indent=2)+'\n', encoding='utf-8')
for name, schema in excerpt.items():
    print(name, json.dumps({'required':schema.get('required'),'enum':schema.get('enum'),'properties':{key:{k:v for k,v in value.items() if k in ['type','$ref','anyOf','items']} for key,value in schema.get('properties',{}).items()}}, separators=(',', ':')))
