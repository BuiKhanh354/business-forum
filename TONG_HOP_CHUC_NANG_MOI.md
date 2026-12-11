# Tổng Hợp Các Chức Năng Mới Đã Bổ Sung

Tài liệu này tổng hợp toàn bộ các tính năng, cải tiến giao diện và tối ưu hệ thống vừa được triển khai cho website **KẾT NỐI - Business Community**.

---

## 1. Phân quyền & Tài khoản (Admin / Subadmin / Thành viên)
- **3 vai trò rõ ràng (`admin`, `subadmin`, `user`):** Bảo vệ qua `RoleMiddleware` (`role:admin`, `role:admin,subadmin`).
- **Cổng đăng nhập tách biệt:**
  - Thành viên: `/dang-nhap` (`login.blade.php`) và `/dang-ky` (`register.blade.php`).
  - Quản trị viên (Admin & Subadmin): `/quan-tri/dang-nhap` (`admin-login.blade.php`).
- **Quản lý tài khoản & phân quyền (`/admin/tai-khoan`):**
  - Admin gốc tạo tài khoản, gán quyền (`admin` / `subadmin` / `user`), khóa/mở khóa hoặc xóa tài khoản, lọc AJAX theo vai trò và từ khóa (`manage-users.blade.php`, `UserManagementController.php`).
- **Giới hạn & tách biệt hồ sơ cho Subadmin:**
  - Subadmin được phép quản lý bài viết, danh mục, bình luận, xử lý yêu cầu cấp lại mật khẩu cho Thành viên thường (`user`), và có mục **Bài viết đã lưu / Bài viết đã thích** nằm chung trong giao diện sidebar quản trị.
  - Subadmin **không** truy cập được Quản lý tài khoản, Đề xuất hợp tác, Cài đặt giao diện, Cài đặt liên hệ.
  - Trang **Thông tin cá nhân** của Subadmin (`profile.blade.php`) đã khóa ô **Chức danh / Vai trò** (chỉ Admin gốc được gán), ẩn phần **Tiểu sử (Bio)** và ẩn khung **Mạng xã hội chính thức**.

---

## 2. Khôi phục mật khẩu 2 lớp (0đ, không phụ thuộc Gmail/SMS)
- **Lớp 1 — Mã PIN Smart OTP 6 số tự đặt:**
  - Thành viên tự đặt **Mã PIN 6 số** ngay khi đăng ký (`/dang-ky`) hoặc thiết lập/đổi lại trong `/tai-khoan` (`member-settings.blade.php`).
  - Khi quên mật khẩu (`/quen-mat-khau`), nhập Email + Mã PIN 6 số để đổi mật khẩu mới ngay lập tức 24/7.
  - Tích hợp `RateLimiter` khóa thử 15 phút nếu nhập sai quá 5 lần.
- **Lớp 2 — Tab riêng "Yêu cầu cấp lại MK" (`/admin/yeu-cau-mat-khau`):**
  - Nếu thành viên quên cả Mã PIN 6 số, có thể gửi yêu cầu kèm SĐT/Zalo tại tab **Nhờ Admin hỗ trợ** trên `/quen-mat-khau`.
  - Thông báo **Cấp MK** hiển thị trên chuông của **Admin & Subadmin** và tập trung tại tab riêng `password-requests.blade.php` (lọc theo *Chờ xử lý / Đã duyệt / Hoàn tất / Tất cả*).
  - Khi Admin/Subadmin bấm **Duyệt & Cấp MK**: hệ thống tự mở khóa cho trình duyệt đang chờ của thành viên (tự động chuyển sang `/dat-lai-mat-khau/{token}`), đồng thời cung cấp link dùng 1 lần (hiệu lực 30 phút) để copy gửi dự phòng.

---

## 3. Soạn thảo & Hiển thị Bài viết
- **CKEditor 5 Super-Build đa font cho cả Tiêu đề, Tóm tắt và Nội dung (`post-editor.blade.php`, `post-editor.js`):**
  - Hỗ trợ **52 font chữ** (gồm bộ Google Fonts tiếng Việt và bộ font Microsoft Word quen thuộc) trong danh sách có thanh cuộn, kèm **Cỡ chữ**, **Màu chữ**, **Màu nền**, **Căn lề**, **In đậm / Nghiêng / Gạch chân / Gạch ngang**, upload ảnh trực tiếp.
  - Mở rộng cột `posts.title` sang `TEXT` và làm sạch HTML an toàn (`Post::sanitizeRichHtml`, `Post::sanitizeInlineHtml`, `Post::plainText`) để hiển thị đúng định dạng ở Trang chủ và Chi tiết bài viết.
- **Ghim bài viết nổi bật (`is_pinned`):**
  - Admin/Subadmin có thể ghim bài viết lên đầu Trang chủ từ trình soạn thảo hoặc nút **Ghim / Bỏ ghim** ngay trong bảng quản lý bài viết (`admin.blade.php`).
- **Phân trang & Tối ưu Trang chủ (`BlogController::home`, `home.blade.php`):**
  - Phân trang **30 bài / trang** với thanh điều hướng số thông minh (`Trang đầu`, `Trước`, `1, 2, 3, ..., N`, `Sau`).
  - Sắp xếp trên server (`Mới nhất`, `Xem nhiều nhất`, `Nhiều bình luận`, `Nổi bật`) luôn ưu tiên bài được Ghim lên đầu.
  - Tối ưu truy vấn với `withCount('comments')`, thêm `loading="lazy"` cho ảnh bài viết.
- **Sửa hiển thị ảnh link ngoài trên điện thoại (`posts.css`):**
  - Sửa lỗi CSS cascade khiến khung ảnh preview liên kết ngoài bị hụt khoảng trống trên màn hình nhỏ (`<= 768px`), đảm bảo ảnh bung full chiều rộng trên mọi thiết bị.

---

## 4. Hệ thống Bình luận & Tương tác Thành viên
- **Bình luận đa cấp & Thu gọn phản hồi (`post-detail.blade.php`):**
  - Hỗ trợ trả lời lồng nhau (`parent_id`), hiển thị avatar người bình luận, huy hiệu **"Tác giả đã thích"** (`is_author_liked`), bộ lọc chống spam & từ ngữ xấu.
  - Khi một bình luận có **trên 2 phản hồi**, tự động thu gọn kèm nút **`Xem X phản hồi`** / **`Thu gọn phản hồi`**.
  - Thành viên có thể **Sửa**, **Xóa** bình luận của mình (modal toàn màn hình) hoặc **Báo cáo vi phạm** bình luận khác.
- **Chuông thông báo đa vai trò (`topbar.blade.php`, `AppServiceProvider.php`):**
  - **Admin & Subadmin:** Nhận thông báo Bình luận mới, **Báo cáo bình luận vi phạm**, Yêu cầu cấp lại mật khẩu (`Cấp MK`); riêng Admin gốc nhận thêm thông báo **Đề xuất hợp tác**.
  - **Thành viên:** Nhận thông báo khi có người trả lời hoặc thích bình luận của mình (`UserNotification`).
- **Trang cá nhân Thành viên:**
  - Sidebar riêng cho thành viên, ẩn thanh tìm kiếm ở trang cá nhân, trang **Bài viết đã lưu** (`/bai-viet-da-luu`), **Bài viết đã thích** (`/bai-viet-da-thich`), đổi thông tin & mật khẩu/Mã PIN (`/tai-khoan`), và modal xác nhận đăng xuất.

---

## 5. Quản trị & Tách gọn Mã nguồn (CSS / JS)
- **Cài đặt trang Liên hệ (`/admin/cai-dat-lien-he`):** Quản lý thông tin liên hệ, đối tác (`contact_partners`) và cấu hình bản đồ Google Maps (`contact_map_*`).
- **Cài đặt Giao diện Sáng / Tối (`/admin/cai-dat-giao-dien`):** Làm gọn nhãn tiếng Việt (*Giao diện Sáng / Giao diện Tối*), căn đều 2 cột 1 hàng, sửa lỗi mất chữ nút Tìm ở chế độ tối trong Quản lý tài khoản, và nới rộng khung hiển thị desktop (`1480px`).
- **Tách CSS & JS ra file riêng (`public/css/`, `public/js/`):**
  - Tách toàn bộ `<style>` và `style="..."` tĩnh ở các trang giao diện chính sang `pages-extra.css`, JS nội tuyến sang `pages-extra.js` và `post-editor.js`.
  - Tách CSS/JS của các trang Auth độc lập sang `auth-admin-login.css`, `auth-admin-login.js`, `auth-pages.css`, `auth-pages.js`.
