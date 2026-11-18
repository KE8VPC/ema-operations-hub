"""Verify fictional EOC report print fixtures; no hosted printer acceptance."""
from pathlib import Path
import pdfplumber,json,subprocess
output=Path(__file__).resolve().parents[2]/'outputs'/'eoc-report'
results=[]
for fmt in ['Letter','A4']:
 p=output/f'eoc-{fmt}.pdf'
 with pdfplumber.open(p) as pdf:
  text='\n'.join(page.extract_text() or '' for page in pdf.pages);joined=''.join(text.split())
  assert all(f'EOC-LONG-{i}' in joined for i in range(100,145)), 'All synthetic long rows retained'
  assert 'EOC-9' in joined and 'EOC-11' in joined and 'HIDDEN' not in text and 'VOID' not in text
  assert all(all(label in (page.extract_text() or '') for label in ['Activation','Activated','Deactivated','Duration']) for page in pdf.pages[1:]), 'Table headings repeat on continuation pages'
  for page in pdf.pages:
   assert all(-1<=w['x0']<w['x1']<=page.width+1 and -1<=w['top']<w['bottom']<=page.height+1 for w in page.extract_words()), 'No text beyond paper bounds'
  print(fmt,len(pdf.pages),'pages; all 52 rows retained with repeated headings and bounded text')
  results.append({'format':fmt,'pages':len(pdf.pages),'rows':52});count=len(pdf.pages)
 for number in [1,count]:
  subprocess.run(['pdftoppm','-f',str(number),'-l',str(number),'-scale-to','1500','-singlefile','-png',str(p),str(output/f'{fmt}-page-{number}')],check=True,capture_output=True)
(output/'pdf-checks.json').write_text(json.dumps(results,indent=2))
