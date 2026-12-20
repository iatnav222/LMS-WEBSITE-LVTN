# LƯU TRỮ: SƠ ĐỒ PHÂN RÃ CHỨC NĂNG BFD CHI TIẾT 4 CẤP (MỨC CRUD)

> *Tài liệu lưu trữ chi tiết đối chiếu 100% từ mã nguồn thực tế EduMaster LMS. Phiên bản đưa vào báo cáo Chương 2 sử dụng sơ đồ rút gọn 3 cấp gồm 1 hình duy nhất (Hình 2-5); file này lưu giữ toàn bộ phân rã mức lá CRUD để dùng khi cần bổ sung hoặc chỉnh sửa theo góp ý hội đồng.*

---

## 1. Phân hệ Xác thực và Người dùng

```mermaid
flowchart LR
    F1["1. Phân hệ Xác thực và Người dùng"]

    F1 --> F11["1.1. Đăng ký và Xác thực tài khoản"]
    F11 --> F111["1.1.1. Đăng ký tài khoản Học viên"]
    F11 --> F112["1.1.2. Đăng ký tài khoản Giảng viên"]
    F11 --> F113["1.1.3. Đăng nhập và điều hướng theo vai trò"]
    F11 --> F114["1.1.4. Đăng xuất khỏi hệ thống"]

    F1 --> F12["1.2. Quản lý hồ sơ Học viên"]
    F12 --> F121["1.2.1. Xem hồ sơ cá nhân"]
    F12 --> F122["1.2.2. Cập nhật thông tin và ảnh đại diện"]
    F12 --> F123["1.2.3. Đổi mật khẩu"]

    F1 --> F13["1.3. Quản lý hồ sơ Giảng viên"]
    F13 --> F131["1.3.1. Xem hồ sơ Giảng viên"]
    F13 --> F132["1.3.2. Cập nhật thông tin chuyên môn và ảnh đại diện"]
    F13 --> F133["1.3.3. Đổi mật khẩu"]

    F1 --> F14["1.4. Quản trị tài khoản Người dùng"]
    F14 --> F141["1.4.1. Xem danh sách, tìm kiếm và lọc người dùng"]
    F14 --> F142["1.4.2. Xem chi tiết hoạt động tài khoản"]
    F14 --> F143["1.4.3. Khóa và mở khóa tài khoản"]
```

## 2. Phân hệ Khám phá và Thương mại

```mermaid
flowchart LR
    F2["2. Phân hệ Khám phá và Thương mại"]

    F2 --> F21["2.1. Khám phá và xem khóa học"]
    F21 --> F211["2.1.1. Xem trang chủ và khóa học nổi bật"]
    F21 --> F212["2.1.2. Tìm kiếm, lọc đa tiêu chí và sắp xếp"]
    F21 --> F213["2.1.3. Xem chi tiết khóa học và video giới thiệu"]
    F21 --> F214["2.1.4. Xem thử bài học miễn phí"]

    F2 --> F22["2.2. Quản lý danh mục đào tạo"]
    F22 --> F221["2.2.1. Xem cây danh mục đa cấp"]
    F22 --> F222["2.2.2. Thêm mới danh mục"]
    F22 --> F223["2.2.3. Cập nhật danh mục"]
    F22 --> F224["2.2.4. Xóa danh mục"]

    F2 --> F23["2.3. Quản lý mã giảm giá"]
    F23 --> F231["2.3.1. Xem danh sách và lọc mã giảm giá"]
    F23 --> F232["2.3.2. Thêm mới mã giảm giá"]
    F23 --> F233["2.3.3. Cập nhật mã giảm giá"]
    F23 --> F234["2.3.4. Xóa mã giảm giá"]

    F2 --> F24["2.4. Giỏ hàng và Thanh toán VNPAY"]
    F24 --> F241["2.4.1. Xem giỏ hàng"]
    F24 --> F242["2.4.2. Thêm khóa học vào giỏ và mua ngay"]
    F24 --> F243["2.4.3. Xóa khóa học khỏi giỏ hàng"]
    F24 --> F244["2.4.4. Áp dụng và gỡ mã giảm giá"]
    F24 --> F245["2.4.5. Ghi danh tức thì khóa học miễn phí"]
    F24 --> F246["2.4.6. Khởi tạo thanh toán qua cổng VNPAY"]
    F24 --> F247["2.4.7. Xác thực giao dịch, ghi danh và chia doanh thu"]

    F2 --> F25["2.5. Tra cứu và đối soát đơn hàng"]
    F25 --> F251["2.5.1. Xem lịch sử đơn hàng cá nhân"]
    F25 --> F252["2.5.2. Tìm kiếm, lọc đơn hàng và xem đối soát doanh thu"]
```

## 3. Phân hệ Biên soạn và Kiểm duyệt Khóa học

```mermaid
flowchart LR
    F3["3. Phân hệ Biên soạn và Kiểm duyệt Khóa học"]

    F3 --> F31["3.1. Quản lý thông tin khóa học"]
    F31 --> F311["3.1.1. Xem danh sách, tìm kiếm và lọc khóa học"]
    F31 --> F312["3.1.2. Thêm mới khóa học và định giá"]
    F31 --> F313["3.1.3. Cập nhật thông tin, ảnh bìa và định giá"]
    F31 --> F314["3.1.4. Xóa khóa học chưa có học viên"]

    F3 --> F32["3.2. Soạn giáo trình và bài giảng đa khối"]
    F32 --> F321["3.2.1. Thêm, cập nhật và xóa chương học"]
    F32 --> F322["3.2.2. Thêm và xóa bài học"]
    F32 --> F323["3.2.3. Soạn nội dung đa khối và câu hỏi ôn tập nhanh"]
    F32 --> F324["3.2.4. Tải lên ảnh minh họa, tài liệu và gắn liên kết ngoài"]
    F32 --> F325["3.2.5. Bật hoặc tắt chế độ học thử miễn phí"]
    F32 --> F326["3.2.6. Xem trước phòng học như học viên"]

    F3 --> F33["3.3. Quản lý đề thi trắc nghiệm chính thức"]
    F33 --> F331["3.3.1. Xem danh sách đề thi trắc nghiệm"]
    F33 --> F332["3.3.2. Cập nhật quy chế điểm đạt và thời gian"]
    F33 --> F333["3.3.3. Thêm, cập nhật và xóa câu hỏi cùng đáp án"]

    F3 --> F34["3.4. Kiểm duyệt và xuất bản khóa học"]
    F34 --> F341["3.4.1. Gửi yêu cầu phê duyệt khóa học"]
    F34 --> F342["3.4.2. Xem danh sách và lọc khóa học chờ duyệt"]
    F34 --> F343["3.4.3. Thẩm định chi tiết và xem trước phòng học"]
    F34 --> F344["3.4.4. Phê duyệt xuất bản khóa học"]
    F34 --> F345["3.4.5. Từ chối khóa học kèm lý do"]
```

## 4. Phân hệ Học tập, Đánh giá và Chứng chỉ

```mermaid
flowchart LR
    F4["4. Phân hệ Học tập, Đánh giá và Chứng chỉ"]

    F4 --> F41["4.1. Học tập trực tuyến và tiến độ"]
    F41 --> F411["4.1.1. Xem danh sách và lọc khóa học đã ghi danh"]
    F41 --> F412["4.1.2. Học bài giảng đa khối và ôn tập nhanh"]
    F41 --> F413["4.1.3. Tải tài liệu đính kèm bài học"]
    F41 --> F414["4.1.4. Đánh dấu hoặc hủy hoàn thành bài học"]

    F4 --> F42["4.2. Quản lý ghi chú theo mốc thời gian"]
    F42 --> F421["4.2.1. Xem danh sách ghi chú bài học"]
    F42 --> F422["4.2.2. Tạo ghi chú tự động dừng video và bắt mốc giây"]
    F42 --> F423["4.2.3. Tua video đến mốc thời gian ghi chú"]
    F42 --> F424["4.2.4. Xóa ghi chú"]

    F4 --> F43["4.3. Làm bài kiểm tra trắc nghiệm"]
    F43 --> F431["4.3.1. Làm bài thi có đồng hồ đếm ngược"]
    F43 --> F432["4.3.2. Nộp bài và chấm điểm tự động phía máy chủ"]
    F43 --> F433["4.3.3. Xem kết quả, lời giải thích và lịch sử làm bài"]

    F4 --> F44["4.4. Chứng chỉ điện tử và xác thực"]
    F44 --> F441["4.4.1. Tự động cấp chứng chỉ khi hoàn thành khóa học"]
    F44 --> F442["4.4.2. Xem, in hoặc lưu bản PDF chứng chỉ kèm mã QR"]
    F44 --> F443["4.4.3. Tra cứu xác thực chứng chỉ công khai"]

    F4 --> F45["4.5. Đánh giá và phản hồi khóa học"]
    F45 --> F451["4.5.1. Gửi và cập nhật đánh giá sao cùng nhận xét"]
    F45 --> F452["4.5.2. Xem và lọc đánh giá theo khóa học và số sao"]
    F45 --> F453["4.5.3. Phản hồi công khai nhận xét của học viên"]
```

## 5. Phân hệ Thống kê và Tài chính

```mermaid
flowchart LR
    F5["5. Phân hệ Thống kê và Tài chính"]

    F5 --> F51["5.1. Thống kê hiệu suất giảng dạy"]
    F51 --> F511["5.1.1. Xem chỉ số tổng quan khóa học và doanh thu"]
    F51 --> F512["5.1.2. Tìm kiếm, lọc và theo dõi tiến độ từng học viên"]

    F5 --> F52["5.2. Quản lý ví doanh thu và rút tiền"]
    F52 --> F521["5.2.1. Xem số dư ví khả dụng và lịch sử rút tiền"]
    F52 --> F522["5.2.2. Cập nhật tài khoản ngân hàng thụ hưởng"]
    F52 --> F523["5.2.3. Lập yêu cầu rút tiền"]
    F52 --> F524["5.2.4. Xem ảnh biên lai giải ngân"]

    F5 --> F53["5.3. Phê duyệt yêu cầu rút tiền"]
    F53 --> F531["5.3.1. Xem danh sách và lọc yêu cầu theo trạng thái"]
    F53 --> F532["5.3.2. Phê duyệt giải ngân kèm tải ảnh biên lai"]
    F53 --> F533["5.3.3. Từ chối yêu cầu kèm lý do và hoàn ví"]

    F5 --> F54["5.4. Thống kê và báo cáo toàn sàn"]
    F54 --> F541["5.4.1. Xem chỉ số doanh thu, lợi nhuận và việc chờ duyệt"]
    F54 --> F542["5.4.2. Xem biểu đồ doanh thu tháng và phân bổ danh mục"]
    F54 --> F543["5.4.3. Xem khóa học chờ duyệt mới nhất và khóa bán chạy"]
```
