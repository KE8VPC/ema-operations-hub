"""Generate clearly synthetic raster fixtures, never source operational photos."""
from pathlib import Path
from PIL import Image, ImageDraw

output = Path(__file__).resolve().parents[2] / 'outputs' / 'report-pagination'
output.mkdir(parents=True, exist_ok=True)
for name, size in [('portrait', (600, 900)), ('landscape', (1000, 500))]:
    image = Image.new('RGB', size, '#e2edf5')
    draw = ImageDraw.Draw(image)
    draw.rectangle((20, 20, size[0] - 20, size[1] - 20), outline='#164e72', width=8)
    draw.text((50, 55), 'SYNTHETIC ' + name.upper() + ' PHOTO', fill='#164e72')
    image.save(output / (name + '.png'))
print('Two synthetic report fixture images generated.')
