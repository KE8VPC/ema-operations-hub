"""Check fictional damage activity PDF fixtures, separate from hosted printer acceptance."""
from pathlib import Path
import json, subprocess
import pdfplumber
output=Path(__file__).resolve().parents[2]/'outputs'/'damage-activity-report'
results=[]
for fmt in ['Letter','A4']:
    path=output/f'damage-{fmt}.pdf'
    with pdfplumber.open(path) as pdf:
        texts=[page.extract_text() or '' for page in pdf.pages]
        joined=''.join('\n'.join(texts).split())
        first_column=[]
        for page in pdf.pages:
            incident=[word for word in page.extract_words() if word['text']=='Incident']
            if incident:
                first_column.append(page.crop((0,0,min(word['x0'] for word in incident)-1,page.height)).extract_text() or '')
        identifiers=''.join(''.join(first_column).split())
        for record in range(100,145):
            assert f'00000000-0000-4000-8000-{record:012d}' in identifiers, 'All stress identifiers retained'
        assert all(value in identifiers for value in ['MISSING-VERIFIED','LAST-DAY','LEGACY','SUBMITTED','REVIEWED','VERIFIED','CORRECTION','TRAINING','UNDETERMINED','=SUM(1,2)'])
        assert 'PRIVATE_' not in joined and '987654' not in joined and 'HIDDEN-' not in joined
        for page,text in zip(pdf.pages,texts):
            if '00000000-' in text:
                assert all(label in text for label in ['Assessment','Incident','Created']), 'Register headings repeat'
            assert all(-1<=word['x0']<word['x1']<=page.width+1 and -1<=word['top']<word['bottom']<=page.height+1 for word in page.extract_words()), 'No text beyond page bounds'
        assert '=SUM(1,2)' in texts[-1], 'No separate footer-only final page'
        count=len(pdf.pages)
        results.append({'format':fmt,'pages':count,'records':55})
        print(fmt,count,'pages; all 55 fictional register rows retained; private fields excluded')
    for number in [1,count]:
        subprocess.run(['pdftoppm','-f',str(number),'-l',str(number),'-scale-to','1500','-singlefile','-png',str(path),str(output/f'{fmt}-page-{number}')],capture_output=True,check=True)
(output/'pdf-checks.json').write_text(json.dumps(results,indent=2))
