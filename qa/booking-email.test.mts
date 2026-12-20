import test from 'node:test';
import assert from 'node:assert/strict';
import { randomUUID } from 'node:crypto';
import { validateBooking, bookingMessage, recipient, recipients } from '../netlify/lib/booking-mail.mts';
import { handleBookingEmail } from '../netlify/functions/booking-email.mts';
const valid=()=>({name:'Kiểm thử hệ thống',phone:'0919003169',from:'Hà Nội',to:'Hạ Long',date:'2099-01-01',time:'09:00',pax:1,consent:true,request_id:randomUUID(),notes:'KHÔNG ĐIỀU XE',website:''});
const req=(data:any,origin='https://datxehalong.com')=>new Request('https://datxehalong.com/.netlify/functions/booking-email',{method:'POST',headers:{origin,'content-type':'application/json'},body:JSON.stringify(data)});
const context:any={deploy:{context:'production',id:'test'}};
function mocks(fail=false){
 const entries=new Map(),messages:any[]=[],versions=new Map();
 const cache={
  getWithMetadata:async(k:string)=>entries.has(k)?{data:entries.get(k),etag:String(versions.get(k)||0)}:null,
  setJSON:async(k:string,v:any,o?:any)=>{
   if(o?.onlyIfNew&&entries.has(k))return {modified:false};
   if(o?.onlyIfMatch!==undefined&&o.onlyIfMatch!==String(versions.get(k)||0))return {modified:false};
   versions.set(k,(versions.get(k)||0)+1);entries.set(k,v);return {modified:true};
  },
  delete:async(k:string)=>{entries.delete(k)},
 };
 const deps={
  env:(k:string)=>k==='HJ_SMTP_USER'?recipient:'test-only-not-a-password',
  store:()=>cache,
  transport:()=>({sendMail:async(message:any)=>{
   messages.push(message);
   if(fail)throw Object.assign(new Error('simulated'),{code:'ETEST'});
   return {accepted:message.to};
  }}),
 };
 return {entries,messages,deps};
}
test('validates server-side route, consent, UUID, date, phone, and hour',()=>{
 for(const change of [{from:'Hà Nội',to:'Hà Nội'},{consent:false},{request_id:'unsafe'},{date:'2020-01-01'},{date:'2099-02-30'},{phone:'123'},{time:'10:30'},{pax:0},{name:['array']},{website:'bot'},{notes:'x'.repeat(2001)}])assert.throws(()=>validateBooking({...valid(),...change}));
 assert.equal(validateBooking(valid()).time,'09:00');
});
test('returns receipt only after SMTP accepted; fixes recipient and plain-text format',async()=>{
 const m=mocks(),data=valid();const response=await handleBookingEmail(req(data),context,m.deps as any);assert.equal(response.status,200);const body=await response.json();assert(body.received&&body.email_sent);assert.equal(body.reference,bookingMessage(validateBooking(data)).reference);assert.deepEqual(m.messages[0].to,recipients);assert.match(m.messages[0].text,/KHÔNG ĐIỀU XE/);assert(!m.messages[0].html);
 const response2=await handleBookingEmail(req(data),context,m.deps as any);assert.equal(response2.status,200);assert.equal(m.messages.length,1);
 assert(!JSON.stringify([...m.entries.values()]).includes(data.phone));
});
test('SMTP failure returns failure and allows retry; customer data never cached',async()=>{
 const m=mocks(true),data=valid();const response=await handleBookingEmail(req(data),context,m.deps as any);assert.equal(response.status,503);assert.equal((await response.json()).email_sent,undefined);assert.equal(m.entries.size,0);
});
test('rejects cross-site and invalid requests without sending email',async()=>{
 const m=mocks();assert.equal((await handleBookingEmail(req(valid(),'https://example.com'),context,m.deps as any)).status,403);assert.equal((await handleBookingEmail(req({...valid(),consent:false}),context,m.deps as any)).status,422);assert.equal(m.messages.length,0);
});
test('duplicate id with changed data is rejected',async()=>{
 const m=mocks(),data=valid();await handleBookingEmail(req(data),context,m.deps as any);assert.equal((await handleBookingEmail(req({...data,name:'Changed'}),context,m.deps as any)).status,409);assert.equal(m.messages.length,1);
});

test('partial SMTP acceptance retries only the missing recipient',async()=>{
 const m=mocks(),data=valid();let attempt=0;
 m.deps.transport=()=>({sendMail:async(message:any)=>{
  m.messages.push(message);attempt++;
  return {accepted:attempt===1?[recipients[0]]:message.to};
 }});
 const first=await handleBookingEmail(req(data),context,m.deps as any);
 assert.equal(first.status,503);assert.equal((await first.json()).email_sent,undefined);
 const second=await handleBookingEmail(req(data),context,m.deps as any);
 assert.equal(second.status,200);assert.deepEqual(m.messages[1].to,[recipients[1]]);
 await handleBookingEmail(req(data),context,m.deps as any);assert.equal(m.messages.length,2);
});
