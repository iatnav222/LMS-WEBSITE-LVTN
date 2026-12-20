# Chương 1. GIỚI THIỆU

## 1.1 ĐẶT VẤN ĐỀ, MỤC TIÊU LUẬN VĂN

### 1.1.1 Đặt vấn đề

Trong bối cảnh chuyển đổi số diễn ra sâu rộng trên nhiều lĩnh vực, đặc biệt là giáo dục và đào tạo, hình thức học tập trực tuyến E-Learning đã trở thành kênh tiếp cận tri thức thiết yếu bên cạnh phương pháp giảng dạy truyền thống. Người học ngày nay ưu tiên các nền tảng đào tạo cho phép chủ động sắp xếp thời gian, xóa bỏ rào cản địa lý và cung cấp lộ trình kiến thức rõ ràng, gắn liền với thực tiễn.

Tuy nhiên, bài toán vận hành một nền tảng học tập trực tuyến theo mô hình sàn khóa học kết nối đồng thời giữa **Giảng viên**, **Học viên** và **Quản trị viên** vẫn tồn tại nhiều hạn chế cần giải quyết:

- **Đối với học viên:** Học liệu trực tuyến tại nhiều nơi còn phân tán, thiếu cấu trúc chương và bài học mạch lạc. Người học khó ghi chép gắn liền với từng thời điểm cụ thể của bài giảng video, thiếu công cụ tự kiểm tra kiến thức trong lúc học và gặp khó khăn khi cần chứng minh kết quả hoàn thành khóa học với nhà tuyển dụng.
- **Đối với giảng viên:** Các công cụ quản lý khóa học đơn giản thường chỉ có biểu mẫu nhập liệu rời rạc, khó kết hợp linh hoạt video, văn bản đa định dạng, hình ảnh, mã nguồn, tài liệu tải về và câu hỏi ôn tập trong cùng một bài giảng. Bên cạnh đó, việc theo dõi tiến độ học viên, quản lý doanh thu và đối soát rút tiền cũng cần được số hóa minh bạch.
- **Đối với đơn vị quản trị nền tảng:** Vận hành sàn khóa học đòi hỏi cơ chế kiểm duyệt nội dung chặt chẽ trước khi xuất bản, công cụ quản lý danh mục đào tạo và mã giảm giá hiệu quả, đồng thời đảm bảo chính xác, an toàn trong thanh toán trực tuyến và phân chia doanh thu.

Xuất phát từ thực tiễn đó, đề tài **“Xây dựng Website Quản lý Học tập Trực tuyến — EduMaster LMS”** được lựa chọn nhằm khảo sát bài toán, phân tích yêu cầu và đề xuất giải pháp xây dựng một nền tảng học tập trực tuyến khép kín trên công nghệ web **Laravel**, hệ quản trị cơ sở dữ liệu **MySQL** và tích hợp **cổng thanh toán VNPAY**.

### 1.1.2 Mục tiêu luận văn

Mục tiêu tổng quát của luận văn là phân tích, thiết kế và xây dựng một hệ thống quản lý học tập trực tuyến EduMaster LMS theo mô hình sàn khóa học, đáp ứng trọn vẹn nhu cầu học tập, giảng dạy, kiểm duyệt và vận hành tài chính xuyên suốt ba phân hệ: **Học viên & Công cộng**, **Giảng viên** và **Quản trị viên**.

Cụ thể, đề tài hướng tới các mục tiêu trọng tâm sau:

1. **Phân tích và mô hình hóa nghiệp vụ:** Khảo sát các nền tảng tương tự để xác định nghiệp vụ cốt lõi, phân tách rõ quyền hạn từng tác nhân và xây dựng mô hình dữ liệu quan hệ chuẩn hóa, toàn vẹn, thuận tiện cho mở rộng.
2. **Đề xuất không gian biên soạn giáo trình linh hoạt cho Giảng viên:** Hướng tới trình soạn thảo đa thành phần kết hợp video, văn bản đa định dạng, hình ảnh, ghi chú nhấn mạnh, mã nguồn, nội dung đóng mở, câu hỏi ôn tập nhanh, tài liệu đính kèm và đề thi trắc nghiệm; hỗ trợ xem trước như học viên và vòng đời kiểm duyệt rõ ràng.
3. **Nâng cao trải nghiệm học tập, đánh giá và chứng nhận cho Học viên:** Thiết kế phòng học tập trung, hỗ trợ tải tài liệu, chủ động ghi nhận hoàn thành, theo dõi tiến độ khóa học, ghi chú tự động gắn mốc thời gian video mà không gián đoạn quá trình học, làm bài kiểm tra chấm điểm tự động và cấp chứng chỉ điện tử có mã tra cứu công khai.
4. **Hoàn thiện quy trình thương mại, kiểm duyệt và đối soát tài chính:** Tích hợp giỏ hàng, mã giảm giá và thanh toán trực tuyến qua cổng VNPAY; tự động kích hoạt quyền học, phân chia doanh thu minh bạch giữa giảng viên với nền tảng, đồng thời cung cấp công cụ kiểm duyệt, quản trị người dùng và xử lý rút tiền kèm biên lai.
5. **Đảm bảo chất lượng phần mềm:** Đề xuất giải pháp an toàn thông tin, toàn vẹn giao dịch tài chính, tối ưu truy vấn dữ liệu, tương thích đa trình duyệt và xây dựng kịch bản kiểm thử nhằm đánh giá khách quan mức độ đáp ứng yêu cầu.

---

## 1.2 NHỮNG THÁCH THỨC CẦN GIẢI QUYẾT

Để hệ thống đạt tính thực tiễn và độ tin cậy cao, luận văn tập trung giải quyết các thách thức chính về mặt nghiệp vụ lẫn kỹ thuật sau đây:

### 1.2.1 Thách thức về mặt nghiệp vụ

- **Phân định vai trò độc lập và kiểm soát vòng đời nội dung:** Hệ thống cần giữ ranh giới quyền hạn rõ ràng giữa khách vãng lai, học viên, giảng viên và quản trị viên; trong đó học viên và giảng viên được tổ chức độc lập để tránh chồng chéo phân quyền. Khóa học chờ thẩm định phải được bảo toàn nguyên trạng và cần nêu rõ lý do khi bị từ chối để giảng viên chỉnh sửa, gửi lại.
- **Đảm bảo chính xác và minh bạch dòng tiền:** Đơn hàng có thể chứa nhiều khóa học và áp dụng mã giảm giá theo phần trăm hoặc số tiền cố định. Do đó, hệ thống phải tính đúng giá trị thực thu, lưu lại giá tại thời điểm mua, chia doanh thu chuẩn xác giữa giảng viên với nền tảng và hoàn lại số dư ví khi từ chối lệnh rút tiền.
- **Cân bằng giữa học liệu phong phú và thao tác đơn giản:** Giao diện biên soạn cần kết hợp nhiều loại học liệu mà không gây rối cho giảng viên. Đồng thời, hệ thống cần tách biệt hai vai trò của câu hỏi trắc nghiệm: câu hỏi ôn tập nhanh giúp người học tự kiểm tra tức thì ngay trong bài và không tính điểm, còn đề thi chính thức có giới hạn thời gian, ngưỡng điểm đạt, lưu lịch sử làm bài và tham gia xét hoàn thành khóa học.

### 1.2.2 Thách thức về mặt kỹ thuật

- **An toàn giao dịch thanh toán và toàn vẹn dữ liệu:** Khi kết nối cổng thanh toán VNPAY, giải pháp đề xuất cần phòng ngừa việc giả mạo tham số phản hồi như chỉnh sửa số tiền, cũng như tránh xử lý trùng lặp khi người dùng tải lại trang kết quả. Hệ thống cần xác thực chữ ký số, đối chiếu giá trị đơn hàng và đảm bảo cập nhật nguyên tử giữa trạng thái đơn, quyền ghi danh và số dư ví giảng viên.
- **Lưu trữ linh hoạt học liệu đa thành phần:** Bài giảng cần chứa đồng thời video, văn bản đa định dạng, hình ảnh, mã nguồn, câu hỏi ôn tập và tài liệu đính kèm nhưng vẫn duy trì được cấu trúc cơ sở dữ liệu tinh gọn, chuẩn hóa và dễ truy vấn.
- **Bảo mật dữ liệu đầu vào và chống gian lận:** Nội dung văn bản đa định dạng và tệp tải lên tiềm ẩn nguy cơ chèn mã độc phía trình duyệt hoặc tệp không hợp lệ. Ngoài ra, hệ thống phải chấm điểm bài thi hoàn toàn phía máy chủ để ngăn can thiệp đáp án từ trình duyệt, đồng thời bảo vệ mật khẩu và truy vấn dữ liệu trước các lỗ hổng phổ biến như SQL Injection, Cross-Site Scripting và CSRF.
- **Tương tác đồng bộ với trình phát video nhúng:** Với video nhúng từ nguồn ngoài, trình duyệt web giới hạn truy cập giữa các nguồn khác nhau. Thách thức đặt ra là giải pháp phải dừng được video, lấy đúng mốc thời gian hiện tại, lưu ghi chú không tải lại trang để tránh ngắt quãng mạch học và hỗ trợ tua ngược chính xác khi người học chọn lại ghi chú.
- **Tối ưu hiệu năng và thích ứng đa thiết bị:** Dữ liệu danh mục, giáo trình và phòng học lồng nhau nhiều cấp dễ phát sinh nhiều truy vấn dư thừa nếu không xử lý hợp lý. Giao diện cần nhất quán, dễ nhìn khi học lâu và hiển thị ổn định trên máy tính, máy tính bảng lẫn điện thoại di động.

---

## 1.3 NỘI DUNG, PHẠM VI THỰC HIỆN

### 1.3.1 Nội dung thực hiện

Để đạt được các mục tiêu đề ra, luận văn dự kiến triển khai năm nhóm nội dung chính:

1. **Khảo sát hiện trạng và phân tích yêu cầu:** Khảo sát một số nền tảng học trực tuyến tương tự để chọn lọc tính năng cốt lõi; xác định yêu cầu chức năng, phi chức năng; xây dựng sơ đồ phân rã chức năng, sơ đồ Use Case, đặc tả chi tiết, sơ đồ hoạt động và sơ đồ tuần tự cho các nghiệp vụ trọng yếu.
2. **Thiết kế cơ sở dữ liệu:** Xây dựng mô hình dữ liệu qua đầy đủ ba mức ý niệm, luận lý chuẩn hóa và vật lý kèm từ điển dữ liệu trên MySQL; thiết lập ràng buộc khóa chính, khóa ngoại nhằm bảo toàn dữ liệu học tập và tài chính.
3. **Thiết kế giao diện và kiến trúc ứng dụng:** Thiết kế hệ thống màn hình hiện đại, nhất quán giữa ba phân hệ với không gian học tập tập trung; đề xuất kiến trúc phân tầng rõ ràng trên Laravel tách biệt tiếp nhận yêu cầu, xử lý nghiệp vụ, dữ liệu và giao diện.
4. **Xây dựng và tích hợp các phân hệ chức năng:**
   - **Phân hệ Xác thực:** Cổng đăng nhập chung tự điều hướng theo vai trò, hai luồng đăng ký độc lập cho Học viên và Giảng viên, cùng cơ chế chặn tài khoản bị khóa.
   - **Phân hệ Học viên và Công cộng:** Tìm kiếm, lọc, xem chi tiết và học thử miễn phí; giỏ hàng, mã giảm giá và thanh toán VNPAY; quản lý khóa học cá nhân; phòng học tích hợp tài liệu tải về, ghi chú tự động theo mốc thời gian, làm bài kiểm tra chấm điểm tự động, đánh giá sao, cấp chứng chỉ điện tử có mã QR và tra cứu xác thực công khai.
   - **Phân hệ Giảng viên:** Thống kê hiệu suất và tiến độ học viên; quản lý và định giá khóa học; trình soạn thảo giáo trình đa thành phần kèm văn bản đa định dạng an toàn, tài liệu đính kèm và câu hỏi ôn tập nhanh; xây dựng ngân hàng câu hỏi đề thi; xem trước như học viên; gửi duyệt khóa học; phản hồi đánh giá; quản lý ví doanh thu và gửi yêu cầu rút tiền.
   - **Phân hệ Quản trị viên:** Báo cáo thống kê và biểu đồ doanh thu toàn sàn; kiểm duyệt, phê duyệt hoặc từ chối khóa học; quản lý cây danh mục đa cấp và mã giảm giá; đối soát đơn hàng; xử lý rút tiền giảng viên kèm biên lai chuyển khoản; khóa và mở khóa tài khoản người dùng.
5. **Thử nghiệm và đánh giá hệ thống:** Xây dựng kịch bản kiểm thử cho các luồng chính và các trường hợp ngoại lệ như mã giảm giá hết hạn, giao dịch thất bại, dữ liệu sai hoặc truy cập trái phép; đối chiếu kết quả với mục tiêu ban đầu và đề xuất hướng phát triển.

### 1.3.2 Đối tượng và phạm vi người dùng

Hệ thống EduMaster LMS hướng tới phục vụ bốn nhóm tác nhân người dùng và một tác nhân hệ thống bên ngoài. Trong đó, Học viên và Giảng viên được thiết kế độc lập hoàn toàn với cổng đăng ký và không gian làm việc riêng biệt nhằm bảo đảm sự rạch ròi trong phân quyền:

| STT | Đối tượng sử dụng | Vai trò và phạm vi thao tác trong hệ thống |
| :-: | :--- | :--- |
| **1** | **Khách vãng lai** | Người dùng chưa đăng nhập; được duyệt trang chủ, tìm kiếm và lọc khóa học đã xuất bản, xem chi tiết và học thử các bài miễn phí, tra cứu xác thực chứng chỉ công khai, đăng nhập hoặc đăng ký tài khoản Học viên và Giảng viên. |
| **2** | **Học viên** | Người học có tài khoản độc lập; kế thừa quyền của khách vãng lai, đồng thời được quản lý giỏ hàng, áp mã giảm giá, ghi danh miễn phí hoặc thanh toán qua VNPAY, học trực tuyến, tải tài liệu, ghi chú tự động theo mốc thời gian video, đánh dấu hoàn thành, làm bài trắc nghiệm, đánh giá sao, nhận chứng chỉ, quản lý hồ sơ và xem lịch sử đơn hàng. |
| **3** | **Giảng viên** | Đối tác đào tạo có tài khoản độc lập; tạo và định giá khóa học, biên soạn giáo trình đa thành phần và tài liệu đính kèm, soạn đề thi trắc nghiệm, xem trước như học viên, gửi duyệt khóa học, theo dõi tiến độ học viên, phản hồi đánh giá sao, cấu hình tài khoản ngân hàng, xem doanh thu thực nhận và lập lệnh rút tiền. |
| **4** | **Quản trị viên** | Người vận hành nền tảng; theo dõi thống kê tổng quan, kiểm duyệt khóa học để phê duyệt hoặc từ chối kèm lý do, quản lý cây danh mục đa cấp và mã giảm giá, đối soát đơn hàng theo tỷ lệ chia doanh thu, duyệt rút tiền kèm biên lai hoặc từ chối hoàn ví, và khóa hoặc mở khóa tài khoản người dùng. |
| **5** | **Cổng thanh toán VNPAY** | Tác nhân hệ thống phụ bên ngoài; tiếp nhận yêu cầu thanh toán bảo mật từ EduMaster LMS, xử lý giao dịch ngân hàng và phản hồi kết quả về hệ thống để xác nhận đơn hàng và kích hoạt quyền học. |

### 1.3.3 Phạm vi hệ thống

#### a. Phạm vi thực hiện của đề tài

- **Quy trình nghiệp vụ:** Giải quyết trọn vẹn chu trình cốt lõi của sàn học tập trực tuyến gồm năm phân hệ: xác thực và quản lý người dùng; khám phá và thương mại trực tuyến; biên soạn và kiểm duyệt khóa học; không gian học tập, đánh giá và chứng chỉ; báo cáo thống kê và quản trị tài chính.
- **Mô hình thanh toán:** Chuẩn hóa một cổng thanh toán trực tuyến duy nhất là VNPAY kết hợp ghi danh miễn phí cho khóa học không thu phí; hỗ trợ chế độ kiểm thử mô phỏng nội bộ khi trình diễn cục bộ chưa có khóa kết nối chính thức.
- **Học liệu và theo dõi tiến độ:** Hỗ trợ video từ nguồn nhúng phổ biến bên ngoài hoặc tệp video trực tiếp, kết hợp văn bản đa định dạng, hình ảnh, mã nguồn, câu hỏi ôn tập nhanh và tài liệu tải về. Học viên chủ động đánh dấu hoàn thành bài giảng nội dung; riêng đề thi trắc nghiệm chính thức được hệ thống tự chấm và ghi nhận hoàn thành khi đạt yêu cầu.
- **Chứng nhận và môi trường hoạt động:** Chứng chỉ điện tử tích hợp mã định danh duy nhất, mã QR xác thực công khai và cho phép in hoặc lưu tệp PDF qua trình duyệt web. Ứng dụng được định hướng triển khai bằng Laravel và MySQL trên máy chủ cục bộ, tương thích các trình duyệt web hiện đại.

#### b. Giới hạn đề tài

Để đảm bảo tập trung giải quyết sâu các nghiệp vụ cốt lõi trong khuôn khổ luận văn, một số tính năng nâng cao nằm ngoài phạm vi phiên bản này và sẽ được định hướng mở rộng ở phần kết luận:

- Thảo luận và hỏi đáp đa tầng dưới từng bài học.
- Tự động theo dõi phần trăm thời lượng xem video, tự động phát tiếp từ vị trí dừng cũ và khóa bài học theo thứ tự bắt buộc.
- Chuyển đổi hoặc nâng cấp vai trò trực tiếp từ Học viên lên Giảng viên do hai vai trò được giữ độc lập.
- Gửi email thông báo tự động qua hàng đợi nền và kết xuất chứng chỉ PDF chuyên biệt chạy ngầm phía máy chủ.
- Hoàn tiền trực tuyến tự động, đồng giảng viên chia doanh thu, nhắn tin trực tiếp, blog cộng đồng, huy hiệu và chuỗi ngày học, phân quyền quản trị nội bộ nhiều cấp và hạ tầng lưu trữ phát video chuyên dụng trên đám mây.

---

## 1.4 KẾT QUẢ CẦN ĐẠT

Để làm cơ sở đánh giá mức độ hoàn thành của luận văn ở phần kết luận, đề tài xác lập hai bảng tổng hợp kết quả cần đạt và tiêu chí đánh giá tương ứng cho nhóm **yêu cầu chức năng** và nhóm **yêu cầu phi chức năng**.

### 1.4.1 Nhóm yêu cầu chức năng

| Mã YC | Kết quả cần đạt | Mô tả định hướng | Tiêu chí đánh giá |
| :---: | :--- | :--- | :--- |
| **FC-01** | Xác thực và phân quyền độc lập | Cổng đăng nhập chung tự điều hướng theo vai trò, hai luồng đăng ký riêng cho Học viên và Giảng viên, quản lý hồ sơ và đổi mật khẩu. | Đăng ký và đăng nhập đúng phân hệ; tài khoản bị khóa bị chặn truy cập; Học viên không truy cập được chức năng Giảng viên hoặc Quản trị viên. |
| **FC-02** | Khám phá, tìm kiếm và học thử | Tìm kiếm theo từ khóa, lọc theo danh mục, cấp độ, mức giá; xem chi tiết giáo trình và học thử bài miễn phí. | Chỉ hiển thị khóa học đã xuất bản; kết quả lọc đúng tiêu chí; khách chưa mua xem được bài học thử và bị chặn ở bài khóa. |
| **FC-03** | Giỏ hàng, mã giảm giá và thanh toán VNPAY | Quản lý giỏ hàng, áp mã giảm giá hợp lệ, ghi danh miễn phí và thanh toán trực tuyến qua VNPAY. | Từ chối mã hết hạn hoặc hết lượt; đơn thành công tự kích hoạt quyền học và cộng đúng doanh thu theo tỷ lệ chia. |
| **FC-04** | Biên soạn giáo trình đa thành phần | Quản lý thông tin khóa học, cấu trúc chương và bài giảng gồm video, văn bản đa định dạng, hình ảnh, mã nguồn, tài liệu tải về, câu hỏi ôn tập nhanh và chế độ xem trước. | Tạo, sắp xếp, sửa và xóa thành công các thành phần; tài liệu tải về được ở góc nhìn học viên; khóa học được bảo toàn khi chờ duyệt. |
| **FC-05** | Ngân hàng đề thi và chấm điểm tự động | Thiết lập quy chế điểm đạt, thời gian làm bài và câu hỏi trắc nghiệm; cho phép học viên làm bài và nhận kết quả ngay. | Chấm điểm chính xác phía máy chủ, lưu lịch sử làm bài, hiển thị giải thích và tự đánh dấu hoàn thành khi đạt ngưỡng. |
| **FC-06** | Quy trình kiểm duyệt khóa học | Giảng viên gửi duyệt và quản trị viên thẩm định nội dung thực tế để phê duyệt xuất bản hoặc từ chối kèm lý do. | Khóa chờ duyệt không thể chỉnh sửa trái phép; được duyệt sẽ hiển thị công khai; bị từ chối giảng viên thấy rõ lý do để sửa lại. |
| **FC-07** | Không gian học tập và ghi chú mốc thời gian | Phòng học tập trung cho phép theo dõi tiến độ, tải tài liệu, đánh giá khóa học và tạo ghi chú gắn mốc thời gian video. | Tạo ghi chú tự tạm dừng video và lấy đúng mốc hiện tại; lưu không tải lại trang; chọn mốc thời gian tua đúng vị trí bài giảng. |
| **FC-08** | Cấp chứng chỉ và xác thực công khai | Tự động cấp chứng chỉ khi hoàn thành toàn bộ khóa học, tích hợp mã tra cứu, mã QR và hỗ trợ in hoặc lưu bản PDF. | Chỉ cấp chứng chỉ khi đủ tiến độ hoàn thành; trang xác thực tra cứu đúng mã hợp lệ và báo lỗi rõ đối với mã không tồn tại. |
| **FC-09** | Quản trị danh mục, người dùng và tài chính | Quản lý cây danh mục đa cấp, mã giảm giá, đối soát đơn hàng, khóa hoặc mở khóa người dùng, thống kê biểu đồ và xử lý rút tiền giảng viên. | Không cho xóa danh mục còn dữ liệu ràng buộc; số liệu báo cáo khớp đơn thành công; từ chối rút tiền tự hoàn lại ví giảng viên. |

### 1.4.2 Nhóm yêu cầu phi chức năng

| Mã YC | Nhóm tiêu chí | Kết quả cần đạt | Tiêu chí đánh giá |
| :---: | :--- | :--- | :--- |
| **NFR-01** | **Hiệu năng** | Các trang danh mục, chi tiết khóa học, quản trị và phòng học phản hồi nhanh, hạn chế truy vấn lặp. | Tải trang và chuyển bài mượt ở mức thử nghiệm thông thường, thời gian phản hồi cơ bản hướng tới dưới 2 giây trong môi trường cục bộ. |
| **NFR-02** | **Bảo mật & Phân quyền** | Bảo vệ tài khoản, phòng ngừa lỗ hổng web phổ biến và kiểm soát chặt quyền truy cập theo vai trò. | Mật khẩu mã hóa một chiều; biểu mẫu chống giả mạo yêu cầu; văn bản đa định dạng được lọc an toàn; thanh toán xác thực chữ ký số; chặn truy cập trái phép khóa học hoặc dữ liệu người khác. |
| **NFR-03** | **Tính toàn vẹn & Độ tin cậy** | Dữ liệu tài chính, ghi danh và tiến độ luôn nhất quán ngay cả khi phát sinh lỗi hoặc thao tác lặp. | Thanh toán, chia doanh thu và rút hoặc hoàn tiền xử lý nguyên tử — thành công toàn bộ hoặc hủy bỏ toàn bộ; không ghi danh trùng hay cộng tiền hai lần khi tải lại trang. |
| **NFR-04** | **Tính khả dụng & Trải nghiệm** | Giao diện trực quan, đồng bộ, dễ sử dụng và hiển thị tốt trên nhiều kích thước màn hình. | Phản hồi thông báo tức thì khi thao tác thành công hoặc nhập sai; hiển thị rõ trên máy tính, máy tính bảng và điện thoại; không gian học tập dịu mắt, giảm mỏi mắt. |
| **NFR-05** | **Khả năng bảo trì & Mở rộng** | Mã nguồn và cơ sở dữ liệu tổ chức khoa học, thuận tiện kiểm tra và nâng cấp về sau. | Mã nguồn tuân thủ chuẩn phân tầng của Laravel; cơ sở dữ liệu chuẩn hóa, ít dư thừa và dễ mở rộng thêm phân hệ mới không ảnh hưởng hệ thống lõi. |
| **NFR-06** | **Tính tương thích** | Hoạt động ổn định trên các trình duyệt web phổ biến và môi trường máy chủ tiêu chuẩn. | Vận hành nhất quán giao diện và chức năng trên Google Chrome, Microsoft Edge, Mozilla Firefox và Safari phiên bản hiện hành. |
