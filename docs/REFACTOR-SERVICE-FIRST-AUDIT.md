# Audit trước refactor — Service-first Limousine

Nguồn yêu cầu: toàn bộ văn bản người dùng gửi ngày 05/12/2026. Chỉnh trực tiếp theme hiện tại tại commit c77baf9; không dựng lại framework/layout mới.

## Hiện trạng và component cần sửa
| Component | Vấn đề | Thay đổi / file |
| --- | --- | --- |
| Hero | Headline cảm xúc, ảnh vịnh chiếm ưu thế, không giá/hotline | `templates/home-content.html`, `functions.php`, CSS bổ sung: headline tuyến rõ, ảnh xe chính thức, quick facts, CTA đặt vé/giá |
| Navigation | Chưa có Dịch vụ/Điểm đón trả | `header.php`, footer: 6 mục theo brief, hotline thật từ CMS |
| Booking bar | Thiếu giờ mong muốn | Home markup + JS: thêm giờ, prefill cả ngày/giờ/số khách |
| Modal/page booking | Gộp đón/trả trong notes, chưa có Chờ xác nhận | `template-parts/booking-form.php`, JS, `inc/bookings.php`: trường giờ/đón/trả riêng, validation server, DB/admin/CSV, giữ queue SMTP/nonce/rate limit/idempotency |
| Tuyến & giá | Showcase có tabs nhưng thiếu frequency và CTA detail, khó so sánh | `inc/presentation.php`, archive/detail: thêm bảng so sánh editorial 4 tuyến, giá tham khảo/tần suất/phương tiện + 2 CTA; không rounded SaaS cards |
| Giới thiệu dịch vụ | Copy thiên cảm xúc | Thay intro bằng editorial split Dịch vụ của chúng tôi, ba dịch vụ và CTA riêng |
| Đội xe | Nội dung chung chung, gallery có phong cảnh | Nội thất/ảnh fleet chính thức, chỉ liệt kê tiện nghi có nguồn; gallery xe/cabin |
| Destination | Section du lịch lớn | Thay bằng Lịch trình & Điểm đón trả, ảnh fleet làm phần hình, thông tin theo khu vực được công bố hoặc xác nhận riêng |
| Journal | Tiêu đề/ba bài thiên du lịch | Thông tin tuyến xe & Cẩm nang di chuyển; 5 bài gốc riêng về giá/lịch/đón trả/Nội Bài/đặt vé |
| CMS | Meta tuyến có price/frequency nhưng seed để trống | Migration riêng `tools/refactor-service-first.php`; dữ liệu được đối chiếu source, ghi nguồn/ngày/giới hạn xác nhận, không đụng lead đã có |
| SEO | H1/title thiên thương hiệu, canonical preview dùng root tương đối | Title/meta chuyên tuyến, native canonical WP + mapping exporter theo public site URL; staging vẫn noindex |

## Giữ nguyên
Tokens màu, 3 font, container/spacing V3, editorial split, header sticky, progress, Ken Burns, reveal, hover, lightbox, keyboard/focus trap, giảm chuyển động, mobile bottom CTA. Không thanh toán, giữ ghế, tự phát hành vé, review/số liệu giả.

## Nguồn dữ liệu
Đối chiếu website công khai https://xehalongstar.vn/ và các ảnh bảng tuyến/giá được chính trang đó tham chiếu. Chỉ dữ liệu có nguồn phù hợp chiều tuyến mới nhập. Giá/lịch luôn gắn “tham khảo”, nhân viên xác nhận trước khi chốt. Địa chỉ/phạm vi đón trả và tiện nghi không suy diễn; trường chưa có bằng chứng để “Nhân viên xác nhận”. Tài liệu kết quả đối chiếu nằm trong `docs/SERVICE-DATA-SOURCES.md`.

## Backend và phạm vi hosting
WordPress staging có backend/DB/email queue thật và được kiểm thử. Netlify hiện là artifact tĩnh đã thống nhất: giữ trạng thái preview, tuyệt đối không giả lập lưu hoặc vé đã xác nhận. Go-live form thật cần WordPress hosting/HTTPS/SMTP đã cấu hình, như lựa chọn trước của người dùng. Refactor không tự chuyển backend sang Netlify Forms hoặc hệ thống khác.

## QA và before/after
Before dùng full-page chụp tại commit c77baf9 (cùng source bản live), lưu `qa/service-first/before-desktop.png` và `before-mobile.png`. After chụp homepage/detail/form ở desktop 1440, mobile 390; kiểm tra thêm 1280/768/360, ảnh tải đúng, overflow, navigation, table/CTA, route prefill đủ ngày/giờ/pax, lỗi mạng/nonce/phone/date/time, DB trường mới, SMTP job, status Chờ xác nhận, modal/lightbox. Không cần lặp lại những check cũ không liên quan nếu không có regression.
