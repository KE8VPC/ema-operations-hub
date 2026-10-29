"""Build a pinned, read-only EPA main-table catalog; no runtime/provider writes."""
from pathlib import Path
import argparse
import hashlib
import json
import sqlite3
import openpyxl

ROOT = Path(__file__).resolve().parents[2]
SOURCE_SHA = '0e2305a31195bf6182bf1582074ccfa01d77f1f058fd9f12b04ba1f66709c888'
FIELDS = ['name', 'identifier', 'comptox', 'caa_tq', 'cercla_rq', 'cwa_tq', 'epcra_302_tpq', 'epcra_304_rq', 'tri', 'rcra']


def build(source, target):
    raw = source.read_bytes()
    if hashlib.sha256(raw).hexdigest() != SOURCE_SHA:
        raise ValueError('Workbook differs from the reviewed April 2025 source; review a new edition before rebuilding.')
    workbook = openpyxl.load_workbook(source, read_only=True, data_only=True)
    sheet = workbook['List of Lists']
    rows = list(sheet.iter_rows(values_only=True))
    if rows[0][0] != 'Version: April 2025' or rows[9][0] != 'Name' or rows[1948][0] != 'Codes for the Comprehensive List of Lists - Main Table':
        raise ValueError('Reviewed workbook layout changed.')
    records = []
    for number, values in enumerate(rows[10:1944], 11):
        if not values[0] or not values[1]:
            raise ValueError(f'Incomplete main-table row {number}')
        fields = dict(zip(FIELDS, values[:10]))
        if any(value is not None and not isinstance(value, (str, int, float)) for value in fields.values()):
            raise ValueError('Unsupported source cell type.')
        # Raw numeric/string/blank distinctions, symbols and footnotes are kept.
        records.append({'id': SOURCE_SHA[:12] + '-' + str(number), 'sheet': sheet.title, 'row': number, 'fields': fields})
    if len(records) != 1934:
        raise ValueError('Reviewed row count changed.')
    notes = [{'row': i, 'text': str(row[0])} for i, row in enumerate(rows[1948:], 1949) if row[0] is not None]
    data = {'format': 'opshub-epa-list-of-lists-v1', 'source': {
        'publisher': 'U.S. Environmental Protection Agency', 'edition': 'April 2025', 'reviewed_on': '2026-10-29',
        'landing_url': 'https://www.epa.gov/epcra/consolidated-list-lists',
        'workbook_url': 'https://www.epa.gov/system/files/documents/2025-04/microsoft-excel-version-of-the-comprehensive-list-of-lists-updated-april-2025.xlsx',
        'pdf_url': 'https://www.epa.gov/system/files/documents/2025-04/consolidated-list-of-lists-updated-april-2025.pdf',
        'reuse_notice_url': 'https://www.epa.gov/web-policies-and-procedures/epa-disclaimers',
        'sha256': SOURCE_SHA, 'sheet': sheet.title,
        'scope': 'Main consolidated chemical table and its code notes only. Other workbook worksheets, PDF introductory material and PDF appendices are not included.',
        'use_notice': 'Reference only. The official lists are in the regulations. Blank cells are not a finding of non-reportability. Preserve all symbols, qualifications and notes; verify current regulations before acting.'},
        'columns': dict(zip(FIELDS, [str(value).replace('\n', ' ') for value in rows[9][:10]])),
        'notes': notes, 'records': records}
    target.mkdir(parents=True, exist_ok=True)
    json_bytes = (json.dumps(data, ensure_ascii=False, separators=(',', ':')) + '\n').encode('utf-8')
    (target / 'epa-list-of-lists.json').write_bytes(json_bytes)
    sqlite_path = target / 'epa-list-of-lists.sqlite'
    # Recreate only this generated build artifact, never a runtime database.
    if sqlite_path.exists():
        sqlite_path.unlink()
    with sqlite3.connect(sqlite_path) as db:
        db.executescript('CREATE TABLE catalog_meta(key TEXT PRIMARY KEY,value TEXT NOT NULL); CREATE TABLE chemical_records(record_id TEXT PRIMARY KEY,search_text TEXT NOT NULL,record_json TEXT NOT NULL);')
        db.execute('INSERT INTO catalog_meta VALUES (?,?)', ('source_sha256', SOURCE_SHA))
        for record in records:
            fields = record['fields']
            search = ' '.join(str(fields[k] or '') for k in ['name', 'identifier', 'comptox']).lower()
            db.execute('INSERT INTO chemical_records VALUES (?,?,?)', (record['id'], search, json.dumps(record, ensure_ascii=False, separators=(',', ':'))))
        if db.execute('PRAGMA integrity_check').fetchone()[0] != 'ok':
            raise ValueError('Catalog integrity check failed.')
    manifest = {'format': data['format'], 'record_count': len(records), 'source_sha256': SOURCE_SHA,
                'files': {name: hashlib.sha256((target / name).read_bytes()).hexdigest() for name in ['epa-list-of-lists.json', 'epa-list-of-lists.sqlite']}}
    (target / 'manifest.json').write_bytes((json.dumps(manifest, indent=2) + '\n').encode('utf-8'))
    print(f'{len(records)} source rows and {len(notes)} notes retained. JSON fallback and immutable SQLite catalog built.')


if __name__ == '__main__':
    parser = argparse.ArgumentParser()
    parser.add_argument('source', type=Path)
    parser.add_argument('--target', type=Path, default=ROOT / 'modules/hazmat/data')
    args = parser.parse_args()
    build(args.source, args.target)
