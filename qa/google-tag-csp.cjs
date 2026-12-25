// Run with: node qa/google-tag-csp.cjs (CHROME_CHANNEL=chrome for installed Chrome).
const {chromium}=require('playwright');
const assert=require('node:assert/strict');
const fs=require('node:fs');
const http=require('node:http');
const path=require('node:path');
const root=path.resolve(__dirname,'..');
const headers=fs.readFileSync(path.join(root,'preview/_headers'),'utf8');
const policies=[...headers.matchAll(/^\s+Content-Security-Policy: (.+)$/gm)];
assert.equal(policies.length,1,'One enforced CSP');
const policy=policies[0][1];
const exporter=fs.readFileSync(path.join(root,'tools/export-preview.py'),'utf8');
assert(exporter.includes(policy.replaceAll("'","\\'")),'Exporter preserves deployed policy');
assert(!/Content-Security-Policy/i.test(fs.readFileSync(path.join(root,'netlify.toml'),'utf8')),'No second TOML policy');
const directives=Object.fromEntries(policy.split(';').map(s=>s.trim().split(/\s+/)).map(([k,...v])=>[k,v]));
assert.deepEqual(directives['default-src'],["'self'"]);
assert.deepEqual(directives['frame-ancestors'],["'none'"]);
assert(!policy.includes('*')&&!policy.includes('unsafe-eval'));
assert(!directives['script-src-elem'],'Script elements inherit script-src');
for(const directive of ['script-src','style-src'])assert.equal(directives[directive].filter(x=>x==="'unsafe-inline'").length,1,'Existing inline allowance unchanged');
function checkPages(dir){for(const e of fs.readdirSync(dir,{withFileTypes:true})){const p=path.join(dir,e.name);if(e.isDirectory())checkPages(p);else if(p.endsWith('.html')){const html=fs.readFileSync(p,'utf8');assert(!/<meta\b[^>]*http-equiv\s*=\s*["']?content-security-policy/i.test(html),'No duplicate meta CSP: '+p);}}}
checkPages(path.join(root,'preview'));
(async()=>{
 const images=directives['img-src'].filter(x=>x.startsWith('https://')).map(host=>'<img src="'+host+'/csp-regression.png">').join('');
 const server=http.createServer((req,res)=>{res.writeHead(200,{'Content-Type':'text/html','Content-Security-Policy':policy});res.end('<!doctype html><title>CSP regression</title><script src="https://googleads.g.doubleclick.net/pagead/viewthroughconversion/18553028547/"></script>'+images+"<script>try { eval('1'); window.evalAllowed=true; } catch { window.evalAllowed=false; }</script>");});
 await new Promise(r=>server.listen(0,'127.0.0.1',r));
 const browser=await chromium.launch(process.env.CHROME_CHANNEL?{channel:process.env.CHROME_CHANNEL}:{});
 try{
  const page=await browser.newPage();
  await page.route(/^https:\/\//,route=>route.fulfill(route.request().resourceType()==='image'?{status:200,contentType:'image/png',body:Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a9WQAAAAASUVORK5CYII=','base64')}:{status:200,headers:{'Access-Control-Allow-Origin':'*'},contentType:'application/javascript',body:'window.allowedGoogleScript=true;'}));
  await page.goto('http://127.0.0.1:'+server.address().port);
  await page.evaluate(()=>{window.violations=[];document.addEventListener('securitypolicyviolation',e=>window.violations.push(e.effectiveDirective));});
  for(const url of ['https://analytics.google.com/g/collect','https://www.google.com/g/collect','https://www.google.com/rmkt/collect','https://www.google.com/ccm/collect','https://stats.g.doubleclick.net/g/collect','https://ad.doubleclick.net/ccm/s/collect']){
   assert(await page.evaluate(async url=>{try{return (await fetch(url)).ok;}catch{return false;}},url),'Allowed connect: '+url);
  }
  assert(await page.evaluate(()=>window.allowedGoogleScript),'Allowed Ads script');
  assert(await page.evaluate(()=>[...document.images].every(img=>img.naturalWidth===1)),'Allowed Google pixel hosts');
  assert.deepEqual(await page.evaluate(()=>window.violations),[],'Allowed endpoints produce no CSP violations');
  assert.equal(await page.evaluate(async()=>{try{await fetch('https://unlisted.example/collect');return true;}catch{return false;}}),false,'Unlisted connect blocked');
  assert.equal(await page.evaluate(()=>window.evalAllowed),false,'Eval remains blocked in page script');
  await page.waitForTimeout(100);
  const violations=await page.evaluate(()=>window.violations);
  assert(violations.includes('connect-src'));
  console.log('CSP regression passed: single policy, exporter parity, exact hosts, allowed Google requests, blocked unlisted host and eval.');
 }finally{await browser.close();server.close();}
})().catch(e=>{console.error(e);process.exitCode=1;});
