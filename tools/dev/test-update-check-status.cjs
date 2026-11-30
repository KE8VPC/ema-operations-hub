const {chromium}=require('C:/Users/wapak/.cache/codex-runtimes/codex-primary-runtime/dependencies/node/node_modules/playwright');
const fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'C:/Program Files/Google/Chrome/Application/chrome.exe',headless:true});let checks=0;
 try{for(const width of [1366,768,390])for(const scenario of ['missing','never','success','failed','disabled']){
  const page=await browser.newPage({viewport:{width,height:900}});
  await page.setContent(fs.readFileSync('outputs/update-check-status/'+scenario+'.html','utf8'));await page.addStyleTag({path:'public/assets/vendor/bootstrap-5.3.8/bootstrap.min.css'});
  assert(await page.getByRole('heading',{name:'Scheduled release checks',exact:true}).isVisible());checks++;
  assert(await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));checks++;
  assert.equal(await page.getByRole('link',{name:'Scheduled jobs',exact:true}).getAttribute('href'),'https://opshub.test/customer/admin/scheduled-jobs');checks++;
  if(scenario==='failed'){assert(await page.getByText('Latest scheduled check failed',{exact:false}).isVisible());checks++;}
  await page.close();
 }}finally{await browser.close();}
 console.log(checks+' local desktop/tablet/mobile scheduled-check status checks passed.');
})().catch(error=>{console.error(error);process.exit(1)});
