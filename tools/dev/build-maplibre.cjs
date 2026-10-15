// Rebuild only from the pinned official MapLibre 6.4.1 distribution; tooling is development-only.
const fs=require('node:fs'),path=require('node:path'),assert=require('node:assert/strict'),crypto=require('node:crypto'),{execFileSync}=require('node:child_process');
const input=path.resolve(process.argv[2]||''),tool=path.resolve(process.argv[3]||'');
const expected={
  "maplibre-gl.mjs": "97e8b9a39ab8b823d6a0caf9c312237262bc9138a6162d9e29606f5f8d24127d",
  "maplibre-gl-shared.mjs": "fcf4d81450df235da0aea74897cc23926774b5228d38ae1de6a7d701c5905785",
  "maplibre-gl-worker.mjs": "ce4957017fe705ac2f9ebef206cca966d08d8621756c39326a78cf09757e7d75",
  "maplibre-6.4.1.css": "8e2dbbab312dc57656fbb76e9fa5308c75c9d7c7ba5808a7d55bcdb64cc813fa",
  "LICENSE.txt": "ee5fc05a0677eaf69601d2c7db0d9ecd6cc27c3abc1d0733bc9ed34707cf8ef2"
};
for(const [name,hash] of Object.entries(expected))assert.equal(crypto.createHash('sha256').update(fs.readFileSync(path.join(input,name))).digest('hex'),hash,`Unexpected upstream bytes: ${name}`);
assert.equal(execFileSync(tool,['--version'],{encoding:'utf8'}).trim(),'0.25.12','Use the reviewed esbuild version');
const output=path.resolve(__dirname,'../../public/assets/vendor/maplibre-6.4.1');fs.mkdirSync(output,{recursive:true});
execFileSync(tool,[path.join(input,'maplibre-gl.mjs'),'--bundle','--format=iife','--global-name=__opshubMapLibre6','--minify','--legal-comments=inline','--define:import.meta.url=__opshubMapLibreSource','--banner:js=/* MapLibre GL JS 6.4.1; see LICENSE.txt. OPSHUB classic-script compatibility build. */ var __opshubMapLibreSource=document.currentScript.src;','--footer:js=window.maplibregl={...__opshubMapLibre6};maplibregl.setWorkerUrl(new URL("maplibre-gl-worker.js",__opshubMapLibreSource).href);','--outfile='+path.join(output,'maplibre-gl.js')],{stdio:'inherit'});
execFileSync(tool,[path.join(input,'maplibre-gl-worker.mjs'),'--bundle','--format=iife','--minify','--legal-comments=inline','--banner:js=/* MapLibre GL JS 6.4.1 worker; see LICENSE.txt. */','--outfile='+path.join(output,'maplibre-gl-worker.js')],{stdio:'inherit'});
fs.copyFileSync(path.join(input,'maplibre-6.4.1.css'),path.join(output,'maplibre-gl.css'));
fs.copyFileSync(path.join(input,'LICENSE.txt'),path.join(output,'LICENSE.txt'));
