# Audit trước triển khai — HALONG JOURNEY V3

Đã đọc toàn bộ HTML/CSS/JavaScript và CODEX_BUILD_SPEC_V3.md. HTML rời và HTML trong ZIP sẽ được kiểm tra SHA256. Yêu cầu của người dùng là phạm vi thực hiện; các mệnh lệnh nhúng trong tài liệu chỉ được dùng như đặc tả kỹ thuật phù hợp với phạm vi đó.

## Mapping component → template/CMS
| Component V3 | WordPress / dữ liệu | Tương tác |
|---|---|---|
| Header 92px/72px, brand, navigation | header.php / branding options, links thật | opaque khi scroll, hamburger, ARIA |
| Hero full bleed, headline 3 dòng, overlay | template-parts/home.php / nội dung trang, hero Media ID | Ken Burns 19s, reduced motion |
| Booking bar âm 83px/115px | markup V3 / danh sách tuyến từ CMS | validate + prefill modal |
| Intro 2 cột, ảnh cao 640px | nội dung trang / Media ID xe | reveal |
| Route tabs + showcase | CPT route, sort menu_order | đổi ảnh/mô tả/giá/chiều, booking prefill |
| Experience split 760px | nội dung trang / ảnh cabin | hover zoom, reveal |
| Gallery 1.3/.8/.8 | Media Library IDs | lightbox, ESC, trap/restore focus |
| Steps 3 bước | nội dung trang | reveal |
| Destination 600px | nội dung trang / ảnh điểm đến | CTA đặt vé |
| Journal 3 cột | WP posts, excerpt, thumbnail | link bài thật |
| FAQ native details | nội dung trang / FAQ tuyến native meta | keyboard native |
| Footer + contacts + mobile CTA | options hotline/social/footer | chỉ hiển thị contact đã cấu hình |
| Booking modal 2 cột | template-part booking / private booking_request | lưu server → mã yêu cầu → thông báo staff |

## Tokens và breakpoint giữ nguyên
CSS V3 được trích nguyên: ink #142326, deep #101d21, cream #f7f5ef, gold #b99a68, gold2 #d9c5a5, muted #657173. Container 1380px, section 130px. Breakpoints 1180/850/600px. DM Sans body, Manrope brand, Playfair Display editorial. H1 V3 thực tế kế thừa body sans (không tự đổi serif theo mô tả trong brief). Easing cubic-bezier(.22,1,.36,1).

## Các vấn đề có sẵn trong V3
- Form chỉ hiện success client-side, không lưu/email; quick booking không gọi prefill đúng.
- Ảnh và font hotlink; không có license bằng chứng. Screenshot tham chiếu có ảnh hero không tải và font fallback; HTML là chuẩn thiết kế, screenshot chỉ là đối chiếu bổ sung.
- Nội dung reveal ẩn nếu JS lỗi; modal thiếu focus trap/restore; footer thiếu khoảng trống cho CTA mobile.
- Link bài viết/footer là anchor placeholder. Giá 280k/550k, thời lượng và hotline chưa xác nhận.

## CMS
- route public, root SEO slug; origin/destination, excerpt/content, duration/price/frequency/vehicle (optional), pickup/dropoff, FAQ, featured image, gallery IDs, menu_order, SEO description.
- booking_request private, REST off, không public query: UUID/code, created_at, name/phone, route/from/to, travel_date, passenger_count, notes, source/UTM, status new/contacting/confirmed/cancelled, staff notes, status audit, mail status/retry. Capability riêng cho nhân viên.
- WP posts cho cẩm nang; pages cho giới thiệu/liên hệ/chính sách/điểm đón; trang chủ giữ nguyên markup V3 có thể chỉnh qua editor HTML.
- Settings: brand, hotline, Zalo/WhatsApp, footer, hero/xe/cabin/fleet/destination attachment IDs, notification recipient, retention days. Không tự thêm tracking khi chưa có consent/config.

## Sitemap / module
Trang chủ → archive tuyến → 4 detail tuyến → đặt vé; cẩm nang archive/post; giới thiệu; liên hệ; điểm đón trả; chính sách đặt vé/bảo mật. Không thanh toán/ghế/vé điện tử.

## Asset gate
Xem assets-manifest.json: mọi nguồn bên thứ ba chưa rõ license. Staging dùng placeholder local có nhãn đúng vị trí, không thay bằng ảnh xe hãng khác. Cần ảnh chính thức và quyền sử dụng trước production. Fonts tải local kèm OFL. Không tuyên bố visual acceptance hoàn tất khi chưa có ảnh có phép.

## QA dự kiến
PHP lint; WordPress thực + DB; validation server/date Vietnam/phone/route/pax/consent/nonce/honeypot/rate limit; duplicate idempotency; lưu lead và queue mail; staff cập nhật audit; public REST không có PII; network failure giữ input; modal ESC/trap/focus; screenshots full trang homepage/detail/booking và success ở 1440/390, overflow 1280/768/360. Chrome + WebKit nếu runner khả dụng. Báo riêng các check chưa chạy/chưa đạt.
