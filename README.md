# HALONG JOURNEY — WordPress Custom Theme V3

Custom theme PHP bám theo HTML V3 đã duyệt. `preview/` là **bản xem giao diện tĩnh**, không tiếp nhận yêu cầu và không có CMS. Hệ thống đặt vé thật chạy trong WordPress tại `theme/halong-journey`.

## Refactor service-first
Yêu cầu mới chuyển trọng tâm sang dịch vụ Limousine. Sau seed và import ảnh, chạy `wp eval-file tools/refactor-service-first.php --path=/path/to/wordpress` một lần để cập nhật nội dung trang chủ, giá/lịch tham khảo, hotline và 5 bài cẩm nang dịch vụ. Migration giữ nguyên lead cũ. Xem `docs/REFACTOR-SERVICE-FIRST-AUDIT.md` và `docs/SERVICE-DATA-SOURCES.md`.

Form có giờ mong muốn, điểm đón, điểm trả và ghi chú riêng; trạng thái ban đầu **Chờ xác nhận**. Giờ mong muốn và địa chỉ có thể để trống để nhân viên tư vấn, giúp tương thích client cũ; dữ liệu được gửi phải qua kiểm tra định dạng/giới hạn. Website không tự chốt lịch, giá hoặc chỗ.

## Trạng thái bàn giao
- Trang chủ giữ markup/CSS V3; tuyến archive/detail, đặt vé, giới thiệu, cẩm nang/bài viết, liên hệ, điểm đón trả, chính sách.
- CMS native: tuyến, giá/lịch đã xác nhận, ảnh Media Library, bài viết, nội dung trang chủ, options thương hiệu/liên hệ/email.
- Lead private, validation server, nonce, honeypot, giới hạn gửi, idempotency đồng thời, email queue/retry, staff status + notes + audit, CSV quản trị viên.
- Không thanh toán, giữ ghế hoặc phát hành vé tự động.
- Chưa triển khai WordPress production: theo lựa chọn của khách, triển khai WordPress sau; Netlify chỉ xem giao diện.
- Ảnh thật đã bổ sung: 3 ảnh xe/cabin từ thư viện chính thức xehalongstar.vn theo quyền khách xác nhận; ảnh toàn cảnh và hoàng hôn Hạ Long có giấy phép CC0. Lưu local WebP, có responsive sizes trong Media Library. Xem `docs/assets-manifest.json` và `assets/images/LICENSES.md` trong theme.

## Cấu trúc
- `theme/halong-journey/`: theme cài được vào WordPress.
- `tools/seed.php`: tạo nội dung khởi tạo, chạy lặp không ghi đè nội dung có sẵn.
- `tools/export-preview.py`: xuất HTML công khai từ WordPress staging, bỏ API/nonce và tắt gửi form.
- `preview/`: artifact tĩnh cho Netlify; không upload PHP hoặc database lên Netlify.
- `docs/AUDIT-V3.md`, `docs/assets-manifest.json`: audit trước code và quyền assets.
- `qa/`: kịch bản, screenshots, báo cáo kiểm thử. Dữ liệu trong ảnh admin chỉ là dữ liệu QA giả lập.
- `reference/`: HTML/spec/screenshot khách cung cấp, dùng đối chiếu; không đưa vào thư mục publish.

## Cài WordPress
1. Hosting WordPress với PHP 8.2+ (đã kiểm thử runtime PHP 8.4.15), MariaDB 10.6+/MySQL 8+, HTTPS. Tải WordPress stable từ wordpress.org.
2. Cấu hình database, salts riêng, `WP_ENVIRONMENT_TYPE=staging`, `DISALLOW_FILE_EDIT=true`; không dùng database hoặc mật khẩu QA.
3. Copy `theme/halong-journey` vào `wp-content/themes/`, kích hoạt theme.
4. Cài **Rank Math SEO** (plugin slug `seo-by-rank-math`; chọn một SEO plugin duy nhất). Không yêu cầu ACF/page builder.
5. Từ thư mục repo: `wp eval-file tools/seed.php --path=/path/to/wordpress`. Seed tạo 4 tuyến và các pages, đặt permalink `/cam-nang/%postname%/`, timezone Asia/Ho_Chi_Minh và staging noindex. Không tự tạo giá/lịch/hotline.
6. Settings → Permalinks → Save. Tuyến có URL gốc `/xe-ha-noi-ha-long/` v.v.; archive `/tuyen-xe/`.
7. Settings → HALONG JOURNEY: recipients email thật; hotline xác nhận; Media IDs; brand/footer; Zalo/WhatsApp nếu có. Logo trong Appearance → Customize → Site Identity.
8. Thêm tài khoản role **Nhân viên đặt vé** (booking_staff). Không cấp administrator cho nhân viên xử lý đơn.

## SMTP và cron
Trong `wp-config.php` (giá trị lấy từ secret manager/hosting, không commit):
```php
define('HJ_SMTP_HOST', getenv('HJ_SMTP_HOST'));
define('HJ_SMTP_PORT', 587);
define('HJ_SMTP_USER', getenv('HJ_SMTP_USER'));
define('HJ_SMTP_PASSWORD', getenv('HJ_SMTP_PASSWORD'));
define('HJ_SMTP_SECURE', 'tls');
define('HJ_SMTP_FROM', 'dia-chi-da-xac-minh@your-domain.vn');
```
Cấu hình SPF/DKIM/DMARC tại dịch vụ email. Chạy `wp cron event run --due-now` bằng system cron mỗi phút (WP Cron không bảo đảm chạy khi không có truy cập). DB là source of truth; email lỗi có retry tối đa 4 lần và nút gửi lại ở màn hình lead. SMTP thật và việc nhận trong mailbox production cần kiểm tra sau khi có hosting/credentials.

## Ảnh và nội dung
Sau khi kích hoạt theme, chạy `wp eval-file tools/import-approved-assets.php --path=/path/to/wordpress` để nhập bộ ảnh đã duyệt, gán ảnh trang chủ/tuyến/bài viết và tạo responsive thumbnails. Script chạy lặp không nhân bản attachment.
Tải ảnh đã có phép vào Media Library để WordPress tạo kích thước responsive; nên dùng WebP/AVIF. Nhập Media ID theo vị trí trong Settings. Tuyến: featured image cho hero, gallery IDs cho ảnh xe. Không đặt URL hotlink. Đọc `docs/ADMIN.md`.

Trang chủ là markup V3 lưu trong nội dung page `Trang chủ`; sửa bằng Code editor để giữ cấu trúc/class. Các token `{{asset:hero}}`, `{{asset:vehicle}}`, `{{asset:cabin}}`, `{{asset:fleet}}`, `{{asset:destination}}` lấy ảnh từ options; `[hj_routes]` và `[hj_journal]` lấy dữ liệu CMS. Không xóa token hoặc đổi layout khi cập nhật nội dung.

## Dữ liệu khách hàng và production gate
Không commit DB, wp-config, SMTP secrets, credentials hoặc lead thật. Lead không có public REST, public permalink hoặc sitemap. CSV chỉ administrator, có nonce và chống CSV formula injection. Thời hạn lưu mặc định 0 (chưa tự xóa); chỉ đặt số ngày sau khi chính sách được duyệt. Theme thay đổi không xóa dữ liệu đã lưu.

Trước go-live: đối chiếu ảnh đã được cấp quyền, xác minh pháp nhân/quan hệ thương hiệu/hotline/giá/lịch, duyệt chính sách + retention, cấu hình HTTPS/SMTP/backup/cron và kiểm tra mobile bằng ảnh thật. Chỉ khi hoàn tất mới đặt `rights_confirmed=yes`, `WP_ENVIRONMENT_TYPE=production`, bỏ “Discourage search engines” và kiểm tra Rank Math sitemap/canonical. Không coi placeholder hoặc bản Netlify là production nghiệm thu.

## Kiểm thử
`npm ci`, `npx playwright install chromium webkit`; staging WordPress cần chạy ở `http://localhost:3000` cho các script QA hiện tại. Chạy `qa/setup-test.php` bằng WP CLI trước E2E để tạo tài khoản tổng hợp QA; script này **chỉ dùng trên staging dùng riêng**, không chạy production. `npm run test:e2e` và `npm run test:visual`. Dùng Chrome system khi có; có thể đặt đường dẫn trong script. Xem `docs/QA-REPORT.md` để phân biệt check đã chạy và phần còn chặn.

## Netlify
Website hiện chạy tại https://datxehalong.com với Netlify Forms theo lựa chọn dùng trước của chủ website. Publish directory: `preview`; `.netlify` được loại khỏi Git. WordPress/PHP/CMS đầy đủ vẫn là giai đoạn triển khai hosting sau.

Form `ha-long-star-booking` dùng POST URL-encoded tới `/__forms.html`, lưu yêu cầu trong Netlify. Trang quản lý: https://app.netlify.com/projects/cool-treacle-813b52/forms (yêu cầu đăng nhập). Email thông báo được cấu hình về `tiencuongbose@gmail.com`; cần chủ hộp thư xác nhận theo email của Netlify trước khi nhận thông báo. Xem `docs/NETLIFY-BOOKING.md` để quản lý, kiểm tra Spam và xuất CSV.

`python3 tools/export-preview.py` xuất bản Forms mặc định; đặt `HJ_BOOKING_PROVIDER=preview` nếu cần bản xem giao diện không gửi yêu cầu. Không commit dữ liệu khách hàng, CSV hoặc thông tin đăng nhập. CMS WordPress về sau có quy trình trạng thái riêng; Netlify Forms hiện chỉ quản lý biểu mẫu và chống spam.
