# TÀI LIỆU ĐẶC TẢ THIẾT KẾ GIAO DIỆN ROLE HỌC VIÊN & CÔNG CỘNG (STUDENT & PUBLIC PORTAL)
**Đề tài:** Xây dựng Website Quản lý Học tập Trực tuyến (Learning Management System - EduMaster LMS)  
**Phân hệ:** Cổng Khám phá Khóa học, Thanh toán & Không gian Học tập (Student & Public Portal)  
**Quy chuẩn Actor:** Học viên (`student`) là Actor độc lập hoàn toàn với Giảng viên (`instructor`) theo chỉ đạo của GVHD (Không tích hợp nút chuyển đổi/nâng cấp sang Giảng viên trong hồ sơ học viên).  
**Phạm vi:** Đã lược bỏ chức năng Hỏi đáp / Thảo luận (`lesson_comments`) theo yêu cầu GVHD; Giữ lại Ghi chú học tập, Đánh giá sao, Trắc nghiệm chấm điểm tự động, Thanh toán Coupon và Cấp Chứng chỉ; Khớp 100% với CSDL 22 bảng.

---

## MỤC LỤC
1. [TỔNG QUAN PHÂN HỆ HỌC VIÊN & NGUYÊN TẮC THIẾT KẾ](#1-tổng-quan-phân-hệ-học-viên--nguyên-tắc-thiết-kế)
2. [CẤU TRÚC LAYOUT & THANH ĐIỀU HƯỚNG (TOP NAVBAR & FOOTER)](#2-cấu-trúc-layout--thanh-điều-hướng-top-navbar--footer)
3. [ĐẶC TẢ CHI TIẾT 6 MODULE CHỨC NĂNG (10 MÀN HÌNH)](#3-đặc-tả-chi-tiết-6-module-chức-năng-10-màn-hình)
   - [MODULE 1: KHÁM PHÁ & TÌM KIẾM KHÓA HỌC (PUBLIC STOREFRONT)](#module-1-khám-phá--tìm-kiếm-khóa-học-public-storefront)
   - [MODULE 2: GIỎ HÀNG, MÃ GIẢM GIÁ & THANH TOÁN](#module-2-giỏ-hàng-mã-giảm-giá--thanh-toán)
   - [MODULE 3: KHÔNG GIAN HỌC TẬP CÁ NHÂN (MY LEARNING)](#module-3-không-gian-học-tập-cá-nhân-my-learning)
   - [MODULE 4: PHÒNG HỌC TRỰC TUYẾN & LÀM BÀI QUIZ (CORE LEARNING ENGINE)](#module-4-phòng-học-trực-tuyến--làm-bài-quiz-core-learning-engine)
   - [MODULE 5: CHỨNG CHỈ ĐIỆN TỬ & XÁC THỰC CÔNG KHAI](#module-5-chứng-chỉ-điện-tử--xác-thực-công-khai)
   - [MODULE 6: HỒ SƠ CÁ NHÂN & LỊCH SỬ ĐƠN HÀNG](#module-6-hồ-sơ-cá-nhân--lịch-sử-đơn-hàng)
4. [MA TRẬN ÁNH XẠ GIAO DIỆN HỌC VIÊN VỚI CƠ SỞ DỮ LIỆU](#4-ma-trận-ánh-xạ-giao-diện-học-viên-với-cơ-sở-dữ-liệu)
5. [LUỒNG LIÊN THÔNG TOÀN HỆ THỐNG (HỌC VIÊN ↔ GIẢNG VIÊN ↔ ADMIN)](#5-luồng-liên-thông-toàn-hệ-thống-học-viên--giảng-viên--admin)
6. [KIẾN TRÚC MÃ NGUỒN LARAVEL DỰ KIẾN](#6-kiến-trúc-mã-nguồn-laravel-dự-kiến)

---

## 1. TỔNG QUAN PHÂN HỆ HỌC VIÊN & NGUYÊN TẮC THIẾT KẾ

Phân hệ Học viên & Công cộng là **bộ mặt chính (Storefront)** của hệ thống EduMaster LMS, phục vụ 2 nhóm truy cập:
- **Khách vãng lai (Guest):** Xem trang chủ, tìm kiếm/lọc khóa học, xem chi tiết giáo trình, **xem thử các bài giảng miễn phí (`is_free_preview = true`)** và tra cứu xác thực chứng chỉ công khai.
- **Học viên đã đăng nhập (`role = 'student'`):** Toàn bộ quyền của khách vãng lai cộng thêm:
  1. Thêm khóa học vào giỏ hàng, áp dụng mã giảm giá (`coupons`) và thanh toán ghi danh khóa học.
  2. Vào **Phòng học trực tuyến** xem Video Embed / đọc Bài viết, tự động lưu vết tiến độ (`lesson_progress`) và ghi chú bài học (`lesson_notes`).
  3. Làm **Bài kiểm tra trắc nghiệm (`quizzes`)** có tính giờ, chấm điểm tự động và xem lời giải thích.
  4. Gửi **Đánh giá sao & Nhận xét (`course_reviews`)** cho khóa học đã học.
  5. Tự động nhận **Chứng chỉ điện tử (`certificates`)** khi đạt 100% tiến độ và in/lưu bản PDF.
  6. Quản lý hồ sơ cá nhân và tra cứu lịch sử hóa đơn mua hàng.

> **Nguyên tắc thiết kế cho đồ án:**  
> - **Gọn gàng, hiện đại, chuẩn EdTech (cảm hứng Udemy + F8):** Tránh bố cục rườm rà, tập trung nổi bật vào thẻ khóa học (Course Card) và Phòng học nền tối chống mỏi mắt.  
> - **Đồng bộ tuyệt đối:** Sử dụng chung bộ công nghệ (`Tailwind CSS`, `Alpine.js`, `FontAwesome 6`, font `Plus Jakarta Sans`, màu chủ đạo Indigo `#4F46E5`) với Cổng Giảng viên và Cổng Quản trị.

---

## 2. CẤU TRÚC LAYOUT & THANH ĐIỀU HƯỚNG (TOP NAVBAR & FOOTER)

Khác với layout Sidebar Dashboard của Giảng viên/Admin, phân hệ Học viên & Công cộng sử dụng **Layout Thương mại điện tử Giáo dục (`resources/views/layouts/student.blade.php`)** gồm:

* **Thanh Điều hướng trên cùng (Sticky Top Navbar - `h=64px`, nền trắng):**
  * **Bên trái:** Logo `EduMaster LMS` (trỏ về Trang chủ `/`) + Dropdown `Danh mục` (hiển thị cây danh mục Cha–Con từ bảng `categories`).
  * **Ở giữa:** Thanh tìm kiếm khóa học nhanh (nhập từ khóa $\rightarrow$ chuyển thẳng tới `/courses?search=...`).
  * **Bên phải:**
    * *Chưa đăng nhập:* Nút `Khám phá`, `Tra cứu chứng chỉ`, nút Outline `Đăng nhập` (`/login`), nút Primary `Đăng ký` (`/register/student`).
    * *Đã đăng nhập (Học viên):* Link `Khóa học của tôi` (`/my-learning`), Icon `Giỏ hàng` (có badge đếm số lượng khóa trong giỏ), Dropdown Avatar Học viên (`Hồ sơ cá nhân`, `Lịch sử đơn hàng`, `Chứng chỉ của tôi`, `Đăng xuất`).
    * *(Nếu đang đăng nhập bằng tài khoản Giảng viên hoặc Admin khi dạo xem trang chủ: Hiện thêm nút quay nhanh về `Cổng Giảng viên` hoặc `Cổng Admin`).*
* **Chân trang (Clean Footer):** Thông tin giới thiệu đồ án EduMaster LMS, liên kết nhanh (Danh mục, Tra cứu chứng chỉ, Đăng ký Giảng viên đối tác `/register/instructor`).

---

## 3. ĐẶC TẢ CHI TIẾT 6 MODULE CHỨC NĂNG (10 MÀN HÌNH)

---

### MODULE 1: KHÁM PHÁ & TÌM KIẾM KHÓA HỌC (PUBLIC STOREFRONT)

#### Màn hình 1.1 (`SCR-STU-01`): Trang chủ (Homepage)
* **Đối tượng:** Khách vãng lai & Học viên.
* **Ánh xạ CSDL:** `categories`, `courses` (chỉ lấy `status = 'published'`), `users`, `course_reviews`, `enrollments`.
* **Thành phần giao diện:**
  1. **Hero Banner gọn gàng:** Thông điệp học tập nổi bật + ô tìm kiếm lớn + 3 con số thống kê thật từ CSDL (Tổng khóa học đang bán, Tổng học viên, Giảng viên chuyên gia).
  2. **Danh mục Đào tạo nổi bật:** Lưới các thẻ danh mục gốc (`categories` với `parent_id = null`), hiển thị Icon, Tên danh mục và số lượng khóa học đang xuất bản.
  3. **Khóa học Nổi bật / Mới nhất (Course Cards Grid — 4 cột):**
     * Ảnh bìa Thumbnail 16:9 + Badge Cấp độ (`Cơ bản / Trung cấp / Nâng cao`).
     * Tên khóa học (`courses.title`), Tên giảng viên (`users.name`).
     * Điểm đánh giá sao trung bình (`4.8 ★`) & số học viên ghi danh.
     * Giá bán thực tế (`price` in đậm) + Giá gốc gạch ngang (`original_price`) hoặc nhãn `Miễn phí` màu xanh lá.
  4. **Banner kêu gọi cuối trang:** Dẫn tới trang khám phá khóa học hoặc trang đăng ký giảng viên đối tác.

#### Màn hình 1.2 (`SCR-STU-02`): Khám phá & Bộ lọc Khóa học (Course Catalog)
* **Ánh xạ CSDL:** `courses` (`status = 'published'`), `categories`, `course_reviews`.
* **Thành phần giao diện:**
  * **Cột trái — Thanh Bộ lọc (`w=260px`):**
    * Lọc theo **Danh mục** (hỗ trợ danh mục cha & con).
    * Lọc theo **Cấp độ** (`Tất cả`, `Người mới bắt đầu`, `Trung cấp`, `Nâng cao`).
    * Lọc theo **Học phí** (`Tất cả`, `Miễn phí`, `Có phí`).
  * **Cột phải — Lưới kết quả:**
    * Thanh tiêu đề hiển thị số lượng tìm thấy + Dropdown sắp xếp (`Mới nhất`, `Phổ biến nhất`, `Giá thấp đến cao`, `Giá cao đến thấp`).
    * Lưới Course Cards (3 cột) + Phân trang chuẩn Laravel.
    * Empty State kèm nút `Đặt lại bộ lọc` nếu không tìm thấy khóa học nào.

#### Màn hình 1.3 (`SCR-STU-03`): Chi tiết Khóa học (Course Landing Page)
* **Ánh xạ CSDL:** `courses`, `chapters`, `lessons`, `lesson_videos`, `users` (Giảng viên), `instructor_profiles`, `course_reviews`, `enrollments`.
* **Bố cục 2 cột (Trái 8/12 — Phải 4/12 Sticky Card):**
  * **Header nền tối phía trên:** Breadcrumb danh mục, Tiêu đề khóa học, Tóm tắt ngắn (`summary`), Số sao trung bình, Số học viên, Tên giảng viên & ngày cập nhật.
  * **Cột trái (Nội dung chi tiết):**
    1. **Mô tả chi tiết khóa học (`description`).**
    2. **Nội dung Giáo trình (Curriculum Accordion):**
       * Hiển thị đầy đủ các Chương & Bài học kèm icon loại bài (Video / Bài đọc / Quiz) và thời lượng.
       * Bài học có **`is_free_preview = true`**: Hiển thị nút xanh **`Xem thử miễn phí`** $\rightarrow$ Click mở Modal phát video/bài đọc xem thử ngay không cần mua!
       * Bài học thường (`is_free_preview = false`): Hiển thị biểu tượng ổ khóa 🔒 (nếu chưa mua).
    3. **Thông tin Giảng viên:** Avatar, Tên, Chức danh (`headline`), Tiểu sử (`bio`).
    4. **Đánh giá từ Học viên (`course_reviews`):** Điểm trung bình tổng, danh sách nhận xét sao kèm hộp phản hồi của Giảng viên (`instructor_reply`).
  * **Cột phải (Sticky Purchase Card):**
    * Ảnh bìa (kèm nút phát Video Trailer `promo_video_url` trong Modal nếu có).
    * Giá bán (`price`), Giá gốc (`original_price`), Badge % giảm giá.
    * **Nút hành động động theo trạng thái:**
      * *Nếu đã ghi danh:* Nút xanh lá **`Vào học ngay →`** (dẫn vào `SCR-STU-07`).
      * *Nếu khóa học miễn phí (`price == 0`):* Nút Primary **`Đăng ký học miễn phí ngay`** (ghi danh tức thì, bỏ qua bước thanh toán).
      * *Nếu khóa học có phí:* Nút Primary **`Mua ngay`** (vào thẳng thanh toán) + Nút Outline **`Thêm vào giỏ hàng`**.
    * Tóm tắt quyền lợi: Số bài giảng, Truy cập trọn đời, Cấp chứng chỉ hoàn thành.

---

### MODULE 2: GIỎ HÀNG, MÃ GIẢM GIÁ & THANH TOÁN

#### Màn hình 2.1 (`SCR-STU-04`): Giỏ hàng & Thanh toán (Cart & Checkout)
* **Đối tượng:** Học viên (yêu cầu đăng nhập).
* **Ánh xạ CSDL:** `courses`, `coupons`, `orders`, `order_items`.
* **Thành phần giao diện (Bố cục 2 cột 7/5):**
  * **Cột trái:**
    * Danh sách khóa học trong giỏ (lưu Session gọn nhẹ): Ảnh bìa, Tên khóa học, Giảng viên, Giá tiền, nút xóa khỏi giỏ.
    * Phương thức thanh toán duy nhất (đối với khóa học có phí):
      * **Cổng thanh toán VNPAY (Sandbox):** Quét mã VNPAY-QR / Thẻ ATM nội địa (chuyển hướng sang cổng VNPAY có chữ ký bảo mật HMAC-SHA512).
  * **Cột phải (Tóm tắt đơn hàng):**
    * Tạm tính gốc (`total_amount`).
    * **Ô nhập Mã giảm giá (`coupons.code`):** Nút `Áp dụng` kiểm tra trực tiếp trong CSDL (kiểm tra tồn tại, còn hạn `expires_at`, chưa quá `max_uses`). Gợi ý hiển thị rõ thông báo giảm giá thành công hoặc báo lỗi.
    * Dòng chiết khấu (`-discount_amount`) & **Tổng thanh toán cuối cùng (`final_amount`)**.
    * Nút CTA: **`Xác nhận thanh toán`**.

#### Màn hình 2.2 (`SCR-STU-05`): Kết quả Thanh toán & Kích hoạt Khóa học
* **Nghiệp vụ Backend thực thi trong `DB::transaction` (Liên thông toàn sàn):**
  1. Tạo bản ghi `orders` (`order_code = ORD-...`, `payment_status = 'completed'`, `transaction_id` trả về từ cổng VNPAY) và các bản ghi `order_items`.
  2. Nếu có dùng mã giảm giá: Tăng `coupons.used_count` thêm 1.
  3. Tạo bản ghi ghi danh vào bảng `enrollments` cho từng khóa học đã mua.
  4. **Tự động chia doanh thu 70/30:** Cộng ngay **70% giá trị thực thu** vào `instructor_profiles.wallet_balance` của Giảng viên sở hữu khóa học (30% còn lại tự động ghi nhận vào Doanh thu Sàn trên Dashboard Admin).
  5. Xóa giỏ hàng Session và hiển thị màn hình biên nhận thanh toán thành công kèm nút **`Bắt đầu học ngay`**.

---

### MODULE 3: KHÔNG GIAN HỌC TẬP CÁ NHÂN (MY LEARNING)

#### Màn hình 3.1 (`SCR-STU-06`): Khóa học của tôi (My Learning Dashboard)
* **Đối tượng:** Học viên đã đăng nhập.
* **Ánh xạ CSDL:** `enrollments`, `courses`, `lessons`, `lesson_progress`, `certificates`.
* **Thành phần giao diện:**
  * Header chào học viên + 3 chỉ số nhỏ (Khóa đang học, Khóa đã hoàn thành, Chứng chỉ đã đạt).
  * Tabs chuyển đổi: `[Tất cả]` `[Đang học]` `[Đã hoàn thành 100%]`.
  * Lưới thẻ khóa học đã sở hữu (3 cột):
    * Ảnh bìa, Tiêu đề, Giảng viên.
    * **Thanh tiến độ Progress Bar (`0% – 100%`)** kèm số bài `X / Y bài học`.
    * Nút **`Tiếp tục học`** (mở đúng bài học gần nhất hoặc bài chưa hoàn thành đầu tiên).
    * Nếu đạt `100%`: Hiện thêm nút vàng nổi bật **`Xem chứng chỉ`**.

---

### MODULE 4: PHÒNG HỌC TRỰC TUYẾN & LÀM BÀI QUIZ (CORE LEARNING ENGINE)
> **MÀN HÌNH ĐINH CỦA PHÂN HỆ HỌC VIÊN — TÁI SỬ DỤNG & NÂNG CẤP TRỰC TIẾP TỪ PHÒNG HỌC NỀN TỐI**

#### Màn hình 4.1 (`SCR-STU-07`): Phòng học Trực tuyến (Learning Player)
* **Điều kiện truy cập:** Học viên phải có bản ghi trong `enrollments` cho khóa học này (nếu chưa mua tự động chuyển về trang Chi tiết khóa học kèm thông báo).
* **Ánh xạ CSDL:** `courses`, `chapters`, `lessons`, `lesson_videos`, `lesson_articles`, `lesson_progress`, `lesson_notes`, `course_reviews`, `certificates`.
* **Thành phần giao diện (Dark Theater Mode — Nền `#0B0F19`):**
  * **Topbar phòng học:** Nút quay về *Khóa học của tôi*, Tên khóa học, Vòng tròn/Thanh `%` tiến độ thực tế, nút chuyển `Bài trước` / `Bài tiếp theo`.
  * **Cột trái (Không gian học — 75%):**
    * **Khung nội dung trung tâm:**
      * *Bài giảng đa khối (EduMaster Studio):* Hiển thị liền mạch Video YouTube/Vimeo/MP4 16:9, Văn bản Rich-Text đã lọc XSS, Hình ảnh, Hộp Ghi chú/Mẹo, Mã nguồn, Accordion, khối **Ôn tập nhanh** bấm chọn đáp án xem giải thích ngay tại chỗ, và lưới **Tài liệu đính kèm bài học** tải về.
      * *Bài Video / Bài Đọc truyền thống:* Tương thích ngược 100% với các bài học dạng cũ.
      * *Bài Trắc nghiệm (`quiz`):* Hiển thị ngay giao diện làm bài Quiz chính thức có đếm ngược & chấm điểm tự động (`SCR-STU-08`).
    * **Thanh hành động dưới bài học:**
      * Nút **`+ Thêm ghi chú tại MM:SS`** *(tự cập nhật giây video theo thời gian thực — bấm vào sẽ tự động dừng video, bắt đúng mốc giây hiện tại và mở ô ghi chú)*.
      * Nút **`✔ Đánh dấu đã hoàn thành`** (lưu ngay vào `lesson_progress` và tự động cấp Chứng chỉ vào `certificates` khi đạt 100%!).
    * **4 Tab tương tác gọn gàng bên dưới** *(Chức năng Hỏi đáp Q&A `lesson_comments` thuộc Hướng phát triển tương lai Mục 5.3)*:
      1. **Tab Tổng quan:** Mô tả khóa học & thông tin giảng viên.
      2. **Tab Tài liệu (`N`):** Danh sách file đính kèm (PDF, ZIP, Office) & liên kết ngoài tải về thực hành.
      3. **Tab Ghi chú cá nhân (`lesson_notes`):** Lưu & xóa ghi chú qua **AJAX không tải lại video**; bấm vào badge mốc thời gian **`▶ MM:SS`** trên bất kỳ ghi chú nào để **tự động tua video về đúng giây đó** (hỗ trợ cả YouTube IFrame Player API lẫn HTML5 `<video>`).
      4. **Tab Đánh giá khóa học (`course_reviews`):** Học viên chọn từ 1–5 sao và viết nhận xét cho khóa học (hỗ trợ sửa lại đánh giá của mình; hiển thị ngay phản hồi từ Giảng viên nếu có).
  * **Cột phải (Danh sách Giáo trình — 25%):**
    * Accordion các Chương & Bài học.
    * Mỗi bài hiển thị rõ trạng thái thật từ `lesson_progress`: Tích xanh lá (đã hoàn thành) / Đang phát (viền Indigo) / Chưa học.

#### Màn hình 4.2 (`SCR-STU-08`): Làm bài Kiểm tra Trắc nghiệm (Quiz Assessment)
* **Ánh xạ CSDL:** `quizzes`, `quiz_questions`, `quiz_answers`, `quiz_submissions`, `lesson_progress`.
* **Luồng nghiệp vụ hoàn chỉnh:**
  1. **Màn hình Thông tin Đề thi:** Hiển thị số câu hỏi, điểm đạt yêu cầu (`pass_percentage`, VD: `80%`), thời gian làm bài (`time_limit_minutes`), lịch sử các lần thi trước (`quiz_submissions`).
  2. **Giao diện Làm bài:** Đồng hồ đếm ngược (Alpine.js, tự động nộp khi hết giờ), danh sách câu hỏi kèm Radio chọn đáp án, nút **`Nộp bài & Chấm điểm`**.
  3. **Màn hình Kết quả Chấm điểm Tự động:**
     * Tính điểm % ngay trên Backend, lưu bản ghi mới vào `quiz_submissions` (`score`, `is_passed`).
     * Hiển thị huy hiệu **`ĐẠT (PASSED)`** màu xanh lá hoặc **`CHƯA ĐẠT (FAILED)`** màu đỏ.
     * Hiển thị chi tiết từng câu: Đáp án bạn chọn, Đáp án đúng và **Lời giải thích (`explanation`)** của giảng viên.
     * Nếu **Đạt**: Tự động cập nhật `lesson_progress.is_completed = true` cho bài Quiz này (và tự động cấp chứng chỉ nếu đây là bài cuối cùng!).
     * Nếu **Chưa đạt**: Nút **`Làm lại bài thi`**.

---

### MODULE 5: CHỨNG CHỈ ĐIỆN TỬ & XÁC THỰC CÔNG KHAI

#### Màn hình 5.1 (`SCR-STU-09`): Chứng chỉ Hoàn thành & Trang Xác thực (`Verify`)
* **Ánh xạ CSDL:** `certificates`, `courses`, `users`.
* **Thành phần giao diện:**
  1. **Trang Xem & In Chứng chỉ (`/certificates/{certificate_code}`):**
     * Khung văn bằng thiết kế trang trọng (khung viền vàng/Indigo học thuật): Logo EduMaster LMS, tên học viên, tên khóa học hoàn thành, tên giảng viên phụ trách, ngày cấp (`issued_at`), mã định danh duy nhất (`certificate_code`, VD: `CERT-2026-8F4A2B`).
     * Tích hợp **Mã QR xác thực** (trỏ thẳng tới URL chứng chỉ).
     * Nút **`In / Lưu PDF`** (dùng CSS `@media print` sạch sẽ chỉ in đúng khung chứng chỉ) + nút **`Sao chép link xác thực`**.
  2. **Trang Tra cứu Chứng chỉ công khai (`/verify-certificate`):**
     * Dành cho nhà tuyển dụng / GVHD nhập mã `CERT-...` vào ô tìm kiếm.
     * Nếu hợp lệ: Hiện dấu tích xanh *"Chứng chỉ hợp lệ được cấp bởi EduMaster LMS"* kèm thông tin người sở hữu.
     * Nếu sai mã: Báo đỏ *"Không tìm thấy chứng chỉ với mã này"*.

---

### MODULE 6: HỒ SƠ CÁ NHÂN & LỊCH SỬ ĐƠN HÀNG

#### Màn hình 6.1 (`SCR-STU-10`): Hồ sơ Học viên & Lịch sử Đơn hàng (`/profile`)
* **Ánh xạ CSDL:** `users`, `orders`, `order_items`, `certificates`.
* **Thành phần giao diện (Bố cục 2 cột — Menu tab trái + Nội dung phải):**
  * **Tab 1: Thông tin cá nhân & Đổi mật khẩu:**
    * Cập nhật Họ tên (`name`), tải ảnh đại diện mới (`avatar` từ máy tính).
    * Form Đổi mật khẩu (kiểm tra mật khẩu hiện tại, mật khẩu mới tối thiểu 6 ký tự).
    * *(Tuyệt đối không có nút đăng ký trở thành giảng viên tại đây theo đúng quy định 2 Actor độc lập).*
  * **Tab 2: Lịch sử Đơn hàng (`orders`):**
    * Bảng danh sách hóa đơn đã mua: Mã đơn (`order_code`), Ngày mua, Tên khóa học, Mã giảm giá đã dùng, Số tiền thanh toán (`final_amount`), Phương thức (VNPAY / Miễn phí), Trạng thái.
  * **Tab 3: Chứng chỉ đã đạt (`certificates`):**
    * Danh sách toàn bộ chứng chỉ học viên đã tốt nghiệp kèm nút mở xem/in ngay.

---

## 4. MA TRẬN ÁNH XẠ GIAO DIỆN HỌC VIÊN VỚI CƠ SỞ DỮ LIỆU

| STT | Mã Màn hình | Tên Màn hình | Quyền truy cập | Bảng CSDL Tác động | Thao tác CRUD |
| :---: | :---: | :--- | :---: | :--- | :---: |
| 1 | `SCR-STU-01` | Trang chủ | Public | `categories`, `courses`, `users`, `course_reviews` | **Read** |
| 2 | `SCR-STU-02` | Danh mục & Bộ lọc | Public | `courses`, `categories`, `course_reviews` | **Read** |
| 3 | `SCR-STU-03` | Chi tiết Khóa học | Public | `courses`, `chapters`, `lessons`, `lesson_videos`, `course_reviews`, `enrollments` | **Read** |
| 4 | `SCR-STU-04` | Giỏ hàng & Thanh toán | Student | `courses`, `coupons` | **Read (Validate)** |
| 5 | `SCR-STU-05` | Kết quả Thanh toán | Student | `orders`, `order_items`, `coupons`, `enrollments`, `instructor_profiles` | **Create / Update (Transaction)** |
| 6 | `SCR-STU-06` | Khóa học của tôi | Student | `enrollments`, `courses`, `lesson_progress`, `certificates` | **Read** |
| 7 | `SCR-STU-07` | Phòng học Trực tuyến | Student | `lessons`, `lesson_videos`, `lesson_articles`, `lesson_progress`, `lesson_notes`, `course_reviews`, `certificates` | **Read, Create, Update, Delete** |
| 8 | `SCR-STU-08` | Làm bài thi Quiz | Student | `quizzes`, `quiz_questions`, `quiz_answers`, `quiz_submissions`, `lesson_progress`, `certificates` | **Read, Create, Update** |
| 9 | `SCR-STU-09` | Chứng chỉ & Xác thực | Public / Student | `certificates`, `courses`, `users` | **Read** |
| 10 | `SCR-STU-10` | Hồ sơ & Đơn hàng | Student | `users`, `orders`, `order_items`, `certificates` | **Read, Update** |

---

## 5. LUỒNG LIÊN THÔNG TOÀN HỆ THỐNG (HỌC VIÊN ↔ GIẢNG VIÊN ↔ ADMIN)

Khi hoàn thiện Phân hệ Học viên, toàn bộ 3 Role của đồ án EduMaster LMS sẽ **khép kín 100% thành một vòng đời thực tế**:

```mermaid
flowchart LR
    subgraph ADMIN["Admin Portal (/admin)"]
        A1["Duyệt khóa học<br/>(published)"]
        A2["Tạo mã Coupon<br/>(WELCOME20)"]
        A3["Xem Đơn hàng &<br/>Lợi nhuận 30%"]
    end

    subgraph STUDENT["Student Portal (/)"]
        S1["Tìm & Xem thử<br/>khóa học"]
        S2["Mua khóa học<br/>+ Áp dụng Coupon"]
        S3["Học Video, Ghi chú,<br/>Làm Quiz & Đánh giá"]
        S4["Đạt 100% -> Nhận<br/>Chứng chỉ + QR"]
    end

    subgraph INSTRUCTOR["Instructor Portal (/instructor)"]
        I1["Soạn khóa &<br/>Gửi duyệt"]
        I2["Ví tự cộng +70%<br/>doanh thu"]
        I3["Xem Tiến độ Học viên<br/>& Phản hồi Đánh giá"]
    end

    I1 --> A1 --> S1
    A2 --> S2
    S1 --> S2 --> S3 --> S4
    S2 --> A3
    S2 --> I2
    S3 --> I3
```

---

## 6. KIẾN TRÚC MÃ NGUỒN LARAVEL DỰ KIẾN

Khi bạn ra lệnh bắt đầu triển khai, hệ thống sẽ bổ sung gọn gàng:
* **Layout dùng chung:** `resources/views/layouts/student.blade.php`
* **Cập nhật Điều hướng:**
  * Route gốc `/` trỏ về **Trang chủ Storefront** (`HomeController@index`) thay vì redirect tạm sang `/instructor`.
  * `AuthController` khi Học viên đăng nhập hoặc đăng ký xong sẽ điều hướng thẳng về Trang chủ `/` hoặc `Khóa học của tôi` (`/my-learning`).
* **Controllers (`app/Http/Controllers/Student/`):**
  1. `HomeController.php` — Trang chủ (`SCR-STU-01`), Khám phá & Bộ lọc (`SCR-STU-02`), Chi tiết khóa học (`SCR-STU-03`).
  2. `CartCheckoutController.php` — Giỏ hàng Session, áp dụng Coupon, tích hợp cổng thanh toán **VNPAY Sandbox** & Kích hoạt khóa miễn phí (`SCR-STU-04`, `SCR-STU-05`).
  3. `LearningController.php` — Khóa học của tôi (`SCR-STU-06`), Phòng học trực tuyến (`SCR-STU-07`), Đánh dấu hoàn thành bài học, Lưu/Xóa ghi chú (`lesson_notes`), Gửi đánh giá sao (`course_reviews`), Nộp bài & Chấm điểm Quiz tự động (`SCR-STU-08`), Tự động cấp Chứng chỉ khi đạt 100%.
  4. `CertificateController.php` — Xem/In Chứng chỉ & Trang Tra cứu Xác thực công khai (`SCR-STU-09`).
  5. `ProfileController.php` — Cập nhật hồ sơ, đổi mật khẩu, xem lịch sử đơn hàng & chứng chỉ (`SCR-STU-10`).
* **Kiểm thử tự động (`tests/Feature/StudentTest.php`):** Kiểm thử toàn bộ hành trình từ Xem trang chủ $\rightarrow$ Lọc khóa học $\rightarrow$ Mua khóa với Coupon (+70% ví GV) $\rightarrow$ Học & Ghi chú $\rightarrow$ Làm Quiz chấm điểm $\rightarrow$ Tự động cấp Chứng chỉ & Xác thực mã.
