(() => {
'use strict';
const $=s=>document.querySelector(s), $$=s=>[...document.querySelectorAll(s)];
if(HJ.preview||HJ.bookingProvider==='netlify')HJ.today=new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Ho_Chi_Minh',year:'numeric',month:'2-digit',day:'2-digit'}).format(new Date());
const routes=HJ.routes || []; let selected=0, returnFocus=null, activeDialog=null, pending=false, requestId=crypto.randomUUID();
const archivedRequests=new Set();
const field=(key)=>$('#lead'+key);
function setValue(key,value){if(field(key)&&value!==undefined)field(key).value=String(value);}
const defaultRoute=routes[0]||{from:'Hà Nội',to:'Hạ Long'};
// Populate route endpoints from CMS, including locations added later by editors.
const locations=[...new Set(routes.flatMap(r=>[r.from,r.to]))];
for(const selector of ['#from','#to','#leadFrom','#leadTo']){const el=$(selector);if(!el||!locations.length)continue;const old=el.value;el.replaceChildren(...locations.map(v=>new Option(v,v)));if(locations.includes(old))el.value=old;}
for(const id of ['#date','#leadDate']){if($(id)){$(id).min=HJ.today;$(id).value=HJ.today;}}
const params=new URLSearchParams(location.search);
if(!$('#bookingModal')){setValue('From',params.get('from')||defaultRoute.from);setValue('To',params.get('to')||defaultRoute.to);setValue('Time',params.get('time')||'');}
function chooseRoute(i){const r=routes[i];if(!r)return;selected=i;$$('.route-tab').forEach((b,n)=>{b.classList.toggle('active',n===i);b.setAttribute('aria-selected',String(n===i));b.tabIndex=n===i?0:-1;});
 const img=$('#routeImg');if(img){img.src=r.img;img.alt=r.alt;img.removeAttribute('srcset');}
 const text={routeDescription:r.desc,routeDuration:r.duration,routePrice:r.price,routeVehicle:r.vehicle,routeFrequency:r.frequency,routeIndex:String(i+1).padStart(2,'0')+' — TUYẾN XE',routeEyebrow:'LIMOUSINE / '+String(i+1).padStart(2,'0')};
 Object.entries(text).forEach(([id,v])=>{if($('#'+id))$('#'+id).textContent=v;});
 if($('#routeName')){$('#routeName').replaceChildren(document.createTextNode(r.from),document.createElement('br'),document.createTextNode('→ '+r.to));$('#routeName').href=r.url;}
 if($('#routeDetail'))$('#routeDetail').href=r.url;
 $('#routePanel')?.setAttribute('aria-labelledby','routeTab'+i);
}
$$('.route-tab').forEach((b,i)=>{b.addEventListener('click',()=>chooseRoute(i));b.addEventListener('keydown',e=>{let next=i;if(e.key==='ArrowRight')next=(i+1)%routes.length;else if(e.key==='ArrowLeft')next=(i+routes.length-1)%routes.length;else if(e.key==='Home')next=0;else if(e.key==='End')next=routes.length-1;else return;e.preventDefault();chooseRoute(next);$$('.route-tab')[next].focus();});});
const focusables=el=>[...el.querySelectorAll('a[href],button:not([disabled]),input:not([disabled]),select,textarea,[tabindex="0"]')].filter(e=>e.getClientRects().length&&e.tabIndex>=0);
function showDialog(el){returnFocus=document.activeElement;activeDialog=el;el.classList.add('open');el.setAttribute('aria-hidden','false');document.body.style.overflow='hidden';for(const node of document.body.children){if(node!==el&&!node.contains(el)&&!['SCRIPT','STYLE','LINK'].includes(node.tagName)){node.dataset.hjInert=node.inert?'1':'0';node.inert=true;}}requestAnimationFrame(()=>focusables(el)[0]?.focus());}
function closeDialog(){if(!activeDialog)return;activeDialog.classList.remove('open');activeDialog.setAttribute('aria-hidden','true');activeDialog=null;document.body.style.overflow='';$$('[data-hj-inert]').forEach(el=>{el.inert=el.dataset.hjInert==='1';delete el.dataset.hjInert;});returnFocus?.focus();}
function resetSuccess(){if(pending)return;$('#bookingFormContent').style.display='block';$('#leadSuccess').style.display='none';$('#formError').textContent='';}
function openBooking(prefill={}){if(pending)return;resetSuccess();setValue('From',prefill.from||$('#from')?.value||defaultRoute.from);setValue('To',prefill.to||$('#to')?.value||defaultRoute.to);setValue('Date',prefill.date||$('#date')?.value||HJ.today);setValue('Pax',prefill.pax||$('#passengers')?.value||1);setValue('Time',prefill.time||$('#time')?.value||'');
 if($('#bookingModal')){showDialog($('#bookingModal'));requestAnimationFrame(()=>field('Name').focus());}else{$('#leadForm')?.scrollIntoView({block:'center',behavior:'smooth'});field('Name')?.focus();}}
$$('[data-book]').forEach(b=>b.addEventListener('click',()=>{const detail=$('.inner-hero [data-from]');openBooking({from:b.dataset.from||detail?.dataset.from,to:b.dataset.to||detail?.dataset.to});}));
$('#routeBook')?.addEventListener('click',()=>openBooking(routes[selected]));
$('#quickBooking')?.addEventListener('submit',e=>{e.preventDefault();if(!routes.some(r=>r.from===$('#from').value&&r.to===$('#to').value)){alert('Vui lòng chọn tuyến được hỗ trợ, điểm đi và điểm đến khác nhau.');return;}openBooking();});
$('#closeModal')?.addEventListener('click',closeDialog);
$('#bookingModal')?.addEventListener('click',e=>{if(e.target===$('#bookingModal'))closeDialog();});
$('#newRequest')?.addEventListener('click',()=>{$('#leadForm').reset();field('Date').value=HJ.today;requestId=crypto.randomUUID();resetSuccess();field('Name').focus();});
$('#leadForm')?.addEventListener('submit',async e=>{
 e.preventDefault();if(pending)return;
 const err=$('#formError');err.textContent='';
 if(HJ.preview){err.textContent='Bản xem giao diện tĩnh: chưa tiếp nhận yêu cầu. Chức năng lưu và thông báo nhân viên nằm trong bản WordPress.';return;}
 if(!routes.some(r=>r.from===field('From').value&&r.to===field('To').value)){err.textContent='Vui lòng chọn tuyến được hỗ trợ.';return;}
 if(field('Date').value<HJ.today){err.textContent='Ngày đi phải từ hôm nay theo giờ Việt Nam.';return;}
 const normalizedPhone=field('Phone').value.replace(/[\s().-]/g,'');
 if(!/^(0[35789][0-9]{8}|\+84[35789][0-9]{8})$/.test(normalizedPhone)){err.textContent='Vui lòng nhập số điện thoại di động Việt Nam hợp lệ.';return;}
 if(field('Name').value.trim().length<2){err.textContent='Vui lòng nhập họ tên từ 2 ký tự.';return;}
 if(!$('#leadConsent').checked){err.textContent='Cần đồng ý chính sách xử lý thông tin.';return;}
 if(field('Time').value&&field('Date').value===HJ.today){const now=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Ho_Chi_Minh',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).format(new Date());if(field('Time').value<now){err.textContent='Giờ mong muốn đã qua. Vui lòng chọn giờ khác hoặc để nhân viên tư vấn.';return;}}
 const payload={name:field('Name').value.trim(),phone:field('Phone').value.trim(),from:field('From').value,to:field('To').value,date:field('Date').value,time:field('Time').value,pickup:field('Pickup').value.trim(),dropoff:field('Dropoff').value.trim(),pax:Number(field('Pax').value),notes:field('Notes').value,consent:$('#leadConsent').checked,website:$('#leadForm [name="website"]').value,source:location.origin+location.pathname,request_id:requestId};
 ['utm_source','utm_medium','utm_campaign'].forEach(k=>payload[k]=params.get(k)||'');
 const button=e.target.querySelector('[type="submit"]');pending=true;button.disabled=true;const previous=button.textContent;button.textContent='Đang gửi yêu cầu…';
 try{let summary;
 if(HJ.bookingProvider==='netlify'){
  if(payload.website)throw new Error('Không thể tiếp nhận yêu cầu.');
  const reference='HS-'+requestId.replaceAll('-','').slice(0,12).toUpperCase();
  const body=new URLSearchParams({...payload,phone:normalizedPhone,consent:'Đã đồng ý',reference,'form-name':HJ.formName,subject:'Hạ Long Star - Yêu cầu đặt vé mới (%{submissionId})',policy_version:HJ.policyVersion||'2026-12-08'});
  if(!archivedRequests.has(requestId)){
   const response=await fetch(HJ.formAction,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:body.toString()});
   if(!response.ok)throw new Error('Chưa gửi được yêu cầu. Thông tin vẫn được giữ, vui lòng thử lại hoặc gọi '+(HJ.hotline||'1900 3169')+'.');
   archivedRequests.add(requestId);
  }
  if(HJ.emailEndpoint){
   const delivery=await fetch(HJ.emailEndpoint,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json'},body:JSON.stringify({...payload,phone:normalizedPhone})});
   const result=await delivery.json();
   if(!delivery.ok||!result.received||!result.email_sent||result.reference!==reference)throw new Error(result.message||'Chưa xác nhận gửi email thông báo. Thông tin vẫn được giữ, vui lòng thử lại.');
  }
  summary='Đã gửi yêu cầu. Mã tham chiếu: '+reference+'. Nhân viên sẽ liên hệ xác nhận lịch xe, giá và điểm đón trả. Vui lòng giữ mã này khi cần hỗ trợ.';
 }else{
  const response=await fetch(HJ.endpoint,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/json','X-HJ-Nonce':HJ.nonce},body:JSON.stringify(payload)});const data=await response.json();if(!response.ok||!data.received||!data.code)throw new Error(data.message||'Chưa lưu được yêu cầu. Vui lòng thử lại.');
  summary='Đã tiếp nhận yêu cầu #'+data.code+'. Trạng thái: Chờ xác nhận. Nhân viên sẽ liên hệ xác nhận lịch xe, giá và điểm đón trả.';
 }
 $('#bookingFormContent').style.display='none';$('#leadSuccess').style.display='block';$('#successSummary').textContent=summary;$('#leadSuccess').tabIndex=-1;$('#leadSuccess').focus();requestId=crypto.randomUUID();
 }catch(error){err.textContent=error instanceof TypeError?'Không kết nối được máy chủ. Thông tin vẫn được giữ, vui lòng thử lại.':error.message;err.scrollIntoView({block:'nearest'});}
 finally{pending=false;button.disabled=false;button.textContent=previous;}
});
const viewer=$('#viewer');viewer?.setAttribute('role','dialog');viewer?.setAttribute('aria-modal','true');viewer?.setAttribute('aria-label','Xem hình ảnh');viewer?.setAttribute('aria-hidden','true');
$$('[data-image]').forEach(el=>el.addEventListener('click',()=>{$('#viewerImage').src=el.dataset.image;$('#viewerImage').alt=el.querySelector('img')?.alt||'Hình ảnh';showDialog(viewer);}));
$('#closeViewer')?.addEventListener('click',closeDialog);viewer?.addEventListener('click',e=>{if(e.target===viewer)closeDialog();});
document.addEventListener('keydown',e=>{if(!activeDialog)return;if(e.key==='Escape'){e.preventDefault();closeDialog();}if(e.key==='Tab'){const items=focusables(activeDialog);if(!items.length){e.preventDefault();return;}const first=items[0],last=items.at(-1);if(e.shiftKey&&(document.activeElement===first||!items.includes(document.activeElement))){e.preventDefault();last.focus();}else if(!e.shiftKey&&(document.activeElement===last||!items.includes(document.activeElement))){e.preventDefault();first.focus();}}});
$('#hamb')?.addEventListener('click',()=>{const on=$('#mobileMenu').classList.toggle('open');$('#hamb').setAttribute('aria-expanded',String(on));$('#hamb').textContent=on?'×':'☰';});
$$('#mobileMenu a').forEach(a=>a.addEventListener('click',()=>{$('#mobileMenu').classList.remove('open');$('#hamb').setAttribute('aria-expanded','false');$('#hamb').textContent='☰';}));
if('IntersectionObserver' in window&&!matchMedia('(prefers-reduced-motion: reduce)').matches){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target);}}),{threshold:.08});$$('.reveal').forEach(el=>observer.observe(el));document.documentElement.classList.add('js-motion');}
let ticking=false;function onScroll(){if(ticking)return;ticking=true;requestAnimationFrame(()=>{$('#header')?.classList.toggle('scrolled',scrollY>45||!$('.hero'));const d=document.documentElement;if($('#progress'))$('#progress').style.width=(100*scrollY/(d.scrollHeight-innerHeight)||0)+'%';ticking=false;});}window.addEventListener('scroll',onScroll,{passive:true});onScroll();
})();
