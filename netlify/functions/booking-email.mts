import type { Context, Config } from '@netlify/functions';
import nodemailer from 'nodemailer';
import { getStore } from '@netlify/blobs';
import { validateBooking, bookingMessage, InvalidBooking, recipient, recipients } from '../lib/booking-mail.mts';

const json=(data: object,status=200)=>Response.json(data,{status,headers:{'Cache-Control':'no-store','X-Content-Type-Options':'nosniff','X-Robots-Tag':'noindex, nofollow'}});
const defaults={
 env:(key:string)=>Netlify.env.get(key),
 store:(name:string)=>getStore({name,consistency:'strong'}),
 transport:(options:any)=>nodemailer.createTransport(options),
};
export async function handleBookingEmail(req: Request, context: Context, deps=defaults) {
 if(req.method!=='POST')return json({message:'Method not allowed'},405);
 const origin=req.headers.get('origin');
 if(origin!=='https://datxehalong.com'&&origin!=='https://www.datxehalong.com')return json({message:'Nguồn gửi không hợp lệ.'},403);
 if(!req.headers.get('content-type')?.startsWith('application/json'))return json({message:'Định dạng không hợp lệ.'},415);
 if(Number(req.headers.get('content-length')||0)>16000)return json({message:'Thông tin quá dài.'},413);
 let data;
 try {const body=await req.text();if(body.length>16000)return json({message:'Thông tin quá dài.'},413);data=validateBooking(JSON.parse(body));}
 catch(error){return json({message:error instanceof InvalidBooking?error.message:'Thông tin không hợp lệ.'},422);}
 const user=deps.env('HJ_SMTP_USER'),pass=deps.env('HJ_SMTP_PASSWORD');
 if(user!==recipient||!pass)return json({message:'Chưa gửi được email thông báo. Vui lòng thử lại hoặc gọi 1900 3169.'},503);
 const {reference,text,digest}=bookingMessage(data);
 // Cache only delivery state and a digest; never store customer details in this cache.
 const scope=context.deploy.context==='production'?'production':context.deploy.id;
 let cache:ReturnType<typeof defaults.store>|undefined;
 let claimed=false,sent=false;
 let accepted:string[]=[];
 try {
  cache=deps.store('booking-email-'+scope);
  const cached=await cache.getWithMetadata(data.request_id,{type:'json'});
  const old=cached?.data as {status:string,digest:string,accepted?:string[]}|undefined;
  if(old){
   if(old.digest!==digest)return json({message:'Thông tin yêu cầu đã thay đổi. Vui lòng tạo yêu cầu mới.'},409);
   if(old.status==='sent')return json({received:true,email_sent:true,reference});
   if(old.status!=='partial')return json({message:'Yêu cầu đang được xử lý. Vui lòng chờ trước khi gửi lại.'},409);
   accepted=(old.accepted||[]).filter(address=>recipients.includes(address));
  }
  const claim=await cache.setJSON(data.request_id,{status:'sending',digest,accepted,created_at:new Date().toISOString()},cached?{onlyIfMatch:cached.etag}:{onlyIfNew:true});
  if(!claim.modified)return json({message:'Yêu cầu đang được xử lý. Vui lòng thử lại sau.'},409);
  claimed=true;
  const transport=deps.transport({host:'smtp.gmail.com',port:465,secure:true,auth:{user,pass:pass.replace(/\s/g,'')},connectionTimeout:8000,greetingTimeout:8000,socketTimeout:15000,disableFileAccess:true,disableUrlAccess:true});
  const info=await transport.sendMail({from:{name:'Hạ Long Star - Đặt vé',address:recipient},to:recipients.filter(address=>!accepted.includes(address)),subject:`Hạ Long Star - Đặt vé mới [${reference}]`,text,messageId:`<booking-${data.request_id}@datxehalong.com>`});
  accepted=[...new Set([...accepted,...info.accepted.map((address:any)=>String(address).toLowerCase()).filter((address:string)=>recipients.includes(address))])];
  sent=recipients.every(address=>accepted.includes(address));
  await cache.setJSON(data.request_id,{status:sent?'sent':'partial',digest,reference,accepted,sent_at:new Date().toISOString()});
  if(!sent)return json({message:'Chưa gửi đủ thông báo email. Thông tin vẫn được giữ; vui lòng thử lại hoặc gọi 1900 3169.'},503);
  return json({received:true,email_sent:true,reference});
 }catch(error:any){
  // Log only a technical code, never SMTP responses, credentials, or booking payloads.
  console.error('booking-email',String(error?.code||'DELIVERY_ERROR').slice(0,40));
  if(sent)return json({received:true,email_sent:true,reference});
  if(claimed&&cache)try{
   if(accepted.length)await cache.setJSON(data.request_id,{status:'partial',digest,reference,accepted});
   else await cache.delete(data.request_id);
  }catch{}
  return json({message:'Yêu cầu đã gửi tới nơi lưu trữ nhưng chưa gửi được email thông báo. Thông tin vẫn được giữ; vui lòng thử lại hoặc gọi 1900 3169.'},503);
 }
}
export default (req:Request,context:Context)=>handleBookingEmail(req,context);
export const config: Config = {rateLimit:{action:'rate_limit',aggregateBy:'ip',windowSize:60,windowLimit:5}};
