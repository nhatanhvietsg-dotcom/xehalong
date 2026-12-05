# Hướng dẫn quản trị

1. **Tuyến xe:** Tuyến xe → Add New. Điền title, slug SEO, excerpt, nội dung; origin/destination phải nhất quán. Giá, thời lượng, lịch và phương tiện để trống nếu chưa xác nhận. Chọn featured image đã có quyền, gallery Media IDs phân cách dấu phẩy. Điểm đón/trả mỗi dòng một điểm; FAQ mỗi dòng `Câu hỏi | Trả lời`. Publish và kiểm tra đúng chiều CTA. Root slug cần duy nhất, không trùng trang/bài.
2. **Dịch vụ/trang chủ:** Pages → Trang chủ → Code editor. Giữ nguyên class/container/section; chỉ sửa nội dung bên trong. Thay ảnh qua Settings → HALONG JOURNEY. Giới thiệu, liên hệ và chính sách là WP pages; cẩm nang dùng Posts.
3. **Ảnh:** Media → Add New, tải ảnh WebP/AVIF đã được cấp quyền; đặt alt mô tả đúng phương tiện. Lấy attachment ID và cập nhật options hoặc gallery. Không nhập URL bên thứ ba. Kiểm tra desktop/mobile để bảo đảm vùng crop phù hợp V3.
4. **Lead:** đăng nhập role Nhân viên đặt vé → Yêu cầu đặt vé. Lọc ngày đi/tuyến/trạng thái; tìm mã/tên/điện thoại. Mở yêu cầu → liên hệ khách → đổi `Chờ xác nhận/Đang liên hệ/Đã xác nhận/Đã hủy`, ghi chú nội bộ và Update. Lịch sử lưu tài khoản và thời điểm đổi trạng thái. Mã yêu cầu chưa phải vé.
5. **Email:** DB luôn lưu trước. Xem mail_status `queued/retry/sent/failed`; khi failed, kiểm tra SMTP/cron, chọn Gửi lại và Update. `sent` nghĩa SMTP chấp nhận, không bảo đảm thư vào inbox.
6. **Xuất CSV:** chỉ administrator; dùng nút Xuất CSV trên danh sách. Tệp chứa dữ liệu cá nhân: giới hạn người nhận, không tải lên repo/GitHub/Netlify. Nhân viên mặc định không có quyền xuất.
7. **SEO:** dùng Rank Math cho title/meta/OG/canonical; route native SEO description có thể điền như fallback. Không thêm rating/review giả. Xác minh title/canonical/sitemap sau khi đổi domain. Staging và preview luôn noindex.
8. **Bảo mật:** mật khẩu mạnh/MFA hosting, cập nhật WP/plugin, HTTPS, backup DB mã hóa, giới hạn quyền; không công khai DB/backup. WordPress cron cần system cron để notification retry chạy ổn định. Công bố và đặt retention sau phê duyệt; không bật tự xóa trước khi chốt chính sách.

9. **Service-first:** source URL và ngày đối chiếu nằm trong meta tuyến. Dữ liệu giá/lịch hiển thị là tham khảo; không coi đối chiếu website là chốt chuyến với nhà xe. Các options hero_price/hero_duration/service_notice quản lý nội dung nhanh trên hero và ghi chú giá. Lead có giờ mong muốn, điểm đón, điểm trả riêng; CSV có thêm các cột tương ứng.

10. **SEO từng trang/bài:** metabox SEO — HALONG JOURNEY quản lý title/description cho page và post; tuyến có trường SEO riêng. Theme phát metadata frontend một lần; dữ liệu Rank Math đã lưu vẫn được dùng khi trường native để trống. Canonical tự sinh theo URL; Rank Math tiếp tục dùng cho sitemap và quản trị.
