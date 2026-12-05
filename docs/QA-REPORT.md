# Báo cáo QA — 05/12/2026 (giờ Việt Nam)

## Môi trường
WordPress stable tải từ wordpress.org, PHP 8.4.15 (FrankenPHP), SQLite Database Integration 1.8.0 cho staging dùng riêng, Chromium hệ thống và Playwright. Production cần kiểm thử lại trên MySQL/MariaDB + hosting đích. Không có dữ liệu khách hàng thật trong báo cáo.

## Kiểm tra chức năng
- **59/59 E2E checks đạt:** 13 URL chính trả 200; quick booking và chi tiết tuyến prefill đúng chiều; modal ESC/restore focus/trap; gallery; lỗi mạng giữ thông tin; API thành công mới hiển thị mã; desktop/mobile gửi thật; server chặn tuyến/ngày/phone/pax/consent/honeypot/array/nonce sai; gửi đồng thời và retry không tạo lead trùng; private REST không công bố lead; DB không tải qua HTTP; anonymous bị chặn; staff cập nhật trạng thái; staff không xuất CSV.
- **19/19 backend checks đạt:** record DB thật, lưu phone và consent, trạng thái/audit actor, email lỗi giữ lead và lên retry, retry qua **SMTP socket thật vào inbox kiểm thử local**, notification không chứa phone; 6 yêu cầu/giờ và yêu cầu thứ 7 bị chặn. SMTP local không chứng minh thư vào inbox production.
- 15 tệp PHP parse thành công trên PHP 8.4.15.
- Các breakpoint 1440, 1280, 768, 390, 360: không horizontal overflow cho homepage, route detail và booking.
- Bản xuất tĩnh kiểm tra riêng: `HJ.preview=true`, endpoint/nonce rỗng, không gọi API, không giả lập thông báo đã lưu.

Evidence: `qa/e2e-results.json`, `backend-results.json`, `layout-results.json`, `preview-results.json`; scripts trong cùng thư mục. Tài khoản QA/DB/inbox chứa thông tin runtime được loại khỏi Git.

## Visual đối chiếu V3
Đã xuất full-page: homepage desktop/mobile, chi tiết tuyến desktop/mobile, trang đặt vé desktop/mobile, modal/success desktop/mobile và admin staff. Mở `qa/comparison.html` để so sánh.

Để đo bố cục độc lập khỏi ảnh chưa có phép và font CDN lỗi trong screenshot gốc, bản **reference normalized** giữ HTML/CSS V3, chỉ dùng cùng placeholder local và fonts local với theme. Đây là fixture kiểm thử, không phải thay thế bản thiết kế đã duyệt.

- 1440px: hero, H1, booking overlay, intro, tuyến, experience, gallery, steps, destination, journal và FAQ có cùng tọa độ/kích thước với fixture V3. Footer thấp hơn khoảng 24.69px do nội dung liên hệ thực tế và link chính sách.
- 390px: hero, H1, booking overlay và intro trùng bố cục fixture. Module tuyến thấp hơn 12px do text “Cần xác nhận” thay giá/thời lượng chưa xác minh; các section sau dịch lên tương ứng. Footer cao hơn khoảng 50.2px do nội dung/contact/policies.
- Không tuyên bố pixel acceptance production: ảnh xe gốc chưa nhập được; ảnh điểm đến chưa có license; screenshot gốc có fonts/hero tải lỗi, khác trạng thái HTML khi fonts tải đúng. Cần đối chiếu lại khi đủ assets thật.

## Performance / accessibility / SEO
Lighthouse mobile: performance 100, accessibility 97, best-practices 100, seo 69. LCP 1.1 s, CLS 0.001, TBT 60 ms.

Xem `qa/lighthouse-mobile.json` (mobile simulated throttling trên localhost, ảnh placeholder, không có cache CDN production). Kết quả chỉ phản ánh điều kiện đo, không phải cam kết CWV thực tế.

Axe không phát hiện lỗi label/heading trong các trang đã quét; E2E kiểm tra riêng keyboard và dialog. sau sửa semantic footer. Còn lỗi contrast từ palette V3 (chữ trắng trên nút gold và một số nhãn muted). Giữ nguyên palette đã duyệt; chưa đạt tuyên bố WCAG AA toàn diện. Không tự đổi màu giao diện ngoài yêu cầu.

Staging chủ động `noindex,nofollow`; điểm SEO bị trừ vì không cho crawl. Không bỏ noindex chỉ để nâng điểm QA. Trước production phải xác minh meta/canonical/sitemap/OG ở domain thật sau cấu hình Rank Math, nội dung và assets đã chốt. Hiện không khai Organization/LocalBusiness bằng pháp nhân chưa xác minh, không tạo rating/review giả, không bật GA/GTM khi chưa có consent/config.

## Chưa chạy / còn chặn
- Playwright WebKit tải được nhưng không khởi chạy vì thiếu libgtk-4, libgraphene, libharfbuzz-icu, libmanette, libhyphen, libGLESv2 trên máy Cloud. **Chưa kiểm thử Safari thực tế**. Xem `qa/webkit-result.json`.
- Chưa kiểm thử vận hành WordPress production trên hosting/domain thật, SMTP delivery thật, cache/CDN và MySQL/MariaDB.
- Chưa nhập ba ảnh do khách gửi inline vì chưa có bytes/file gốc trong Cloud; khách đã xác nhận quyền và thương hiệu. Ảnh điểm đến cần license/source rõ ràng.
- Chính sách, pháp nhân, hotline, giá/lịch/phương tiện cần bên vận hành xác nhận trước khi công bố.

**Kết luận:** chức năng WordPress đã có triển khai và bằng chứng staging. Bản Netlify chỉ là giao diện tĩnh theo lựa chọn của khách; chưa đạt nghiệm thu production tổng thể cho đến khi hoàn tất các mục trên.
