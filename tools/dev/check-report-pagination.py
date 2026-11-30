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


reports = ['incident-short', 'incident-long', 'sitrep-short', 'sitrep-long',
           'sitrep-empty', 'eoc-long', 'weather-long', 'weather-observed',
           'weather-forecast-only', 'hazmat-long', 'volume-bar',
           'volume-table', 'damage-long']
expected = [output / f'{report}-{paper}.pdf'
            for report in reports for paper in ['Letter', 'A4']]
for file in expected:
    with pdfplumber.open(file) as pdf:
        texts = [page.extract_text() or '' for page in pdf.pages]
        joined = '\n'.join(texts)
        # Preserve each PDF text object's flow when a wrapped table cell shares
        # the same baseline with neighboring columns.
        # A long context may legitimately continue across pages. Remove only
        # generated margin-box text before checking its uninterrupted contents.
        flow = '\n'.join(page.extract_text(use_text_flow=True) or '' for page in pdf.pages)
        flow = re.sub(r'Generated \d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2} \S+', '', flow)
        flow = re.sub(r'Page \d+ of \d+', '', flow)
        compact = re.sub(r'\s+', '', flow)
        for number, page in enumerate(pdf.pages, 1):
            visible = [c for c in page.chars if c['text'].strip()]
            check(all(c['x0'] >= 30 and c['x1'] <= page.width - 30
                      and c['top'] >= 20 and c['bottom'] <= page.height - 20
                      for c in visible), f'{file.name} page {number}: text outside page margins')
            content = re.sub(r'Generated \d{4}-\d{2}-\d{2}[^\n]*', '', texts[number - 1]).strip()
            content = re.sub(r'Page \d+ of \d+', '', content).strip()
            check(len(content) > 30, f'{file.name} page {number}: blank/footer-only page')
            check(f'Page{number}of{len(pdf.pages)}' in re.sub(r'\s+', '', texts[number - 1]),
                  f'{file.name} page {number}: page counter missing or incorrect')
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
        if file.stem.startswith('sitrep-empty'):
            check(compact.count('Nonerecorded.') == 8,
                  file.name + ': empty narrative missing-data wording lost')
            for label in ['Executive summary', 'Current situation',
                          'Impacts and damage', 'Actions completed',
                          'Planned actions', 'Resource status',
                          'Unmet needs', 'Weather summary']:
                check(label in joined,
                      file.name + ': empty narrative label lost: ' + label)
            check('Evidence and attachments' not in joined,
                  file.name + ': empty report gained an evidence section')
        if file.stem.startswith('sitrep-long'):
            evidence_page = next(i for i, text in enumerate(texts) if 'Evidence and attachments' in text)
            check(texts[evidence_page].startswith('Evidence and attachments'),
                  file.name + ': evidence must start on a new page')
            check(joined.index('Executive summary') < joined.index('Evidence and attachments'),
                  file.name + ': evidence precedes report narrative')
            for n in range(1, 4):
                check(f'Photo{n}.' in compact, file.name + f': saved photo {n} missing')
        if file.stem.startswith(('weather-long', 'sitrep-long')):
            forecast_page = next(i for i, text in enumerate(texts) if 'not observed conditions' in text)
            check('Syntheticforecastcondition1' in re.sub(r'\s+', '', texts[forecast_page]),
                  file.name + ': forecast heading/provenance stranded before the first forecast row')
            for n in range(1, 66):
                check(f'Fictionalstation{n}' in compact, file.name + f': saved weather row {n} missing')
            check('Forecast' in joined and 'not observed conditions' in joined,
                  file.name + ': forecast separation missing')
            for hour in range(24):
                check(f'2026-10-28{hour:02}:00:00' in compact,
                      file.name + f': forecast valid-time row {hour} missing')
                check(f'Syntheticforecastcondition{hour+1}' in compact,
                      file.name + f': forecast conditions {hour} missing')
            check('68°F' in compact and '0%' in compact, file.name + ': forecast units or confirmed zero lost')
        if file.stem.startswith('weather-observed'):
            check('Forecast — not observed conditions' not in joined, file.name + ': excluded forecast leaked')
            check('Fictionalstation65' in compact, file.name + ': observations lost')
        if file.stem.startswith('weather-forecast-only'):
            check('Fictionalstation' not in compact and 'Syntheticforecastcondition24' in compact,
                  file.name + ': forecast-only evidence incomplete or mixed with observations')
        if file.stem.startswith('hazmat-long'):
            check(joined.count('HazMat source notes') == 1, file.name + ': repeated source appendix')
            check('Workbookrow1994' in compact, file.name + ': final source note lost')
            check(compact.count('ContextToken' * 40) == 4, file.name + ': reference contexts clipped')
            check(compact.count('Saved evidence SHA-256:'.replace(' ', '')) == 4, file.name + ': reference provenance lost')
            notes_page = next(i for i, text in enumerate(texts) if 'HazMat source notes' in text)
            check(texts[notes_page].startswith('HazMat source notes'), file.name + ': notes did not start on a new page')
        if file.stem.startswith('damage-long'):
            photo_page = next(i for i, text in enumerate(texts) if 'Protected photos' in text)
            check(texts[photo_page].startswith('Protected photos'), file.name + ': photos need a new page')
            for n in range(1, 6):
                check(f'Syntheticphoto{n}' in compact, file.name + f': protected photo caption {n} missing')
        results.append({'file': file.name, 'pages': len(pdf.pages)})
check(len(results) == len(expected), 'Expected every report in Letter and A4')
(output / 'pdf-results.json').write_text(json.dumps({'checks': checks, 'reports': results}, indent=2) + '\n')
print(f'{checks} PDF content, margin, image, section-placement and pagination checks passed across {len(results)} local fixtures.')
