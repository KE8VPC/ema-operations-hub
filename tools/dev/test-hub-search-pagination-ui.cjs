const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 let checks=0;const check=(ok,message)=>{assert(ok,message);checks++;};
 const css=fs.readFileSync('public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css','utf8');
 const page=await browser.newPage();const errors=[];page.on('pageerror',e=>errors.push(e.message));
 for(const width of [1366,768,390]){
  await page.setViewportSize({width,height:900});
  for(const name of ['all','middle','last','empty','limit']){
   await page.setContent('<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><style>'+css+'</style></head><body><main class="container py-3">'+fs.readFileSync('outputs/search-pagination/pagination-'+name+'.html','utf8')+'</main></body></html>');
   check(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),'No overflow '+name+' '+width);
   check(await page.locator('#hub-query').inputValue()==='Paged & <sample>','Query retained as text');
   check(await page.locator('script').count()===0,'Result markup cannot create scripts');
   const next=page.locator('a[rel=next]'),prev=page.locator('a[rel=prev]');
   if(name==='all'){check(await next.count()===5,'Each category has independent navigation');check(await page.locator('.list-group-item').count()===250,'All categories bounded to 50');}
   if(name==='middle'){
    check(await page.locator('.list-group-item').count()===50,'Middle page bounded');
    check(await next.count()===1&&await prev.count()===1,'Both directions available');
    for(const [link,number] of [[next,'3'],[prev,'1']]){const u=new URL(await link.getAttribute('href'),'https://example.test');check(u.pathname==='/OPSHUB/search'&&u.searchParams.get('q')==='Paged & <sample>'&&u.searchParams.get('type')==='incidents'&&u.searchParams.get('page')===number,'Base-path-safe query-preserving navigation');}
    check(await page.locator('form input[name=page]').count()===0,'New query resets to first page');
    await page.screenshot({path:'outputs/search-pagination/search-'+width+'.png',fullPage:false});
   }
   if(name==='last')check(await next.count()===0&&await prev.count()===1&&await page.locator('.list-group-item').count()===6,'Last page has six remaining results');
   if(name==='empty'||name==='limit')check(await prev.count()===1&&await next.count()===0,'Empty deep page retains way back');
  }
 }
 check(errors.length===0,'No browser errors');await browser.close();console.log(checks+' actual-controller HTML search pagination checks passed in Chrome at desktop/tablet/phone widths. Local fixtures only.');
})().catch(e=>{console.error(e);process.exit(1)});
