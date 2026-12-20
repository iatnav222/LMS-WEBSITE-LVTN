# TÀI LIỆU ĐẶC TẢ YÊU CẦU TÍNH NĂNG HỆ THỐNG LMS (EDUMASTER LMS)
**Đề tài:** Xây dựng Website Quản lý Học tập Trực tuyến (Learning Management System)  
**Công nghệ:** Laravel 12 (PHP 8.2), MySQL (`lms_lvnt`), Tailwind CSS, Alpine.js, Chart.js, VNPAY (HMAC-SHA512)  
**Phiên bản:** 2.0 (Đồng bộ 100% với mã nguồn hoàn thiện phục vụ Phản biện & Bảo vệ LVTN)  
**Phạm vi:** Tài liệu cơ sở (Single Source of Truth — SSOT) phục vụ xây dựng Sơ đồ BFD, Sơ đồ Use Case, Đặc tả Use Case chi tiết, Sơ đồ Hoạt động (Activity Diagram), Sơ đồ Tuần tự (Sequence Diagram), Yêu cầu Phi chức năng và đối chiếu với CSDL **21 bảng chuẩn hóa** (100% vận hành trực tiếp trên hệ thống).

---

## MỤC LỤC
1. [CẤU TRÚC PHÂN RÃ CHỨC NĂNG TỔNG THỂ (BFD TREE)](#1-cấu-trúc-phân-rã-chức-năng-tổng-thể-bfd-tree)
2. [DANH MỤC BẢNG ĐẶC TẢ TÍNH NĂNG THEO PHÂN HỆ](#2-danh-mục-bảng-đặc-tả-tính-năng-theo-phân-hệ)
   - [Phân hệ 1 (F1): Xác thực, Người dùng & Hồ sơ Cá nhân](#phân-hệ-1-f1-xác-thực-người-dùng--hồ-sơ-cá-nhân)
   - [Phân hệ 2 (F2): Khám phá, Đơn hàng & Thanh toán Trực tuyến VNPAY](#phân-hệ-2-f2-khám-phá-đơn-hàng--thanh-toán-trực-tuyến-vnpay)
   - [Phân hệ 3 (F3): Quản lý & Biên soạn Nội dung Đào tạo (EduMaster Lesson Studio)](#phân-hệ-3-f3-quản-lý--biên-soạn-nội-dung-đào-tạo-edumaster-lesson-studio)
   - [Phân hệ 4 (F4): Không gian Học tập, Đánh giá & Chứng chỉ (Core)](#phân-hệ-4-f4-không-gian-học-tập-đánh-giá--chứng-chỉ-core)
   - [Phân hệ 5 (F5): Báo cáo Thống kê & Quản trị Tài chính](#phân-hệ-5-f5-báo-cáo-thống-kê--quản-trị-tài-chính)
3. [MA TRẬN TRUY VẾT TÍNH NĂNG VÀ CƠ SỞ DỮ LIỆU (TRACEABILITY MATRIX)](#3-ma-trận-truy-vết-tính-năng-và-cơ-sở-dữ-liệu-traceability-matrix)
4. [YÊU CẦU PHI CHỨC NĂNG (NON-FUNCTIONAL REQUIREMENTS - NFR)](#4-yêu-cầu-phi-chức-năng-non-functional-requirements---nfr)
5. [ĐỊNH HƯỚNG PHÁT TRIỂN TƯƠNG LAI (CHƯƠNG 5 — MỤC 5.3)](#5-định-hướng-phát-triển-tương-lai-chương-5--mục-53)

---

## 1. CẤU TRÚC PHÂN RÃ CHỨC NĂNG TỔNG THỂ (BFD TREE)

Cây phân rã chức năng (Business Function Diagram — BFD) được chia thành **5 Phân hệ chính** với **27 chức năng thành phần đã triển khai hoàn chỉnh**, phục vụ 4 tác nhân: **Khách (Guest)**, **Học viên (Student)**, **Giảng viên (Instructor)** *(2 Actor độc lập hoàn toàn)* và **Quản trị viên (Admin)**.

```text
HỆ THỐNG QUẢN LÝ HỌC TẬP TRỰC TUYẾN (EDUMASTER LMS)
│
├── [F1] PHÂN HỆ XÁC THỰC & NGƯỜI DÙNG
│   ├── F1.1: Đăng ký tài khoản Học viên (/register/student)
│   ├── F1.2: Đăng nhập & Xác thực đa vai trò (/login)
│   ├── F1.3: Quản lý hồ sơ cá nhân & Đổi mật khẩu Học viên (/profile)
│   ├── F1.4: Đăng ký tài khoản Giảng viên đối tác (/register/instructor)
│   ├── F1.5: Cấu hình hồ sơ Giảng viên & Tài khoản ngân hàng nhận tiền (/instructor/profile, /instructor/wallet)
│   └── F1.6: Quản lý & Khóa/Mở khóa tài khoản người dùng (/admin/users)
│
├── [F2] PHÂN HỆ KHÁM PHÁ & THƯƠNG MẠI (VNPAY)
│   ├── F2.1: Tìm kiếm & Lọc khóa học đa tiêu chí (/, /courses)
│   ├── F2.2: Xem chi tiết khóa học, Trailer & Học thử miễn phí (/courses/{slug})
│   ├── F2.3: Quản lý Cây danh mục khóa học đa cấp Cha–Con (/admin/categories)
│   ├── F2.4: Quản lý & Kiểm tra áp dụng mã giảm giá Coupon (/admin/coupons, /cart)
│   ├── F2.5: Giỏ hàng, Ghi danh miễn phí & Khởi tạo thanh toán VNPAY (/cart, /checkout)
│   ├── F2.6: Xác thực phản hồi VNPAY (HMAC-SHA512), Ghi danh tự động & Chia doanh thu 70/30
│   └── F2.7: Tra cứu lịch sử đơn hàng & Đối soát giao dịch (/profile, /admin/orders)
│
├── [F3] PHÂN HỆ BIÊN SOẠN & KIỂM DUYỆT KHÓA HỌC
│   ├── F3.1: Quản lý thông tin cơ bản, Ảnh bìa & Định giá khóa học (/instructor/courses)
│   ├── F3.2: Quản lý cấu trúc Chương học (Chapters)
│   ├── F3.3: Trình soạn thảo Bài giảng Đa khối (EduMaster Lesson Studio: Rich-Text, Video, Code, Ôn tập nhanh, Tài liệu đính kèm) & Xem trước phòng học
│   ├── F3.4: Xây dựng Ngân hàng câu hỏi & Đề thi trắc nghiệm chính thức (Quiz Builder)
│   ├── F3.5: Gửi yêu cầu phê duyệt khóa học & Khóa chỉnh sửa khi chờ duyệt (Submit for Review)
│   └── F3.6: Kiểm duyệt nội dung, Xem thử phòng học & Xuất bản/Từ chối khóa học (/admin/courses)
│
├── [F4] PHÂN HỆ KHÔNG GIAN HỌC TẬP, ĐÁNH GIÁ & CHỨNG CHỈ (CORE)
│   ├── F4.1: Bảng điều khiển Khóa học của tôi (My Learning) (/my-learning)
│   ├── F4.2: Phòng học nền tối Dark Theater Mode (Video, Rich-Text, Code, Ôn tập nhanh, Tài liệu tải về)
│   ├── F4.3: Đánh dấu hoàn thành bài học & Theo dõi phần trăm tiến độ khóa học
│   ├── F4.4: Ghi chú video tự động theo mốc thời gian (Auto-Pause, AJAX, Click tua video)
│   ├── F4.5: Làm bài kiểm tra trắc nghiệm Quiz có đếm giờ & Chấm điểm tự động
│   ├── F4.6: Tự động cấp Chứng chỉ điện tử (QR Code, In/Lưu PDF) & Tra cứu xác thực công khai
│   └── F4.7: Đánh giá số sao (1–5 sao) & Phản hồi công khai của Giảng viên
│
└── [F5] PHÂN HỆ BÁO CÁO THỐNG KÊ & TÀI CHÍNH
    ├── F5.1: Quản lý ví doanh thu (70%) & Lập yêu cầu rút tiền (/instructor/wallet)
    ├── F5.2: Phê duyệt rút tiền (Upload biên lai) & Từ chối hoàn ví tự động (/admin/payouts)
    ├── F5.3: Dashboard Giảng viên & Theo dõi tiến độ từng Học viên (/instructor, /instructor/students)
    └── F5.4: Dashboard thống kê KPI & Biểu đồ doanh thu toàn sàn (/admin)
```

---

## 2. DANH MỤC BẢNG ĐẶC TẢ TÍNH NĂNG THEO PHÂN HỆ

### PHÂN HỆ 1 (F1): XÁC THỰC, NGƯỜI DÙNG & HỒ SƠ CÁ NHÂN

| Mã CN | Tên Chức năng | Tác nhân | Mô tả Chi tiết Nghiệp vụ & Xử lý Hệ thống | Bảng CSDL Tác động | Ưu tiên |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **F1.1** | Đăng ký tài khoản Học viên | Khách (Guest) | Tiếp nhận Họ tên, Email, Mật khẩu và xác nhận mật khẩu tại `/register/student`. Kiểm tra định dạng email, mật khẩu tối thiểu 6 ký tự, email duy nhất. Mã hóa mật khẩu bằng Bcrypt và tạo tài khoản `role = 'student'`. | `users` (Insert) | **Must-Have** |
| **F1.2** | Đăng nhập & Xác thực đa vai trò | Khách, Người dùng | Xác thực qua Email & Mật khẩu tại `/login`. Chặn đăng nhập nếu `status = 'banned'`. Tự động điều hướng theo vai trò: `admin` $\rightarrow$ `/admin`, `instructor` $\rightarrow$ `/instructor`, `student` $\rightarrow$ `/`. Hỗ trợ Đăng xuất an toàn. | `users` (Read, Update) | **Must-Have** |
| **F1.3** | Quản lý hồ sơ cá nhân Học viên | Học viên | Cập nhật Họ tên, tải ảnh đại diện (`avatar`), đổi mật khẩu (xác minh mật khẩu hiện tại). Không tích hợp nâng quyền sang Giảng viên (2 Actor độc lập). | `users` (Update) | **Must-Have** |
| **F1.4** | Đăng ký tài khoản Giảng viên đối tác | Khách (Guest) | Form đăng ký độc lập tại `/register/instructor` gồm 4 trường (Họ tên, Email, Mật khẩu, Xác nhận mật khẩu). Tạo tài khoản `role = 'instructor'` đồng thời khởi tạo bản ghi `instructor_profiles` kèm ví `wallet_balance = 0`. | `users` (Insert), `instructor_profiles` (Insert) | **Must-Have** |
| **F1.5** | Cấu hình hồ sơ Giảng viên & Ngân hàng | Giảng viên | Cập nhật Họ tên, Avatar, Chức danh (`headline`), Tiểu sử (`bio`), đổi mật khẩu tại `/instructor/profile`; cấu hình thông tin ngân hàng thụ hưởng (`bank_name`, `bank_account_number`, `bank_account_name`) tại `/instructor/wallet`. | `users` (Update), `instructor_profiles` (Update) | **Must-Have** |
| **F1.6** | Quản lý & Khóa/Mở khóa người dùng | Admin | Xem, tìm kiếm, lọc danh sách người dùng theo vai trò (`student`, `instructor`, `admin`) và trạng thái (`active`, `banned`). Thực hiện khóa/mở khóa tài khoản vi phạm (có cơ chế chống Admin tự khóa chính mình). | `users` (Read, Update) | **Must-Have** |

---

### PHÂN HỆ 2 (F2): KHÁM PHÁ, ĐƠN HÀNG & THANH TOÁN TRỰC TUYẾN VNPAY

| Mã CN | Tên Chức năng | Tác nhân | Mô tả Chi tiết Nghiệp vụ & Xử lý Hệ thống | Bảng CSDL Tác động | Ưu tiên |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **F2.1** | Tìm kiếm & Lọc khóa học | Khách, Học viên | Tìm kiếm theo từ khóa; lọc theo Danh mục (cha/con), Cấp độ (`all`, `beginner`, `intermediate`, `advanced`), Mức giá (Miễn phí/Có phí); sắp xếp theo mới nhất, phổ biến, giá tăng/giảm. Chỉ hiển thị khóa học `status = 'published'`. | `courses`, `categories`, `course_reviews` (Read) | **Must-Have** |
| **F2.2** | Xem chi tiết & Học thử miễn phí | Khách, Học viên | Hiển thị đầy đủ mô tả, video trailer, danh sách chương/bài học, thông tin giảng viên và đánh giá sao. Cho phép xem thử ngay (Modal Video / Bài đọc sạch HTML) các bài có `is_free_preview = TRUE` mà không cần mua. | `courses`, `chapters`, `lessons`, `lesson_videos`, `lesson_articles`, `course_reviews` (Read) | **Must-Have** |
| **F2.3** | Quản lý Danh mục khóa học đa cấp | Admin | Thêm, sửa, xóa cây danh mục phân cấp Cha–Con (`parent_id`), tự sinh slug SEO, gán icon và thứ tự `order`. Có rào chắn chống xóa danh mục đang chứa khóa học hoặc danh mục con (`RESTRICT`). | `categories` (CRUD) | **Must-Have** |
| **F2.4** | Quản lý & Áp dụng mã giảm giá | Admin, Học viên | • Admin: CRUD mã khuyến mãi (`code`), loại giảm (`percentage`/`fixed`), giá trị, giới hạn lượt `max_uses`, hạn dùng `expires_at`.<br>• Học viên: Nhập mã tại Giỏ hàng; hệ thống xác thực điều kiện hợp lệ và tính lại `discount_amount`, `final_amount`. | `coupons` (CRUD, Update `used_count`) | **Should-Have** |
| **F2.5** | Giỏ hàng & Khởi tạo thanh toán VNPAY | Học viên | Thêm/xóa khóa học trong Giỏ hàng Session (chặn mua trùng khóa đã sở hữu hoặc khóa của chính giảng viên). Nếu khóa miễn phí (`0đ`): ghi danh 1-click. Nếu có phí: tạo đơn `orders` (`pending`, `payment_method = 'vnpay'`) + `order_items`, ký chữ ký điện tử **HMAC-SHA512** (múi giờ `Asia/Ho_Chi_Minh`, `vnp_ExpireDate` 15 phút) và chuyển hướng sang **Cổng VNPAY Sandbox** (tự động chuyển sang màn hình VNPAY Sandbox mô phỏng nội bộ nếu chưa cấu hình key `.env`). | `orders` (Insert), `order_items` (Insert) | **Must-Have** |
| **F2.6** | Xác thực VNPAY Return & Chia doanh thu 70/30 | Hệ thống, VNPAY | Tiếp nhận phản hồi tại `/payment/vnpay-return`, kiểm tra chữ ký `HMAC-SHA512`, mã `vnp_ResponseCode = '00'` và đối chiếu khớp số tiền `vnp_Amount`. Thực thi nguyên tử trong `DB::transaction` + `lockForUpdate()` (chống F5 cộng tiền 2 lần): cập nhật đơn `completed`, tăng `coupons.used_count`, tạo bản ghi `enrollments` và cộng **70% thực thu** vào `instructor_profiles.wallet_balance`. | `orders`, `coupons`, `enrollments`, `instructor_profiles` | **Must-Have** |
| **F2.7** | Tra cứu đơn hàng & Đối soát giao dịch | Học viên, Admin | • Học viên: Xem lịch sử đơn hàng cá nhân tại `/profile`.<br>• Admin: Tra cứu toàn bộ đơn hàng theo mã đơn, mã GD VNPAY, trạng thái; mở Modal Audit Trail kiểm tra phân chia doanh thu 70% / 30%. | `orders`, `order_items`, `courses`, `coupons` (Read) | **Must-Have** |

---

### PHÂN HỆ 3 (F3): QUẢN LÝ & BIÊN SOẠN NỘI DUNG ĐÀO TẠO (EDUMASTER LESSON STUDIO)

| Mã CN | Tên Chức năng | Tác nhân | Mô tả Chi tiết Nghiệp vụ & Xử lý Hệ thống | Bảng CSDL Tác động | Ưu tiên |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **F3.1** | Quản lý thông tin & Định giá khóa học | Giảng viên | Tạo mới/chỉnh sửa thông tin khóa học, chọn danh mục, cấp độ, tải ảnh bìa (upload file thật, ảnh mẫu có sẵn hoặc URL), nhập link video trailer, cấu hình giá gốc và giá bán. Khởi tạo ở trạng thái `draft`. | `courses` (CRUD) | **Must-Have** |
| **F3.2** | Quản lý cấu trúc Chương học | Giảng viên | Thêm chương mới, đổi tên trực tiếp (inline), xóa chương và sắp xếp thứ tự ngay trên cột trái của màn hình Lesson Studio qua API JSON. | `chapters` (CRUD) | **Must-Have** |
| **F3.3** | Trình soạn thảo Bài giảng Đa khối & Tài liệu (Lesson Studio) | Giảng viên | Soạn bài giảng đa phương tiện dạng thẻ khối linh hoạt (lên/xuống/xóa, tự động lưu Auto-save) gồm **8 loại khối**: Video Embed, Tiêu đề, **Văn bản Rich-Text WYSIWYG (bôi đậm, nghiêng, gạch chân, danh sách, trích dẫn, code inline, chèn link, lọc XSS)**, Hình ảnh upload thật, Hộp Ghi chú/Mẹo, Mã nguồn, Accordion, và **Câu hỏi Ôn tập nhanh (`quick_check`)**. Hỗ trợ **Tài liệu đính kèm bài học** (upload file PDF/ZIP/Office ≤ 20MB & dán link ngoài). Toàn bộ cấu trúc lưu JSON vào `lesson_articles.content`, tự đồng bộ `lesson_videos`. Tích hợp nút **Xem thử như Học viên**. | `lessons`, `lesson_videos`, `lesson_articles` (CRUD) | **Must-Have** |
| **F3.4** | Xây dựng Đề thi Trắc nghiệm chính thức (Quiz Builder) | Giảng viên | Tích hợp trực tiếp trong Lesson Studio (và trang quản lý Ngân hàng Quiz `/instructor/quizzes`): cấu hình điểm đạt (`pass_percentage`), thời gian làm bài (`time_limit_minutes`), soạn câu hỏi, 4 phương án trả lời, đánh dấu đáp án đúng và lời giải thích. Đồng bộ nguyên tử trong `DB::transaction`. | `quizzes`, `quiz_questions`, `quiz_answers` (CRUD) | **Must-Have** |
| **F3.5** | Gửi yêu cầu phê duyệt khóa học | Giảng viên | Kiểm tra khóa học có tối thiểu 1 bài học. Chuyển `courses.status` sang `pending`. Toàn bộ Studio tự động khóa sang chế độ chỉ đọc (`403` nếu cố chỉnh sửa) cho đến khi Admin duyệt xong. | `courses` (Update `status = 'pending'`) | **Must-Have** |
| **F3.6** | Kiểm duyệt & Xuất bản khóa học | Admin | Xem danh sách chờ duyệt, thẩm định toàn bộ giáo trình, xem thử phòng học thực tế (`/admin/courses/{id}/preview` — thấy đủ khối Studio, tài liệu, Quiz). Phê duyệt (`published`) hoặc Từ chối (`rejected` kèm `rejection_reason` bắt buộc). | `courses` (Update `status`, `rejection_reason`) | **Must-Have** |

---

### PHÂN HỆ 4 (F4): KHÔNG GIAN HỌC TẬP, ĐÁNH GIÁ & CHỨNG CHỈ (CORE)

| Mã CN | Tên Chức năng | Tác nhân | Mô tả Chi tiết Nghiệp vụ & Xử lý Hệ thống | Bảng CSDL Tác động | Ưu tiên |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **F4.1** | Khóa học của tôi (My Learning) | Học viên | Hiển thị danh sách khóa học đã ghi danh kèm lọc tab (*Tất cả / Đang học / Đã hoàn thành*), thanh tiến độ `%`, số bài đã xong và nút **Tiếp tục học** / **Xem chứng chỉ**. | `enrollments`, `courses`, `lesson_progress`, `certificates` (Read) | **Must-Have** |
| **F4.2** | Phòng học nền tối Dark Theater Mode | Học viên | Giao diện tập trung nền tối `#0B0F19`, hiển thị đầy đủ bài giảng đa khối Studio (Video YouTube/MP4, Rich-Text, Ảnh, Mẹo, Mã nguồn, Accordion, tương tác kiểm tra **Ôn tập nhanh** tại chỗ) và **Tab Tài liệu đính kèm** tải về thực hành. | `lessons`, `chapters`, `lesson_videos`, `lesson_articles` (Read) | **Must-Have** |
| **F4.3** | Đánh dấu hoàn thành bài học & Tính tiến độ | Học viên | Học viên chủ động tích chọn nút **"Đánh dấu hoàn thành"** cho bài giảng (hoặc hệ thống tự động đánh dấu hoàn thành khi Đạt bài thi Quiz). Tự động tính lại `%` tiến độ khóa học và kích hoạt cấp chứng chỉ khi đạt `100%`. | `lesson_progress` (Insert/Update `is_completed`) | **Must-Have** |
| **F4.4** | Ghi chú video tự động theo mốc thời gian | Học viên | Nút nổi **`+ Thêm ghi chú tại MM:SS`** dùng YouTube IFrame Player API & HTML5 Video API: tự động dừng (Pause) video, tự bắt chính xác mốc giây hiện tại, lưu & xóa ghi chú qua **AJAX không tải lại trang**. Bấm vào mốc `▶ MM:SS` của ghi chú bất kỳ để **tua video về đúng giây đó**. | `lesson_notes` (CRUD) | **Should-Have (Điểm cộng)** |
| **F4.5** | Làm bài kiểm tra Quiz & Chấm điểm tự động | Học viên | Đồng hồ đếm ngược thời gian làm bài; chấm điểm 100% ở phía Server (chống gian lận), lưu lịch sử làm bài (`quiz_submissions`), hiển thị đáp án đúng/sai kèm giải thích. Nếu điểm $\ge pass\_percentage$, tự động đánh dấu hoàn thành bài Quiz và xét cấp chứng chỉ. | `quiz_submissions` (Insert), `lesson_progress` (Update) | **Must-Have** |
| **F4.6** | Cấp Chứng chỉ điện tử & Xác thực công khai QR | Học viên, Khách | Khi hoàn thành `100%` số bài học trong khóa, hệ thống tự cập nhật `enrollments.completed_at` và sinh chứng chỉ có mã duy nhất `CERT-YYYY-XXXXXX` kèm **Mã QR**, nút **In / Lưu PDF** (`@media print`) và trang tra cứu xác thực công khai tại `/verify-certificate`. | `certificates` (Insert, Read), `enrollments` (Update `completed_at`) | **Must-Have** |
| **F4.7** | Đánh giá sao & Phản hồi chất lượng khóa học | Học viên, Giảng viên | • Học viên đã ghi danh gửi/cập nhật đánh giá 1–5 sao kèm nhận xét (`UNIQUE(user_id, course_id)`).<br>• Giảng viên lọc đánh giá theo khóa học/số sao và gửi phản hồi công khai (`instructor_reply`). | `course_reviews` (CRUD) | **Must-Have** |

---

### PHÂN HỆ 5 (F5): BÁO CÁO THỐNG KÊ & TÀI CHÍNH

| Mã CN | Tên Chức năng | Tác nhân | Mô tả Chi tiết Nghiệp vụ & Xử lý Hệ thống | Bảng CSDL Tác động | Ưu tiên |
| :---: | :--- | :---: | :--- | :--- | :---: |
| **F5.1** | Quản lý ví doanh thu & Lập lệnh rút tiền | Giảng viên | Xem số dư ví khả dụng (`70%` thực thu), cấu hình ngân hàng thụ hưởng, lập yêu cầu rút tiền ($\ge 500.000$đ và $\le wallet\_balance$) trừ ví nguyên tử trong `DB::transaction`, theo dõi trạng thái và xem biên lai Admin gửi. | `instructor_profiles`, `instructor_payouts` | **Must-Have** |
| **F5.2** | Phê duyệt rút tiền & Hoàn ví tự động | Admin | Xem thông tin ngân hàng thụ hưởng của giảng viên: Duyệt giải ngân kèm **tải ảnh biên lai chuyển khoản (`receipt_image`)**; hoặc Từ chối kèm lý do để hệ thống **tự động hoàn lại tiền vào `wallet_balance`** trong `DB::transaction` + `lockForUpdate()`. | `instructor_payouts`, `instructor_profiles` | **Must-Have** |
| **F5.3** | Dashboard Giảng viên & Tiến độ Học viên | Giảng viên | Xem 4 thẻ KPI (Ví, Học viên, Sao TB, Khóa đang bán), cảnh báo khóa bị từ chối và màn hình **Tiến độ Học viên (`/instructor/students`)** theo dõi `%` hoàn thành & trạng thái tốt nghiệp của từng học viên. | `courses`, `enrollments`, `lesson_progress`, `certificates` (Read) | **Should-Have** |
| **F5.4** | Dashboard thống kê KPI & Biểu đồ toàn sàn | Admin | Thống kê Gross Revenue, Net 30%, Tổng người dùng (Học viên / Giảng viên), Việc cần xử lý; biểu đồ **Chart.js** doanh thu 6 tháng & phân bổ danh mục; bảng khóa học chờ duyệt & Top 5 khóa bán chạy. | `orders`, `order_items`, `users`, `courses`, `enrollments`, `instructor_payouts` (Read) | **Must-Have** |

---

## 3. MA TRẬN TRUY VẾT TÍNH NĂNG VÀ CƠ SỞ DỮ LIỆU (TRACEABILITY MATRIX)

Hệ thống cơ sở dữ liệu chính thức gồm **21 bảng chuẩn hóa**, 100% đều được sử dụng trực tiếp trên giao diện và mã nguồn Laravel 12.

| STT | Tên Bảng CSDL | Các Chức năng Tác động | Vai trò trong Hệ thống | Trạng thái |
| :---: | :--- | :--- | :--- | :---: |
| 1 | `users` | F1.1–F1.6, F5.4 | Quản lý định danh, vai trò và trạng thái hoạt động | Đã triển khai |
| 2 | `instructor_profiles` | F1.4, F1.5, F2.6, F5.1, F5.2 | Hồ sơ giảng viên, ví doanh thu 70% & ngân hàng | Đã triển khai |
| 3 | `categories` | F2.1, F2.3, F3.1 | Cây danh mục đào tạo đa cấp Cha–Con | Đã triển khai |
| 4 | `courses` | F2.1, F2.2, F3.1, F3.5, F3.6, F5.3, F5.4 | Thông tin khóa học, giá bán & vòng đời duyệt | Đã triển khai |
| 5 | `chapters` | F2.2, F3.2, F4.2 | Phân cấp chương học | Đã triển khai |
| 6 | `lessons` | F2.2, F3.3, F4.2, F4.3 | Phân cấp bài học & cờ học thử miễn phí | Đã triển khai |
| 7 | `lesson_videos` | F2.2, F3.3, F4.2 | Đường dẫn video chính & thời lượng giây | Đã triển khai |
| 8 | `lesson_articles` | F2.2, F3.3, F4.2 | Lưu nội dung JSON đa khối Studio (Rich-Text, Code, Ôn tập nhanh & Tài liệu đính kèm) | Đã triển khai |
| 9 | `quizzes` | F3.4, F4.5 | Quy chế đề thi chính thức (điểm đạt, thời gian) | Đã triển khai |
| 10 | `quiz_questions` | F3.4, F4.5 | Ngân hàng câu hỏi & lời giải thích | Đã triển khai |
| 11 | `quiz_answers` | F3.4, F4.5 | Các đáp án lựa chọn & cờ đáp án đúng | Đã triển khai |
| 12 | `quiz_submissions` | F4.5 | Lịch sử nộp bài thi & kết quả chấm điểm | Đã triển khai |
| 13 | `enrollments` | F2.5, F2.6, F4.1, F4.6, F5.3, F5.4 | Quyền sở hữu khóa học & mốc hoàn thành 100% | Đã triển khai |
| 14 | `lesson_progress` | F4.1, F4.3, F4.5, F5.3 | Trạng thái hoàn thành từng bài học *(cột `last_watch_second` dự phòng cho Mục 5.3)* | Đã triển khai |
| 15 | `lesson_notes` | F4.4 | Ghi chú video gắn mốc thời gian `timestamp_second` | Đã triển khai |
| 16 | `certificates` | F4.6 | Chứng chỉ điện tử & mã tra cứu công khai QR | Đã triển khai |
| 17 | `coupons` | F2.4, F2.5, F2.6 | Mã giảm giá & đếm lượt sử dụng | Đã triển khai |
| 18 | `orders` | F2.5, F2.6, F2.7, F5.4 | Hóa đơn giao dịch VNPAY / Miễn phí | Đã triển khai |
| 19 | `order_items` | F2.5, F2.7, F5.3, F5.4 | Lưu giá lịch sử khóa học tại thời điểm mua | Đã triển khai |
| 20 | `instructor_payouts` | F5.1, F5.2 | Yêu cầu rút tiền & ảnh biên lai đối soát | Đã triển khai |
| 21 | `course_reviews` | F2.2, F4.7 | Đánh giá 1–5 sao & phản hồi giảng viên | Đã triển khai |

---

## 4. YÊU CẦU PHI CHỨC NĂNG (NON-FUNCTIONAL REQUIREMENTS - NFR)

Bám sát tiêu chuẩn **ISO/IEC 25010** và khớp 100% với những giải pháp đã hiện thực hóa trong mã nguồn Laravel 12:

| Mã YC | Nhóm chất lượng | Mục tiêu & Giải pháp Kỹ thuật đã Triển khai |
| :---: | :--- | :--- |
| **NFR-01** | Hiệu năng (Performance) | Triệt tiêu truy vấn $N+1$ bằng Eager Loading (`with(['chapters.lessons...'])`), sử dụng `withCount()` và đánh chỉ mục `UNIQUE` / `FOREIGN KEY` trên MySQL InnoDB. |
| **NFR-02** | Bảo mật Mật khẩu & Phiên | Mã hóa mật khẩu 1 chiều bằng **Bcrypt** (`Hash::make()`), xác thực phiên Laravel Session, tự động chặn tài khoản `status = 'banned'`. |
| **NFR-03** | Phòng chống OWASP (SQLi, CSRF, XSS) | • **SQLi:** 100% truy vấn qua Eloquent ORM / PDO Parameter Binding.<br>• **CSRF:** Mọi form và request AJAX đều kiểm tra `@csrf` / `X-CSRF-TOKEN`.<br>• **XSS:** Blade auto-escape `{{ }}` và bộ lọc an toàn `Lesson::sanitizeRichText()` (loại bỏ `<script>`, thuộc tính `on*`, liên kết `javascript:`) cho nội dung Rich-Text trong Lesson Studio. |
| **NFR-04** | Bảo mật Thanh toán VNPAY | Xác thực chữ ký số **HMAC-SHA512** theo chuẩn VNPAY v2.1.0, thiết lập `vnp_CreateDate` & `vnp_ExpireDate` theo múi giờ `Asia/Ho_Chi_Minh`, đối chiếu `vnp_Amount` khớp giá trị đơn hàng. |
| **NFR-05** | Toàn vẹn Giao dịch (ACID & Idempotency) | Áp dụng `DB::transaction()` kết hợp `lockForUpdate()` cho thanh toán chia doanh thu 70/30, trừ ví tạo lệnh rút tiền, từ chối hoàn ví và đồng bộ câu hỏi Quiz — chống cộng/hoàn tiền 2 lần khi bấm đúp hoặc F5. |
| **NFR-06** | Kiểm soát Truy cập (Authorization) | Kiểm tra vai trò & quyền sở hữu dữ liệu ở tầng Controller (Giảng viên chỉ sửa khóa của chính mình; khóa `pending` tự chuyển chỉ đọc `403`; Học viên chưa ghi danh không vào được phòng học; Admin không thể tự khóa chính mình). |
| **NFR-07** | Khả năng Sử dụng & Responsive | Giao diện **Tailwind CSS + Alpine.js** tương thích Desktop/Tablet/Mobile; Phòng học nền tối `#0B0F19` chống mỏi mắt; lưu ghi chú AJAX không tải lại video. |
| **NFR-08** | Kiểm thử & Khả năng Bảo trì | Tuân thủ chuẩn MVC & PSR-12; trang bị bộ **20 kịch bản kiểm thử tự động PHPUnit** (phủ Auth, Admin, Student, VNPAY, Lesson Studio, Rich-Text XSS và vòng đời E2E toàn trình). |

---

## 5. ĐỊNH HƯỚNG PHÁT TRIỂN TƯƠNG LAI (CHƯƠNG 5 — MỤC 5.3)

Các tính năng mở rộng cho giai đoạn phát triển tiếp theo (sẽ được trình bày rõ tại **Chương 5 — Mục 5.3** trong quyển luận văn):
1. **Thảo luận & Hỏi đáp đa tầng dưới bài học (Nested Q&A):** Thiết kế bổ sung bảng `lesson_comments` (có khóa ngoại đệ quy `parent_id`) để xây dựng diễn đàn hỏi đáp đa tầng ngay trong phòng học.
2. **Theo dõi thời lượng xem video tự động & Học tuần tự (Sequential Engine / Resume Playback):** Tự động gửi beacon cập nhật `lesson_progress.last_watch_second`, yêu cầu xem $\ge 80\%$ video để mở khóa bài kế tiếp.
3. **Thông báo Email tự động & Hàng đợi nền (Laravel Queue):** Gửi email hóa đơn thanh toán, thông báo kết quả duyệt khóa học và xuất file PDF chứng chỉ đính kèm bằng `dompdf` chạy ngầm.
4. **Hỗ trợ chuyển đổi/nâng cấp vai trò & Hoàn tiền tự động:** Bổ sung quy trình xét duyệt hồ sơ nâng cấp tài khoản, hoàn tiền trong 7 ngày và gợi ý khóa học cá nhân hóa bằng AI.
