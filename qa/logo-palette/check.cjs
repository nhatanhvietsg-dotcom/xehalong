const {chromium}=require('playwright'),fs=require('fs'),assert=require('assert');
const base='http://127.0.0.1:3003';
function lum(hex){let c=hex.match(/../g).map(x=>parseInt(x,16)/255).map(x=>x<=.04045?x/12.92:((x+.055)/1.055)**2.4);return .2126*c[0]+.7152*c[1]+.0722*c[2]}
(async()=>{
 const browser=await chromium.launch({executablePath:'/usr/bin/chromium',args:['--no-sandbox']});
 const p=await browser.newPage({reducedMotion:'reduce'}),results=[];
 const before=JSON.parse(fs.readFileSync('qa/logo-palette/before-layout.json'));
 for(const width of [390,1440]){
  await p.setViewportSize({width,height:900});await p.goto(base);await p.evaluate(()=>document.fonts.ready);
  const after=await p.locator('.nav,.hero h1,.hero-actions,.booking,.route-comparison,.footer').evaluateAll(es=>es.map(e=>{const r=e.getBoundingClientRect();return {key:e.className,x:r.x,y:r.y,width:r.width,height:r.height}}));
  assert.deepStrictEqual(after,before[width]);results.push({width,geometryUnchanged:true});
  await p.screenshot({path:`qa/logo-palette/hero-${width}.png`});
  await p.evaluate(async()=>{for(let y=0;y<document.documentElement.scrollHeight;y+=700){scrollTo(0,y);await new Promise(r=>setTimeout(r,70))}scrollTo(0,0)});
  await p.waitForTimeout(300);
  await p.screenshot({path:`qa/logo-palette/home-${width}.png`,fullPage:true});
 }
 for(const width of [320,390,768,1101,1440]){
  await p.setViewportSize({width,height:900});
  for(const route of ['/','/dat-ve/','/tuyen-xe/','/chinh-sach-bao-mat/']){
   await p.goto(base+route);assert(await p.evaluate(()=>document.documentElement.scrollWidth<=innerWidth),`${width} ${route} overflow`);
   assert.equal(await p.locator('link[href*="brand.css"]').count(),1);results.push({width,route,noOverflow:true});
  }
 }
 await p.setViewportSize({width:390,height:900});await p.goto(base+'/dat-ve/');await p.screenshot({path:'qa/logo-palette/booking-390.png',fullPage:true});
 const contrast=[];for(const [name,fg,bg] of [['button','103c28','ffeb3b'],['body','173b29','fffef5'],['muted','526858','fffef5'],['link','307048','fffef5'],['header','ffffff','103c28'],['call','ffffff','c51a12'],['route body','e0ece1','245c3b']]){const ratio=(Math.max(lum(fg),lum(bg))+.05)/(Math.min(lum(fg),lum(bg))+.05);assert(ratio>=4.5,name);contrast.push({name,ratio:+ratio.toFixed(2)})}
 fs.writeFileSync('qa/logo-palette/results.json',JSON.stringify({results,contrast},null,2));await browser.close();console.log(`${results.length} layout checks; ${contrast.length} text contrast checks passed.`)
})().catch(e=>{console.error(e);process.exit(1)});
