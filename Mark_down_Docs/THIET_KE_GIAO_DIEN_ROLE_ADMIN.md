# TÀI LIỆU ĐẶC TẢ THIẾT KẾ GIAO DIỆN ROLE QUẢN TRỊ VIÊN (ADMIN PORTAL)
**Đề tài:** Xây dựng Website Quản lý Học tập Trực tuyến (Learning Management System - EduMaster LMS)  
**Phân hệ:** Quản trị Hệ thống, Kiểm duyệt Nội dung & Đối soát Tài chính (Admin Portal)  
**Công nghệ triển khai:** Laravel 12 (PHP 8.2), MySQL (`lms_lvnt`), Tailwind CSS, Alpine.js, Chart.js  
**Triết lý thiết kế:** Tinh gọn – Rõ ràng – Chuẩn Đồ án (Tập trung vào dữ liệu chủ chốt và luồng duyệt bài bản, loại bỏ chi tiết thừa gây rối mắt).  
**Phạm vi:** Khớp 100% với CSDL 22 bảng hiện tại và liên thông trực tiếp 2 chiều với Phân hệ Giảng viên & Xác thực đã xây dựng.

---

## MỤC LỤC
1. [TỔNG QUAN KIẾN TRÚC PHÂN HỆ ADMIN](#1-tổng-quan-kiến-trúc-phân-hệ-admin)
2. [CẤU TRÚC LAYOUT & THANH ĐIỀU HƯỚNG CHUẨN (SIDEBAR & TOPBAR)](#2-cấu-trúc-layout--thanh-điều-hướng-chuẩn-sidebar--topbar)
3. [ĐẶC TẢ CHI TIẾT 7 MODULE GIAO DIỆN ADMIN](#3-đặc-tả-chi-tiết-7-module-giao-diện-admin)
   - [MODULE 1 (SCR-ADM-01): Dashboard Tổng quan Toàn sàn](#module-1-scr-adm-01-dashboard-tổng-quan-toàn-sàn)
   - [MODULE 2 (SCR-ADM-02): Kiểm duyệt & Xuất bản Khóa học](#module-2-scr-adm-02-kiểm-duyệt--xuất-bản-khóa-học)
   - [MODULE 3 (SCR-ADM-03): Quản lý Cây Danh mục Đào tạo](#module-3-scr-adm-03-quản-lý-cây-danh-mục-đào-tạo)
   - [MODULE 4 (SCR-ADM-04): Quản lý Mã giảm giá (Coupons)](#module-4-scr-adm-04-quản-lý-mã-giảm-giá-coupons)
   - [MODULE 5 (SCR-ADM-05): Quản trị Đơn hàng & Đối soát Giao dịch](#module-5-scr-adm-05-quản-trị-đơn-hàng--đối-soát-giao-dịch)
   - [MODULE 6 (SCR-ADM-06): Phê duyệt Yêu cầu Rút tiền Giảng viên](#module-6-scr-adm-06-phê-duyệt-yêu-cầu-rút-tiền-giảng-viên)
   - [MODULE 7 (SCR-ADM-07): Quản trị Người dùng & Phân quyền](#module-7-scr-adm-07-quản-trị-người-dùng--phân-quyền)
4. [MA TRẬN ÁNH XẠ GIAO DIỆN ADMIN VỚI CƠ SỞ DỮ LIỆU](#4-ma-trận-ánh-xạ-giao-diện-admin-với-cơ-sở-dữ-liệu)
5. [LUỒNG LIÊN THÔNG NGHIỆP VỤ 2 CHIỀU: GIẢNG VIÊN ↔ ADMIN](#5-luồng-liên-thông-nghiệp-vụ-2-chiều-giảng-viên--admin)
6. [CÁC QUY TẮC BẢO VỆ DỮ LIỆU & TRẠNG THÁI UI (GUARDRAILS)](#6-các-quy-tắc-bảo-vệ-dữ-liệu--trạng-thái-ui-guardrails)
7. [KIẾN TRÚC MÃ NGUỒN LARAVEL DỰ KIẾN](#7-kiến-trúc-mã-nguồn-laravel-dự-kiến)

---

## 1. TỔNG QUAN KIẾN TRÚC PHÂN HỆ ADMIN

Phân hệ Quản trị viên (`role = 'admin'`) đóng vai trò là **Trung tâm Điều hành & Kiểm soát Chất lượng Toàn sàn (Platform Governance & Financial Control)** với 4 nhiệm vụ cốt lõi:
1. **Kiểm soát chất lượng nội dung đào tạo:** Thẩm định trực tiếp nội dung khóa học (video, bài đọc, đề thi quiz) trước khi cho phép xuất bản công khai ra sàn (`pending` $\rightarrow$ `published` / `rejected`).
2. **Quản trị tài chính & đối soát dòng tiền:** Giám sát doanh thu toàn sàn (Gross Revenue), tính toán lợi nhuận thực thu của sàn (30% phí nền tảng), đối soát đơn hàng VNPAY và phê duyệt lệnh rút tiền kèm bằng chứng ủy nhiệm chi cho Giảng viên.
3. **Cấu trúc hóa danh mục & khuyến mãi:** Tổ chức cây danh mục đào tạo đa cấp (Cha - Con) và phát hành mã giảm giá (Coupon) kích cầu học viên.
4. **An ninh & Quản trị tài khoản:** Kiểm soát danh sách Học viên, Giảng viên (2 Actor độc lập) và thực thi khóa/mở khóa tài khoản vi phạm (`active` $\leftrightarrow$ `banned`).

> **Nguyên tắc thiết kế cho đồ án sinh viên:**  
> - **Đồng bộ nhận diện:** Kế thừa cùng hệ thống thiết kế với Cổng Giảng viên (`Plus Jakarta Sans`, Tailwind CSS, nền xám nhạt `#F8FAFC`, thẻ trắng viền mảnh `#E2E8F0`) để cả hệ thống thống nhất như một sản phẩm hoàn chỉnh.
> - **Không nhồi nhét chi tiết thừa:** Mỗi trang tập trung tối đa 3–4 chỉ số quan trọng nhất, bảng dữ liệu thoáng, cột rõ ràng, nút hành động phân màu theo ngữ nghĩa (Xanh lá = Duyệt, Đỏ = Từ chối/Khóa, Xanh dương/Tím = Xem/Sửa).

---

## 2. CẤU TRÚC LAYOUT & THANH ĐIỀU HƯỚNG CHUẨN (SIDEBAR & TOPBAR)

Sử dụng Layout SaaS 2 cột cố định (`resources/views/layouts/admin.blade.php`), tương thích Responsive Desktop & Tablet:

* **Thanh điều hướng bên trái (Left Sidebar - `w=256px`, nền tối `#0F172A` Slate-900):**
  * **Header Sidebar:** Logo EduMaster LMS + Nhãn nhận diện riêng màu đỏ san hô/hổ phách: **`Admin Portal`** (giúp dễ phân biệt ngay với *Cổng Giảng Viên* khi thuyết trình demo).
  * **Danh sách Menu chia theo 3 nhóm nghiệp vụ trực quan:**
    * *Nhóm 1: TỔNG QUAN*
      1. **Dashboard Toàn sàn** (`SCR-ADM-01`)
    * *Nhóm 2: NỘI DUNG & ĐÀO TẠO*
      2. **Kiểm duyệt Khóa học** (`SCR-ADM-02`) — *Có badge số đỏ hiển thị số khóa `pending` đang chờ duyệt.*
      3. **Danh mục Đào tạo** (`SCR-ADM-03`)
    * *Nhóm 3: TÀI CHÍNH & VẬN HÀNH*
      4. **Đơn hàng & Đối soát** (`SCR-ADM-05`)
      5. **Phê duyệt Rút tiền** (`SCR-ADM-06`) — *Có badge số cam hiển thị số lệnh `pending` đang chờ giải ngân.*
      6. **Mã giảm giá (Coupons)** (`SCR-ADM-04`)
    * *Nhóm 4: HỆ THỐNG*
      7. **Quản lý Người dùng** (`SCR-ADM-07`)
  * **Footer Sidebar:** Thẻ thông tin Quản trị viên đang đăng nhập (`users.name`, role `Quản trị viên`) + Nút Đăng xuất.

* **Thanh Topbar (`h=56px`, nền trắng, viền dưới mảnh):**
  * Breadcrumb chỉ vị trí trang (VD: `Quản trị / Kiểm duyệt Khóa học`).
  * Nút cảnh báo nhanh tác vụ chờ duyệt (Badge nhảy thẳng tới Khóa học chờ duyệt / Rút tiền chờ duyệt).
  * Tên Admin + Nút `Đăng xuất`.

---

## 3. ĐẶC TẢ CHI TIẾT 7 MODULE GIAO DIỆN ADMIN

---

### MODULE 1 (SCR-ADM-01): Dashboard Tổng quan Toàn sàn
* **Mục tiêu:** Cung cấp bức tranh toàn cảnh về doanh thu, tăng trưởng người dùng và các đầu việc đang cần Admin xử lý ngay lập tức.
* **Ánh xạ CSDL:** `orders`, `order_items`, `users`, `courses`, `instructor_payouts`, `categories`.
* **Thành phần giao diện:**
  * **Hàng 1 — 4 Thẻ chỉ số KPI cốt lõi (Stat Cards):**
    1. **Tổng doanh thu toàn sàn (Gross Revenue):** Tổng `orders.final_amount` với `payment_status = 'completed'`.
    2. **Lợi nhuận sàn thực thu (30% Net):** Tự động tính `30% × Tổng doanh thu` (70% còn lại chia cho ví giảng viên).
    3. **Tổng người dùng hệ thống:** Tổng tài khoản (hiển thị chú thích nhỏ bên dưới: `X Học viên • Y Giảng viên`).
    4. **Cần xử lý ngay (Action Required):** Tổng số khóa học `pending` + số lệnh rút tiền `pending` (Highlight màu cam nếu > 0 để Admin chú ý ngay).
  * **Hàng 2 — Khu vực Biểu đồ Trực quan (2 cột tỷ lệ 8/4, dùng Chart.js):**
    * *Cột trái (8 cột):* **Biểu đồ Doanh thu theo tháng (Area / Bar Chart)** — Thể hiện 2 đường/cột song song: Tổng doanh thu sàn & Lợi nhuận 30% trong 6 tháng gần nhất.
    * *Cột phải (4 cột):* **Biểu đồ Phân bổ Khóa học theo Danh mục (Doughnut Chart)** — Tỷ lệ khóa học theo từng danh mục (`categories`).
  * **Hàng 3 — 2 Bảng Hành động nhanh (2 cột 6/6):**
    * *Bảng trái:* **Khóa học chờ duyệt mới nhất** (Tối đa 5 dòng, kèm nút bấm nhanh `Kiểm duyệt ngay →` dẫn sang `SCR-ADM-02`).
    * *Bảng phải:* **Top 5 Khóa học bán chạy nhất** (Tên khóa học, Giảng viên, Số lượt mua, Tổng doanh thu mang lại).

---

### MODULE 2 (SCR-ADM-02): Kiểm duyệt & Xuất bản Khóa học
> **MÀN HÌNH ĐINH CỦA ADMIN — ĐÓNG VAI TRÒ CỔNG KIỂM SOÁT CHẤT LƯỢNG NỘI DUNG**

Gồm 2 màn hình con liền mạch:

#### Màn hình 2.1 (`SCR-ADM-02A`): Danh sách Khóa học cần kiểm duyệt
* **Ánh xạ CSDL:** `courses`, `users` (Giảng viên), `categories`, `chapters`, `lessons`.
* **Thành phần giao diện:**
  * **Tabs lọc trạng thái:**
    * `[Chờ duyệt (pending)]` *(Mặc định kích hoạt đầu tiên, hiển thị số lượng màu cam)*
    * `[Đang xuất bản (published)]`
    * `[Bị từ chối (rejected)]`
    * `[Bản nháp (draft)]`
    * `[Tất cả]`
  * **Thanh tìm kiếm & Lọc danh mục:** Ô tìm theo tên khóa học / tên giảng viên + Dropdown lọc Danh mục.
  * **Bảng danh sách khóa học:**
    * Cột 1: Khóa học (Thumbnail 16:9 nhỏ, Tiêu đề, Danh mục, Cấp độ).
    * Cột 2: Giảng viên (Avatar + Họ tên).
    * Cột 3: Quy mô nội dung (`X chương • Y bài học`).
    * Cột 4: Học phí (`price`, giá gốc gạch ngang nếu có, hoặc badge `Miễn phí`).
    * Cột 5: Trạng thái (Badge màu chuẩn).
    * Cột 6: Thao tác: Nút nổi bật **`Xem & Kiểm duyệt`** (dẫn sang `SCR-ADM-02B`).

#### Màn hình 2.2 (`SCR-ADM-02B`): Trang Chi tiết Thẩm định & Ra quyết định
* **Mục tiêu:** Cho phép Admin xem toàn bộ thông tin, phát thử từng video bài giảng/đọc bài viết/xem câu hỏi Quiz trước khi bấm Duyệt hoặc Từ chối.
* **Ánh xạ CSDL:** `courses`, `chapters`, `lessons`, `lesson_videos`, `lesson_articles`, `quizzes`, `quiz_questions`, `quiz_answers`.
* **Thành phần giao diện:**
  * **Thanh hành động thẩm định nổi bật (Sticky Top Action Bar):**
    * Hiển thị tên khóa học & trạng thái hiện tại.
    * Nút **`Xem thử phòng học (Preview Player)`**: Mở trình phát khóa học đầy đủ (`courses/learn.blade.php` — tái sử dụng trình phát đã làm) để Admin phát thử video embed YouTube/MP4, đọc bài viết và kiểm tra Quiz y hệt góc nhìn học viên.
    * Nút xanh lá **`✔ Phê duyệt Xuất bản`**: Xác nhận đổi `status = 'published'`, xóa `rejection_reason = null`. Khóa học lập tức lên sàn.
    * Nút đỏ **`✖ Từ chối & Yêu cầu sửa`**: Mở Modal bắt buộc nhập `rejection_reason` (VD: *"Âm thanh video bài 2 bị rè, thiếu mô tả khóa học"*) $\rightarrow$ đổi `status = 'rejected'`.
  * **Bố cục nội dung 2 cột (8/4):**
    * *Cột trái (8 cột):*
      * Khối Mô tả khóa học (Ảnh bìa, Trailer Video, Tóm tắt, Mô tả chi tiết).
      * Khối Cây Giáo trình đầy đủ (Accordion danh sách Chương & Bài học, hiển thị loại Video/Bài đọc/Quiz, thời lượng, nút bấm xem nhanh từng bài).
    * *Cột phải (4 cột):*
      * Thẻ Thông tin Giảng viên tác giả (Avatar, Tên, Email, Chức danh).
      * Thẻ Tóm tắt Định giá & Checklist kiểm duyệt nhanh (Đã có ảnh bìa? Đã có $\ge 1$ chương? Đã có $\ge 1$ bài học? Mức giá hợp lệ?).
      * Nếu khóa học từng bị từ chối: Hiển thị hộp cảnh báo ghi lại `rejection_reason` lần trước.

---

### MODULE 3 (SCR-ADM-03): Quản lý Cây Danh mục Đào tạo
* **Mục tiêu:** Tạo, sửa, sắp xếp và quản lý danh mục khóa học phân cấp Cha – Con.
* **Ánh xạ CSDL:** `categories` (`id`, `parent_id`, `name`, `slug`, `icon`, `order`), `courses` (đếm số khóa học thuộc danh mục).
* **Bố cục 2 cột tinh gọn (Cột trái 7/12 — Cột phải 5/12):**
  * **Cột trái — Bảng Cây Danh mục (Category Tree Table):**
    * Hiển thị phân cấp rõ ràng: Danh mục Cha in đậm (kèm icon FontAwesome), Danh mục Con thụt lề có ký hiệu nhánh `↳`.
    * Các cột: Tên danh mục & Slug, Thứ tự (`order`), Số khóa học đang dùng, Thao tác (`Sửa` — điền dữ liệu sang form phải / `Xóa`).
  * **Cột phải — Form Thêm / Chỉnh sửa Danh mục (Sticky Card):**
    * Tiêu đề tự đổi linh hoạt giữa *"Thêm danh mục mới"* và *"Chỉnh sửa danh mục: [Tên]"*.
    * Ô nhập **Tên danh mục (`name`)** $\rightarrow$ Alpine.js tự động sinh **Slug (`slug`)** chuẩn SEO không dấu.
    * Dropdown **Danh mục cha (`parent_id`)**: Chọn `-- Là danh mục gốc (Cấp 1) --` hoặc chọn một danh mục cha hiện có.
    * Ô chọn **Biểu tượng (`icon`)**: Cho phép chọn nhanh từ bộ icon phổ biến (`globe`, `smartphone`, `database`, `cpu`, `code`, `palette`, `briefcase`, `chart-line`...) kèm khung xem trước icon trực tiếp.
    * Ô nhập **Thứ tự hiển thị (`order`)**: Số nguyên (VD: `1, 2, 3...`).
    * Nút `Lưu danh mục` + nút `Hủy / Tạo mới`.

---

### MODULE 4 (SCR-ADM-04): Quản lý Mã giảm giá (Coupons)
* **Mục tiêu:** Tạo và quản lý các mã khuyến mãi áp dụng cho đơn hàng thanh toán.
* **Ánh xạ CSDL:** `coupons` (`id`, `code`, `discount_type`, `discount_value`, `max_uses`, `used_count`, `expires_at`).
* **Thành phần giao diện:**
  * **Header & Bộ lọc:**
    * Nút CTA chính góc phải: `+ Tạo mã giảm giá mới` (mở Modal).
    * Tabs lọc nhanh: `[Tất cả]` `[Đang hoạt động]` `[Đã hết hạn / Hết lượt]`.
  * **Bảng danh sách Mã giảm giá:**
    * Cột 1: **Mã Code** (Hiển thị dạng Badge nét đứt nền tím nhạt in hoa font monospace, VD: `WELCOME20`, `SUMMER100K`).
    * Cột 2: **Mức giảm**: Hiển thị rõ `Giảm 20%` (`percentage`) hoặc `Giảm 100.000 đ` (`fixed`).
    * Cột 3: **Lượt sử dụng**: Thanh tiến trình nhỏ kèm tỷ số `used_count / max_uses` (VD: `15 / 100 lượt`).
    * Cột 4: **Ngày hết hạn (`expires_at`)**: Định dạng `dd/mm/yyyy HH:mm` (hoặc `Không giới hạn` nếu `null`).
    * Cột 5: **Trạng thái**:
      * `Đang hoạt động` (Xanh lá): Chưa hết hạn & `used_count < max_uses`.
      * `Hết lượt` (Cam): `used_count >= max_uses`.
      * `Đã hết hạn` (Xám/Đỏ): `expires_at < now()`.
    * Cột 6: Thao tác: Sửa (mở Modal điền sẵn), Xóa.
  * **Modal Tạo / Sửa Coupon:**
    * Mã code (tự động uppercase, không khoảng trắng), Loại giảm giá (`Phần trăm %` / `Số tiền cố định VNĐ`), Giá trị giảm, Giới hạn lượt dùng tối đa (`max_uses`), Ngày giờ hết hạn (`expires_at`).

---

### MODULE 5 (SCR-ADM-05): Quản trị Đơn hàng & Đối soát Giao dịch
* **Mục tiêu:** Theo dõi toàn bộ giao dịch mua khóa học trên hệ thống, tra cứu mã giao dịch cổng thanh toán và kiểm tra tính minh bạch của chiết khấu / phân chia doanh thu.
* **Ánh xạ CSDL:** `orders`, `order_items`, `courses`, `coupons`, `users`.
* **Thành phần giao diện:**
  * **Hàng thống kê tóm tắt (3 thẻ gọn):**
    1. Tổng số đơn hàng.
    2. Đơn thanh toán thành công (`completed`).
    3. Tổng giá trị thực thu (`SUM(final_amount)`).
  * **Thanh tìm kiếm & Bộ lọc:**
    * Ô tìm kiếm: Mã đơn hàng (`order_code`), Mã giao dịch (`transaction_id`), Tên/Email học viên.
    * Dropdown lọc Trạng thái thanh toán (`completed`, `pending`, `failed`, `refunded`).
    * Dropdown lọc Phương thức (`vnpay`, `free`).
  * **Bảng danh sách Đơn hàng:**
    * Cột 1: Mã đơn (`order_code`) & Mã GD ngân hàng (`transaction_id`).
    * Cột 2: Học viên (Tên + Email).
    * Cột 3: Khóa học đã mua (Hiển thị tên khóa + số lượng nếu mua nhiều khóa trong 1 đơn).
    * Cột 4: Thanh toán: Giá gốc (`total_amount`), Giảm giá coupon (`-discount_amount` + badge mã coupon nếu có), **Thực thu (`final_amount`)** in đậm.
    * Cột 5: Cổng thanh toán (Badge màu riêng cho `VNPAY`, `Miễn phí`).
    * Cột 6: Trạng thái (`Hoàn tất` xanh lá, `Chờ thanh toán` vàng, `Thất bại` đỏ, `Đã hoàn tiền` xám).
    * Cột 7: Thời gian & Nút `Chi tiết` (Mở Modal Audit Trail).
  * **Modal Chi tiết Đơn hàng (Audit Trail):**
    * Liệt kê từng khóa học trong `order_items` và mức giá tại thời điểm mua.
    * Hiển thị bảng đối soát phân chia dòng tiền minh bạch: `70% về Ví Giảng viên` vs `30% Doanh thu Sàn`.

---

### MODULE 6 (SCR-ADM-06): Phê duyệt Yêu cầu Rút tiền Giảng viên
> **LIÊN THÔNG TRỰC TIẾP VỚI MODULE 5 (VÍ & RÚT TIỀN) CỦA PHÂN HỆ GIẢNG VIÊN**

* **Mục tiêu:** Giúp Admin đối soát lệnh rút tiền từ Giảng viên, thực hiện chuyển khoản thực tế và tải lên ảnh biên lai ủy nhiệm chi để minh bạch hóa tài chính.
* **Ánh xạ CSDL:** `instructor_payouts`, `instructor_profiles`, `users`.
* **Thành phần giao diện:**
  * **Thẻ tóm tắt tài chính (3 thẻ nhỏ):**
    1. Tổng tiền đang chờ giải ngân (`SUM(amount)` với `status = 'pending'`).
    2. Tổng tiền đã giải ngân thành công (`status = 'approved'`).
    3. Số yêu cầu chờ xử lý.
  * **Tabs lọc trạng thái:** `[Chờ xử lý (pending)]` `[Đã giải ngân (approved)]` `[Đã từ chối (rejected)]` `[Tất cả]`.
  * **Bảng danh sách Yêu cầu Rút tiền:**
    * Cột 1: Mã lệnh (`PAY-XXXX`) & Ngày gửi yêu cầu (`created_at`).
    * Cột 2: Giảng viên (Avatar, Họ tên, Email).
    * Cột 3: **Số tiền yêu cầu rút (`amount`)** — In đậm màu xanh/cam nổi bật.
    * Cột 4: **Thông tin Ngân hàng Thụ hưởng** (Lấy từ `instructor_profiles`): Tên ngân hàng, Số tài khoản (font monospace + nút copy nhanh 1-click), Tên chủ tài khoản IN HOA.
    * Cột 5: Trạng thái (`pending`, `approved`, `rejected`).
    * Cột 6: Thao tác:
      * Khi `pending`: 2 nút rõ ràng: **`Xác nhận & Tải biên lai`** (Xanh lá) và **`Từ chối`** (Đỏ).
      * Khi `approved`: Nút **`Xem biên lai`** (Mở lightbox xem ảnh `receipt_image` đã tải lên).
      * Khi `rejected`: Hiển thị lý do từ chối (`note`).
  * **Modal Xác nhận Giải ngân (Approve Modal):**
    * Hiển thị tóm tắt số tiền + thông tin ngân hàng để Admin đối chiếu lần cuối trước khi chuyển khoản.
    * **Vùng Upload ảnh biên lai chuyển khoản (`receipt_image`)**: Tải ảnh chụp màn hình chuyển khoản từ máy tính (lưu vào `storage/app/public/receipts/`, có Live Preview).
    * Ô ghi chú tùy chọn (`note`, VD: *"Đã chuyển khoản qua Vietcombank lúc 14:30"*).
    * Nút `Hoàn tất giải ngân` $\rightarrow$ Cập nhật `status = 'approved'`, lưu đường dẫn `receipt_image`.
  * **Modal Từ chối Giải ngân (Reject Modal):**
    * Ô nhập lý do từ chối bắt buộc (`note`, VD: *"Sai số tài khoản ngân hàng, vui lòng kiểm tra lại"*).
    * Cảnh báo nghiệp vụ rõ ràng: *"Hệ thống sẽ tự động hoàn lại toàn bộ số tiền [X đ] vào Ví khả dụng của Giảng viên."*
    * Thực thi bằng **Database Transaction**: Chuyển `status = 'rejected'` đồng thời cộng hoàn tiền vào `instructor_profiles.wallet_balance`.

---

### MODULE 7 (SCR-ADM-07): Quản trị Người dùng & Phân quyền
* **Mục tiêu:** Quản lý danh sách toàn bộ tài khoản (Học viên, Giảng viên, Quản trị viên), xem nhanh hoạt động và khóa/mở khóa tài khoản vi phạm.
* **Ánh xạ CSDL:** `users`, `instructor_profiles`, `enrollments`, `courses`.
* **Thành phần giao diện:**
  * **Thanh Bộ lọc & Tìm kiếm:**
    * Ô tìm kiếm theo Họ tên hoặc Email.
    * Tabs lọc Vai trò: `[Tất cả]` `[Học viên (student)]` `[Giảng viên (instructor)]` `[Quản trị viên (admin)]`.
    * Dropdown lọc Trạng thái: `[Tất cả]` `[Đang hoạt động (active)]` `[Đã bị khóa (banned)]`.
  * **Bảng danh sách Người dùng:**
    * Cột 1: Thông tin tài khoản (Avatar tròn, Họ tên, Email).
    * Cột 2: Vai trò (Badge màu riêng biệt: Học viên = Xanh dương, Giảng viên = Tím Indigo, Admin = Đỏ/Đen).
    * Cột 3: Tóm tắt hoạt động (Học viên: `X khóa đã ghi danh`; Giảng viên: `X khóa giảng dạy • Ví Y đ`; Admin: `Toàn quyền hệ thống`).
    * Cột 4: Ngày tham gia (`created_at`).
    * Cột 5: Trạng thái (`Hoạt động` xanh lá / `Bị khóa` đỏ).
    * Cột 6: Thao tác:
      * Nút **`Xem chi tiết`** (Mở Modal hồ sơ chi tiết: thông tin cơ bản, danh sách khóa học liên quan).
      * Nút **`Khóa tài khoản`** (khi đang `active`) hoặc **`Mở khóa`** (khi đang `banned`). *Lưu ý: Ẩn/Khóa nút này đối với tài khoản Admin đang đăng nhập để tránh tự khóa chính mình.*

---

## 4. MA TRẬN ÁNH XẠ GIAO DIỆN ADMIN VỚI CƠ SỞ DỮ LIỆU

| STT | Mã Màn hình | Tên Module | Bảng CSDL Tác động | Thao tác CRUD | Trường Dữ liệu Cốt lõi |
| :---: | :---: | :--- | :--- | :---: | :--- |
| 1 | `SCR-ADM-01` | Dashboard Toàn sàn | `orders`, `order_items`, `users`, `courses`, `instructor_payouts`, `categories` | **Read (Aggregate)** | `final_amount`, `payment_status`, `role`, `courses.status`, `payouts.status` |
| 2 | `SCR-ADM-02` | Kiểm duyệt Khóa học | `courses`, `chapters`, `lessons`, `lesson_videos`, `lesson_articles`, `quizzes` | **Read, Update** | `courses.status` (`pending` $\rightarrow$ `published`/`rejected`), `rejection_reason` |
| 3 | `SCR-ADM-03` | Cây Danh mục | `categories`, `courses` | **CRUD** | `parent_id`, `name`, `slug`, `icon`, `order` |
| 4 | `SCR-ADM-04` | Mã giảm giá | `coupons` | **CRUD** | `code`, `discount_type`, `discount_value`, `max_uses`, `used_count`, `expires_at` |
| 5 | `SCR-ADM-05` | Quản trị Đơn hàng | `orders`, `order_items`, `coupons`, `users`, `courses` | **Read** | `order_code`, `transaction_id`, `total_amount`, `discount_amount`, `final_amount`, `payment_method`, `payment_status` |
| 6 | `SCR-ADM-06` | Phê duyệt Rút tiền | `instructor_payouts`, `instructor_profiles`, `users` | **Read, Update (Transaction)** | `amount`, `status`, `receipt_image`, `note`, `wallet_balance`, `bank_*` |
| 7 | `SCR-ADM-07` | Quản trị Người dùng | `users`, `instructor_profiles`, `enrollments`, `courses` | **Read, Update** | `name`, `email`, `role`, `status` (`active`/`banned`) |

---

## 5. LUỒNG LIÊN THÔNG NGHIỆP VỤ 2 CHIỀU: GIẢNG VIÊN ↔ ADMIN

Đây là **3 kịch bản demo ăn điểm tuyệt đối trước Hội đồng chấm khóa luận**, chứng minh hệ thống vận hành dữ liệu thật 100% giữa 2 phân hệ:

```mermaid
flowchart LR
    subgraph INS["Cổng Giảng viên (/instructor)"]
        I1["1. Tạo khóa học & bấm Gửi duyệt<br/>(status = pending)"]
        I2["2. Xem khóa học đã lên sàn / lý do từ chối"]
        I3["3. Lập lệnh rút tiền từ Ví<br/>(status = pending)"]
        I4["4. Xem ảnh biên lai CK hoặc nhận lại tiền ví"]
    end

    subgraph ADM["Cổng Quản trị (/admin)"]
        A1["Thẩm định nội dung + Preview Video<br/>Duyệt (published) / Từ chối (rejected)"]
        A2["Đối soát ngân hàng + Upload biên lai<br/>Duyệt (approved) / Từ chối (hoàn ví)"]
        A3["Khóa tài khoản vi phạm<br/>(status = banned)"]
    end

    subgraph AUTH["Xác thực (/login)"]
        L1["Tài khoản bị khóa không thể đăng nhập<br/>(Thông báo đỏ đã xây sẵn)"]
    end

    I1 --> A1 --> I2
    I3 --> A2 --> I4
    A3 --> L1
```

1. **Kịch bản 1 (Kiểm duyệt Khóa học):** Giảng viên tạo khóa học mới $\rightarrow$ Bấm "Gửi duyệt" (Khóa chỉnh sửa) $\rightarrow$ Admin đăng nhập vào `/admin/courses` thấy ngay khóa học chờ duyệt $\rightarrow$ Admin mở xem thử video bài giảng $\rightarrow$ Bấm "Phê duyệt xuất bản" (hoặc "Từ chối" kèm lý do) $\rightarrow$ Giảng viên refresh trang thấy trạng thái đổi ngay lập tức.
2. **Kịch bản 2 (Rút tiền & Giải ngân minh bạch):** Giảng viên vào Ví tạo lệnh rút `2.000.000 đ` (Ví tự trừ tiền) $\rightarrow$ Admin vào `/admin/payouts` thấy ngay thông tin ngân hàng của Giảng viên $\rightarrow$ Admin bấm "Xác nhận" + upload ảnh biên lai (hoặc "Từ chối" để hệ thống tự cộng trả `2.000.000 đ` lại vào ví Giảng viên).
3. **Kịch bản 3 (Kiểm soát An ninh Tài khoản):** Admin vào `/admin/users` bấm "Khóa tài khoản" 1 học viên/giảng viên $\rightarrow$ Thử đăng nhập lại bằng tài khoản đó ở `/login` $\rightarrow$ Hệ thống lập tức chặn và hiển thị *"Tài khoản của bạn đã bị khóa bởi Ban quản trị"*.

---

## 6. CÁC QUY TẮC BẢO VỆ DỮ LIỆU & TRẠNG THÁI UI (GUARDRAILS)

1. **Chống xóa dữ liệu có ràng buộc khóa ngoại (`RESTRICT`):**
   - Tại `SCR-ADM-03`: Nếu danh mục đang chứa khóa học hoặc danh mục con, không cho xóa mà hiển thị thông báo cảnh báo rõ ràng (tránh lỗi SQL Integrity Constraint Violation).
2. **Toàn vẹn giao dịch tài chính (`DB::transaction`):**
   - Tại `SCR-ADM-06`: Khi Admin từ chối lệnh rút tiền, chỉ thực hiện hoàn tiền nếu lệnh hiện tại đang thực sự ở trạng thái `pending` (chống double-refund khi bấm nút 2 lần).
3. **Chống tự khóa tài khoản Admin (`Self-Lock Guard`):**
   - Tại `SCR-ADM-07`: Tài khoản Admin đang đăng nhập hiện tại không thể tự bấm "Khóa" chính mình.
4. **Cập nhật điều hướng Đăng nhập (`AuthController`):**
   - Cập nhật hàm `redirectBasedOnRole()` để khi đăng nhập bằng `admin@edumaster.vn` (mật khẩu `password123`), hệ thống tự động đưa thẳng vào `/admin` (thay vì tạm trỏ sang `/instructor` như trước).
5. **Trạng thái Trống (Empty States) & Xác nhận (Confirm Dialogs):**
   - Mọi bảng dữ liệu khi không có kết quả lọc đều hiển thị Empty State lịch sự kèm nút đặt lại bộ lọc.
   - Các thao tác nhạy cảm (Xóa danh mục, Xóa coupon, Khóa tài khoản, Từ chối khóa học/rút tiền) đều có Modal xác nhận rõ ràng.

---

## 7. KIẾN TRÚC MÃ NGUỒN LARAVEL DỰ KIẾN

Khi bạn xác nhận bắt đầu code, hệ thống sẽ được triển khai gọn gàng theo chuẩn MVC của Laravel:

* **Layout dùng chung:**
  * `resources/views/layouts/admin.blade.php`
* **Controllers (`app/Http/Controllers/Admin/`):**
  1. `DashboardController.php` — `SCR-ADM-01`
  2. `CourseModerationController.php` — `SCR-ADM-02` (danh sách, chi tiết thẩm định, xem thử, duyệt, từ chối)
  3. `CategoryController.php` — `SCR-ADM-03` (CRUD danh mục cha-con)
  4. `CouponController.php` — `SCR-ADM-04` (CRUD mã giảm giá)
  5. `OrderController.php` — `SCR-ADM-05` (danh sách, lọc, chi tiết đối soát)
  6. `PayoutController.php` — `SCR-ADM-06` (danh sách, duyệt kèm upload biên lai, từ chối + hoàn ví)
  7. `UserController.php` — `SCR-ADM-07` (danh sách, xem chi tiết, khóa/mở khóa)
* **Routes (`routes/web.php`):**
  * Gom nhóm `Route::prefix('admin')->name('admin.')->group(...)` (tương tự nhóm `instructor`).
* **Dữ liệu mẫu (Seeder bổ sung):**
  * Bổ sung thêm dữ liệu mẫu cho bảng `coupons`, `orders`, `order_items`, `instructor_payouts` (nếu chưa đủ) để khi mở Dashboard, Đơn hàng, Coupon và Rút tiền lên sẽ có số liệu thực tế đẹp mắt ngay lập tức phục vụ báo cáo đồ án.
* **Kiểm thử tự động (`tests/Feature/AdminTest.php`):**
  * Kiểm thử toàn bộ 7 module Admin (render 200, duyệt/từ chối khóa học, CRUD danh mục/coupon, duyệt/từ chối rút tiền có hoàn ví, khóa/mở khóa user).
