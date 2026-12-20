# Chương 2. PHƯƠNG PHÁP THỰC HIỆN

## 2.1 CÁC HỆ THỐNG TƯƠNG TỰ

Để có cơ sở thực tiễn trước khi phân tích yêu cầu và đề xuất giải pháp cho hệ thống LMS, đề tài tiến hành khảo sát một số nền tảng học tập trực tuyến phổ biến theo mô hình sàn khóa học. Trọng tâm khảo sát ban đầu là **Udemy**, một trong những hệ thống thương mại hóa khóa học trực tuyến có quy mô lớn và cấu trúc nghiệp vụ gần gũi nhất với bài toán của luận văn.

### 2.1.1 Nền tảng học trực tuyến Udemy

#### a. Giới thiệu tổng quan

Udemy là nền tảng học tập trực tuyến toàn cầu hoạt động theo mô hình sàn giao dịch khóa học mở. Nền tảng kết nối trực tiếp giữa các giảng viên tự do xây dựng nội dung đào tạo với hàng triệu học viên trên thế giới ở nhiều lĩnh vực như lập trình, thiết kế, kinh doanh và ngoại ngữ. Hệ thống cho phép người học mua lẻ từng khóa học để sở hữu trọn đời và học tập theo tốc độ cá nhân.

#### b. Hình ảnh khảo sát giao diện minh họa

- *Hình 2-1: Giao diện trang chủ, danh mục và tìm kiếm khóa học trên Udemy.*
- *Hình 2-2: Giao diện trang chi tiết khóa học, khung mua hàng và mục lục giáo trình trên Udemy.*
- *Hình 2-3: Giao diện phòng học trực tuyến, trình phát video và khu vực ghi chú trên Udemy.*
- *Hình 2-4: Giao diện trình xây dựng giáo trình dành cho giảng viên trên Udemy.*

#### c. Ưu điểm

- **Cấu trúc giáo trình rõ ràng theo chương và bài:** Các khóa học được phân cấp mạch lạc thành từng chương và từng bài giảng nhỏ, giúp người học dễ dàng nắm bắt lộ trình tổng thể ngay từ trước khi quyết định mua.
- **Trải nghiệm phòng học tập trung:** Khu vực xem bài giảng được bố trí tối giản, tích hợp sẵn trình phát video, mục lục bài học bên cạnh, tài liệu tải về và ghi chú cá nhân giúp hạn chế xao nhãng trong lúc học.
- **Cơ chế học thử và đánh giá minh bạch:** Người học chưa mua vẫn có thể xem thử một số bài học mở miễn phí và tham khảo nhận xét sao từ học viên đi trước để đánh giá chất lượng khóa học trước khi thanh toán.
- **Hệ sinh thái công cụ cho giảng viên hoàn chỉnh:** Nền tảng cung cấp quy trình tạo khóa học, biên soạn bài giảng, xây dựng câu hỏi trắc nghiệm và theo dõi doanh thu rõ ràng, thu hút lượng lớn nội dung đa dạng.
- **Khả năng lọc và tìm kiếm mạnh mẽ:** Bộ lọc đa tiêu chí theo chủ đề, cấp độ, giá bán và điểm đánh giá giúp rút ngắn thời gian tìm khóa học phù hợp.

#### d. Nhược điểm

- **Trải nghiệm nội dung thiếu tính linh hoạt trong từng bài giảng:** Trong đa số khóa học, mỗi bài giảng thường bị tách cứng thành một định dạng đơn lẻ như chỉ có video hoặc chỉ có văn bản đọc. Giảng viên khó kết hợp đan xen video, đoạn lý thuyết định dạng phong phú, mã nguồn, tài liệu tải về và câu hỏi ôn tập nhanh ngay trong cùng một trang học.
- **Thiếu tính cá nhân hóa và tương tác ghi chú sâu bằng tiếng Việt:** Giao diện hỗ trợ nhiều ngôn ngữ nhưng phần lớn khóa học chất lượng cao sử dụng tiếng Anh; trải nghiệm ghi chú gắn chặt với ngữ cảnh bài giảng bằng tiếng Việt còn hạn chế đối với sinh viên trong nước.
- **Không tối ưu cổng thanh toán nội địa Việt Nam:** Hệ thống chủ yếu hướng đến thanh toán quốc tế, gây bất tiện cho học viên Việt Nam khi muốn thanh toán nhanh qua ngân hàng nội địa hoặc quét mã QR phổ biến.
- **Chi phí đầu tư và quy mô phức tạp:** Việc duy trì nhiều tính năng mở rộng như nhắn tin, đồng giảng viên, chương trình tiếp thị phức tạp hay chia bậc giá theo khu vực khiến hệ thống trở nên cồng kềnh, chưa phù hợp với mục tiêu xây dựng một nền tảng học tập tinh gọn phục vụ nhu cầu trong nước.
- **Kiểm soát chất lượng đầu ra của chứng chỉ còn hạn chế:** Nhiều khóa học chỉ yêu cầu hoàn thành số lượng bài học mà không gắn chặt với bài kiểm tra đánh giá kiến thức, đồng thời việc tra cứu xác thực tính hợp lệ của chứng chỉ đối với nhà tuyển dụng còn rườm rà.

### 2.1.2 Định hướng kế thừa và khắc phục cho hệ thống LMS

Từ kết quả khảo sát nền tảng Udemy, đề tài hướng tới kế thừa các thế mạnh cốt lõi về mô hình sàn khóa học, cấu trúc chương và bài, tính năng xem thử miễn phí, phòng học nền tối tập trung, bài kiểm tra trắc nghiệm và đánh giá sao. Đồng thời, giải pháp đề xuất tập trung khắc phục những hạn chế còn tồn tại thông qua bốn định hướng chính:

- **Việt hóa hoàn toàn và tích hợp thanh toán nội địa:** Sử dụng cổng thanh toán VNPAY giúp học viên Việt Nam giao dịch thuận tiện, minh bạch và phù hợp với môi trường trong nước.
- **Linh hoạt hóa trình biên soạn bài giảng đa thành phần:** Đề xuất cho phép giảng viên kết hợp video, văn bản đa định dạng, hình ảnh, ghi chú nhấn mạnh, mã nguồn, câu hỏi ôn tập nhanh và tài liệu tải về trong cùng một bài giảng, thay vì tách rời đơn điệu.
- **Cải thiện tiện ích học tập và chứng nhận:** Tích hợp ghi chú tự động dừng video, bắt mốc thời gian tức thì không tải lại trang và cấp chứng chỉ điện tử gắn mã QR cho phép tra cứu xác thực công khai dễ dàng.
- **Giữ quy trình tinh gọn và kiểm duyệt chặt chẽ:** Lược bỏ các tính năng phụ gây cồng kềnh để tập trung hoàn thiện chu trình khép kín giữa giảng viên soạn bài, quản trị viên kiểm duyệt, học viên thanh toán học tập và đối soát tài chính minh bạch.

---

## 2.2 CÔNG NGHỆ SỬ DỤNG

Để đáp ứng các mục tiêu về tính ổn định, an toàn dữ liệu, giao diện trực quan và khả năng mở rộng của hệ thống LMS, đề tài lựa chọn nhóm công nghệ web phổ biến, có cộng đồng hỗ trợ lớn và phù hợp với quy mô triển khai của một luận văn tốt nghiệp.

### 2.2.1 Ngôn ngữ PHP và framework Laravel

PHP là ngôn ngữ lập trình kịch bản phía máy chủ được sử dụng rộng rãi trong phát triển ứng dụng web nhờ tính linh hoạt, dễ triển khai và tương thích tốt với đa số môi trường máy chủ hiện nay. Trên nền tảng ngôn ngữ PHP phiên bản 8.2 trở lên, luận văn lựa chọn framework Laravel phiên bản 12 để xây dựng phần lõi xử lý phía máy chủ vì các ưu điểm nổi bật sau:

- **Kiến trúc rõ ràng và dễ bảo trì:** Laravel tổ chức ứng dụng theo mô hình MVC gồm tầng dữ liệu, tầng hiển thị và tầng điều khiển, giúp phân tách rạch ròi trách nhiệm giữa xử lý nghiệp vụ và giao diện người dùng.
- **Hỗ trợ bảo mật tích hợp sẵn:** Framework cung cấp sẵn các cơ chế bảo vệ ứng dụng trước nhiều lỗ hổng web phổ biến như giả mạo yêu cầu liên trang, chèn mã truy vấn cơ sở dữ liệu độc hại và mã hóa mật khẩu một chiều an toàn.
- **Thao tác dữ liệu thuận tiện và tin cậy:** Lớp ánh xạ đối tượng quan hệ giúp quản lý các mối liên kết nhiều cấp giữa khóa học, chương, bài học, đơn hàng và người dùng một cách mạch lạc, đồng thời hỗ trợ xử lý giao dịch nguyên tử cho các nghiệp vụ tài chính.
- **Hệ sinh thái phong phú:** Laravel hỗ trợ tốt việc kiểm tra dữ liệu đầu vào, quản lý phiên đăng nhập, phân luồng tuyến đường theo vai trò, lưu trữ tệp đính kèm và viết kịch bản kiểm thử tự động.

### 2.2.2 Hệ quản trị cơ sở dữ liệu MySQL

MySQL là hệ quản trị cơ sở dữ liệu quan hệ mã nguồn mở được tin dùng hàng đầu cho các ứng dụng web thương mại và giáo dục. Đề tài lựa chọn MySQL làm nơi lưu trữ toàn bộ dữ liệu học tập, người dùng, kiểm duyệt và tài chính do các đặc điểm phù hợp sau:

- **Đảm bảo tính toàn vẹn dữ liệu:** MySQL hỗ trợ đầy đủ khóa chính, khóa ngoại, ràng buộc duy nhất và các quy tắc kiểm soát xóa hoặc cập nhật dây chuyền, giúp hạn chế tối đa tình trạng sai lệch hay dư thừa dữ liệu.
- **Hỗ trợ giao dịch nguyên tử:** Đáp ứng tốt yêu cầu an toàn đối với các nghiệp vụ nhạy cảm như xác nhận thanh toán, ghi danh khóa học, phân chia doanh thu và xử lý hoàn tiền khi từ chối rút tiền.
- **Hiệu năng ổn định và dễ quản trị:** MySQL hoạt động mượt mà trên máy chủ cục bộ lẫn môi trường triển khai thực tế, tương thích chặt chẽ với Laravel và cho phép theo dõi dữ liệu trực quan thông qua các công cụ quản trị phổ biến.
- **Hỗ trợ tiếng Việt chuẩn xác:** Hệ quản trị đáp ứng tốt việc lưu trữ và tìm kiếm ký tự tiếng Việt có dấu trên toàn hệ thống.

### 2.2.3 Công nghệ xây dựng giao diện web

Để mang lại trải nghiệm nhất quán, trực quan và đáp ứng tốt trên nhiều kích thước màn hình từ máy tính đến thiết bị di động, đề tài kết hợp bộ nền tảng web tiêu chuẩn cùng các thư viện giao diện gọn nhẹ:

- **HTML5, CSS3 và JavaScript:** Là bộ ba công nghệ nền tảng giúp định nghĩa cấu trúc nội dung, định dạng bố cục và xử lý các tương tác tức thì phía trình duyệt web mà không làm gián đoạn trải nghiệm người dùng.
- **Tailwind CSS:** Thư viện định dạng giao diện theo hướng tiện ích, giúp xây dựng nhanh các màn hình đồng bộ, tinh gọn và dễ tùy biến riêng biệt giữa khu vực cửa hàng, cổng quản trị và không gian học tập nền tối.
- **Alpine.js:** Thư viện JavaScript gọn nhẹ cho phép xử lý các tương tác trực tiếp ngay trên trang như đóng mở mục lục giáo trình, chuyển đổi thẻ thông tin, điều khiển hộp thoại xác nhận, đồng hồ đếm ngược làm bài kiểm tra và gửi dữ liệu ghi chú bất đồng bộ mà không cần tải lại toàn bộ trang.
- **Chart.js:** Thư viện trực quan hóa dữ liệu giúp biểu diễn các chỉ số doanh thu theo thời gian và phân bổ khóa học dưới dạng biểu đồ rõ ràng, hỗ trợ quản trị viên nắm bắt nhanh tình hình vận hành toàn sàn.
- **FontAwesome:** Bộ biểu tượng chuẩn giúp tăng tính trực quan cho thanh điều hướng, phân loại định dạng học liệu và làm nổi bật các trạng thái nghiệp vụ.

### 2.2.4 Cổng thanh toán trực tuyến VNPAY

Nhằm giải quyết hạn chế về phương thức thanh toán nội địa được chỉ ra khi khảo sát hệ thống tương tự, đề tài lựa chọn tích hợp cổng thanh toán VNPAY cho các giao dịch mua khóa học có phí. VNPAY là một trong những đơn vị trung gian thanh toán điện tử phổ biến tại Việt Nam, hỗ trợ đa dạng kênh ngân hàng nội địa và quét mã QR tiện lợi. Giải pháp đề xuất kết nối với môi trường thử nghiệm của VNPAY theo cơ chế xác thực chữ ký số bảo mật nhằm đối chiếu tính toàn vẹn của dữ liệu giao dịch trước khi kích hoạt quyền học tập và ghi nhận doanh thu.

### 2.2.5 Nền tảng nhúng video và công cụ hỗ trợ phát triển

- **Tích hợp video bài giảng:** Hệ thống hướng tới hỗ trợ nhúng video từ các nền tảng lưu trữ phổ biến như YouTube và Vimeo kết hợp phát tệp video trực tiếp trên trình duyệt web, giúp giảm tải băng thông lưu trữ máy chủ mà vẫn bảo đảm trải nghiệm học tập mượt mà và tương tác ghi chú theo mốc thời gian.
- **Môi trường phát triển và kiểm thử:** Đề tài sử dụng Visual Studio Code làm trình soạn thảo chính, môi trường máy chủ cục bộ XAMPP đi kèm Apache và MySQL để chạy thử nghiệm, trình duyệt web hiện đại để đánh giá giao diện, công cụ quản lý mã nguồn Git nhằm lưu vết phiên bản và công cụ kiểm thử tự động tích hợp sẵn trong hệ sinh thái Laravel để xác minh độ tin cậy của các luồng nghiệp vụ.

### 2.2.6 Tổng hợp các công nghệ sử dụng

| STT | Nhóm công nghệ | Công nghệ lựa chọn | Vai trò trong hệ thống LMS |
| :-: | :--- | :--- | :--- |
| **1** | **Xử lý phía máy chủ** | PHP và Laravel | Xây dựng kiến trúc xử lý nghiệp vụ, xác thực, phân quyền và kết nối dịch vụ thanh toán. |
| **2** | **Cơ sở dữ liệu** | MySQL | Lưu trữ dữ liệu người dùng, khóa học, tiến độ học tập, đánh giá, đơn hàng và tài chính. |
| **3** | **Giao diện người dùng** | HTML5, CSS3, JavaScript, Tailwind CSS | Thiết kế bố cục hiện đại, đồng bộ và đáp ứng đa thiết bị. |
| **4** | **Tương tác phía trình duyệt** | Alpine.js | Xử lý tương tác động, làm bài kiểm tra, soạn giáo trình và ghi chú không tải lại trang. |
| **5** | **Trực quan hóa và biểu tượng** | Chart.js và FontAwesome | Hiển thị biểu đồ thống kê doanh thu và hệ thống biểu tượng trực quan. |
| **6** | **Thanh toán trực tuyến** | Cổng thanh toán VNPAY | Xử lý giao dịch khóa học có phí qua ngân hàng nội địa và mã QR an toàn. |
| **7** | **Phát video và công cụ hỗ trợ** | YouTube, Vimeo, XAMPP, Git | Cung cấp luồng phát video bài giảng, môi trường chạy thử cục bộ và quản lý phiên bản. |

*Bảng 2-1: Tổng hợp các công nghệ sử dụng trong hệ thống LMS.*

## 2.3 PHÂN TÍCH YÊU CẦU

### 2.3.1 Các quy trình nghiệp vụ

Để làm rõ luồng phối hợp giữa các tác nhân trong quá trình vận hành hệ thống LMS, đề tài phân tích bốn quy trình nghiệp vụ cốt lõi nối tiếp nhau thành một vòng đời đào tạo trực tuyến khép kín, bao gồm: biên soạn và kiểm duyệt xuất bản khóa học; mua khóa học, thanh toán qua cổng VNPAY và ghi danh; học tập trực tuyến, kiểm tra và cấp chứng chỉ; và quản lý ví doanh thu cùng phê duyệt rút tiền. Mỗi quy trình được mô hình hóa bằng lưu đồ phân làn theo tác nhân, kèm diễn giải từng bước và các quy tắc nghiệp vụ ràng buộc.

#### a. Quy trình biên soạn và kiểm duyệt xuất bản khóa học

- **Phạm vi và tác nhân:** Quy trình mô tả vòng đời từ lúc khởi tạo khóa học, biên soạn giáo trình cho đến khi khóa học được thẩm định và xuất bản công khai trên gian hàng. Các tác nhân tham gia gồm Giảng viên, Hệ thống LMS và Quản trị viên.

```mermaid
flowchart TD
    subgraph GV["Giảng viên"]
        S1(["Bắt đầu"])
        A1["Tạo thông tin khóa học và định giá"]
        A2["Soạn chương, bài giảng đa khối, tài liệu và đề thi"]
        A3["Gửi yêu cầu phê duyệt khóa học"]
        A4["Xem lý do từ chối và chỉnh sửa nội dung"]
    end

    subgraph SYS1["Hệ thống LMS"]
        B1["Lưu khóa học ở trạng thái bản nháp"]
        D1{"Có tối thiểu một bài học"}
        B2["Chuyển trạng thái chờ duyệt và khóa chỉnh sửa"]
        B3["Cập nhật xuất bản và hiển thị công khai"]
        B4["Cập nhật từ chối, mở khóa chỉnh sửa và lưu lý do"]
        E1(["Kết thúc"])
    end

    subgraph AD1["Quản trị viên"]
        C1["Thẩm định nội dung và xem trước phòng học"]
        D2{"Đạt tiêu chuẩn xuất bản"}
    end

    S1 --> A1 --> B1 --> A2 --> A3 --> D1
    D1 -- Không --> A2
    D1 -- Có --> B2 --> C1 --> D2
    D2 -- Phê duyệt --> B3 --> E1
    D2 -- Từ chối kèm lý do --> B4 --> A4 --> A3
```

*Hình 2-5: Lưu đồ quy trình biên soạn và kiểm duyệt xuất bản khóa học.*

- **Diễn giải các bước thực hiện:**
  1. Giảng viên khởi tạo khóa học mới với các thông tin mô tả, danh mục, cấp độ, ảnh bìa, video giới thiệu và chính sách giá bán; hệ thống lưu khóa học ở trạng thái bản nháp.
  2. Giảng viên xây dựng cấu trúc chương và bài học, soạn nội dung đa khối kèm tài liệu đính kèm và đề thi trắc nghiệm chính thức, đồng thời có thể xem trước phòng học như học viên.
  3. Khi hoàn thiện nội dung, giảng viên gửi yêu cầu phê duyệt. Hệ thống kiểm tra điều kiện số lượng bài học tối thiểu; nếu chưa đạt sẽ thông báo yêu cầu bổ sung.
  4. Khi đáp ứng điều kiện, hệ thống chuyển khóa học sang trạng thái chờ duyệt và tạm khóa quyền chỉnh sửa để bảo toàn dữ liệu thẩm định.
  5. Quản trị viên mở hồ sơ khóa học chờ duyệt, kiểm tra chi tiết giáo trình và trải nghiệm chế độ xem trước phòng học để đánh giá chất lượng.
  6. Nếu đạt yêu cầu, quản trị viên phê duyệt để hệ thống xuất bản khóa học lên gian hàng công khai. Nếu chưa đạt, quản trị viên từ chối kèm lý do cụ thể; hệ thống mở khóa để giảng viên chỉnh sửa và gửi duyệt lại.

- **Quy tắc nghiệp vụ ràng buộc:**
  - Khóa học chỉ được phép gửi yêu cầu kiểm duyệt khi giáo trình đã có tối thiểu một bài học hợp lệ.
  - Toàn bộ thao tác chỉnh sửa nội dung khóa học bị tạm khóa ở chế độ chỉ đọc trong suốt thời gian chờ quản trị viên thẩm định.
  - Khi từ chối khóa học, quản trị viên bắt buộc cung cấp lý do cụ thể để giảng viên có căn cứ khắc phục.
  - Chỉ khóa học ở trạng thái đã xuất bản mới được hiển thị cho người học tìm kiếm và ghi danh; giảng viên chỉ được xóa khóa học chưa có học viên tham gia.

#### b. Quy trình mua khóa học, thanh toán VNPAY và ghi danh

- **Phạm vi và tác nhân:** Quy trình mô tả các bước từ khi học viên lựa chọn khóa học, xử lý giỏ hàng, áp dụng mã giảm giá cho đến khi hoàn tất thanh toán qua cổng VNPAY, kích hoạt quyền học tập và phân chia doanh thu. Các tác nhân tham gia gồm Học viên, Hệ thống LMS và Cổng thanh toán VNPAY.

```mermaid
flowchart TD
    subgraph HV2["Học viên"]
        S2(["Bắt đầu"])
        H1["Chọn khóa học và thêm vào giỏ hàng"]
        H2["Áp dụng mã giảm giá nếu có và xác nhận thanh toán"]
        H3["Thực hiện thanh toán qua ngân hàng hoặc mã QR"]
        H4["Nhận thông báo giao dịch thất bại"]
    end

    subgraph SYS2["Hệ thống LMS"]
        K1["Kiểm tra điều kiện mua và mã giảm giá"]
        D3{"Tổng tiền bằng 0 đồng"}
        K4A["Ghi danh tức thì vào khóa học"]
        K2["Tạo đơn hàng chờ thanh toán và ký chữ ký số"]
        K3["Xác thực chữ ký số, mã kết quả và số tiền"]
        D4{"Giao dịch hợp lệ"}
        K4B["Hoàn tất đơn, ghi danh và cộng 70 phần trăm vào ví giảng viên"]
        K5["Cập nhật đơn hàng thất bại và không ghi danh"]
        E2(["Kết thúc"])
    end

    subgraph VP2["Cổng thanh toán VNPAY"]
        V1["Tiếp nhận yêu cầu và hiển thị màn hình thanh toán"]
        V2["Trả kết quả giao dịch kèm chữ ký xác thực"]
    end

    S2 --> H1 --> K1 --> H2 --> D3
    D3 -- Có --> K4A --> E2
    D3 -- Không --> K2 --> V1 --> H3 --> V2 --> K3 --> D4
    D4 -- Hợp lệ --> K4B --> E2
    D4 -- Không hợp lệ hoặc hủy --> K5 --> H4 --> E2
```

*Hình 2-6: Lưu đồ quy trình mua khóa học, thanh toán VNPAY và ghi danh.*

- **Diễn giải các bước thực hiện:**
  1. Học viên chọn một hoặc nhiều khóa học đã xuất bản đưa vào giỏ hàng hoặc chọn mua ngay; hệ thống kiểm tra quyền mua hợp lệ để tránh trùng lặp.
  2. Tại màn hình giỏ hàng, học viên có thể nhập mã giảm giá; hệ thống kiểm tra hiệu lực, thời hạn và lượt sử dụng còn lại để tính số tiền thanh toán cuối cùng.
  3. Trường hợp khóa học miễn phí hoặc tổng tiền sau ưu đãi bằng không đồng, hệ thống kích hoạt ghi danh tức thì mà không cần qua cổng thanh toán.
  4. Trường hợp cần thanh toán có phí, hệ thống tạo đơn hàng ở trạng thái chờ thanh toán, ký chữ ký số bảo mật kèm thời hạn giao dịch và chuyển hướng học viên sang cổng thanh toán VNPAY.
  5. Học viên hoàn tất xác nhận thanh toán qua ngân hàng nội địa hoặc quét mã QR trên giao diện VNPAY; cổng thanh toán gửi phản hồi kết quả kèm chữ ký xác thực về lại hệ thống LMS.
  6. Hệ thống đối chiếu tính toàn vẹn chữ ký số, mã trạng thái thành công và số tiền giao dịch. Nếu hợp lệ, hệ thống hoàn tất đơn hàng, ghi danh khóa học và tự động cộng bảy mươi phần trăm thực thu vào ví giảng viên; nếu hủy hoặc sai lệch, hệ thống đánh dấu đơn thất bại và không cấp quyền học.

- **Quy tắc nghiệp vụ ràng buộc:**
  - Hệ thống ngăn chặn hành vi mua trùng khóa học đã sở hữu hoặc giảng viên tự mua khóa học do chính mình biên soạn.
  - Mã giảm giá chỉ được tính lượt sử dụng khi đơn hàng hoàn tất thanh toán thành công.
  - Quyền học tập và doanh thu chỉ được ghi nhận sau khi hệ thống xác thực đồng thời chữ ký số hợp lệ, mã phản hồi thành công và khớp tuyệt đối số tiền giao dịch từ VNPAY.
  - Toàn bộ thao tác chốt đơn, tăng lượt mã giảm giá, ghi danh và phân chia doanh thu theo tỷ lệ bảy mươi phần trăm cho giảng viên và ba mươi phần trăm cho nền tảng được xử lý nguyên tử nhằm ngăn chặn ghi nhận trùng lặp khi người dùng tải lại trang.

#### c. Quy trình học tập trực tuyến, kiểm tra và cấp chứng chỉ

- **Phạm vi và tác nhân:** Quy trình mô tả hoạt động học viên tiếp thu nội dung bài giảng đa khối trong phòng học, ghi chú theo mốc thời gian video, làm bài kiểm tra trắc nghiệm chính thức, nhận chứng chỉ điện tử gắn mã QR và gửi đánh giá khóa học. Các tác nhân tham gia gồm Học viên và Hệ thống LMS.

```mermaid
flowchart TD
    subgraph HV3["Học viên"]
        S3(["Bắt đầu"])
        L1["Mở khóa học đã ghi danh trong phòng học"]
        L2["Học bài giảng đa khối, tải tài liệu và tạo ghi chú mốc thời gian"]
        L3["Chủ động đánh dấu hoàn thành bài học"]
        L4["Làm bài trắc nghiệm có đồng hồ đếm ngược và nộp bài"]
        L5["Xem, in chứng chỉ PDF và gửi đánh giá khóa học"]
    end

    subgraph SYS3["Hệ thống LMS"]
        M0{"Loại bài học"}
        M1["Chấm điểm tự động phía máy chủ và trả kết quả"]
        D5{"Điểm đạt mức yêu cầu"}
        M2["Ghi nhận hoàn thành bài học và tính lại tiến độ"]
        D6{"Tiến độ đạt 100 phần trăm"}
        M3["Tự động cấp chứng chỉ điện tử kèm mã QR xác thực"]
        E3(["Kết thúc"])
    end

    S3 --> L1 --> M0
    M0 -- Bài giảng thường --> L2 --> L3 --> M2
    M0 -- Bài thi trắc nghiệm --> L4 --> M1 --> D5
    D5 -- Chưa đạt --> L4
    D5 -- Đạt --> M2
    M2 --> D6
    D6 -- Chưa đủ --> L1
    D6 -- Đủ 100 phần trăm --> M3 --> L5 --> E3
```

*Hình 2-7: Lưu đồ quy trình học tập trực tuyến, kiểm tra và cấp chứng chỉ.*

- **Diễn giải các bước thực hiện:**
  1. Học viên mở khóa học đã sở hữu từ khu vực khóa học của tôi để vào không gian phòng học và chọn bài học theo mục lục giáo trình.
  2. Đối với bài giảng thông thường, học viên xem video, đọc nội dung đa khối, làm câu hỏi ôn tập nhanh tại chỗ, tải tài liệu đính kèm và tạo ghi chú tự động bắt mốc thời gian video mà không tải lại trang.
  3. Sau khi học xong bài giảng thông thường, học viên chủ động đánh dấu hoàn thành bài học để hệ thống cập nhật tiến độ.
  4. Đối với bài kiểm tra trắc nghiệm chính thức, học viên thực hiện bài thi dưới sự kiểm soát của đồng hồ đếm ngược và nộp bài; hệ thống tiến hành chấm điểm tự động phía máy chủ và hiển thị kết quả cùng lời giải thích.
  5. Nếu điểm bài thi đạt ngưỡng quy định, hệ thống tự động đánh dấu hoàn thành bài kiểm tra và tính lại phần trăm tiến độ toàn khóa; nếu chưa đạt, học viên có thể ôn tập và làm lại bài.
  6. Khi phần trăm tiến độ đạt đủ một trăm phần trăm, hệ thống tự động cấp chứng chỉ điện tử kèm mã định danh duy nhất và mã QR xác thực công khai; học viên có thể xem, in hoặc lưu bản PDF và gửi đánh giá sao cho khóa học.

- **Quy tắc nghiệp vụ ràng buộc:**
  - Thao tác tạo ghi chú trong lúc học tự động tạm dừng trình phát video, bắt chính xác mốc giây hiện tại và hỗ trợ nhấn vào mốc thời gian để tua nhanh về đúng vị trí cũ.
  - Quá trình chấm điểm trắc nghiệm được thực hiện hoàn toàn ở phía máy chủ nhằm chống can thiệp đáp án phía trình duyệt.
  - Chứng chỉ điện tử chỉ được sinh tự động một lần duy nhất khi học viên hoàn thành toàn bộ bài học của khóa và có thể tra cứu xác thực công khai bởi bên thứ ba.
  - Chỉ học viên đã ghi danh mới được gửi hoặc cập nhật đánh giá sao và nhận xét; mỗi học viên sở hữu một bản đánh giá duy nhất cho mỗi khóa học.

#### d. Quy trình quản lý ví doanh thu và phê duyệt rút tiền

- **Phạm vi và tác nhân:** Quy trình mô tả hoạt động giảng viên theo dõi số dư doanh thu tích lũy, khai báo tài khoản ngân hàng thụ hưởng, lập yêu cầu rút tiền và nhận kết quả xử lý giải ngân từ quản trị viên. Các tác nhân tham gia gồm Giảng viên, Hệ thống LMS và Quản trị viên.

```mermaid
flowchart TD
    subgraph GV4["Giảng viên"]
        S4(["Bắt đầu"])
        P1["Cập nhật thông tin tài khoản ngân hàng thụ hưởng"]
        P2["Nhập số tiền và gửi yêu cầu rút tiền"]
        P3["Xem ảnh biên lai giải ngân"]
        P4["Xem lý do từ chối và kiểm tra số dư hoàn lại"]
    end

    subgraph SYS4["Hệ thống LMS"]
        D7{"Đủ tối thiểu 500.000 đồng và trong số dư"}
        Q1["Tạo yêu cầu chờ duyệt và trừ số dư ví ngay lập tức"]
        Q2["Cập nhật đã giải ngân và lưu ảnh biên lai"]
        Q3["Cập nhật từ chối, lưu lý do và tự động hoàn tiền về ví"]
        E4(["Kết thúc"])
    end

    subgraph AD4["Quản trị viên"]
        R1["Kiểm tra yêu cầu và đối chiếu tài khoản ngân hàng"]
        D8{"Quyết định xử lý"}
        R2["Chuyển khoản thực tế và tải ảnh biên lai xác nhận"]
        R3["Nhập lý do từ chối yêu cầu"]
    end

    S4 --> P1 --> P2 --> D7
    D7 -- Không hợp lệ --> P2
    D7 -- Hợp lệ --> Q1 --> R1 --> D8
    D8 -- Phê duyệt --> R2 --> Q2 --> P3 --> E4
    D8 -- Từ chối --> R3 --> Q3 --> P4 --> E4
```

*Hình 2-8: Lưu đồ quy trình quản lý ví doanh thu và phê duyệt rút tiền.*

- **Diễn giải các bước thực hiện:**
  1. Giảng viên truy cập khu vực ví doanh thu để theo dõi số dư khả dụng tích lũy từ các đơn hàng và cập nhật thông tin tài khoản ngân hàng thụ hưởng.
  2. Giảng viên nhập số tiền cần rút và gửi yêu cầu rút tiền lên hệ thống.
  3. Hệ thống kiểm tra hạn mức tối thiểu và đối chiếu số dư khả dụng hiện có; nếu không đạt điều kiện sẽ từ chối tiếp nhận và yêu cầu nhập lại.
  4. Khi hợp lệ, hệ thống khởi tạo yêu cầu rút tiền ở trạng thái chờ duyệt đồng thời trừ ngay số tiền tương ứng khỏi số dư khả dụng của giảng viên để tạm giữ.
  5. Quản trị viên kiểm tra danh sách yêu cầu rút tiền đang chờ, đối chiếu thông tin ngân hàng thụ hưởng và số tiền cần chi trả.
  6. Nếu phê duyệt, quản trị viên thực hiện chuyển khoản thực tế và tải ảnh biên lai xác nhận để hoàn tất giải ngân cho giảng viên tra cứu. Nếu từ chối, quản trị viên nhập lý do cụ thể để hệ thống tự động hoàn lại toàn bộ số tiền đã tạm giữ về ví khả dụng của giảng viên.

- **Quy tắc nghiệp vụ ràng buộc:**
  - Giảng viên bắt buộc phải hoàn thiện thông tin ngân hàng thụ hưởng hợp lệ trước khi tạo yêu cầu rút tiền.
  - Số tiền yêu cầu rút phải đạt tối thiểu năm trăm nghìn đồng và không vượt quá số dư ví khả dụng tại thời điểm gửi lệnh.
  - Số dư ví được trừ nguyên tử ngay khi lập yêu cầu rút tiền nhằm ngăn chặn gửi nhiều lệnh rút trùng lặp vượt quá số dư thực tế.
  - Phê duyệt giải ngân bắt buộc đính kèm ảnh biên lai chuyển khoản để đối soát minh bạch; từ chối yêu cầu bắt buộc ghi nhận lý do và tự động hoàn ví nguyên tử.

### 2.3.2 Sơ đồ phân rã chức năng

Để khái quát cấu trúc chức năng của hệ thống LMS một cách trực quan và cân đối trên khổ giấy trình bày, đề tài xây dựng sơ đồ phân rã chức năng gồm ba cấp. Cấp cao nhất đại diện cho toàn bộ hệ thống; cấp thứ hai phân chia thành năm phân hệ nghiệp vụ chính; và cấp thứ ba chi tiết hóa thành hai mươi hai nhóm chức năng quản lý và xử lý cốt lõi tương ứng với hoạt động của các tác nhân.

- **1. Phân hệ Xác thực và Người dùng:** Gồm đăng ký và xác thực tài khoản độc lập cho Học viên và Giảng viên, quản lý hồ sơ Học viên, quản lý hồ sơ Giảng viên và quản trị trạng thái tài khoản người dùng.
- **2. Phân hệ Khám phá và Thương mại:** Gồm khám phá và xem thử khóa học, quản lý cây danh mục đào tạo đa cấp, quản lý mã giảm giá, xử lý giỏ hàng cùng thanh toán qua cổng VNPAY, và tra cứu đối soát đơn hàng.
- **3. Phân hệ Biên soạn và Kiểm duyệt Khóa học:** Gồm quản lý thông tin và định giá khóa học, biên soạn giáo trình đa khối kèm tài liệu đính kèm, quản lý đề thi trắc nghiệm chính thức, và quy trình gửi duyệt, thẩm định, phê duyệt hoặc từ chối xuất bản khóa học.
- **4. Phân hệ Học tập, Đánh giá và Chứng chỉ:** Gồm học tập trực tuyến và theo dõi tiến độ, quản lý ghi chú tự động theo mốc thời gian video, làm bài kiểm tra trắc nghiệm chấm điểm tự động, cấp và tra cứu xác thực chứng chỉ điện tử, cùng đánh giá sao và phản hồi khóa học.
- **5. Phân hệ Thống kê và Tài chính:** Gồm thống kê hiệu suất giảng dạy và tiến độ học viên, quản lý ví doanh thu và yêu cầu rút tiền của giảng viên, phê duyệt giải ngân hoặc hoàn ví ở phía quản trị viên, và bảng thống kê báo cáo doanh thu toàn sàn.

```mermaid
flowchart LR
    SYS["HỆ THỐNG QUẢN LÝ HỌC TẬP TRỰC TUYẾN LMS"]

    SYS --> F1["1. Xác thực và Người dùng"]
    F1 --> F11["1.1. Đăng ký và Xác thực tài khoản"]
    F1 --> F12["1.2. Quản lý hồ sơ Học viên"]
    F1 --> F13["1.3. Quản lý hồ sơ Giảng viên"]
    F1 --> F14["1.4. Quản trị tài khoản Người dùng"]

    SYS --> F2["2. Khám phá và Thương mại"]
    F2 --> F21["2.1. Khám phá và xem khóa học"]
    F2 --> F22["2.2. Quản lý danh mục đào tạo"]
    F2 --> F23["2.3. Quản lý mã giảm giá"]
    F2 --> F24["2.4. Giỏ hàng và Thanh toán VNPAY"]
    F2 --> F25["2.5. Tra cứu và đối soát đơn hàng"]

    SYS --> F3["3. Biên soạn và Kiểm duyệt Khóa học"]
    F3 --> F31["3.1. Quản lý thông tin khóa học"]
    F3 --> F32["3.2. Soạn giáo trình và bài giảng đa khối"]
    F3 --> F33["3.3. Quản lý đề thi trắc nghiệm chính thức"]
    F3 --> F34["3.4. Kiểm duyệt và xuất bản khóa học"]

    SYS --> F4["4. Học tập, Đánh giá và Chứng chỉ"]
    F4 --> F41["4.1. Học tập trực tuyến và tiến độ"]
    F4 --> F42["4.2. Quản lý ghi chú theo mốc thời gian"]
    F4 --> F43["4.3. Làm bài kiểm tra trắc nghiệm"]
    F4 --> F44["4.4. Chứng chỉ điện tử và xác thực"]
    F4 --> F45["4.5. Đánh giá và phản hồi khóa học"]

    SYS --> F5["5. Thống kê và Tài chính"]
    F5 --> F51["5.1. Thống kê hiệu suất giảng dạy"]
    F5 --> F52["5.2. Quản lý ví doanh thu và rút tiền"]
    F5 --> F53["5.3. Phê duyệt yêu cầu rút tiền"]
    F5 --> F54["5.4. Thống kê và báo cáo toàn sàn"]
```

*Hình 2-9: Sơ đồ phân rã chức năng hệ thống LMS.*

### 2.3.3 Sơ đồ Use Case tổng quát

Trên cơ sở cấu trúc năm phân hệ và hai mươi hai nhóm chức năng ở sơ đồ phân rã chức năng tại Hình 2-9, đề tài xây dựng sơ đồ Use Case tổng quát nhằm mô hình hóa sự tương tác giữa các tác nhân với mười bảy ca sử dụng cốt lõi của hệ thống LMS.

#### a. Mô tả các tác nhân của hệ thống

Hệ thống xác định bốn tác nhân con người chính và một tác nhân hệ thống phụ như sau:

- **Khách vãng lai:** Là người dùng chưa đăng nhập vào hệ thống. Tác nhân này có thể duyệt thông tin, tìm kiếm, lọc và xem thử các bài học miễn phí của khóa học đã xuất bản, thực hiện tra cứu xác thực chứng chỉ công khai và đăng ký tài khoản mới theo vai trò mong muốn.
- **Học viên:** Là người học đã đăng ký và đăng nhập tài khoản học viên độc lập. Tác nhân này tham gia khám phá khóa học, quản lý hồ sơ cá nhân, thực hiện mua và thanh toán khóa học qua cổng VNPAY, học bài giảng đa khối kèm ghi chú theo mốc thời gian, làm bài kiểm tra trắc nghiệm, nhận chứng chỉ điện tử và gửi đánh giá khóa học. Học viên là vai trò độc lập hoàn toàn với giảng viên và hệ thống không áp dụng cơ chế tự nâng cấp từ tài khoản học viên sang tài khoản giảng viên.
- **Giảng viên:** Là người biên soạn nội dung và giảng dạy đã đăng ký tài khoản giảng viên riêng biệt. Tác nhân này quản lý hồ sơ chuyên môn, xây dựng thông tin khóa học, soạn giáo trình đa khối kèm tài liệu và đề thi trắc nghiệm, gửi yêu cầu kiểm duyệt xuất bản, theo dõi tiến độ học viên, phản hồi đánh giá, quản lý ví doanh thu và gửi yêu cầu rút tiền. Vai trò giảng viên tách biệt hoàn toàn với học viên để đảm bảo phân quyền nghiệp vụ và minh bạch tài chính.
- **Quản trị viên:** Là người điều hành và chịu trách nhiệm giám sát toàn bộ hoạt động trên sàn học tập trực tuyến. Tác nhân này thực hiện thẩm định và phê duyệt hoặc từ chối khóa học, quản lý cây danh mục đào tạo và mã giảm giá, quản trị trạng thái tài khoản người dùng, đối soát đơn hàng, xử lý duyệt hoặc từ chối yêu cầu rút tiền và theo dõi hệ thống báo cáo thống kê toàn sàn.
- **Cổng thanh toán VNPAY:** Là tác nhân hệ thống phụ bên ngoài tham gia vào nghiệp vụ thanh toán khóa học có phí. Tác nhân này tiếp nhận yêu cầu thanh toán trực tuyến từ hệ thống LMS, xử lý giao dịch qua ngân hàng nội địa hoặc mã QR của người học và trả về kết quả kèm thông tin xác thực chữ ký số để hệ thống hoàn tất ghi danh.

#### b. Sơ đồ Use Case tổng quát

```mermaid
flowchart LR
    GUEST["Khách vãng lai"]
    STUDENT["Học viên"]
    INSTRUCTOR["Giảng viên"]
    ADMIN["Quản trị viên"]
    VNPAY["Cổng thanh toán VNPAY"]

    subgraph LMS["Hệ thống LMS"]
        UC01(["UC01. Đăng ký tài khoản"])
        UC02(["UC02. Khám phá và xem thử khóa học"])
        UC03(["UC03. Xác thực chứng chỉ công khai"])
        UC04(["UC04. Đăng nhập và đăng xuất"])
        UC05(["UC05. Quản lý hồ sơ và lịch sử đơn hàng"])
        UC06(["UC06. Quản lý giỏ hàng và thanh toán"])
        UC07(["UC07. Học tập trực tuyến và quản lý ghi chú"])
        UC08(["UC08. Làm bài kiểm tra trắc nghiệm"])
        UC09(["UC09. Nhận chứng chỉ và đánh giá khóa học"])
        UC10(["UC10. Quản lý hồ sơ giảng viên"])
        UC11(["UC11. Quản lý khóa học và soạn giáo trình"])
        UC12(["UC12. Theo dõi học viên và phản hồi đánh giá"])
        UC13(["UC13. Quản lý ví doanh thu và yêu cầu rút tiền"])
        UC14(["UC14. Kiểm duyệt và xuất bản khóa học"])
        UC15(["UC15. Quản lý danh mục và mã giảm giá"])
        UC16(["UC16. Quản trị tài khoản người dùng"])
        UC17(["UC17. Đối soát tài chính, duyệt rút tiền và thống kê"])
    end

    GUEST --- UC01
    GUEST --- UC02
    GUEST --- UC03

    STUDENT --- UC02
    STUDENT --- UC03
    STUDENT --- UC04
    STUDENT --- UC05
    STUDENT --- UC06
    STUDENT --- UC07
    STUDENT --- UC08
    STUDENT --- UC09

    INSTRUCTOR --- UC04
    INSTRUCTOR --- UC10
    INSTRUCTOR --- UC11
    INSTRUCTOR --- UC12
    INSTRUCTOR --- UC13

    ADMIN --- UC04
    ADMIN --- UC14
    ADMIN --- UC15
    ADMIN --- UC16
    ADMIN --- UC17

    UC06 --- VNPAY
```

*Hình 2-10: Sơ đồ Use Case tổng quát hệ thống LMS.*

#### c. Mô tả tóm tắt các Use Case tổng quát

Bảng dưới đây tổng hợp mục đích nghiệp vụ của mười bảy ca sử dụng tổng quát, đóng vai trò làm khung định hướng cho việc đặc tả chi tiết, xây dựng sơ đồ hoạt động và sơ đồ tuần tự ở Chương 3.

| Mã UC | Tên Use Case | Tác nhân thực hiện | Mô tả tóm tắt mục đích nghiệp vụ |
| :-: | :--- | :--- | :--- |
| **UC01** | Đăng ký tài khoản | Khách vãng lai | Cho phép người dùng mới tạo tài khoản Học viên hoặc tài khoản Giảng viên độc lập với thông tin cá nhân hợp lệ để tham gia hệ thống. |
| **UC02** | Khám phá và xem thử khóa học | Khách vãng lai, Học viên | Cho phép xem trang chủ cùng khóa học nổi bật, tìm kiếm, lọc đa tiêu chí, sắp xếp, xem chi tiết khóa học, video giới thiệu và học thử các bài học miễn phí. |
| **UC03** | Xác thực chứng chỉ công khai | Khách vãng lai, Học viên | Cho phép người học hoặc đơn vị thứ ba tra cứu và xác minh tính hợp lệ của chứng chỉ điện tử thông qua mã xác thực công khai. |
| **UC04** | Đăng nhập và đăng xuất | Học viên, Giảng viên, Quản trị viên | Cho phép người dùng xác thực danh tính, được điều hướng vào không gian làm việc đúng theo vai trò và đăng xuất an toàn khỏi phiên làm việc. |
| **UC05** | Quản lý hồ sơ và lịch sử đơn hàng | Học viên | Cho phép học viên xem, cập nhật thông tin cá nhân cùng ảnh đại diện, đổi mật khẩu và tra cứu lịch sử các đơn hàng đã mua. |
| **UC06** | Quản lý giỏ hàng và thanh toán | Học viên, Cổng thanh toán VNPAY | Cho phép thêm hoặc xóa khóa học trong giỏ hàng, mua ngay, áp dụng hoặc gỡ mã giảm giá, ghi danh tức thì khóa học miễn phí, khởi tạo thanh toán qua VNPAY và tự động xác thực giao dịch, ghi danh cùng phân chia doanh thu. |
| **UC07** | Học tập trực tuyến và quản lý ghi chú | Học viên | Cho phép xem và lọc khóa học đã ghi danh, học bài giảng đa khối kèm ôn tập nhanh, tải tài liệu đính kèm, đánh dấu hoặc hủy hoàn thành bài học, tạo ghi chú tự động dừng video theo mốc giây, tua video tới ghi chú và xóa ghi chú. |
| **UC08** | Làm bài kiểm tra trắc nghiệm | Học viên | Cho phép thực hiện bài thi trắc nghiệm chính thức với đồng hồ đếm ngược, nộp bài để hệ thống chấm điểm tự động phía máy chủ và xem kết quả, lời giải thích cùng lịch sử làm bài. |
| **UC09** | Nhận chứng chỉ và đánh giá khóa học | Học viên | Cho phép nhận chứng chỉ điện tử tự động khi hoàn thành đủ điều kiện khóa học, xem, in hoặc lưu bản PDF có mã QR, đồng thời gửi hoặc cập nhật đánh giá sao cùng nhận xét. |
| **UC10** | Quản lý hồ sơ giảng viên | Giảng viên | Cho phép giảng viên xem thông tin hồ sơ, cập nhật nội dung giới thiệu chuyên môn cùng ảnh đại diện và thực hiện đổi mật khẩu tài khoản. |
| **UC11** | Quản lý khóa học và soạn giáo trình | Giảng viên | Cho phép quản lý thông tin cùng định giá khóa học, xóa khóa học chưa có học viên, quản lý chương và bài học, soạn bài giảng đa khối kèm ôn tập nhanh, tải ảnh và tài liệu hoặc gắn liên kết ngoài, bật tắt học thử miễn phí, xem trước phòng học, xây dựng đề thi trắc nghiệm và gửi yêu cầu phê duyệt khóa học. |
| **UC12** | Theo dõi học viên và phản hồi đánh giá | Giảng viên | Cho phép xem chỉ số tổng quan khóa học và doanh thu giảng dạy, tìm kiếm, lọc và theo dõi tiến độ từng học viên, xem lọc đánh giá theo số sao và phản hồi công khai nhận xét của học viên. |
| **UC13** | Quản lý ví doanh thu và yêu cầu rút tiền | Giảng viên | Cho phép theo dõi số dư ví khả dụng và lịch sử giao dịch rút tiền, cập nhật tài khoản ngân hàng thụ hưởng, lập yêu cầu rút tiền và xem ảnh biên lai giải ngân. |
| **UC14** | Kiểm duyệt và xuất bản khóa học | Quản trị viên | Cho phép xem danh sách và lọc khóa học chờ duyệt, thẩm định nội dung chi tiết, xem trước giao diện phòng học, phê duyệt xuất bản hoặc từ chối khóa học kèm lý do cụ thể. |
| **UC15** | Quản lý danh mục và mã giảm giá | Quản trị viên | Cho phép xem, thêm mới, cập nhật và xóa cây danh mục đào tạo đa cấp cũng như thực hiện xem, lọc, thêm mới, cập nhật và xóa các mã giảm giá toàn sàn. |
| **UC16** | Quản trị tài khoản người dùng | Quản trị viên | Cho phép xem danh sách, tìm kiếm và lọc người dùng, theo dõi chi tiết hoạt động của từng tài khoản và thực hiện khóa hoặc mở khóa tài khoản khi cần thiết. |
| **UC17** | Đối soát tài chính, duyệt rút tiền và thống kê | Quản trị viên | Cho phép tìm kiếm, lọc đơn hàng để đối soát doanh thu, xử lý yêu cầu rút tiền theo hướng phê duyệt kèm ảnh biên lai hoặc từ chối kèm lý do và hoàn ví, đồng thời theo dõi bảng thống kê doanh thu, lợi nhuận, biểu đồ theo tháng, phân bổ danh mục, khóa chờ duyệt mới nhất và khóa bán chạy. |

*Bảng 2-2: Mô tả sơ lược các Use Case tổng quát của hệ thống LMS.*
