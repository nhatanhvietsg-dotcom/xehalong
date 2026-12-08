const {chromium}=require('playwright'),fs=require('fs'),assert=require('assert');
(async()=>{
 const browser=await chromium.launch({executablePath:'/usr/bin/chromium',args:['--no-sandbox']});
 const page=await browser.newPage({reducedMotion:'reduce'}),results=[];
 const check=(name,ok)=>{results.push({name,ok});assert(ok,name)};
 try{
  for(const width of [320,360,390,430,768]){
   await page.setViewportSize({width,height:844});
   for(const route of ['/','/tuyen-xe/','/xe-ha-noi-ha-long/','/dat-ve/','/cam-nang/','/chinh-sach-bao-mat/']){
    await page.goto('http://127.0.0.1:3002'+route);await page.evaluate(()=>document.fonts.ready);
    check(`No horizontal overflow ${route} ${width}`,await page.evaluate(()=>document.documentElement.scrollWidth<=innerWidth));
    if(route==='/'){
     check(`Readable hero body ${width}`,await page.locator('.hero-desc').evaluate(e=>parseFloat(getComputedStyle(e).fontSize)>=17));
     check(`Visible hero actions ${width}`,await page.locator('.hero-actions').evaluate(e=>{const r=e.getBoundingClientRect(),h=e.closest('.hero').getBoundingClientRect();return r.right<=innerWidth&&r.bottom<=h.bottom}));
     check(`Floating Zalo and Call visible ${width}`,await page.locator('.float-contact').isVisible()&&await page.locator('.float-contact a').count()===2);
     await page.locator('.hero-actions [data-book]').click();
     check(`Mobile form is scrollable ${width}`,await page.locator('.modal-box').evaluate(e=>e.scrollHeight>e.clientHeight&&e.clientHeight<=innerHeight));
     check(`No zoom-triggering form text ${width}`,await page.locator('.modal .form-grid input,.modal .form-grid select,.modal .form-grid textarea').evaluateAll(es=>es.every(e=>parseFloat(getComputedStyle(e).fontSize)>=16)));
     if(width===390)await page.screenshot({path:'qa/mobile-readability/form-390.png'});
     await page.keyboard.press('Escape');
    }
    if(route==='/dat-ve/')check(`Readable booking inputs ${width}`,await page.locator('.form-grid input,.form-grid select,.form-grid textarea').evaluateAll(es=>es.every(e=>parseFloat(getComputedStyle(e).fontSize)>=16)));
   }
  }
  await page.setViewportSize({width:390,height:844});await page.goto('http://127.0.0.1:3002/');
  await page.locator('.hamb').click();check('Mobile navigation opens',await page.locator('.mobile-menu').isVisible());
  console.log(`${results.length} mobile readability checks passed`);
 }finally{fs.writeFileSync('qa/mobile-readability/results.json',JSON.stringify(results,null,2));await browser.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
