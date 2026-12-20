# Chương 4. THỬ NGHIỆM

## 4.1 CÁC KỊCH BẢN THỬ NGHIỆM

Đề tài xây dựng tám kịch bản thử nghiệm đại diện cho cả ba vai trò Học viên, Giảng viên và Quản trị viên, bao phủ toàn bộ quy trình nghiệp vụ cốt lõi của hệ thống LMS.

| Mã KB | Tên kịch bản | Vai trò | Thao tác đầu vào | Kết quả mong đợi |
| :-: | :--- | :--- | :--- | :--- |
| **TC-01** | Đăng ký và đăng nhập theo vai trò | Tất cả | Đăng ký riêng tài khoản Học viên và Giảng viên, đăng nhập từng vai trò và đăng xuất. | Lưu đúng vai trò, tạo ví giảng viên bằng 0 đồng, điều hướng đúng cổng và hủy phiên an toàn. |
| **TC-02** | Soạn giáo trình đa khối và đề thi | Giảng viên | Tạo chương bài, soạn nội dung đa khối, tải ảnh, tài liệu PDF và tạo câu hỏi trắc nghiệm. | Dữ liệu lưu đồng bộ, tải được tài liệu và hiển thị đúng ở chế độ xem trước. |
| **TC-03** | Gửi duyệt và kiểm duyệt khóa học | Giảng viên, Quản trị viên | Gửi duyệt khóa học, từ chối kèm lý do, chỉnh sửa gửi lại và phê duyệt xuất bản. | Khóa chờ duyệt ở chế độ chỉ đọc; từ chối mở khóa sửa; duyệt xong hiển thị công khai. |
| **TC-04** | Quản lý danh mục, mã giảm giá và người dùng | Quản trị viên | Thêm, sửa, xóa danh mục, mã giảm giá và khóa rồi mở khóa tài khoản người dùng. | Dữ liệu đồng bộ tức thì; tài khoản bị khóa bị chặn đăng nhập ngay. |
| **TC-05** | Giỏ hàng, mã giảm giá và thanh toán VNPAY | Học viên | Thêm khóa vào giỏ, áp mã giảm giá và thanh toán qua luồng mô phỏng VNPAY. | Chiết khấu đúng, tự động ghi danh và cộng bảy mươi phần trăm thực thu vào ví giảng viên. |
| **TC-06** | Học tập và ghi chú mốc thời gian | Học viên | Mở phòng học, bấm thêm ghi chú video, lưu, tua lại mốc giây và xóa ghi chú. | Video tự tạm dừng, bắt đúng mốc giây, lưu không tải lại trang và tua đúng vị trí. |
| **TC-07** | Thi trắc nghiệm và cấp chứng chỉ QR | Học viên, Khách vãng lai | Làm và nộp bài thi, hoàn thành toàn bộ khóa học rồi tra cứu mã chứng chỉ công khai. | Chấm điểm phía máy chủ, tự cấp chứng chỉ QR khi đạt đủ tiến độ và tra cứu đúng thông tin. |
| **TC-08** | Lập lệnh rút tiền và từ chối hoàn ví | Giảng viên, Quản trị viên | Khai báo ngân hàng, gửi lệnh rút tiền hợp lệ và quản trị viên từ chối kèm lý do. | Trừ số dư ví ngay khi lập lệnh và tự động hoàn tiền về ví khi bị từ chối. |

*Bảng 4-1: Danh sách các kịch bản thử nghiệm chức năng cốt lõi.*

---

## 4.2 KẾT QUẢ THỬ NGHIỆM CÁC KỊCH BẢN

Việc thử nghiệm được tiến hành kết hợp giữa kiểm thử tự động trên Laravel và kiểm thử thao tác trực tiếp trên trình duyệt tại môi trường máy chủ cục bộ đi kèm MySQL.

| Mã KB | Tên kịch bản | Kết quả thực tế | Trạng thái |
| :-: | :--- | :--- | :---: |
| **TC-01** | Đăng ký và đăng nhập theo vai trò | Hoạt động chính xác cho cả ba vai trò, không xảy ra nhầm quyền truy cập. | Đạt |
| **TC-02** | Soạn giáo trình đa khối và đề thi | Lưu và hiển thị đồng bộ bài giảng đa khối, tệp tải lên và đề thi trắc nghiệm. | Đạt |
| **TC-03** | Gửi duyệt và kiểm duyệt khóa học | Cơ chế khóa chỉ đọc, từ chối kèm lý do và phê duyệt xuất bản vận hành đúng. | Đạt |
| **TC-04** | Quản lý danh mục, mã giảm giá và người dùng | Thao tác thêm, sửa, xóa và khóa hoặc mở khóa người dùng phản hồi chính xác. | Đạt |
| **TC-05** | Giỏ hàng, mã giảm giá và thanh toán VNPAY | Xác thực chữ ký qua luồng mô phỏng thành công, ghi danh và chia doanh thu đúng tỷ lệ. | Đạt |
| **TC-06** | Học tập và ghi chú mốc thời gian | Tự dừng video, bắt mốc giây, lưu bất đồng bộ và tua video đúng vị trí. | Đạt |
| **TC-07** | Thi trắc nghiệm và cấp chứng chỉ QR | Chấm điểm chuẩn xác, cấp chứng chỉ một lần khi đủ tiến độ và xác thực công khai đúng. | Đạt |
| **TC-08** | Lập lệnh rút tiền và từ chối hoàn ví | Trừ ví khi tạo lệnh và hoàn đủ tiền nguyên tử khi quản trị viên từ chối. | Đạt |

*Bảng 4-2: Tổng hợp kết quả thử nghiệm các kịch bản.*

Kết quả đạt được: **8 trên 8 kịch bản đều đạt yêu cầu**, bộ kiểm thử tự động vượt qua **20 ca kiểm thử với 272 điều kiện khẳng định**. Riêng luồng VNPAY được kiểm chứng bằng chế độ mô phỏng nội bộ do khóa thử nghiệm cần chờ đơn vị trung gian phê duyệt tên miền.

---

## 4.3 XỬ LÝ CÁC TRƯỜNG HỢP NGOẠI LỆ

| STT | Tình huống ngoại lệ | Cơ chế xử lý của hệ thống |
| :-: | :--- | :--- |
| 1 | Email trùng lặp, tài khoản bị khóa hoặc truy cập chéo vai trò | Từ chối thao tác phía máy chủ, chặn đăng nhập và báo lỗi rõ ràng. |
| 2 | Xóa danh mục còn khóa học hoặc khóa học đã có học viên | Áp dụng ràng buộc chặn xóa nghiêm ngặt để bảo vệ dữ liệu lịch sử. |
| 3 | Gửi duyệt khóa chưa có bài học hoặc sửa khóa đang chờ duyệt | Yêu cầu tối thiểu một bài học và khóa trình biên soạn ở chế độ chỉ đọc. |
| 4 | Từ chối khóa học hoặc lệnh rút tiền nhưng bỏ trống lý do | Bắt buộc nhập lý do trước khi cập nhật trạng thái dữ liệu. |
| 5 | Chèn mã kịch bản độc hại hoặc tải tệp sai định dạng | Lọc bỏ mã độc trong nội dung bài giảng và từ chối tệp không hợp lệ. |
| 6 | Mã giảm giá hết hạn, lỗi thanh toán hoặc rút vượt số dư | Giữ nguyên số tiền, không ghi danh hay cộng tiền lặp và chặn duyệt chi hai lần. |

*Bảng 4-3: Tổng hợp xử lý các trường hợp ngoại lệ tiêu biểu.*
