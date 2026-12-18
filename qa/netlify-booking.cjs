const {chromium}=require('playwright'),assert=require('assert'),fs=require('fs');
(async()=>{
 const b=await chromium.launch({executablePath:'/usr/bin/chromium',args:['--no-sandbox']});
 const p=await b.newPage({viewport:{width:390,height:844},reducedMotion:'reduce'}),results=[];
 const check=(name,ok)=>{results.push({name,ok});assert(ok,name)};
 let mode='fail',emailMode='fail',requests=[],emailRequests=[];
 await p.route('**/__forms.html',async route=>{requests.push({headers:route.request().headers(),body:route.request().postData()});if(mode==='network')return route.abort();return route.fulfill({status:mode==='fail'?503:200,contentType:'text/html',body:'Accepted'});});
 await p.route('**/.netlify/functions/booking-email',async route=>{
  const payload=route.request().postDataJSON();emailRequests.push(payload);
  const reference='HS-'+payload.request_id.replaceAll('-','').slice(0,12).toUpperCase();
  return route.fulfill({status:emailMode==='fail'?503:200,contentType:'application/json',body:JSON.stringify(emailMode==='fail'?{message:'Chưa gửi được email thông báo.'}:{received:true,email_sent:true,reference})});
 });
 try{
  await p.goto('http://127.0.0.1:3003/dat-ve/');
  check('Netlify provider enabled',await p.evaluate(()=>HJ.bookingProvider==='netlify'&&!HJ.preview&&!HJ.endpoint&&!HJ.nonce));
  check('Real form action',await p.locator('#leadForm').getAttribute('action')==='/__forms.html');
  check('No obsolete preview banner',await p.locator('.demo-note').count()===0);
  await p.fill('#leadName','QA KHÔNG ĐIỀU XE');await p.fill('#leadPhone','0123456789');await p.check('#leadConsent');
  await p.locator('#leadForm button[type=submit]').click();check('Invalid mobile blocked',requests.length===0&&(await p.textContent('#formError')).includes('hợp lệ'));
  await p.fill('#leadPhone','0919003169');
  await p.fill('#leadDate',new Date(Date.now()+86400000).toISOString().slice(0,10));await p.selectOption('#leadTime','10:00');
  await p.fill('#leadPickup','Điểm đón kiểm thử, không điều xe');await p.fill('#leadDropoff','Điểm trả kiểm thử, không điều xe');await p.fill('#leadNotes','Kiểm thử hệ thống đặt vé; không phải yêu cầu di chuyển thật.');
  await p.locator('#leadForm button[type=submit]').click();await p.locator('#formError').filter({hasText:'Chưa gửi được'}).waitFor();
  check('503 never shows false success',await p.locator('#leadSuccess').isHidden());check('Failed request preserves fields',await p.inputValue('#leadPickup')==='Điểm đón kiểm thử, không điều xe');
  const data=new URLSearchParams(requests[0].body);check('URL encoded request',requests[0].headers['content-type']==='application/x-www-form-urlencoded');
  check('Correct form identity',data.get('form-name')==='ha-long-star-booking');
  check('All journey fields sent',data.get('time')==='10:00'&&data.get('phone')==='0919003169'&&data.get('pickup').includes('Điểm đón')&&data.get('dropoff').includes('Điểm trả')&&data.get('consent')==='Đã đồng ý');
  check('Reference and policy included',/^HS-[A-F0-9]{12}$/.test(data.get('reference'))&&data.get('policy_version')==='2026-12-08.2');
  const schema=fs.readFileSync('tools/netlify-forms.html','utf8');check('Payload fields are registered',[...data.keys()].every(k=>schema.includes(`name="${k}"`)));
  mode='network';await p.locator('#leadForm button[type=submit]').click();await p.locator('#formError').filter({hasText:'Không kết nối được'}).waitFor();check('Network failure preserves form',await p.locator('#leadSuccess').isHidden()&&await p.inputValue('#leadName')==='QA KHÔNG ĐIỀU XE');
  mode='ok';await p.locator('#leadForm button[type=submit]').click();await p.locator('#formError').filter({hasText:'Chưa gửi được email'}).waitFor();
  check('SMTP failure never shows false success',await p.locator('#leadSuccess').isHidden());
  check('SMTP failure preserves customer fields',await p.inputValue('#leadPickup')==='Điểm đón kiểm thử, không điều xe');
  const archivedCount=requests.length;
  emailMode='ok';await p.locator('#leadForm button[type=submit]').click();await p.locator('#leadSuccess').waitFor({state:'visible'});
  check('SMTP retry does not duplicate form archive',requests.length===archivedCount);
  check('SMTP retry keeps same request id',emailRequests[0].request_id===emailRequests[1].request_id);

  check('HTTP success acknowledged as request',/Mã tham chiếu: HS-/.test(await p.textContent('#successSummary')));
  check('Never claims a confirmed ticket',(await p.textContent('#leadSuccess')).includes('Đây chưa phải vé được xác nhận'));
  check('Retry retains request reference',new URLSearchParams(requests[2].body).get('reference')===data.get('reference'));
  await p.screenshot({path:'qa/netlify-booking/success-mobile.png'});
  await p.goto('http://127.0.0.1:3003/chinh-sach-bao-mat/');check('Privacy describes Netlify processing',(await p.locator('main').innerText()).includes('Netlify Forms')&&!(await p.locator('main').innerText()).includes('Bản dự thảo'));
  console.log(results.length+' Netlify booking checks passed');
 }finally{fs.writeFileSync('qa/netlify-booking/results.json',JSON.stringify(results,null,2));await b.close()}
})().catch(e=>{console.error(e);process.exitCode=1});
