import fs from 'node:fs';
const source=fs.readFileSync(new URL('../../modules/operational-map/Views/index.php',import.meta.url),'utf8');
const blocks=[...source.matchAll(/<script(?:\s[^>]*)?>([\s\S]*?)<\/script>/gi)].map(match=>match[1]).filter(code=>code.includes('weatherLayerIds'));
if(blocks.length!==1)throw new Error('Operational map script was not found.');
const javascript=blocks[0].replace(/<\?=[\s\S]*?\?>/g,'null');
new Function(javascript);
for(const expected of ['map-weather','weather-alert-fills','weather-alert-lines','warnings','watches','advisories'])if(!javascript.includes(expected))throw new Error(`Missing ${expected}`);
console.log('PASS Operational weather-map JavaScript parses and contains all selector modes.');
