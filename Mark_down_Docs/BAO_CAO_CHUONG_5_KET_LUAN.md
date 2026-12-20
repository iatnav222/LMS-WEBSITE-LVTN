# Chương 5. KẾT LUẬN VÀ HƯỚNG PHÁT TRIỂN

## 5.1 KẾT QUẢ ĐỐI CHIẾU

Dựa trên các mục tiêu và tiêu chí đánh giá đã đề ra tại Mục 1.4 của Chương 1, phần này tổng hợp đối chiếu mức độ hoàn thành thực tế của hệ thống LMS đối với hai nhóm yêu cầu chức năng và yêu cầu phi chức năng.

### 5.1.1 Đối chiếu nhóm yêu cầu chức năng

| Mã YC | Yêu cầu cần đạt | Kết quả thực tế đạt được | Đánh giá |
| :---: | :--- | :--- | :---: |
| **FC-01** | Xác thực và phân quyền độc lập | Đã xây dựng đăng nhập chung tự điều hướng theo vai trò, hai luồng đăng ký riêng cho Học viên và Giảng viên, quản lý hồ sơ và đổi mật khẩu; tài khoản bị khóa bị chặn đăng nhập và phân quyền tách biệt đúng từng cổng. | Đạt |
| **FC-02** | Khám phá, tìm kiếm và học thử | Hiển thị đúng khóa học đã xuất bản, hỗ trợ tìm kiếm từ khóa, lọc theo danh mục, cấp độ, giá bán; cho phép xem chi tiết giáo trình và học thử bài mở miễn phí, chặn bài chưa mua. | Đạt |
| **FC-03** | Giỏ hàng, mã giảm giá và thanh toán VNPAY | Đã hoàn thiện giỏ hàng, kiểm tra hiệu lực mã giảm giá, ghi danh tức thì khóa miễn phí và luồng thanh toán VNPAY kèm xác thực chữ ký số, hỗ trợ thêm chế độ mô phỏng nội bộ khi chạy cục bộ; đơn thành công tự ghi danh và chia đúng tỷ lệ doanh thu bảy mươi ba mươi. | Đạt |
| **FC-04** | Biên soạn giáo trình đa thành phần | Giảng viên tạo, sắp xếp, sửa và xóa chương bài; soạn nội dung đa khối gồm video, văn bản định dạng phong phú, hình ảnh, mã nguồn, hộp ghi chú, câu hỏi ôn tập nhanh kèm tài liệu tải về và xem trước phòng học. | Đạt |
| **FC-05** | Ngân hàng đề thi và chấm điểm tự động | Thiết lập được điểm đạt, thời gian làm bài và câu hỏi trắc nghiệm; học viên làm bài có đồng hồ đếm ngược, hệ thống chấm điểm phía máy chủ, lưu lịch sử, hiện giải thích và tự đánh dấu hoàn thành khi đạt. | Đạt |
| **FC-06** | Quy trình kiểm duyệt khóa học | Giảng viên gửi duyệt khi có tối thiểu một bài học; khóa chờ duyệt tự chuyển chế độ chỉ đọc; quản trị viên xem trước phòng học để xuất bản công khai hoặc từ chối kèm lý do bắt buộc. | Đạt |
| **FC-07** | Không gian học tập và ghi chú mốc thời gian | Phòng học hiển thị đầy đủ học liệu, tài liệu tải về, tiến độ và đánh giá sao; nút thêm ghi chú tự động dừng video, bắt đúng mốc giây hiện tại, lưu không tải lại trang và hỗ trợ nhấn tua lại đúng vị trí. | Đạt |
| **FC-08** | Cấp chứng chỉ và xác thực công khai | Hệ thống tự động cấp chứng chỉ khi đạt đủ một trăm phần trăm tiến độ, sinh mã định danh duy nhất kèm mã QR, hỗ trợ in hoặc lưu bản PDF và tra cứu xác thực công khai. | Đạt |
| **FC-09** | Quản trị danh mục, người dùng và tài chính | Quản lý được cây danh mục đa cấp có chặn xóa khi còn ràng buộc, quản lý mã giảm giá, khóa hoặc mở khóa người dùng, đối soát đơn hàng, xem biểu đồ thống kê và duyệt rút tiền kèm biên lai hoặc từ chối hoàn ví tự động. | Đạt |

*Bảng 5-1: Đối chiếu kết quả đạt được của nhóm yêu cầu chức năng.*

### 5.1.2 Đối chiếu nhóm yêu cầu phi chức năng

| Mã YC | Nhóm tiêu chí | Kết quả thực tế đạt được | Đánh giá |
| :---: | :--- | :--- | :---: |
| **NFR-01** | **Hiệu năng** | Các trang danh mục, chi tiết khóa học, quản trị và phòng học tải nhanh và chuyển bài mượt trên môi trường máy chủ cục bộ, đáp ứng tốt nhu cầu thử nghiệm và trình diễn. | Đạt |
| **NFR-02** | **Bảo mật và Phân quyền** | Mật khẩu được mã hóa một chiều, biểu mẫu có cơ chế chống giả mạo yêu cầu, nội dung văn bản đa định dạng được lọc mã độc, giao dịch thanh toán kiểm tra chữ ký số và chặn truy cập chéo vai trò. | Đạt |
| **NFR-03** | **Tính toàn vẹn và Độ tin cậy** | Các thao tác thanh toán, chia doanh thu, lập lệnh rút tiền và hoàn ví đều xử lý trong giao dịch nguyên tử; tránh ghi danh trùng và tránh cộng tiền lặp khi tải lại trang. | Đạt |
| **NFR-04** | **Tính khả dụng và Trải nghiệm** | Giao diện đồng bộ, thông báo phản hồi rõ khi thành công hoặc gặp lỗi, bố cục thích ứng tốt trên nhiều kích thước màn hình và phòng học nền tối giúp giảm mỏi mắt. | Đạt |
| **NFR-05** | **Khả năng bảo trì và Mở rộng** | Mã nguồn phân tách rõ theo mô hình phân tầng của Laravel, cơ sở dữ liệu hai mươi mốt bảng đạt chuẩn hóa, thuận tiện kiểm thử và mở rộng tính năng mới về sau. | Đạt |
| **NFR-06** | **Tính tương thích** | Hệ thống hiển thị và vận hành ổn định trên các trình duyệt web hiện hành như Google Chrome, Microsoft Edge, Mozilla Firefox và Safari. | Đạt |

*Bảng 5-2: Đối chiếu kết quả đạt được của nhóm yêu cầu phi chức năng.*

Qua hai bảng đối chiếu trên, hệ thống LMS đã đáp ứng trọn vẹn **9 trên 9** yêu cầu chức năng và **6 trên 6** yêu cầu phi chức năng đã xác định từ đầu đề tài, bảo đảm quy trình đào tạo và thương mại hóa khóa học vận hành khép kín, nhất quán và ổn định.

---

## 5.2 HẠN CHẾ CỦA ĐỀ TÀI

Bên cạnh những kết quả đạt được so với mục tiêu ban đầu, do giới hạn về thời gian thực hiện và phạm vi nghiên cứu của một luận văn tốt nghiệp, hệ thống vẫn còn một số điểm hạn chế cần tiếp tục hoàn thiện:

- **Môi trường triển khai và thanh toán trực tuyến:** Hệ thống hiện mới dừng ở việc vận hành và kiểm thử trên môi trường máy chủ cục bộ; phần kết nối cổng thanh toán VNPAY mới thử nghiệm trên môi trường mô phỏng do tài khoản thử nghiệm chính thức cần chờ đơn vị trung gian phê duyệt tên miền.
- **Chưa có tính năng tương tác thảo luận dưới bài giảng:** Người học có thể tạo ghi chú cá nhân và gửi đánh giá tổng thể cho khóa học nhưng chưa có khu vực hỏi đáp đa tầng trực tiếp dưới từng bài học để trao đổi với giảng viên và học viên khác.
- **Cơ chế theo dõi tiến độ video còn thủ công:** Đối với các bài giảng nội dung thông thường, học viên vẫn chủ động đánh dấu hoàn thành; hệ thống chưa tự động đo phần trăm thời lượng xem video thực tế, chưa tự động phát tiếp tại vị trí dừng trước đó và chưa khóa bài học kế tiếp theo thứ tự bắt buộc.
- **Chưa tích hợp tác vụ xử lý nền:** Hệ thống chưa gửi thư điện tử tự động khi xác nhận đơn hàng, phê duyệt khóa học hay giải ngân rút tiền; chứng chỉ PDF hiện được xuất thông qua chức năng in của trình duyệt thay vì kết xuất tệp tĩnh chuyên biệt phía máy chủ.
- **Phạm vi tài chính và quản trị còn tinh gọn:** Chưa hỗ trợ hoàn tiền tự động trực tuyến qua cổng thanh toán, chưa phân quyền quản trị viên nhiều cấp độ nội bộ và chưa tích hợp hạ tầng lưu trữ phát video chuyên dụng trên đám mây để bảo vệ bản quyền nội dung.

---

## 5.3 HƯỚNG PHÁT TRIỂN

Để nâng cao tính hoàn thiện và đáp ứng khả năng vận hành ở quy mô thực tế, đề tài định hướng các hướng phát triển trong giai đoạn tiếp theo như sau:

- **Triển khai thực tế và hoàn thiện thanh toán:** Đưa hệ thống lên hạ tầng máy chủ đám mây kèm chứng chỉ bảo mật, hoàn tất đăng ký phê duyệt cổng thanh toán VNPAY chính thức và bổ sung cơ chế xử lý thông báo giao dịch ngầm để tăng độ ổn định khi đối soát.
- **Bổ sung khu vực hỏi đáp và thảo luận bài học:** Mở rộng chức năng thảo luận phân tầng gắn theo từng bài giảng, cho phép học viên đặt câu hỏi, đính kèm ngữ cảnh bài học và nhận giải đáp trực tiếp từ giảng viên cũng như cộng đồng người học.
- **Tự động hóa theo dõi tiến độ học tập:** Ghi nhận liên tục vị trí dừng xem video để hỗ trợ tự động phát tiếp khi quay lại bài học, tính ngưỡng hoàn thành tự động theo thời lượng xem thực tế và bổ sung tùy chọn mở khóa bài học tuần tự theo lộ trình.
- **Hoàn thiện hệ thống thông báo và xuất chứng chỉ nền:** Tích hợp hàng đợi xử lý nền để gửi thư điện tử tự động cho các sự kiện quan trọng như mua khóa học thành công, kết quả kiểm duyệt khóa học và trạng thái rút tiền; kết xuất chứng chỉ PDF đồng bộ trực tiếp phía máy chủ.
- **Mở rộng nghiệp vụ thương mại và cộng đồng:** Phát triển thêm các tính năng hoàn tiền trực tuyến, đồng giảng viên chia tỷ lệ doanh thu, nhắn tin trực tiếp, bài viết chia sẻ cộng đồng, cơ chế huy hiệu và chuỗi ngày học tập nhằm tăng mức độ gắn bó của người dùng.
- **Nâng cao bảo mật bản quyền và mở rộng đa nền tảng:** Áp dụng dịch vụ lưu trữ và truyền phát video thích ứng có mã hóa trên đám mây, phân quyền quản trị nội bộ nhiều vai trò chuyên biệt và nghiên cứu phát triển ứng dụng di động kết nối qua giao diện lập trình dùng chung để hỗ trợ học tập mọi lúc mọi nơi.
