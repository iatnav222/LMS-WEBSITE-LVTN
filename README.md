# Hệ thống Quản lý Học tập Trực tuyến (LMS) — Luận văn Tốt nghiệp

Đề tài **Xây dựng Website Quản lý Học tập Trực tuyến (Learning Management System)** theo mô hình E-Learning Marketplace, hoàn thiện đầy đủ 3 phân hệ độc lập (**Học viên & Công cộng**, **Giảng viên**, **Quản trị viên**) trên nền tảng **Laravel 12 (PHP 8.2)** và **MySQL**.

---

## Công nghệ sử dụng

- **Backend:** PHP 8.2+, Laravel 12 (MVC, Eloquent ORM, DB Transaction, kiểm tra phân quyền theo vai trò)
- **Cơ sở dữ liệu:** MySQL 8.0+ / MariaDB 10.5+ (`lms_lvnt`, InnoDB, `utf8mb4_unicode_ci`) — **21 bảng chuẩn hóa**
- **Frontend:** Blade Templates, Tailwind CSS, Alpine.js, Chart.js, FontAwesome 6, YouTube IFrame Player API
- **Thanh toán:** Cổng thanh toán **VNPAY** v2.1.0 (ký số HMAC-SHA512, múi giờ `Asia/Ho_Chi_Minh`) kèm màn hình mô phỏng nội bộ khi chạy cục bộ chưa nạp khóa `.env`
- **Kiểm thử tự động:** PHPUnit (`20 tests / 272 assertions`)

---

## Chức năng chính

### 1. Xác thực và phân quyền độc lập
- 1 cổng đăng nhập chung (`/login`) tự điều hướng theo vai trò; chặn đăng nhập tài khoản bị khóa (`banned`).
- 2 luồng đăng ký độc lập hoàn toàn cho **Học viên** (`/register/student`) và **Giảng viên** (`/register/instructor`).

### 2. Phân hệ Học viên và Công cộng (`/`)
- Trang chủ gian hàng, tìm kiếm và lọc khóa học đa tiêu chí, xem chi tiết khóa học và học thử bài mở miễn phí.
- Giỏ hàng, mã giảm giá (`coupons`), ghi danh tức thì khóa học miễn phí và thanh toán trực tuyến qua **VNPAY** (tự động ghi danh và chia doanh thu **70% Giảng viên / 30% Sàn**).
- **Phòng học nền tối (`/learn/{course}`):** Học bài giảng đa khối (video, văn bản định dạng phong phú, hình ảnh, mã nguồn, danh sách thu gọn, câu hỏi ôn tập nhanh), tải tài liệu đính kèm, **ghi chú tự động dừng video bắt mốc thời gian** (AJAX không tải lại trang, nhấn mốc giờ tua lại đúng vị trí), đánh dấu hoàn thành bài học, làm bài thi trắc nghiệm đếm ngược chấm điểm phía máy chủ và đánh giá 1–5 sao.
- Tự động cấp **Chứng chỉ điện tử** gắn mã QR khi hoàn thành 100% tiến độ, hỗ trợ in/lưu PDF và tra cứu xác thực công khai (`/verify-certificate`).
- Quản lý hồ sơ cá nhân và lịch sử đơn hàng (`/profile`).

### 3. Phân hệ Giảng viên (`/instructor`)
- Bảng điều khiển tổng quan KPI, theo dõi tiến độ từng học viên (`/instructor/students`), hồ sơ chuyên môn (`/instructor/profile`).
- **Trình biên soạn giáo trình đa khối (`/instructor/courses/{course}/curriculum`):** Quản lý chương bài, lắp ghép 8 loại khối nội dung (bao gồm Rich-Text WYSIWYG đã lọc mã độc XSS và câu hỏi ôn tập nhanh), tải lên ảnh minh họa/tài liệu đính kèm (PDF/ZIP/Office) hoặc gắn liên kết ngoài, xây dựng đề thi trắc nghiệm chính thức, xem trước phòng học như học viên và gửi kiểm duyệt (tự khóa chỉ đọc khi ở trạng thái `pending`).
- Xem lọc đánh giá sao và gửi phản hồi công khai cho học viên.
- Quản lý ví doanh thu (70%), khai báo ngân hàng thụ hưởng, lập yêu cầu rút tiền (tối thiểu 500.000đ, trừ ví nguyên tử) và xem ảnh biên lai giải ngân.

### 4. Phân hệ Quản trị viên (`/admin`)
- Bảng điều khiển toàn sàn (KPI doanh thu, lợi nhuận, biểu đồ Chart.js doanh thu 6 tháng và phân bổ danh mục, khóa chờ duyệt và khóa bán chạy).
- Kiểm duyệt khóa học (xem trước phòng học thực tế, phê duyệt xuất bản hoặc từ chối kèm lý do bắt buộc).
- Quản lý cây danh mục đào tạo đa cấp (chặn xóa khi còn khóa học), quản lý mã giảm giá, đối soát đơn hàng (tỷ lệ 70/30), phê duyệt rút tiền kèm tải ảnh biên lai hoặc từ chối kèm lý do tự hoàn ví nguyên tử, và khóa/mở khóa tài khoản người dùng.

---

## Hướng dẫn cài đặt và chạy cục bộ

### 1. Chuẩn bị cơ sở dữ liệu
Tạo cơ sở dữ liệu MySQL tên `lms_lvnt` (`utf8mb4_unicode_ci`), sau đó nạp file cấu trúc:

```text
Database(ERD,Schema,...)/database_schema.sql
```

### 2. Cài đặt và khởi chạy ứng dụng Laravel

```bash
cd source-code
composer install
cp .env.example .env
php artisan key:generate
```

Cấu hình thông số kết nối MySQL trong `source-code/.env` (`DB_DATABASE=lms_lvnt`, `DB_USERNAME`, `DB_PASSWORD`). *(Khóa `VNPAY_TMN_CODE` và `VNPAY_HASH_SECRET` có thể để trống để sử dụng màn hình thanh toán mô phỏng nội bộ.)*

Sau đó liên kết thư mục lưu trữ tệp, nạp dữ liệu mẫu (nếu cần) và chạy máy chủ:

```bash
php artisan storage:link
php artisan db:seed
php artisan serve --host=127.0.0.1 --port=8000
```

### 3. Chạy kiểm thử tự động

```bash
cd source-code
php artisan test
```

### Tài khoản Demo (mật khẩu chung: `password123`)
| Vai trò | Email |
| :--- | :--- |
| **Quản trị viên** | `admin@edumaster.vn` |
| **Giảng viên** | `giangvien@edumaster.vn` |
| **Học viên** | `nam.le@gmail.com` |

---

## Cấu trúc thư mục dự án

```text
WEBSITE-LMS-LVTN/
├── README.md
├── LVTN_VanTai_Final.docx                  # Quyển báo cáo luận văn tốt nghiệp (Word)
├── NhiemVuLVTN_VanTai.doc                  # Tờ nhiệm vụ luận văn
├── Database(ERD,Schema,...)/
│   ├── database_schema.sql                 # Script khởi tạo 21 bảng chuẩn hóa MySQL
│   ├── So_do_ERD.png
│   └── So_Do_ERD_MucYNiem.jpeg
├── Mark_down_Docs/
│   ├── BAO_CAO_CHUONG_1_GIOI_THIEU.md      # Chương 1: Giới thiệu
│   ├── BAO_CAO_CHUONG_2_PHUONG_PHAP_THUC_HIEN.md  # Chương 2: Phương pháp thực hiện
│   ├── BAO_CAO_CHUONG_3_THIET_KE.md        # Chương 3: Thiết kế (CSDL, UC, Tuần tự, Hoạt động)
│   ├── BAO_CAO_CHUONG_4_THU_NGHIEM.md      # Chương 4: Thử nghiệm
│   ├── BAO_CAO_CHUONG_5_KET_LUAN.md        # Chương 5: Kết luận và hướng phát triển
│   ├── DAC_TA_YEU_CAU_TINH_NANG_HE_THONG_LMS.md
│   ├── THIET_KE_CO_SO_DU_LIEU_LMS.md
│   ├── YEU_CAU_THIET_KE_MAN_HINH_LMS.md
│   ├── THIET_KE_GIAO_DIEN_ROLE_ADMIN.md
│   ├── THIET_KE_GIAO_DIEN_ROLE_GIANG_VIEN.md
│   ├── THIET_KE_GIAO_DIEN_ROLE_HOC_VIEN.md
│   ├── LUU_TRU_BFD_CHI_TIET_4_CAP.md
│   └── THESIS_RULES.md
├── anh_LVTN/                               # Ảnh sơ đồ và ảnh chụp màn hình báo cáo
├── Use_cases_Docs/
│   └── usecase_tongquat_DRAFT.png
└── source-code/                            # Mã nguồn Laravel 12 hoàn chỉnh
```

---

## Ghi chú định hướng mở rộng

Một số tính năng nâng cao nằm ngoài phạm vi hiện tại được định hướng phát triển tiếp (chi tiết tại Mục 5.3 báo cáo): triển khai đám mây kèm VNPAY chính thức, hỏi đáp đa tầng dưới bài học, tự động lưu vị trí dừng và khóa bài học tuần tự, hàng đợi gửi email và kết xuất chứng chỉ PDF phía máy chủ, hoàn tiền trực tuyến và ứng dụng di động.

---

## Thông tin đề tài

- **Sinh viên thực hiện:** Trần Văn Tài
- **MSSV:** DH52201396 — Lớp: D22-TH05
- **Giảng viên hướng dẫn:** Thầy Hoàng Công Quang Huy
- **Đơn vị:** Khoa Công nghệ Thông tin — Trường Đại học Công nghệ Sài Gòn (STU)
