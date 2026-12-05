# Kết quả refactor Service-first — 05/12/2026

## Kết quả giao diện và nội dung
Đã chỉnh trên source V3 hiện tại, không thay framework. Hero dùng ảnh xe Hạ Long Star và H1 Xe Limousine Hà Nội – Hạ Long, thông tin tuyến/thời gian/giá tham khảo/hotline. Navigation 6 mục, booking bar có giờ mong muốn. Tabs tuyến giữ tương tác V3, bổ sung bảng so sánh 4 chiều và CTA chi tiết/đặt vé. Intro chuyển thành 3 dịch vụ editorial; đội xe/cabin và gallery ảnh xe được ưu tiên. Destination lớn đã bỏ, thay bằng lịch trình/điểm đón trả. Cẩm nang có 5 bài dịch vụ viết riêng.

Nguồn và giới hạn thông tin giá/lịch/tiện ích: `docs/SERVICE-DATA-SOURCES.md`. Hà Nội ↔ Hạ Long có giá theo loại ghế; Nội Bài ↔ Hạ Long có giá ghế VIP. Thời lượng sân bay để nhân viên xác nhận. Không suy diễn địa chỉ văn phòng thành điểm đón hoặc phạm vi đón tận nơi.

## Booking thực trong WordPress
Form có giờ mong muốn, điểm đón, điểm trả và ghi chú riêng. Backend sanitize/validate các trường mới, từ chối giờ sai, giờ đã qua trong ngày theo Asia/Ho_Chi_Minh và địa chỉ quá dài; giữ validation phone/date/route/consent, nonce, honeypot, rate limit, idempotency. Chỉ sau lưu DB mới trả mã yêu cầu và Chờ xác nhận. Nhân viên đọc dữ liệu trong admin; CSV có thêm cột mới. Email chỉ gửi mã và link đăng nhập, không đưa PII vào email hoặc analytics.

## Đã chạy
- **59/59** E2E hồi quy: trang/route/quick prefill/modal/gallery/network failure/DB receipt/validation/idempotency/staff status/private REST/quyền export.
- **75/75** kiểm tra service-first: homepage/archive/detail/booking ở 1440, 1280, 768, 390, 360; ảnh tải đầy đủ, không overflow; H1/ảnh xe/4 tuyến/CTA/time prefill/chiều tuyến/frequency; preview không báo lưu giả; canonical absolute và JSON-LD hợp lệ.
- Kiểm tra thêm 850, 900, 1000, 1024, 1180, 1200px: không horizontal overflow.
- **10/10** kiểm tra form mới: ngày/giờ/chiều prefill đúng, lỗi mạng giữ địa chỉ và giờ, HTTP 201 mới hiện Chờ xác nhận, API từ chối giờ 25:99, array payload, địa chỉ >500 ký tự, giờ đã qua; form mobile cuộn được.
- **12/12** backend: trường mới lưu DB đúng, status new có nhãn Chờ xác nhận, staff truy cập được, job thông báo, SMTP local nhận thư thực và không chứa phone/địa chỉ.
- 18 tệp PHP parse trên PHP 8.4.15; JS syntax; export 18 trang, một description/canonical mỗi trang, JSON-LD parse được, không localhost hoặc nonce WordPress trong artifact.
- Lighthouse mobile trên WordPress staging: Performance **100**, Accessibility **97**, Best Practices **100**, SEO **69**. LCP 1.1s, CLS 0.001, TBT 70ms. SEO bị trừ do noindex chủ động; giữ noindex của preview, không bỏ chỉ để nâng điểm. Còn contrast của palette V3 (chữ trắng trên gold), không tự đổi màu đã duyệt. Đây là phép đo localhost/simulated throttling, không phải cam kết CWV production.

## Before / after
`qa/service-first/comparison.html` ghép full-page trước/sau cho desktop 1440×900 và mobile 390×844. Before từ source c77baf9, after từ source refactor. Có thêm ảnh chi tiết tuyến, trang booking, form desktop/mobile và receipt Chờ xác nhận sau lưu DB. Không dùng ảnh chụp desktop thay cho mobile.

## Phạm vi còn lại
Netlify tiếp tục phục vụ **preview tĩnh**, đã tắt API và không giả lập tiếp nhận. Theo lựa chọn trước của khách, WordPress production triển khai sau. Booking/DB/SMTP được kiểm thử trên staging; cần hosting WordPress + HTTPS + SMTP production và cron để nhận yêu cầu thật. WebKit/Safari vẫn chưa chạy vì máy thiếu system dependencies (xem báo cáo QA trước); không tuyên bố đã kiểm thử Safari. Chính sách/pháp nhân/retention tiếp tục cần duyệt trước go-live. Migration không sửa/xóa lead cũ.
