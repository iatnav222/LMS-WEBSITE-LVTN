# TÀI LIỆU ĐẶC TẢ THIẾT KẾ GIAO DIỆN ROLE GIẢNG VIÊN (INSTRUCTOR PORTAL)
**Đề tài:** Xây dựng Website Quản lý Học tập Trực tuyến (Learning Management System)  
**Phân hệ:** Quản trị Giảng dạy & Tài chính Giảng viên (Instructor Backoffice)  
**Quy chuẩn Actor:** Giảng viên là Actor độc lập (Không kế thừa Học viên - theo chỉ đạo của GVHD)  
**Phạm vi:** Đã lược bỏ chức năng Hỏi đáp (Q&A); Tích hợp Module Theo dõi Tiến độ Học viên; Khớp 100% với CSDL 22 bảng.

---

## MỤC LỤC
1. [TỔNG QUAN KIẾN TRÚC PHÂN HỆ GIẢNG VIÊN](#1-tổng-quan-kiến-trúc-phân-hệ-giảng-viên)
2. [CẤU TRÚC LAYOUT & THANH ĐIỀU HƯỚNG CHUẨN (SIDEBAR NAVIGATION)](#2-cấu-trúc-layout--thanh-điều-hướng-chuẩn-sidebar-navigation)
3. [ĐẶC TẢ CHI TIẾT 5 MODULE GIAO DIỆN](#3-đặc-tả-chi-tiết-5-module-giao-diện)
   - [MODULE 1: DASHBOARD & THEO DÕI TIẾN ĐỘ HỌC VIÊN](#module-1-dashboard--theo-dõi-tiến-độ-học-viên)
     * [Màn hình 1.1 (SCR-INS-01A): Dashboard Tổng quan KPI & Khóa học](#màn-hình-11-scr-ins-01a-dashboard-tổng-quan-kpi--khóa-học)
     * [Màn hình 1.2 (SCR-INS-01B): Quản lý Học viên & Báo cáo Tiến độ](#màn-hình-12-scr-ins-01b-quản-lý-học-viên--báo-cáo-tiến-độ)
   - [MODULE 2: QUẢN LÝ & SOẠN THẢO KHÓA HỌC (CORE AUTHORING)](#module-2-quản-lý--soạn-thảo-khóa-học-core-authoring)
     * [Màn hình 2.1 (SCR-INS-02): Thông tin Cơ bản & Định giá Khóa học](#màn-hình-21-scr-ins-02-thông-tin-cơ-bản--định-giá-khóa-học)
     * [Màn hình 2.2 (SCR-INS-03): Trình soạn thảo Giáo trình (Curriculum Builder)](#màn-hình-22-scr-ins-03-trình-soạn-thảo-giáo-trình-curriculum-builder)
   - [MODULE 3: XÂY DỰNG ĐỀ THI TRẮC NGHIỆM (QUIZ BUILDER)](#module-3-xây-dựng-đề-thi-trắc-nghiệm-quiz-builder)
     * [Màn hình 3.1 (SCR-INS-04): Cấu hình Bài thi & Ngân hàng Câu hỏi Quiz](#màn-hình-31-scr-ins-04-cấu-hình-bài-thi--ngân-hàng-câu-hỏi-quiz)
   - [MODULE 4: QUẢN LÝ ĐÁNH GIÁ & CHẤM ĐIỂM (REVIEW MANAGEMENT)](#module-4-quản-lý-đánh-giá--chấm-điểm-review-management)
     * [Màn hình 4.1 (SCR-INS-05): Danh sách Đánh giá Sao & Phản hồi Giảng viên](#màn-hình-41-scr-ins-05-danh-sách-đánh-giá-sao--phản-hồi-giảng-viên)
   - [MODULE 5: TÀI CHÍNH, VÍ DOANH THU & RÚT TIỀN (WALLET & PAYOUT)](#module-5-tài-chính-ví-doanh-thu--rút-tiền-wallet--payout)
     * [Màn hình 5.1 (SCR-INS-06): Ví Doanh thu, Cấu hình Ngân hàng & Lập lệnh Rút tiền](#màn-hình-51-scr-ins-06-ví-doanh-thu-cấu-hình-ngân-hàng--lập-lệnh-rút-tiền)
4. [MA TRẬN ÁNH XẠ GIAO DIỆN GIẢNG VIÊN VỚI CƠ SỞ DỮ LIỆU](#4-ma-trận-ánh-xạ-giao-diện-giảng-viên-với-cơ-sở-dữ-liệu)
5. [CÁC TRẠNG THÁI TƯƠNG TÁC ĐẶC THÙ (UI STATES GUIDELINE)](#5-các-trạng-thái-tương-tác-đặc-thù-ui-states-guideline)

---

## 1. TỔNG QUAN KIẾN TRÚC PHÂN HỆ GIẢNG VIÊN

Phân hệ Giảng viên đóng vai trò là một **Studio Sáng tạo Nội dung kiêm Trạm Quản trị Đào tạo & Tài chính Độc lập**. Giảng viên không đóng vai trò học viên đi học, mà là đối tác (Instructor Partner) của nền tảng với các trách nhiệm:
1. **Thiết kế khóa học chuẩn mực:** Soạn giáo trình đa phương tiện (Video + Bài đọc) và thiết lập bài kiểm tra trắc nghiệm có chấm điểm tự động.
2. **Theo dõi tiến độ người học:** Giám sát xem học viên đã học đến bài nào, tỷ lệ hoàn thành (%) để đánh giá chất lượng truyền tải.
3. **Chăm sóc uy tín giảng dạy:** Theo dõi số sao đánh giá (1-5 sao) và phản hồi công khai các ý kiến của học viên.
4. **Quản trị dòng tiền khép kín:** Nắm bắt số dư thực nhận (đã trừ 30% phí sàn), quản lý tài khoản ngân hàng thụ hưởng và lập lệnh giải ngân doanh thu.

---

## 2. CẤU TRÚC LAYOUT & THANH ĐIỀU HƯỚNG CHUẨN (SIDEBAR NAVIGATION)

Toàn bộ phân hệ Giảng viên sử dụng Layout chuẩn SaaS Dashboard 2 cột:
* **Khung nhìn chuẩn:** Desktop 1440px x 900px, 12-column grid.
* **Thanh điều hướng bên trái (Left Sidebar - w=260px, cố định):**
  * **Header Sidebar:** Logo thương hiệu LMS + Nhãn Badge tím "Instructor Portal".
  * **Danh sách Menu chính:**
    1. `[Dashboard & Học viên]` $\rightarrow$ Điều hướng đến `SCR-INS-01A` & `SCR-INS-01B`.
    2. `[Quản lý Khóa học]` $\rightarrow$ Điều hướng đến `SCR-INS-02` & `SCR-INS-03`.
    3. `[Đề thi Trắc nghiệm (Quiz)]` $\rightarrow$ Điều hướng đến `SCR-INS-04`.
    4. `[Đánh giá từ Học viên]` $\rightarrow$ Điều hướng đến `SCR-INS-05`.
    5. `[Ví & Doanh thu]` $\rightarrow$ Điều hướng đến `SCR-INS-06`.
  * **Footer Sidebar:** Nút "Cài đặt hồ sơ giảng viên" + Nút "Đăng xuất an toàn".
* **Thanh Topbar (h=64px, cố định):**
  * Breadcrumb chỉ dẫn vị trí trang.
  * Thông báo nhanh (Thông báo khi khóa học được duyệt, khi có đánh giá mới).
  * Avatar tròn của Giảng viên (`users.avatar`) + Họ tên (`users.name`) + Headline nghề nghiệp.

---

## 3. ĐẶC TẢ CHI TIẾT 5 MODULE GIAO DIỆN

---

### MODULE 1: DASHBOARD & THEO DÕI TIẾN ĐỘ HỌC VIÊN

#### Màn hình 1.1 (SCR-INS-01A): Dashboard Tổng quan KPI & Khóa học
* **Mục tiêu:** Cung cấp cái nhìn toàn cảnh về doanh số, học viên và trạng thái vòng đời các khóa học của giảng viên.
* **Ánh xạ CSDL:** `courses`, `instructor_profiles`, `enrollments`, `course_reviews`.
* **Thành phần giao diện:**
  * **Hàng 1: 4 Thẻ chỉ số KPI (Stat Cards):**
    * Thẻ 1: "Doanh thu khả dụng" $\rightarrow$ Hiển thị `instructor_profiles.wallet_balance` (VD: `18,450,000 đ`). Icon ví tiền xanh lá.
    * Thẻ 2: "Tổng học viên ghi danh" $\rightarrow$ Đếm tổng bản ghi trong `enrollments` thuộc các khóa học của giảng viên (VD: `1,420 học viên`). Icon nhóm người xanh dương.
    * Thẻ 3: "Đánh giá trung bình" $\rightarrow$ Trung bình cộng cột `rating` trong `course_reviews` (VD: `4.9 ★`). Icon ngôi sao vàng Amber.
    * Thẻ 4: "Khóa học đang hoạt động" $\rightarrow$ Số khóa có `status = 'published'` (VD: `3 khóa`).
  * **Hàng 2: Header quản lý khóa học:**
    * Tiêu đề: "Khóa học của tôi".
    * Nút CTA chính góc phải: `+ Tạo khóa học mới` (Nút màu tím `#4F46E5`, dẫn sang `SCR-INS-02`).
  * **Hàng 3: Bảng danh sách khóa học:**
    * Cột 1: Khóa học (Ảnh bìa thumbnail 60x40px + Tiêu đề `courses.title`).
    * Cột 2: Giá bán (`courses.price`).
    * Cột 3: Số học viên (`enrollments` count). Khi click vào số lượng học viên sẽ dẫn thẳng sang Màn hình `SCR-INS-01B`.
    * Cột 4: Trạng thái badge (`courses.status`):
      * `published`: Badge xanh lá "Đang bán".
      * `pending`: Badge vàng cam "Chờ duyệt".
      * `draft`: Badge xám "Bản nháp".
      * `rejected`: Badge đỏ "Bị từ chối" (hover hiển thị lý do `rejection_reason`).
    * Cột 5: Thao tác: Nút "Soạn giáo trình" (dẫn sang `SCR-INS-03`), Nút "Học viên" (dẫn sang `SCR-INS-01B`), Nút icon sửa/xóa.

---

#### Màn hình 1.2 (SCR-INS-01B): Quản lý Học viên & Báo cáo Tiến độ (Student Progress)
> **GIẢI QUYẾT TRỌN VẸN YÊU CẦU THEO DÕI TIẾN ĐỘ 2 CHIỀU GIỮA HỌC VIÊN VÀ GIẢNG VIÊN**
* **Mục tiêu:** Giúp giảng viên nắm bắt chi tiết từng học viên đã học đến bài nào, tỷ lệ hoàn thành (%) và ai đã được cấp chứng chỉ.
* **Ánh xạ CSDL:** `users`, `enrollments`, `courses`, `lesson_progress`, `lessons`, `certificates`.
* **Thành phần giao diện:**
  * **Thanh Header & Bộ lọc:**
    * Tiêu đề: "Theo dõi tiến độ học viên".
    * Dropdown lọc theo khóa học: "Tất cả khóa học" hoặc chọn đích danh "Lập trình Laravel 12 Chuyên Sâu".
    * Ô tìm kiếm học viên: Nhập tên hoặc email.
    * Tabs lọc trạng thái: `[Tất cả]` `[Đang học]` `[Đã hoàn thành 100%]`.
  * **Bảng dữ liệu Học viên & Tiến độ:**
    * Cột 1: Học viên (Avatar tròn, Họ tên `users.name`, Email `users.email`).
    * Cột 2: Khóa học tham gia (`courses.title`).
    * Cột 3: Ngày ghi danh (`enrollments.enrolled_at`).
    * Cột 4: **Thanh tiến độ học tập trực quan (Progress Bar):**
      * Hiển thị thanh tiến trình màu tím kèm phần trăm: `[████████░░] 75%`.
      * Dòng số liệu chi tiết: `15 / 20 bài học` (Tính từ số bài `is_completed = TRUE` trong `lesson_progress`).
    * Cột 5: Trạng thái học tập:
      * Nếu tiến độ $< 100\%$: Badge xanh dương "Đang học".
      * Nếu tiến độ $= 100\%$: Badge xanh lá "Đã tốt nghiệp" kèm icon chứng chỉ.
    * Cột 6: Ngày hoàn thành (`enrollments.completed_at`): Hiển thị ngày giờ hoặc dấu gạch ngang `-` nếu chưa xong.

---

### MODULE 2: QUẢN LÝ & SOẠN THẢO KHÓA HỌC (CORE AUTHORING)

#### Màn hình 2.1 (SCR-INS-02): Thông tin Cơ bản & Định giá Khóa học
* **Mục tiêu:** Nhập liệu thông tin giới thiệu, phân loại danh mục, cấp độ và cấu hình giá bán khóa học.
* **Ánh xạ CSDL:** `courses`, `categories`.
* **Thành phần giao diện:**
  * **Thanh Stepper 4 bước đầu trang:**
    * `[1. Thông tin cơ bản (Active)]` $\rightarrow$ `[2. Soạn giáo trình]` $\rightarrow$ `[3. Bài tập Quiz]` $\rightarrow$ `[4. Gửi phê duyệt]`.
  * **Khối 1: Thông tin mô tả khóa học:**
    * Ô nhập Tiêu đề khóa học (`courses.title`): Placeholder "VD: Xây dựng Hệ thống E-Commerce với Laravel 12".
    * Ô nhập Slug SEO (`courses.slug`): Tự động tạo từ tiêu đề (có thể tùy chỉnh).
    * Ô nhập Tóm tắt ngắn (`courses.summary`): Textarea 3 dòng, giới hạn 500 ký tự.
    * Trình soạn thảo Mô tả chi tiết (`courses.description`): Rich-Text Editor (Hỗ trợ định dạng in đậm, danh sách, chèn code, căn lề).
  * **Khối 2: Phân loại & Cấp độ:**
    * Dropdown Danh mục đào tạo (`courses.category_id`): Chọn từ cây danh mục cha con (VD: `Lập trình Web > Laravel`).
    * Dropdown Cấp độ (`courses.level`): 4 lựa chọn: `Mọi cấp độ (all)`, `Người mới bắt đầu (beginner)`, `Trung cấp (intermediate)`, `Nâng cao (advanced)`.
  * **Khối 3: Đa phương tiện quảng bá:**
    * Vùng kéo thả Upload Ảnh bìa Thumbnail (`courses.thumbnail`): Khung xem trước tỉ lệ 16:9, tối đa 2MB.
    * Ô nhập Link Video giới thiệu Trailer (`courses.promo_video_url`): Nhập đường dẫn video demo từ YouTube, Vimeo hoặc S3.
  * **Khối 4: Cấu hình giá bán & Khuyến mãi:**
    * Ô nhập Giá gốc niêm yết (`courses.original_price`): Đơn vị VNĐ (VD: `1,200,000 đ`).
    * Ô nhập Giá bán thực tế khuyến mãi (`courses.price`): Đơn vị VNĐ (VD: `499,000 đ`). Nếu nhập `0`, hệ thống tự hiểu là Khóa học miễn phí.
  * **Thanh hành động chân trang:**
    * Nút Outline: "Lưu bản nháp (Save Draft)".
    * Nút Solid Primary `#4F46E5`: "Lưu & Tiếp tục sang Giáo trình →".

---

#### Màn hình 2.2 (SCR-INS-03): Trình soạn thảo Giáo trình Đa khối (EduMaster Lesson Studio)
> **MÀN HÌNH NÒNG CỐT THỂ HIỆN NĂNG LỰC BIÊN SOẠN ĐA PHƯƠNG TIỆN CỦA GIẢNG VIÊN**
* **Mục tiêu:** Xây dựng cây Chương–Bài học, soạn bài giảng đa khối (kèm Rich-Text WYSIWYG lọc XSS & Câu hỏi Ôn tập nhanh), upload tài liệu đính kèm, soạn Đề thi Quiz chính thức, xem trước phòng học Dark Mode và gửi duyệt khóa học.
* **Ánh xạ CSDL:** `chapters`, `lessons`, `lesson_videos`, `lesson_articles` *(JSON đa khối + tài liệu)*, `quizzes`, `quiz_questions`, `quiz_answers`.
* **Thành phần giao diện (Bố cục 2 cột thoáng chuẩn EduMaster):**
  * **Thanh công cụ đỉnh trang:** Trạng thái tự động lưu (Auto-save), nút **`Lưu bài học`**, nút **`Xem thử như Học viên`** (mở phòng học nền tối thực tế `/instructor/courses/{id}/preview`), nút xanh lá **`Gửi duyệt`** (`courses.status = 'pending'`).
  * **Cột trái — Cây Giáo trình (`chapters`, `lessons`):**
    * Thêm chương mới (`+ Chương`), sửa tên chương trực tiếp (inline), xóa chương.
    * Danh sách bài học hiển thị số khối nội dung, số tài liệu đính kèm (`📎`), badge `Học thử`.
    * Hai nút tách biệt rõ ràng trong từng chương: **`+ Bài giảng`** và **`+ Đề thi Quiz`**.
  * **Cột phải — Không gian soạn thảo tập trung:**
    * **Thẻ Cấu hình bài học nằm ngang:** Tiêu đề, Thời lượng (phút), Toggle `Học thử Free`.
    * **Chế độ Bài giảng Đa khối:** Cho phép thêm/di chuyển lên-xuống/xóa **8 loại khối**: Video Embed (YouTube/Vimeo/MP4 có xem trước 16:9), Tiêu đề mục, **Văn bản Rich-Text WYSIWYG** (In đậm, In nghiêng, Gạch chân, Danh sách chấm/số, Trích dẫn, Mã inline, Chèn link, Xóa định dạng — tự động lọc XSS ở Backend), Hình ảnh (upload thật lên máy chủ ≤ 5MB), Hộp Ghi chú/Mẹo, Mã nguồn, Accordion, và **Câu hỏi Ôn tập nhanh (`quick_check`)**.
    * **Thẻ Tài liệu đính kèm bài học:** Upload nhiều file thật (`.pdf`, `.zip`, `.docx`, `.pptx`, `.xlsx`, `.sql` ≤ 20MB) vào `storage/app/public/lesson-resources/` hoặc dán link ngoài (GitHub, Drive), hỗ trợ đổi tên & gỡ tài liệu.
    * **Chế độ Đề thi Quiz chính thức:** Soạn trực tiếp quy chế điểm đạt %, thời gian làm bài và ngân hàng câu hỏi 4 đáp án đồng bộ nguyên tử vào 4 bảng `quizzes*`.

### MODULE 6: HỒ SƠ & CÀI ĐẶT GIẢNG VIÊN (`SCR-INS-07`)
* **Đường dẫn:** `/instructor/profile`
* **Ánh xạ CSDL:** `users`, `instructor_profiles`.
* **Thành phần giao diện:** Cập nhật Họ tên, ảnh đại diện (Avatar upload), Chức danh nghề nghiệp (`headline`), Tiểu sử (`bio`) và form Đổi mật khẩu an toàn.

---

### MODULE 3: XÂY DỰNG ĐỀ THI TRẮC NGHIỆM (QUIZ BUILDER)

#### Màn hình 3.1 (SCR-INS-04): Cấu hình Bài thi & Ngân hàng Câu hỏi Quiz
* **Mục tiêu:** Thiết lập quy chế kiểm tra và tạo ngân hàng câu hỏi, đáp án đúng và lời giải thích.
* **Ánh xạ CSDL:** `quizzes`, `quiz_questions`, `quiz_answers`.
* **Thành phần giao diện:**
  * **Khối 1: Cấu hình quy chế thi (`quizzes`):**
    * Tên bài kiểm tra: Gán trực thuộc bài học loại `'quiz'`.
    * Ô nhập Tỷ lệ % điểm đạt (`quizzes.pass_percentage`): Mặc định `80%`.
    * Ô nhập Thời gian làm bài (`quizzes.time_limit_minutes`): VD: `15 phút` (Để trống nếu làm tự do không tính giờ).
  * **Khối 2: Danh sách Câu hỏi trắc nghiệm (`quiz_questions`, `quiz_answers`):**
    * Mỗi câu hỏi là một Khung Card riêng biệt có đánh số thứ tự (Câu 1, Câu 2...):
      * Ô nhập Nội dung câu hỏi (`quiz_questions.question_text`): Textarea 2 dòng.
      * Danh sách 4 phương án trả lời (`quiz_answers`):
        * Lựa chọn A: Ô nhập nội dung + **Radio button tròn** để đánh dấu là đáp án đúng (`is_correct = TRUE`).
        * Lựa chọn B: Ô nhập nội dung + Radio button.
        * Lựa chọn C: Ô nhập nội dung + Radio button.
        * Lựa chọn D: Ô nhập nội dung + Radio button.
      * Ô nhập Lời giải thích đáp án (`quiz_questions.explanation`): Hiển thị cho học viên biết tại sao đúng/sai sau khi nộp bài.
      * Nút icon Thùng rác: Xóa câu hỏi.
    * Nút viền nét đứt dưới cùng: `+ Thêm câu hỏi trắc nghiệm mới`.
  * **Thanh nút lưu:** Nút Primary "Lưu cấu hình đề thi Quiz".

---

### MODULE 4: QUẢN LÝ ĐÁNH GIÁ & CHẤM ĐIỂM (REVIEW MANAGEMENT)

#### Màn hình 4.1 (SCR-INS-05): Danh sách Đánh giá Sao & Phản hồi Giảng viên
*(Lưu ý: Không có tính năng Q&A theo chỉ đạo của GVHD)*
* **Mục tiêu:** Giúp giảng viên xem nhận xét của học viên và viết câu trả lời phản hồi công khai ra ngoài trang khóa học.
* **Ánh xạ CSDL:** `course_reviews`, `courses`, `users`.
* **Thành phần giao diện:**
  * **Thanh Header & Bộ lọc Review:**
    * Tiêu đề: "Đánh giá & Nhận xét từ học viên".
    * Dropdown chọn khóa học: Lọc xem đánh giá của từng khóa cụ thể.
    * Bộ lọc số sao: `[Tất cả sao]` `[5 sao]` `[4 sao]` `[1-3 sao]`.
  * **Danh sách Thẻ Đánh giá (Review Cards):**
    * Thông tin người đánh giá: Avatar học viên, Họ tên (`users.name`), Ngày đánh giá (`course_reviews.created_at`).
    * Khóa học liên quan: Tên khóa học (`courses.title`).
    * Điểm xếp hạng: Dãy 5 ngôi sao vàng Amber thể hiện điểm số (`course_reviews.rating` - VD: 5/5 sao).
    * Nội dung nhận xét của học viên (`course_reviews.comment`): "Bài giảng rất dễ hiểu, ví dụ thực tế, thực hành chạy mượt mà."
    * **Vùng Phản hồi của Giảng viên (`course_reviews.instructor_reply`):**
      * Nếu chưa phản hồi: Nút bấm "Viết phản hồi công khai" $\rightarrow$ Mở ô Textarea soạn thảo + Nút "Gửi phản hồi".
      * Nếu đã phản hồi: Hiển thị hộp thoại nền xám nhạt thụt lề có badge "Phản hồi của giảng viên" kèm nút "Chỉnh sửa".

---

### MODULE 5: TÀI CHÍNH, VÍ DOANH THU & RÚT TIỀN (WALLET & PAYOUT)

#### Màn hình 5.1 (SCR-INS-06): Ví Doanh thu, Cấu hình Ngân hàng & Lập lệnh Rút tiền
* **Mục tiêu:** Quản trị doanh thu bán khóa học minh bạch, thiết lập tài khoản ngân hàng và yêu cầu giải ngân tiền về tài khoản.
* **Ánh xạ CSDL:** `instructor_profiles`, `instructor_payouts`.
* **Thành phần giao diện:**
  * **Hàng 1: 2 Khối tài chính quan trọng:**
    * **Khối 1: Thẻ Số dư ví khả dụng (Card nền gradient xanh lục nhạt `#ECFDF5`):**
      * Nhãn: "Số dư ví hiện tại có thể rút" (`instructor_profiles.wallet_balance`).
      * Số tiền to bản: `18,450,000 đ` (Font 36px, màu xanh đậm `#065F46`).
      * Dòng ghi chú giải thích: "Doanh thu thực nhận sau khi đã trừ 30% phí vận hành nền tảng."
      * Nút CTA nổi bật: `Yêu cầu rút tiền` (Nút màu xanh lục `#10B981`, mở Modal rút tiền).
    * **Khối 2: Thẻ Tài khoản ngân hàng thụ hưởng (`instructor_profiles`):**
      * Tên ngân hàng (`bank_name`): VD: `Ngân hàng TMCP Ngoại thương Việt Nam (Vietcombank)`.
      * Số tài khoản (`bank_account_number`): `9823481923` (Font to in đậm).
      * Tên chủ tài khoản (`bank_account_name`): `NGUYEN VAN QUANG` (Viết hoa không dấu).
      * Nút Outline: "Thay đổi thông tin ngân hàng" (Mở modal cập nhật thông tin tài khoản).
  * **Hàng 2: Bảng lịch sử yêu cầu rút tiền (`instructor_payouts`):**
    * Tiêu đề: "Lịch sử giao dịch giải ngân".
    * Bảng danh sách:
      * Cột 1: Mã yêu cầu (VD: `PAY-20261105-001`).
      * Cột 2: Thời gian tạo đơn (`created_at`).
      * Cột 3: Số tiền yêu cầu rút (`amount`: `10,000,000 đ`).
      * Cột 4: Ngân hàng nhận tiền.
      * Cột 5: Trạng thái badge (`status`):
        * `approved`: Badge xanh lá "Đã chuyển tiền thành công".
        * `pending`: Badge vàng cam "Chờ Admin xử lý".
        * `rejected`: Badge đỏ "Bị từ chối" (kèm tooltip xem lý do từ `note`).
      * Cột 6: Bằng chứng chuyển khoản: Nút "Xem biên lai chuyển tiền" $\rightarrow$ Click mở ảnh chụp ủy nhiệm chi (`receipt_image`) do Admin tải lên.
  * **Modal Form Lập lệnh Rút tiền (Rút doanh thu):**
    * Hiển thị số dư tối đa có thể rút.
    * Ô nhập số tiền muốn rút: Kiểm tra ràng buộc validation (Tối thiểu $500,000$đ và không vượt quá `wallet_balance`).
    * Xác nhận số tài khoản nhận tiền.
    * Nút "Xác nhận gửi yêu cầu rút tiền".

---

## 4. MA TRẬN ÁNH XẠ GIAO DIỆN GIẢNG VIÊN VỚI CƠ SỞ DỮ LIỆU

Bảng ma trận chứng minh toàn bộ các thành phần hiển thị trên giao diện Giảng viên đều liên kết trực tiếp với các bảng trong Database 22 bảng:

| STT | Màn hình Giao diện | Bảng CSDL Tác động | Thao tác Dữ liệu (CRUD) | Trường Dữ liệu Chính |
| :---: | :--- | :--- | :---: | :--- |
| 1 | `SCR-INS-01A` (Dashboard) | `courses`, `instructor_profiles`, `enrollments` | **Read** | `wallet_balance`, `courses.status`, `price`, `title` |
| 2 | `SCR-INS-01B` (Tiến độ học viên)| `enrollments`, `users`, `lesson_progress`, `lessons` | **Read** | `enrolled_at`, `completed_at`, `is_completed`, `name`, `email` |
| 3 | `SCR-INS-02` (Thông tin & Giá) | `courses`, `categories` | **Create / Update** | `title`, `slug`, `summary`, `description`, `price`, `original_price`, `thumbnail`, `level` |
| 4 | `SCR-INS-03` (Curriculum Builder)| `chapters`, `lessons`, `lesson_videos`, `lesson_articles` | **CRUD** | `chapters.title`, `order`, `lessons.title`, `type`, `is_free_preview`, `video_url`, `duration_seconds`, `content` |
| 5 | `SCR-INS-04` (Quiz Builder) | `quizzes`, `quiz_questions`, `quiz_answers` | **CRUD** | `pass_percentage`, `time_limit_minutes`, `question_text`, `answer_text`, `is_correct`, `explanation` |
| 6 | `SCR-INS-05` (Đánh giá) | `course_reviews`, `courses`, `users` | **Read, Update** | `rating`, `comment`, `instructor_reply`, `users.name` |
| 7 | `SCR-INS-06` (Ví & Rút tiền) | `instructor_profiles`, `instructor_payouts` | **Read, Create, Update** | `wallet_balance`, `bank_name`, `bank_account_number`, `amount`, `status`, `receipt_image` |

---

## 5. CÁC TRẠNG THÁI TƯƠNG TÁC ĐẶC THÙ (UI STATES GUIDELINE)

Khi thiết kế trên Stitch/Figma, Giảng viên cần lưu ý 4 trạng thái tương tác nghiệp vụ sau để thuyết phục Giảng viên Hướng dẫn:

1. **Khóa chỉnh sửa khi đang chờ duyệt (Pending Lock State):**  
   Khi khóa học đã bấm nút "Gửi duyệt" (`courses.status = 'pending'`), tại màn hình `SCR-INS-03`, toàn bộ các nút Sửa, Xóa bài học sẽ chuyển sang màu xám mờ (Read-only mode) kèm thông báo: *"Khóa học đang trong quá trình kiểm duyệt bởi Ban quản trị. Bạn không thể chỉnh sửa cấu trúc cho đến khi có kết quả."*
2. **Trạng thái Trống (Empty State):**  
   * Giảng viên mới chưa có khóa học: Trang Dashboard hiện hình minh họa chiếc cặp tài liệu kèm nút to bản: *"Tạo khóa học đầu tiên của bạn ngay hôm nay"*.
   * Khóa học mới chưa có học viên: Bảng tiến độ `SCR-INS-01B` hiện thông báo: *"Chưa có học viên nào ghi danh khóa học này"*.
3. **Validation Rút tiền (Withdrawal Error State):**  
   Nếu giảng viên nhập số tiền rút nhỏ hơn $500,000$đ hoặc lớn hơn `wallet_balance`, ô input lập tức viền đỏ và hiện text lỗi: *"Số tiền rút tối thiểu là 500,000 đ và không vượt quá số dư ví khả dụng."*
4. **Validation Bộ câu hỏi Quiz (Quiz Logic State):**  
   Khi tạo câu hỏi ở `SCR-INS-04`, nếu giảng viên chưa tích chọn ít nhất 1 đáp án đúng (`is_correct = TRUE`), nút "Lưu câu hỏi" sẽ bị vô hiệu hóa kèm cảnh báo: *"Mỗi câu hỏi trắc nghiệm bắt buộc phải có 1 đáp án chính xác."*
