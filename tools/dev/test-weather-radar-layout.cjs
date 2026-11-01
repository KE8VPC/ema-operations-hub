const assert=require('node:assert/strict');
const fs=require('node:fs');
const path=require('node:path');
const {execFileSync}=require('node:child_process');
const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const root=path.resolve(__dirname,'../..'),out=path.join(root,'outputs/weather-radar');
(async()=>{
 fs.mkdirSync(out,{recursive:true});let checks=0,html='';
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});
 try {
  const page=await browser.newPage();const errors=[];page.on('pageerror',e=>errors.push(e.message));
  await page.route('**/*',route=>{
   const u=new URL(route.request().url());
   if(u.origin==='https://radar.weather.gov'||u.origin==='https://radar.provider.org')return route.fulfill({contentType:u.pathname.endsWith('.png')?'image/svg+xml':'text/html',body:u.pathname.endsWith('.png')?'<svg xmlns="http://www.w3.org/2000/svg" width="600" height="400"><rect width="600" height="400" fill="navy"/></svg>':'<h1>Mock provider radar</h1>'});
   assert.equal(u.origin,'https://opshub.test');
   if(u.pathname.startsWith('/hub/public/assets/'))return route.fulfill({path:path.join(root,u.pathname.slice(5))});
   return route.fulfill({contentType:'text/html',body:html});
  });
  for(const [w,h] of [[1366,900],[768,1024],[390,844]]){
   await page.setViewportSize({width:w,height:h});
   for(const [mode,selection,empty] of [['viewer',0,false],['viewer',1,false],['viewer',2,false],['viewer',0,true],['admin',0,false]]){
    html=execFileSync('php',['tools/dev/test-weather-radar.php',mode,String(selection),empty?'empty':''],{cwd:root,encoding:'utf8'});
    await page.goto('https://opshub.test/hub/weather/radar');
    assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth+1),'Horizontal overflow');checks++;
    if(mode==='viewer'&&!empty){assert(await page.getByRole('link',{name:'Open provider',exact:true}).isVisible());checks++;
      if(selection===0){assert.equal(await page.locator('iframe').getAttribute('sandbox'),'allow-scripts allow-same-origin allow-forms allow-popups');checks++;}
      if(selection===1){await page.getByRole('img').waitFor({state:'visible'});checks++;}
      if(selection===2){assert.equal(await page.locator('iframe,img').count(),0);checks++;}
    }
    if(empty){assert(await page.getByText('No radar sources configured.',{exact:false}).isVisible());checks++;}
    if(mode==='admin'){assert.equal(await page.locator('fieldset').count(),10);checks++;}
    await page.screenshot({path:path.join(out,`${mode}-${w}-${selection}${empty?'-empty':''}.png`),fullPage:true});
   }
  }
  assert.deepEqual(errors,[]);checks++;console.log(`PASS ${checks} local radar layout checks; mocked providers only.`);
 } finally {await browser.close();}
})().catch(e=>{console.error(e);process.exit(1);});
