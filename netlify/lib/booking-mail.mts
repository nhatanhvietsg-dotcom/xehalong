import { createHash } from 'node:crypto';

const routes = [['Hà Nội','Hạ Long'],['Hạ Long','Hà Nội'],['Sân bay Nội Bài','Hạ Long'],['Hạ Long','Sân bay Nội Bài']];
export const recipient = 'tiencuongbose@gmail.com';
export const recipients = [recipient, 'hoankiemhtxdientu@gmail.com'];
export class InvalidBooking extends Error {}
export function validateBooking(raw: any, now = new Date()) {
 if (!raw || typeof raw !== 'object' || Array.isArray(raw)) throw new InvalidBooking('Thông tin không hợp lệ.');
 const text = (key: string, max: number, required = false) => {
  if (raw[key] !== undefined && typeof raw[key] !== 'string') throw new InvalidBooking('Thông tin không hợp lệ.');
  const value = (raw[key] || '').trim();
  if (value.length > max || /[\u0000-\u0008\u000b\u000c\u000e-\u001f]/.test(value) || (required && !value)) throw new InvalidBooking('Vui lòng kiểm tra thông tin chuyến đi.');
  return value;
 };
 if (text('website',500)) throw new InvalidBooking('Không thể tiếp nhận yêu cầu.');
 const name=text('name',100,true), phone=text('phone',30,true).replace(/[\s().-]/g,''), from=text('from',80,true), to=text('to',80,true);
 const date=text('date',10,true), time=text('time',5), request_id=text('request_id',36,true);
 if(name.length<2 || !/^(0[35789][0-9]{8}|\+84[35789][0-9]{8})$/.test(phone)) throw new InvalidBooking('Họ tên hoặc số điện thoại không hợp lệ.');
 if(!routes.some(r=>r[0]===from&&r[1]===to)) throw new InvalidBooking('Vui lòng chọn tuyến được hỗ trợ.');
 const today=new Intl.DateTimeFormat('en-CA',{timeZone:'Asia/Ho_Chi_Minh',year:'numeric',month:'2-digit',day:'2-digit'}).format(now);
 if(!/^\d{4}-\d{2}-\d{2}$/.test(date)||Number.isNaN(Date.parse(date+'T00:00:00Z'))||new Date(date+'T00:00:00Z').toISOString().slice(0,10)!==date||date<today) throw new InvalidBooking('Ngày đi không hợp lệ.');
 if(time&&!/^([01]\d|2[0-3]):00$/.test(time)) throw new InvalidBooking('Vui lòng chọn giờ khởi hành hợp lệ.');
 const localTime=new Intl.DateTimeFormat('en-GB',{timeZone:'Asia/Ho_Chi_Minh',hour:'2-digit',minute:'2-digit',hourCycle:'h23'}).format(now);
 if(time&&date===today&&time<localTime) throw new InvalidBooking('Giờ mong muốn đã qua.');
 if(!Number.isInteger(raw.pax)||raw.pax<1||raw.pax>8||raw.consent!==true||!/^[0-9a-f]{8}-[0-9a-f]{4}-4[0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}$/i.test(request_id)) throw new InvalidBooking('Thông tin hoặc sự đồng ý không hợp lệ.');
 return {name,phone,from,to,date,time,pax:raw.pax,consent:true,request_id, pickup:text('pickup',500),dropoff:text('dropoff',500),notes:text('notes',2000)};
}
export function bookingMessage(data: ReturnType<typeof validateBooking>) {
 const reference='HS-'+data.request_id.replaceAll('-','').slice(0,12).toUpperCase();
 const lines=[`YÊU CẦU ĐẶT VÉ HẠ LONG STAR`, `Mã tham chiếu: ${reference}`, `Trạng thái: Chờ nhân viên xác nhận`, '', `Họ tên: ${data.name}`, `Điện thoại: ${data.phone}`, `Tuyến: ${data.from} → ${data.to}`, `Ngày đi: ${data.date}`, `Giờ mong muốn: ${data.time || 'Nhân viên tư vấn'}`, `Số hành khách: ${data.pax}`, `Điểm đón: ${data.pickup || 'Chưa cung cấp'}`, `Điểm trả: ${data.dropoff || 'Chưa cung cấp'}`, `Ghi chú: ${data.notes || 'Không có'}`, '', 'Khách đã đồng ý chính sách xử lý thông tin đặt vé.', 'Đây là yêu cầu tư vấn, chưa xác nhận vé hoặc giữ chỗ.', '', 'Quản lý yêu cầu (kiểm tra cả mục Spam):', 'https://app.netlify.com/projects/cool-treacle-813b52/forms/6b17e47680b39bf0a3a5ccf8'];
 return {reference, text:lines.join('\n'), digest:createHash('sha256').update(JSON.stringify(data)).digest('hex')};
}
