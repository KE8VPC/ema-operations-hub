const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
 try {for(const source of ['incidents','unit-activity'])for(const scenario of [
  {query:'?chart_style=pie',server:'pie',stored:'bar',want:'pie'},
  {query:'?chart_style=table',server:'table',stored:'donut',want:'table'},
  {query:'?chart_style=invalid',server:'bar',stored:'pie',want:'bar'},
  {query:'',server:'bar',stored:'donut',want:'donut'},
  {query:'',server:'bar',stored:'invalid',want:'bar'},
  {query:'',server:'bar',blocked:true,want:'bar'},
  {query:'?chart_style=pie',server:'pie',blocked:true,want:'pie'}
 ]){
  const unit=source==='unit-activity',prefix=unit?'unit':'report',chart=unit?'unit-activity-chart':'report-volume-charts',key=unit?'ema-unit-report-chart-style':'ema-report-chart-style';
  const raw=fs.readFileSync('modules/reports-analytics/Views/'+source+'.php','utf8');
  const script=raw.match(/<script>([\s\S]*?)<\/script>/)[1].replace(/<\?=json_encode\([\s\S]*?\)\?>/,JSON.stringify(scenario.server));
  const context=await browser.newContext();await context.addInitScript(({key,scenario})=>{if(scenario.blocked){Object.defineProperty(window,'localStorage',{get(){throw new Error('Storage unavailable')}});}else localStorage.setItem(key,scenario.stored);},{key,scenario});
  await context.route('https://opshub.test/**',route=>route.fulfill({contentType:'text/html',body:`<select id="${prefix}-chart-style">${['bar','pie','donut','table'].map(v=>`<option>${v}</option>`).join('')}</select><input id="${prefix}-chart-style-filter"><a id="${prefix}-print-link" href="/opshub/reports/${source}/print?start=2026-11-01&end=2026-11-19&status_id=3">Print</a><div id="${chart}">${['bar','pie','donut','table'].map(v=>`<div data-chart-view="${v}">${v}</div>`).join('')}</div><script>${script}</script>`}));
  const page=await context.newPage();await page.goto('https://opshub.test/opshub/reports/'+source+scenario.query);
  for(const [index,want] of [scenario.want,'donut'].entries()){if(index===1)await page.locator('#'+prefix+'-chart-style').selectOption(want);
   assert.equal(await page.locator('#'+prefix+'-chart-style').inputValue(),want,source+' '+scenario.query);checks++;
   assert.equal(await page.locator('#'+prefix+'-chart-style-filter').inputValue(),want);checks++;
   assert.equal(await page.locator('[data-chart-view]:visible').getAttribute('data-chart-view'),want);checks++;
   const url=new URL(await page.locator('#'+prefix+'-print-link').getAttribute('href'));assert.equal(url.searchParams.get('chart_style'),want);assert.equal(url.searchParams.get('status_id'),'3');assert.equal(url.searchParams.get('start'),'2026-11-01');checks++;
  }
  await context.close();
 }} finally {await browser.close();}
 console.log(checks+' actual report-script chart precedence, blocked storage, filter and print-link checks passed.');
})().catch(e=>{console.error(e);process.exit(1)});
