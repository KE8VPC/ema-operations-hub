"""Inspect disposable Chrome PDF fixtures; does not certify a hosted printer."""
from pathlib import Path
import json
import re
import pdfplumber

root = Path(__file__).resolve().parents[2]
output = root / 'outputs' / 'report-pagination'
results = []
checks = 0


def check(condition, message):
    global checks
    if not condition:
        raise AssertionError(message)
    checks += 1


for file in sorted(output.glob('*.pdf')):
    with pdfplumber.open(file) as pdf:
        texts = [page.extract_text() or '' for page in pdf.pages]
        joined = '\n'.join(texts)
        # Preserve each PDF text object's flow when a wrapped table cell shares
        # the same baseline with neighboring columns.
        compact = re.sub(r'\s+', '', '\n'.join(page.extract_text(use_text_flow=True) or '' for page in pdf.pages))
        for number, page in enumerate(pdf.pages, 1):
            visible = [c for c in page.chars if c['text'].strip()]
            check(all(c['x0'] >= 30 and c['x1'] <= page.width - 30
                      and c['top'] >= 20 and c['bottom'] <= page.height - 20
                      for c in visible), f'{file.name} page {number}: text outside page margins')
            content = re.sub(r'Generated \d{4}-\d{2}-\d{2}[^\n]*', '', texts[number - 1]).strip()
            check(len(content) > 30, f'{file.name} page {number}: blank/footer-only page')
            for image in page.images:
                check(image['x0'] >= 30 and image['x1'] <= page.width - 30
                      and image['top'] >= 25 and image['bottom'] <= page.height - 45,
                      f'{file.name} page {number}: image outside print area')
        check('Print report' not in joined and 'Print situation report' not in joined,
              file.name + ': print controls leaked')
        if file.stem.startswith('incident-long'):
            check(compact.count('LongIdentifier' * 12) == 2,
                  file.name + ': long initial-report or participant identifier lost')
            check('Support' in compact and 'Assigned' in compact and 'MutualAid' in compact,
                  file.name + ': participating-agency columns clipped')
            for n in range(1, 41):
                check(f'Entry{n}Documentedaction.' in compact, file.name + f': activity {n} missing')
            check('Syntheticportrait' in compact and 'Syntheticlandscape' in compact,
                  file.name + ': incident photo captions lost')
        if file.stem.startswith('volume-'):
            chart_page = next(i for i, text in enumerate(texts) if 'Incident volume charts' in text)
            check(chart_page > 0, file.name + ': charts did not start on a new page')
            check('By organization' in texts[chart_page] and 'Fictional agency' in texts[chart_page],
                  file.name + ': orphaned chart section heading')
            for n in range(1, 36):
                check(f'Synthetictype{n}' in compact, file.name + f': category {n} lost')
        if file.stem.startswith('sitrep-long'):
            evidence_page = next(i for i, text in enumerate(texts) if 'Evidence and attachments' in text)
            check(texts[evidence_page].startswith('Evidence and attachments'),
                  file.name + ': evidence must start on a new page')
            check(joined.index('Executive summary') < joined.index('Evidence and attachments'),
                  file.name + ': evidence precedes report narrative')
            for n in range(1, 4):
                check(f'Photo{n}.' in compact, file.name + f': saved photo {n} missing')
        if file.stem.startswith(('weather-long', 'sitrep-long')):
            for n in range(1, 66):
                check(f'Fictionalstation{n}' in compact, file.name + f': saved weather row {n} missing')
            check('Forecast' in joined and 'not observed conditions' in joined,
                  file.name + ': forecast separation missing')
            for hour in range(24):
                check(f'2026-10-28{hour:02}:00:005mphS' in compact,
                      file.name + f': forecast valid-time row {hour} missing')
        if file.stem.startswith('damage-long'):
            photo_page = next(i for i, text in enumerate(texts) if 'Protected photos' in text)
            check(texts[photo_page].startswith('Protected photos'), file.name + ': photos need a new page')
            for n in range(1, 6):
                check(f'Syntheticphoto{n}' in compact, file.name + f': protected photo caption {n} missing')
        results.append({'file': file.name, 'pages': len(pdf.pages)})
check(len(results) == 18, 'Expected all nine reports in Letter and A4')
(output / 'pdf-results.json').write_text(json.dumps({'checks': checks, 'reports': results}, indent=2) + '\n')
print(f'{checks} PDF content, margin, image, section-placement and pagination checks passed across 18 local fixtures.')
