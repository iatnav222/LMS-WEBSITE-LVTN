# Chương 3. THIẾT KẾ HỆ THỐNG

## 3.1 MÔ HÌNH DỮ LIỆU

Cơ sở dữ liệu của hệ thống LMS được thiết kế nhằm phục vụ đồng bộ chu trình vận hành khép kín của một nền tảng học tập và thương mại khóa học trực tuyến, bao gồm quản lý người dùng đa vai trò, phân cấp nội dung đào tạo đa phương tiện, kiểm tra trắc nghiệm, theo dõi tiến độ học tập, cấp chứng chỉ điện tử, xử lý giao dịch qua cổng thanh toán VNPAY và đối soát tài chính minh bạch. Toàn bộ thiết kế dữ liệu được xây dựng tuần tự qua ba mức: mức ý niệm, mức luận lý và mức vật lý kèm từ điển dữ liệu chi tiết cho hai mươi mốt bảng thực thể chuẩn hóa.

### 3.1.1 Mô hình dữ liệu mức ý niệm

Mô hình dữ liệu mức ý niệm tập trung xác định các thực thể nghiệp vụ cốt lõi, ý nghĩa lưu trữ và mối quan hệ ngữ nghĩa giữa các thực thể mà chưa phụ thuộc vào hệ quản trị cơ sở dữ liệu cụ thể.

#### a. Danh sách các thực thể nghiệp vụ cốt lõi

Hệ thống tổ chức dữ liệu xoay quanh mười sáu nhóm thực thể nghiệp vụ trừu tượng sau:

1. **Người dùng:** Đại diện cho mọi đối tượng truy cập và tương tác với hệ thống gồm học viên, giảng viên và quản trị viên.
2. **Hồ sơ giảng viên:** Mở rộng thông tin chuyên môn, số dư ví doanh thu khả dụng và thông tin tài khoản ngân hàng thụ hưởng dành riêng cho vai trò giảng viên.
3. **Danh mục:** Phân loại khóa học theo từng chuyên ngành đào tạo theo cấu trúc phân cấp cha và con nhiều tầng.
4. **Khóa học:** Sản phẩm đào tạo trung tâm chứa thông tin giới thiệu, mức giá, hình ảnh đại diện, video giới thiệu và trạng thái kiểm duyệt xuất bản.
5. **Chương học:** Đơn vị phân đoạn nội dung cấp một giúp tổ chức giáo trình khóa học theo từng chủ đề mạch lạc.
6. **Bài học:** Đơn vị học tập cấp hai nằm trong từng chương, bao gồm bài giảng video, bài giảng đa khối hoặc bài kiểm tra trắc nghiệm.
7. **Nội dung chi tiết bài học:** Chuyên biệt hóa phần lưu trữ thông số video, nội dung bài giảng đa khối kèm tài liệu đính kèm và cấu hình bài kiểm tra trắc nghiệm.
8. **Câu hỏi và đáp án:** Ngân hàng câu hỏi trắc nghiệm, lời giải thích và các phương án lựa chọn đi kèm từng bài kiểm tra.
9. **Lượt nộp bài kiểm tra:** Ghi nhận điểm số, trạng thái đạt hay chưa đạt và thời điểm nộp bài của học viên ở mỗi lần làm bài thi.
10. **Mã giảm giá:** Chính sách khuyến mãi theo tỷ lệ phần trăm hoặc số tiền cố định áp dụng để chiết khấu giá trị đơn hàng.
11. **Đơn hàng và chi tiết đơn hàng:** Lưu trữ thông tin giao dịch mua khóa học, phương thức thanh toán, trạng thái đối soát và đơn giá thực tế tại thời điểm giao dịch.
12. **Ghi danh:** Thể hiện quyền sở hữu hợp lệ và mốc thời gian hoàn thành khóa học của học viên.
13. **Tiến độ bài học:** Ghi nhận trạng thái hoàn thành của từng học viên đối với từng bài học nhằm tính toán phần trăm tiến độ toàn khóa.
14. **Ghi chú bài học:** Lưu nội dung ghi chú cá nhân của học viên gắn liền với mốc thời gian cụ thể trên trình phát video.
15. **Chứng chỉ điện tử:** Văn bằng số cấp tự động khi học viên hoàn thành khóa học, đi kèm mã định danh duy nhất phục vụ quét mã QR xác thực công khai.
16. **Yêu cầu rút tiền và đánh giá khóa học:** Lưu vết các đề nghị giải ngân doanh thu của giảng viên kèm chứng từ chuyển khoản, đồng thời ghi nhận xếp hạng sao, nhận xét của học viên và phản hồi công khai từ giảng viên.

#### b. Phân tích bản số mối quan hệ giữa các thực thể

Để dễ dàng đối chiếu trực tiếp với sơ đồ thực thể mối quan hệ mức ý niệm, toàn bộ hai mươi tám mối quan hệ nhị phân giữa các thực thể nghiệp vụ của hệ thống LMS được tổng hợp trong bảng dưới đây.

| STT | Thực thể A | Bản số | Thực thể B | Ý nghĩa mối quan hệ |
| :-: | :--- | :---: | :--- | :--- |
| 1 | Người dùng | 1 — 0..1 | Hồ sơ giảng viên | Mỗi tài khoản giảng viên có duy nhất một hồ sơ chuyên môn và ví doanh thu; học viên và quản trị viên không có. |
| 2 | Danh mục | 0..1 — 0..n | Danh mục | Quan hệ phản thân biểu diễn cây danh mục cha và con; danh mục gốc không có danh mục cha. |
| 3 | Danh mục | 1 — 0..n | Khóa học | Một danh mục phân loại nhiều khóa học; mỗi khóa học thuộc đúng một danh mục chính. |
| 4 | Người dùng vai trò giảng viên | 1 — 0..n | Khóa học | Một giảng viên biên soạn nhiều khóa học; mỗi khóa học do một giảng viên phụ trách. |
| 5 | Khóa học | 1 — 1..n | Chương học | Một khóa học chia thành một hoặc nhiều chương học theo lộ trình đào tạo. |
| 6 | Chương học | 1 — 1..n | Bài học | Một chương học chứa một hoặc nhiều bài học nối tiếp nhau. |
| 7 | Bài học | 1 — 0..1 | Video bài học | Chuyên biệt hóa lưu đường dẫn và thời lượng đối với bài học có video. |
| 8 | Bài học | 1 — 0..1 | Nội dung đa khối | Chuyên biệt hóa lưu nội dung bài viết, khối học liệu và tài liệu đính kèm. |
| 9 | Bài học | 1 — 0..1 | Bài kiểm tra | Chuyên biệt hóa lưu quy chế đề thi đối với bài học dạng trắc nghiệm. |
| 10 | Bài kiểm tra | 1 — 1..n | Câu hỏi trắc nghiệm | Mỗi bài kiểm tra gồm một hoặc nhiều câu hỏi thuộc ngân hàng đề. |
| 11 | Câu hỏi trắc nghiệm | 1 — 2..n | Đáp án lựa chọn | Mỗi câu hỏi sở hữu từ hai phương án lựa chọn trở lên. |
| 12 | Người dùng vai trò học viên | 1 — 0..n | Lượt nộp bài kiểm tra | Một học viên thực hiện nhiều lượt làm bài thi và lưu lịch sử điểm số. |
| 13 | Bài kiểm tra | 1 — 0..n | Lượt nộp bài kiểm tra | Một bài kiểm tra ghi nhận nhiều lượt nộp bài từ các học viên. |
| 14 | Mã giảm giá | 0..1 — 0..n | Đơn hàng | Một mã giảm giá áp dụng được cho nhiều đơn hàng; mỗi đơn hàng dùng tối đa một mã. |
| 15 | Người dùng vai trò học viên | 1 — 0..n | Đơn hàng | Một học viên có thể khởi tạo nhiều đơn hàng mua khóa học. |
| 16 | Đơn hàng | 1 — 1..n | Chi tiết đơn hàng | Mỗi đơn hàng gồm một hoặc nhiều dòng chi tiết tương ứng các khóa học đã chọn. |
| 17 | Khóa học | 1 — 0..n | Chi tiết đơn hàng | Một khóa học có thể xuất hiện trong nhiều chi tiết đơn hàng khác nhau. |
| 18 | Người dùng vai trò học viên | 1 — 0..n | Ghi danh | Một học viên có thể ghi danh sở hữu nhiều khóa học. |
| 19 | Khóa học | 1 — 0..n | Ghi danh | Một khóa học có thể có nhiều học viên ghi danh tham gia. |
| 20 | Người dùng vai trò học viên | 1 — 0..n | Tiến độ bài học | Một học viên lưu trạng thái hoàn thành cho nhiều bài học khác nhau. |
| 21 | Bài học | 1 — 0..n | Tiến độ bài học | Một bài học được theo dõi tiến độ bởi nhiều học viên. |
| 22 | Người dùng vai trò học viên | 1 — 0..n | Ghi chú bài học | Một học viên tạo nhiều ghi chú tại các mốc thời gian khác nhau. |
| 23 | Bài học | 1 — 0..n | Ghi chú bài học | Một bài học có thể chứa nhiều ghi chú từ nhiều học viên. |
| 24 | Người dùng vai trò học viên | 1 — 0..n | Chứng chỉ điện tử | Một học viên nhận nhiều chứng chỉ tương ứng các khóa đã hoàn thành. |
| 25 | Khóa học | 1 — 0..n | Chứng chỉ điện tử | Một khóa học cấp nhiều chứng chỉ cho học viên hoàn thành toàn bộ lộ trình. |
| 26 | Người dùng vai trò giảng viên | 1 — 0..n | Yêu cầu rút tiền | Một giảng viên có thể gửi nhiều yêu cầu giải ngân theo từng đợt doanh thu. |
| 27 | Người dùng vai trò học viên | 1 — 0..n | Đánh giá khóa học | Một học viên có thể đánh giá nhiều khóa học đã ghi danh. |
| 28 | Khóa học | 1 — 0..n | Đánh giá khóa học | Một khóa học nhận nhiều xếp hạng sao và nhận xét từ cộng đồng người học. |

*Bảng 3-1: Tổng hợp bản số mối quan hệ giữa các thực thể mức ý niệm.*

#### c. Sơ đồ mô hình dữ liệu mức ý niệm

*[Chèn hình sơ đồ thực thể mối quan hệ mức ý niệm tại đây]*

*Hình 3-1: Sơ đồ thực thể mối quan hệ mức ý niệm của hệ thống LMS.*

---

### 3.1.2 Mô hình dữ liệu mức luận lý

Ở mức luận lý, các thực thể ý niệm được chuyển đổi thành lược đồ hai mươi mốt bảng quan hệ kèm khóa chính, khóa ngoại và ràng buộc toàn vẹn. Ba bảng tóm tắt dưới đây trình bày gọn kết quả chuẩn hóa, cách tách bảng trung gian và quy tắc xử lý khóa ngoại khi xóa dữ liệu.

#### a. Chuẩn hóa dữ liệu đạt dạng chuẩn ba

| Dạng chuẩn | Tiêu chí đạt được | Minh họa cụ thể trong hệ thống |
| :-: | :--- | :--- |
| **1NF** | Mọi thuộc tính truy vấn nghiệp vụ đều mang giá trị nguyên tố, không lặp nhóm. | Đáp án tách từng dòng ở *quiz_answers*; khóa học trong đơn tách ở *order_items*. Riêng *lesson_articles.content* lưu JSON hiển thị nội dung đa khối và tài liệu đính kèm. |
| **2NF** | Đạt 1NF và mọi thuộc tính không khóa phụ thuộc toàn phần vào khóa chính hoặc khóa ứng viên. | Cột *price* của *order_items* phụ thuộc đồng thời *order_id* và *course_id*; cờ *is_completed* của *lesson_progress* phụ thuộc đồng thời *user_id* và *lesson_id*. |
| **3NF** | Đạt 2NF và loại bỏ hoàn toàn phụ thuộc bắc cầu giữa các thuộc tính không khóa. | Bảng *lessons* chỉ lưu *chapter_id*, không lưu *course_id*; *order_items* không sao chép tên khóa học hay giảng viên; ví doanh thu tách sang *instructor_profiles*. |

*Bảng 3-2: Tổng hợp biện luận chuẩn hóa dữ liệu đạt dạng chuẩn ba.*

#### b. Các bảng trung gian cho quan hệ nhiều với nhiều

| Quan hệ nhiều với nhiều | Bảng trung gian | Cặp khóa ngoại | Ràng buộc duy nhất | Mục đích lưu trữ |
| :--- | :--- | :--- | :---: | :--- |
| Người dùng — Khóa học | *enrollments* | *user_id*, *course_id* | Có | Quyền sở hữu khóa học và mốc hoàn thành. |
| Đơn hàng — Khóa học | *order_items* | *order_id*, *course_id* | Không | Chốt đơn giá từng khóa tại thời điểm giao dịch. |
| Người dùng — Bài học | *lesson_progress* | *user_id*, *lesson_id* | Có | Trạng thái hoàn thành từng bài của học viên. |
| Người dùng — Bài học | *lesson_notes* | *user_id*, *lesson_id* | Không | Nhiều ghi chú theo mốc giây trong cùng bài học. |
| Người dùng — Khóa học | *certificates* | *user_id*, *course_id* | Theo *certificate_code* | Chứng chỉ điện tử gắn mã xác thực công khai. |
| Người dùng — Khóa học | *course_reviews* | *user_id*, *course_id* | Có | Xếp hạng sao, nhận xét và phản hồi giảng viên. |
| Người dùng — Bài kiểm tra | *quiz_submissions* | *user_id*, *quiz_id* | Không | Lịch sử các lần làm bài thi và điểm số. |

*Bảng 3-3: Các bảng trung gian giải quyết quan hệ nhiều với nhiều.*

#### c. Quy tắc toàn vẹn tham chiếu khi xóa dữ liệu

| Quy tắc xóa | Khóa ngoại áp dụng | Ý nghĩa bảo toàn dữ liệu |
| :--- | :--- | :--- |
| **Chặn xóa nghiêm ngặt**<br>*ON DELETE RESTRICT* | *courses.category_id*, *courses.instructor_id*, *orders.user_id*, *order_items.course_id*, *instructor_payouts.instructor_id* | Bảo vệ lịch sử đơn hàng, doanh thu và lệnh rút tiền; tránh mất dấu vết đối soát tài chính. |
| **Đặt giá trị rỗng**<br>*ON DELETE SET NULL* | *orders.coupon_id*, *categories.parent_id* | Xóa mã giảm giá vẫn giữ nguyên tiền hóa đơn; xóa danh mục cha sẽ đưa danh mục con về cấp gốc. |
| **Xóa dây chuyền**<br>*ON DELETE CASCADE* | *instructor_profiles*, *chapters*, *lessons*, *lesson_videos*, *lesson_articles*, *quizzes*, *quiz_questions*, *quiz_answers*, *quiz_submissions*, *enrollments*, *lesson_progress*, *lesson_notes*, *certificates*, *order_items.order_id*, *course_reviews* | Tự động dọn dữ liệu phụ thuộc khi xóa bản ghi cha chưa bị ràng buộc thương mại, tránh dữ liệu mồ côi. |

*Bảng 3-4: Quy tắc toàn vẹn tham chiếu khi xóa dữ liệu.*

#### d. Sơ đồ mô hình dữ liệu mức luận lý

*[Chèn hình sơ đồ mô hình dữ liệu mức luận lý tại đây]*

*Hình 3-2: Sơ đồ mô hình dữ liệu mức luận lý của hệ thống LMS.*

---

### 3.1.3 Mô hình dữ liệu mức vật lý và Từ điển dữ liệu

Mô hình dữ liệu mức vật lý triển khai cụ thể toàn bộ hai mươi mốt bảng quan hệ trên hệ quản trị cơ sở dữ liệu MySQL phiên bản 8.0 trở lên, sử dụng bộ máy lưu trữ InnoDB và bộ mã ký tự utf8mb4 với bảng đối chiếu utf8mb4_unicode_ci.

- **Lý do chọn bộ máy lưu trữ InnoDB:** Hỗ trợ đầy đủ ràng buộc khóa ngoại ở tầng cơ sở dữ liệu, đảm bảo giao dịch nguyên tử tuân thủ chuẩn toàn vẹn khi thực hiện các nghiệp vụ nhạy cảm như xác nhận thanh toán VNPAY, ghi danh, chia doanh thu, trừ số dư khi lập lệnh rút tiền và hoàn ví khi từ chối giải ngân.
- **Lý do chọn bộ mã utf8mb4 và utf8mb4_unicode_ci:** Hỗ trợ lưu trữ chính xác toàn bộ ký tự tiếng Việt có dấu, ký tự đặc biệt trong nội dung bài giảng, đoạn mã nguồn và biểu tượng mở rộng mà không xảy ra lỗi hiển thị hay sai lệch khi tìm kiếm không phân biệt hoa thường.

*[Chèn hình sơ đồ mô hình dữ liệu mức vật lý tại đây]*

*Hình 3-3: Sơ đồ mô hình dữ liệu mức vật lý của hệ thống LMS.*

Dưới đây là từ điển dữ liệu chi tiết của toàn bộ hai mươi mốt bảng được phân chia thành sáu nhóm phân hệ chức năng. Ký hiệu trong cột Khóa bao gồm **PK** là khóa chính, **FK** là khóa ngoại và **UQ** là ràng buộc duy nhất.

#### Nhóm 1. Người dùng, phân quyền và giảng viên

Nhóm gồm hai bảng phục vụ quản lý định danh, phân quyền truy cập ba vai trò, hồ sơ chuyên môn và thông tin ví doanh thu của giảng viên.

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh duy nhất của người dùng |
| name | VARCHAR(255) | | KHÔNG | | Họ và tên hiển thị trên hệ thống |
| email | VARCHAR(255) | **UQ** | KHÔNG | | Địa chỉ email đăng nhập duy nhất |
| email_verified_at | TIMESTAMP | | CÓ | NULL | Thời điểm xác thực địa chỉ email |
| password | VARCHAR(255) | | KHÔNG | | Mật khẩu đã mã hóa một chiều an toàn |
| avatar | VARCHAR(255) | | CÓ | NULL | Đường dẫn tệp ảnh đại diện |
| role | ENUM | | KHÔNG | student | Vai trò tài khoản gồm student, instructor hoặc admin |
| status | ENUM | | KHÔNG | active | Trạng thái hoạt động gồm active hoặc banned |
| remember_token | VARCHAR(100) | | CÓ | NULL | Mã lưu phiên đăng nhập duy trì |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm khởi tạo tài khoản |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-5: Cấu trúc bảng users lưu trữ tài khoản người dùng.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh hồ sơ giảng viên |
| user_id | BIGINT UNSIGNED | **FK, UQ** | KHÔNG | | Tham chiếu users.id, xóa dây chuyền khi xóa người dùng |
| headline | VARCHAR(255) | | CÓ | NULL | Chức danh chuyên môn ngắn gọn của giảng viên |
| bio | TEXT | | CÓ | NULL | Nội dung tiểu sử và kinh nghiệm giảng dạy |
| wallet_balance | DECIMAL(15, 2) | | KHÔNG | 0.00 | Số dư doanh thu khả dụng có thể yêu cầu rút tiền |
| bank_name | VARCHAR(100) | | CÓ | NULL | Tên ngân hàng thụ hưởng thanh toán |
| bank_account_number | VARCHAR(50) | | CÓ | NULL | Số tài khoản ngân hàng thụ hưởng |
| bank_account_name | VARCHAR(100) | | CÓ | NULL | Tên chủ tài khoản ngân hàng viết hoa không dấu |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm khởi tạo hồ sơ |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-6: Cấu trúc bảng instructor_profiles lưu trữ hồ sơ và ví doanh thu giảng viên.*

#### Nhóm 2. Khóa học và nội dung đa phương tiện

Nhóm gồm sáu bảng tổ chức cây danh mục đào tạo, thông tin khóa học, phân cấp chương và bài học cùng các thành phần nội dung video và bài giảng đa khối kèm tài liệu đính kèm.

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh danh mục |
| parent_id | BIGINT UNSIGNED | **FK** | CÓ | NULL | Tham chiếu phản thân categories.id, đặt NULL khi xóa danh mục cha |
| name | VARCHAR(255) | | KHÔNG | | Tên hiển thị của danh mục đào tạo |
| slug | VARCHAR(255) | **UQ** | KHÔNG | | Chuỗi định danh thân thiện cho đường dẫn web |
| icon | VARCHAR(100) | | CÓ | NULL | Tên lớp biểu tượng minh họa danh mục |
| order | INT | | KHÔNG | 0 | Thứ tự sắp xếp hiển thị trên thanh điều hướng |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo danh mục |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-7: Cấu trúc bảng categories lưu trữ cây danh mục khóa học.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh khóa học |
| instructor_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của giảng viên, chặn xóa nghiêm ngặt |
| category_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu categories.id, chặn xóa nghiêm ngặt |
| title | VARCHAR(255) | | KHÔNG | | Tiêu đề khóa học |
| slug | VARCHAR(255) | **UQ** | KHÔNG | | Chuỗi định danh duy nhất phục vụ truy cập |
| summary | VARCHAR(500) | | CÓ | NULL | Đoạn mô tả tóm tắt hiển thị trên thẻ khóa học |
| description | LONGTEXT | | CÓ | NULL | Nội dung mô tả chi tiết mục tiêu và đối tượng khóa học |
| price | DECIMAL(12, 2) | | KHÔNG | 0.00 | Giá bán thực tế, bằng 0 tương ứng khóa học miễn phí |
| original_price | DECIMAL(12, 2) | | KHÔNG | 0.00 | Giá gốc trước ưu đãi để hiển thị đối chiếu |
| thumbnail | VARCHAR(255) | | CÓ | NULL | Đường dẫn ảnh bìa khóa học |
| promo_video_url | VARCHAR(255) | | CÓ | NULL | Đường dẫn video giới thiệu khóa học |
| level | ENUM | | KHÔNG | all | Cấp độ gồm all, beginner, intermediate hoặc advanced |
| status | ENUM | | KHÔNG | draft | Trạng thái duyệt gồm draft, pending, published hoặc rejected |
| rejection_reason | TEXT | | CÓ | NULL | Lý do chi tiết khi quản trị viên từ chối khóa học |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo khóa học |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-8: Cấu trúc bảng courses lưu trữ thông tin khóa học.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh chương học |
| course_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu courses.id, xóa dây chuyền theo khóa học |
| title | VARCHAR(255) | | KHÔNG | | Tiêu đề chương học |
| order | INT | | KHÔNG | 1 | Thứ tự sắp xếp chương trong khóa học |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo chương |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-9: Cấu trúc bảng chapters lưu trữ phân cấp chương học.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh bài học |
| chapter_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu chapters.id, xóa dây chuyền theo chương |
| title | VARCHAR(255) | | KHÔNG | | Tiêu đề bài học |
| type | ENUM | | KHÔNG | video | Loại bài học gồm video, article hoặc quiz |
| order | INT | | KHÔNG | 1 | Thứ tự sắp xếp bài học trong chương |
| is_free_preview | BOOLEAN | | KHÔNG | FALSE | Cờ cho phép xem thử miễn phí trước khi mua |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo bài học |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-10: Cấu trúc bảng lessons lưu trữ phân cấp bài học.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh bản ghi video |
| lesson_id | BIGINT UNSIGNED | **FK, UQ** | KHÔNG | | Tham chiếu lessons.id, xóa dây chuyền theo bài học |
| video_url | VARCHAR(255) | | KHÔNG | | Đường dẫn nhúng hoặc tệp video bài giảng |
| duration_seconds | INT UNSIGNED | | KHÔNG | 0 | Tổng thời lượng video tính bằng giây |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo bản ghi |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-11: Cấu trúc bảng lesson_videos lưu trữ thông số video bài giảng.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh nội dung bài giảng |
| lesson_id | BIGINT UNSIGNED | **FK, UQ** | KHÔNG | | Tham chiếu lessons.id, xóa dây chuyền theo bài học |
| content | LONGTEXT | | KHÔNG | | Nội dung HTML truyền thống hoặc cấu trúc JSON đa khối gồm video, tiêu đề, văn bản định dạng phong phú đã lọc mã độc, hình ảnh, ghi chú nhấn mạnh, mã nguồn, danh sách thu gọn, câu hỏi ôn tập nhanh và danh sách tài liệu đính kèm |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo nội dung |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-12: Cấu trúc bảng lesson_articles lưu trữ nội dung đa khối và tài liệu bài học.*

#### Nhóm 3. Đánh giá và kiểm tra trắc nghiệm

Nhóm gồm bốn bảng phục vụ cấu hình quy chế đề thi, lưu trữ ngân hàng câu hỏi kèm phương án trả lời và ghi nhận lịch sử làm bài thi của học viên.

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh bài kiểm tra |
| lesson_id | BIGINT UNSIGNED | **FK, UQ** | KHÔNG | | Tham chiếu lessons.id, xóa dây chuyền theo bài học |
| pass_percentage | TINYINT UNSIGNED | | KHÔNG | 80 | Tỷ lệ phần trăm điểm tối thiểu để đạt bài kiểm tra |
| time_limit_minutes | INT UNSIGNED | | CÓ | NULL | Giới hạn thời gian làm bài tính theo phút, NULL là không giới hạn |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo cấu hình |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-13: Cấu trúc bảng quizzes lưu trữ cấu hình bài kiểm tra trắc nghiệm.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh câu hỏi |
| quiz_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu quizzes.id, xóa dây chuyền theo bài kiểm tra |
| question_text | TEXT | | KHÔNG | | Nội dung đề bài câu hỏi trắc nghiệm |
| explanation | TEXT | | CÓ | NULL | Giải thích chi tiết hiển thị sau khi học viên nộp bài |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo câu hỏi |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-14: Cấu trúc bảng quiz_questions lưu trữ ngân hàng câu hỏi trắc nghiệm.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh đáp án |
| question_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu quiz_questions.id, xóa dây chuyền theo câu hỏi |
| answer_text | TEXT | | KHÔNG | | Nội dung phương án lựa chọn |
| is_correct | BOOLEAN | | KHÔNG | FALSE | Cờ đánh dấu đáp án đúng |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo đáp án |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-15: Cấu trúc bảng quiz_answers lưu trữ các phương án trả lời trắc nghiệm.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh lượt nộp bài |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của học viên, xóa dây chuyền |
| quiz_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu quizzes.id, xóa dây chuyền theo bài kiểm tra |
| score | TINYINT UNSIGNED | | KHÔNG | 0 | Điểm số quy đổi theo thang phần trăm từ 0 đến 100 |
| is_passed | BOOLEAN | | KHÔNG | FALSE | Kết quả chấm bài là đạt hay chưa đạt |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm nộp bài |

*Bảng 3-16: Cấu trúc bảng quiz_submissions lưu trữ lịch sử làm bài thi.*

#### Nhóm 4. Tiến độ học tập, ghi chú và chứng chỉ

Nhóm gồm bốn bảng quản lý quyền sở hữu khóa học, trạng thái hoàn thành từng bài học, ghi chú theo mốc thời gian video và chứng chỉ điện tử gắn mã xác thực công khai.

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh bản ghi ghi danh |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của học viên, xóa dây chuyền |
| course_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu courses.id, xóa dây chuyền |
| enrolled_at | TIMESTAMP | | KHÔNG | CURRENT_TIMESTAMP | Thời điểm học viên bắt đầu sở hữu khóa học |
| completed_at | TIMESTAMP | | CÓ | NULL | Thời điểm hoàn thành toàn bộ bài học trong khóa |
| Ràng buộc duy nhất | | **UQ** | | user_id, course_id | Bảo đảm một học viên chỉ ghi danh một lần mỗi khóa học |

*Bảng 3-17: Cấu trúc bảng enrollments lưu trữ quyền sở hữu khóa học.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh bản ghi tiến độ |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của học viên, xóa dây chuyền |
| lesson_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu lessons.id, xóa dây chuyền theo bài học |
| is_completed | BOOLEAN | | KHÔNG | FALSE | Trạng thái hoàn thành bài học do học viên đánh dấu hoặc tự bật khi đạt bài thi |
| last_watch_second | INT UNSIGNED | | KHÔNG | 0 | Cột dự phòng cho định hướng tự động phát tiếp video sau này |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật tiến độ gần nhất |
| Ràng buộc duy nhất | | **UQ** | | user_id, lesson_id | Chỉ tồn tại một bản ghi tiến độ cho mỗi cặp học viên và bài học |

*Bảng 3-18: Cấu trúc bảng lesson_progress lưu trữ tiến độ học tập.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh ghi chú |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của học viên, xóa dây chuyền |
| lesson_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu lessons.id, xóa dây chuyền theo bài học |
| timestamp_second | INT UNSIGNED | | KHÔNG | 0 | Mốc thời gian trong video tính bằng giây tại lúc tạo ghi chú |
| content | TEXT | | KHÔNG | | Nội dung ghi chú của học viên |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo ghi chú |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật gần nhất |

*Bảng 3-19: Cấu trúc bảng lesson_notes lưu trữ ghi chú video theo mốc thời gian.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh chứng chỉ |
| certificate_code | VARCHAR(50) | **UQ** | KHÔNG | | Mã chứng chỉ duy nhất dùng tạo mã QR và tra cứu xác thực công khai |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của học viên, xóa dây chuyền |
| course_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu courses.id, xóa dây chuyền |
| pdf_path | VARCHAR(255) | | CÓ | NULL | Đường dẫn tệp PDF chứng chỉ nếu lưu trữ sẵn |
| issued_at | TIMESTAMP | | KHÔNG | CURRENT_TIMESTAMP | Thời điểm cấp chứng chỉ |

*Bảng 3-20: Cấu trúc bảng certificates lưu trữ chứng chỉ điện tử.*

#### Nhóm 5. Thương mại, đơn hàng và tài chính

Nhóm gồm bốn bảng phục vụ chính sách mã giảm giá, lưu vết hóa đơn thanh toán qua cổng VNPAY, chi tiết giá mua từng khóa học và quy trình yêu cầu rút tiền của giảng viên.

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh mã giảm giá |
| code | VARCHAR(50) | **UQ** | KHÔNG | | Mã khuyến mãi duy nhất người dùng nhập tại giỏ hàng |
| discount_type | ENUM | | KHÔNG | percentage | Hình thức giảm giá gồm percentage hoặc fixed |
| discount_value | DECIMAL(12, 2) | | KHÔNG | 0.00 | Giá trị chiết khấu theo phần trăm hoặc tiền tệ |
| max_uses | INT UNSIGNED | | KHÔNG | 100 | Giới hạn số lượt sử dụng tối đa |
| used_count | INT UNSIGNED | | KHÔNG | 0 | Số lượt đã áp dụng thành công trên thực tế |
| expires_at | TIMESTAMP | | CÓ | NULL | Thời điểm hết hạn sử dụng của mã |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm tạo mã giảm giá |

*Bảng 3-21: Cấu trúc bảng coupons lưu trữ mã giảm giá.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh đơn hàng |
| order_code | VARCHAR(50) | **UQ** | KHÔNG | | Mã hóa đơn hiển thị duy nhất phục vụ đối soát |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của người mua, chặn xóa nghiêm ngặt |
| coupon_id | BIGINT UNSIGNED | **FK** | CÓ | NULL | Tham chiếu coupons.id, đặt NULL khi xóa mã giảm giá |
| total_amount | DECIMAL(12, 2) | | KHÔNG | 0.00 | Tổng tiền nguyên giá trước chiết khấu |
| discount_amount | DECIMAL(12, 2) | | KHÔNG | 0.00 | Số tiền được khấu trừ từ mã giảm giá |
| final_amount | DECIMAL(12, 2) | | KHÔNG | 0.00 | Số tiền thực thu học viên cần thanh toán |
| payment_method | ENUM | | KHÔNG | vnpay | Phương thức thanh toán gồm vnpay hoặc free |
| payment_status | ENUM | | KHÔNG | pending | Trạng thái gồm pending, completed, failed hoặc refunded |
| transaction_id | VARCHAR(100) | | CÓ | NULL | Mã tham chiếu giao dịch phản hồi từ cổng VNPAY |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm khởi tạo đơn hàng |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm cập nhật trạng thái gần nhất |

*Bảng 3-22: Cấu trúc bảng orders lưu trữ hóa đơn thanh toán.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh chi tiết đơn hàng |
| order_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu orders.id, xóa dây chuyền theo đơn hàng |
| course_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu courses.id, chặn xóa nghiêm ngặt |
| price | DECIMAL(12, 2) | | KHÔNG | 0.00 | Giá bán khóa học chốt tại thời điểm giao dịch |

*Bảng 3-23: Cấu trúc bảng order_items lưu trữ chi tiết đơn hàng.*

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh yêu cầu rút tiền |
| instructor_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của giảng viên, chặn xóa nghiêm ngặt |
| amount | DECIMAL(15, 2) | | KHÔNG | 0.00 | Số tiền yêu cầu giải ngân |
| status | ENUM | | KHÔNG | pending | Trạng thái gồm pending, approved hoặc rejected |
| receipt_image | VARCHAR(255) | | CÓ | NULL | Đường dẫn ảnh biên lai chuyển khoản khi phê duyệt |
| note | TEXT | | CÓ | NULL | Lý do từ chối hoặc ghi chú đối soát của quản trị viên |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm giảng viên gửi yêu cầu |
| updated_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm quản trị viên xử lý hoàn tất |

*Bảng 3-24: Cấu trúc bảng instructor_payouts lưu trữ yêu cầu rút tiền giảng viên.*

#### Nhóm 6. Đánh giá và phản hồi khóa học

Nhóm gồm một bảng lưu trữ xếp hạng sao, nhận xét của học viên đã ghi danh và phản hồi công khai từ giảng viên phụ trách khóa học.

| Tên cột | Kiểu dữ liệu | Khóa | Cho phép NULL | Mặc định | Ý nghĩa và quy tắc nghiệp vụ |
| :--- | :--- | :---: | :---: | :---: | :--- |
| id | BIGINT UNSIGNED | **PK** | KHÔNG | Auto Increment | Mã định danh đánh giá |
| user_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu users.id của học viên, xóa dây chuyền |
| course_id | BIGINT UNSIGNED | **FK** | KHÔNG | | Tham chiếu courses.id, xóa dây chuyền |
| rating | TINYINT UNSIGNED | | KHÔNG | 5 | Số sao xếp hạng chất lượng từ 1 đến 5 |
| comment | TEXT | | CÓ | NULL | Nội dung nhận xét chi tiết của học viên |
| instructor_reply | TEXT | | CÓ | NULL | Nội dung phản hồi công khai từ giảng viên |
| created_at | TIMESTAMP | | CÓ | CURRENT_TIMESTAMP | Thời điểm gửi đánh giá |
| Ràng buộc duy nhất | | **UQ** | | user_id, course_id | Mỗi học viên chỉ giữ một đánh giá duy nhất cho mỗi khóa học |

*Bảng 3-25: Cấu trúc bảng course_reviews lưu trữ đánh giá và phản hồi khóa học.*


---

## 3.2 ĐẶC TẢ USE CASE CHI TIẾT

Từ sơ đồ Use Case tổng quát gồm mười bảy ca sử dụng đã xác định tại Chương 2, mục này phân rã chi tiết từng ca sử dụng thành các chức năng thành phần kèm mối quan hệ bao hàm và mở rộng, đồng thời lập bảng đặc tả bảy mục làm cơ sở trực tiếp cho việc xây dựng sơ đồ hoạt động và sơ đồ tuần tự.

### 3.2.1 Nhóm Use Case Khách vãng lai và dùng chung

#### 1. UC01 — Đăng ký tài khoản

```mermaid
flowchart LR
    GUEST["Khách vãng lai"]

    subgraph UC01_BOX["UC01. Đăng ký tài khoản"]
        U1A(["Đăng ký tài khoản Học viên"])
        U1B(["Đăng ký tài khoản Giảng viên"])
        U1C(["Kiểm tra hợp lệ và mã hóa mật khẩu"])
        U1D(["Khởi tạo hồ sơ giảng viên và ví doanh thu"])
    end

    GUEST --- U1A
    GUEST --- U1B
    U1A -. "«include»" .-> U1C
    U1B -. "«include»" .-> U1C
    U1B -. "«include»" .-> U1D
```

*Hình 3-4: Sơ đồ Use Case phân rã UC01 — Đăng ký tài khoản.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC01 — Đăng ký tài khoản |
| **Tác nhân** | Khách vãng lai |
| **Mô tả** | Cho phép người dùng mới tạo tài khoản Học viên hoặc tài khoản Giảng viên độc lập để tham gia sử dụng hệ thống LMS. |
| **Tiền điều kiện** | Người dùng chưa đăng nhập và đang truy cập biểu mẫu đăng ký dành riêng cho vai trò Học viên hoặc Giảng viên. |
| **Hậu điều kiện** | Tài khoản mới được lưu với mật khẩu đã mã hóa một chiều; nếu đăng ký vai trò Giảng viên thì hồ sơ chuyên môn và ví doanh thu bằng 0 đồng được khởi tạo đồng thời. |
| **Luồng sự kiện chính** | 1. Khách vãng lai chọn đăng ký tài khoản Học viên hoặc Giảng viên.<br>2. Hệ thống hiển thị biểu mẫu gồm họ tên, địa chỉ email, mật khẩu và xác nhận mật khẩu.<br>3. Khách vãng lai nhập đầy đủ thông tin và gửi biểu mẫu.<br>4. Hệ thống kiểm tra định dạng email, tính duy nhất của email và độ dài mật khẩu tối thiểu.<br>5. Hệ thống mã hóa mật khẩu, lưu tài khoản mới theo đúng vai trò, khởi tạo hồ sơ giảng viên nếu là vai trò Giảng viên và điều hướng vào phiên làm việc. |
| **Luồng thay thế và ngoại lệ** | 4a. Email đã tồn tại trên hệ thống hoặc không đúng định dạng: hệ thống giữ nguyên biểu mẫu và hiển thị thông báo lỗi cụ thể.<br>4b. Mật khẩu dưới sáu ký tự hoặc xác nhận mật khẩu không trùng khớp: hệ thống từ chối tạo tài khoản và yêu cầu nhập lại. |

*Bảng 3-26: Đặc tả chi tiết UC01 — Đăng ký tài khoản.*

#### 2. UC02 — Khám phá và xem thử khóa học

```mermaid
flowchart LR
    GUEST["Khách vãng lai"]
    STUDENT["Học viên"]

    subgraph UC02_BOX["UC02. Khám phá và xem thử khóa học"]
        U2A(["Xem trang chủ và danh sách khóa học"])
        U2B(["Tìm kiếm, lọc đa tiêu chí và sắp xếp"])
        U2C(["Xem chi tiết khóa học"])
        U2D(["Xem video giới thiệu"])
        U2E(["Xem thử bài học miễn phí"])
    end

    GUEST --- U2A
    GUEST --- U2C
    STUDENT --- U2A
    STUDENT --- U2C
    U2B -. "«extend»" .-> U2A
    U2D -. "«extend»" .-> U2C
    U2E -. "«extend»" .-> U2C
```

*Hình 3-5: Sơ đồ Use Case phân rã UC02 — Khám phá và xem thử khóa học.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC02 — Khám phá và xem thử khóa học |
| **Tác nhân** | Khách vãng lai, Học viên |
| **Mô tả** | Cho phép người dùng duyệt danh mục, tìm kiếm, lọc đa tiêu chí, xem thông tin chi tiết và học thử các bài học mở miễn phí của những khóa học đã xuất bản. |
| **Tiền điều kiện** | Hệ thống có các khóa học ở trạng thái đã xuất bản cùng danh mục đào tạo tương ứng. |
| **Hậu điều kiện** | Người dùng xem được danh sách khóa học phù hợp, nội dung chi tiết khóa học hoặc nội dung bài học xem thử miễn phí. |
| **Luồng sự kiện chính** | 1. Tác nhân truy cập trang chủ hoặc trang danh sách khóa học.<br>2. Hệ thống hiển thị cây danh mục đào tạo và các khóa học đã xuất bản kèm giá bán và điểm đánh giá trung bình.<br>3. Tác nhân nhập từ khóa tìm kiếm, chọn bộ lọc theo danh mục, cấp độ, mức giá hoặc tiêu chí sắp xếp.<br>4. Hệ thống truy vấn và cập nhật danh sách khóa học khớp điều kiện.<br>5. Tác nhân chọn một khóa học để mở trang chi tiết gồm mô tả, video giới thiệu, mục lục chương bài, thông tin giảng viên và danh sách đánh giá.<br>6. Tác nhân chọn xem video giới thiệu hoặc mở bài học có gắn nhãn xem thử miễn phí; hệ thống trình chiếu video hoặc nội dung bài giảng sạch ngay trên hộp thoại xem thử. |
| **Luồng thay thế và ngoại lệ** | 4a. Không tìm thấy khóa học khớp bộ lọc: hệ thống hiển thị trạng thái rỗng và gợi ý đặt lại bộ lọc.<br>6a. Tác nhân chọn bài học không mở chế độ xem thử miễn phí: hệ thống không mở nội dung và nhắc người dùng ghi danh hoặc mua khóa học. |

*Bảng 3-27: Đặc tả chi tiết UC02 — Khám phá và xem thử khóa học.*

#### 3. UC03 — Xác thực chứng chỉ công khai

```mermaid
flowchart LR
    GUEST["Khách vãng lai"]
    STUDENT["Học viên"]

    subgraph UC03_BOX["UC03. Xác thực chứng chỉ công khai"]
        U3A(["Tra cứu chứng chỉ công khai"])
        U3B(["Xác minh mã chứng chỉ"])
        U3C(["Hiển thị thông tin chứng chỉ hợp lệ"])
    end

    GUEST --- U3A
    STUDENT --- U3A
    U3A -. "«include»" .-> U3B
    U3C -. "«extend»" .-> U3A
```

*Hình 3-6: Sơ đồ Use Case phân rã UC03 — Xác thực chứng chỉ công khai.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC03 — Xác thực chứng chỉ công khai |
| **Tác nhân** | Khách vãng lai, Học viên |
| **Mô tả** | Cho phép học viên hoặc đơn vị tuyển dụng tra cứu và xác minh tính hợp lệ của chứng chỉ điện tử thông qua mã chứng chỉ hoặc quét mã QR. |
| **Tiền điều kiện** | Người dùng có mã chứng chỉ cần tra cứu hoặc quét mã QR in trên chứng chỉ điện tử. |
| **Hậu điều kiện** | Hệ thống trả về kết quả xác thực công khai gồm tên học viên, tên khóa học, giảng viên phụ trách và ngày cấp chứng chỉ. |
| **Luồng sự kiện chính** | 1. Tác nhân mở trang tra cứu chứng chỉ công khai hoặc truy cập trực tiếp liên kết từ mã QR.<br>2. Tác nhân nhập mã chứng chỉ vào ô tra cứu và nhấn xác thực.<br>3. Hệ thống đối chiếu mã chứng chỉ với dữ liệu văn bằng đã cấp.<br>4. Hệ thống xác nhận mã hợp lệ và hiển thị đầy đủ thông tin chứng chỉ điện tử công khai. |
| **Luồng thay thế và ngoại lệ** | 3a. Mã chứng chỉ để trống hoặc không tồn tại trên hệ thống: hệ thống hiển thị thông báo chứng chỉ không hợp lệ hoặc không tìm thấy. |

*Bảng 3-28: Đặc tả chi tiết UC03 — Xác thực chứng chỉ công khai.*

#### 4. UC04 — Đăng nhập và đăng xuất

```mermaid
flowchart LR
    STUDENT["Học viên"]
    INSTRUCTOR["Giảng viên"]
    ADMIN["Quản trị viên"]

    subgraph UC04_BOX["UC04. Đăng nhập và đăng xuất"]
        U4A(["Đăng nhập hệ thống"])
        U4B(["Xác thực danh tính và trạng thái tài khoản"])
        U4C(["Điều hướng theo vai trò"])
        U4D(["Đăng xuất khỏi hệ thống"])
    end

    STUDENT --- U4A
    STUDENT --- U4D
    INSTRUCTOR --- U4A
    INSTRUCTOR --- U4D
    ADMIN --- U4A
    ADMIN --- U4D
    U4A -. "«include»" .-> U4B
    U4A -. "«include»" .-> U4C
```

*Hình 3-7: Sơ đồ Use Case phân rã UC04 — Đăng nhập và đăng xuất.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC04 — Đăng nhập và đăng xuất |
| **Tác nhân** | Học viên, Giảng viên, Quản trị viên |
| **Mô tả** | Cho phép người dùng xác thực danh tính để truy cập không gian làm việc đúng vai trò và kết thúc phiên làm việc an toàn khi đăng xuất. |
| **Tiền điều kiện** | Người dùng đã có tài khoản trên hệ thống đối với thao tác đăng nhập, hoặc đang có phiên đăng nhập hợp lệ đối với thao tác đăng xuất. |
| **Hậu điều kiện** | Phiên làm việc hợp lệ được thiết lập và điều hướng đúng vai trò khi đăng nhập thành công, hoặc toàn bộ phiên bị hủy an toàn khi đăng xuất. |
| **Luồng sự kiện chính** | 1. Tác nhân mở màn hình đăng nhập, nhập email cùng mật khẩu và gửi yêu cầu.<br>2. Hệ thống đối chiếu email, kiểm tra mật khẩu mã hóa và xác minh trạng thái tài khoản đang hoạt động.<br>3. Hệ thống khởi tạo phiên đăng nhập mới và điều hướng Học viên về trang chủ, Giảng viên về cổng giảng viên và Quản trị viên về cổng quản trị.<br>4. Khi kết thúc công việc, tác nhân chọn đăng xuất.<br>5. Hệ thống hủy phiên làm việc hiện tại, làm mới mã bảo vệ phiên và chuyển về trang chủ công khai. |
| **Luồng thay thế và ngoại lệ** | 2a. Email không tồn tại hoặc mật khẩu không chính xác: hệ thống từ chối đăng nhập và hiển thị thông báo sai thông tin xác thực.<br>2b. Tài khoản đang ở trạng thái bị khóa: hệ thống chặn đăng nhập, không cấp phiên và thông báo tài khoản đã bị đình chỉ. |

*Bảng 3-29: Đặc tả chi tiết UC04 — Đăng nhập và đăng xuất.*

---

### 3.2.2 Nhóm Use Case Học viên

#### 5. UC05 — Quản lý hồ sơ và lịch sử đơn hàng

```mermaid
flowchart LR
    STUDENT["Học viên"]

    subgraph UC05_BOX["UC05. Quản lý hồ sơ và lịch sử đơn hàng"]
        U5A(["Xem hồ sơ cá nhân"])
        U5B(["Cập nhật thông tin và ảnh đại diện"])
        U5C(["Đổi mật khẩu"])
        U5D(["Xác minh mật khẩu hiện tại"])
        U5E(["Xem lịch sử đơn hàng cá nhân"])
    end

    STUDENT --- U5A
    STUDENT --- U5E
    U5B -. "«extend»" .-> U5A
    U5C -. "«extend»" .-> U5A
    U5C -. "«include»" .-> U5D
```

*Hình 3-8: Sơ đồ Use Case phân rã UC05 — Quản lý hồ sơ và lịch sử đơn hàng.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC05 — Quản lý hồ sơ và lịch sử đơn hàng |
| **Tác nhân** | Học viên |
| **Mô tả** | Cho phép học viên xem, cập nhật họ tên cùng ảnh đại diện, thay đổi mật khẩu đăng nhập và tra cứu danh sách các đơn hàng đã mua. |
| **Tiền điều kiện** | Học viên đã đăng nhập tài khoản đang hoạt động. |
| **Hậu điều kiện** | Thông tin cá nhân, ảnh đại diện hoặc mật khẩu mới được cập nhật an toàn; lịch sử đơn hàng hiển thị chính xác theo tài khoản hiện tại. |
| **Luồng sự kiện chính** | 1. Học viên truy cập trang hồ sơ cá nhân.<br>2. Hệ thống hiển thị thông tin tài khoản hiện tại cùng khu vực đổi mật khẩu và danh sách lịch sử đơn hàng cá nhân.<br>3. Học viên chỉnh sửa họ tên hoặc tải tệp ảnh đại diện mới rồi nhấn lưu.<br>4. Hệ thống kiểm tra hợp lệ dữ liệu, lưu tệp ảnh mới và cập nhật thông tin tài khoản.<br>5. Khi đổi mật khẩu, học viên nhập mật khẩu hiện tại, mật khẩu mới và xác nhận mật khẩu mới; hệ thống xác minh mật khẩu cũ và cập nhật mật khẩu mã hóa mới.<br>6. Khi xem lịch sử đơn hàng, hệ thống liệt kê mã đơn, danh sách khóa học, tổng tiền, trạng thái thanh toán và thời gian giao dịch. |
| **Luồng thay thế và ngoại lệ** | 4a. Tệp ảnh đại diện sai định dạng hoặc vượt dung lượng cho phép: hệ thống giữ nguyên ảnh cũ và thông báo lỗi.<br>5a. Mật khẩu hiện tại không đúng hoặc mật khẩu mới không đạt yêu cầu: hệ thống từ chối cập nhật và báo lỗi. |

*Bảng 3-30: Đặc tả chi tiết UC05 — Quản lý hồ sơ và lịch sử đơn hàng.*

#### 6. UC06 — Quản lý giỏ hàng và thanh toán

```mermaid
flowchart LR
    STUDENT["Học viên"]
    VNPAY["Cổng thanh toán VNPAY"]

    subgraph UC06_BOX["UC06. Quản lý giỏ hàng và thanh toán"]
        U6A(["Quản lý giỏ hàng"])
        U6B(["Thêm khóa học hoặc mua ngay"])
        U6C(["Xóa khóa học khỏi giỏ"])
        U6D(["Áp dụng hoặc gỡ mã giảm giá"])
        U6E(["Thanh toán khóa học"])
        U6F(["Kiểm tra điều kiện mua"])
        U6G(["Ghi danh tức thì khóa miễn phí"])
        U6H(["Khởi tạo thanh toán qua VNPAY"])
        U6I(["Xác thực chữ ký số, ghi danh và chia doanh thu"])
    end

    STUDENT --- U6A
    STUDENT --- U6E
    U6B -. "«extend»" .-> U6A
    U6C -. "«extend»" .-> U6A
    U6D -. "«extend»" .-> U6A
    U6E -. "«include»" .-> U6F
    U6G -. "«extend»" .-> U6E
    U6H -. "«extend»" .-> U6E
    U6H --- VNPAY
    U6H -. "«include»" .-> U6I
```

*Hình 3-9: Sơ đồ Use Case phân rã UC06 — Quản lý giỏ hàng và thanh toán.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC06 — Quản lý giỏ hàng và thanh toán |
| **Tác nhân** | Học viên, Cổng thanh toán VNPAY |
| **Mô tả** | Cho phép học viên thêm hoặc xóa khóa học trong giỏ hàng, áp dụng mã giảm giá, ghi danh tức thì khóa học miễn phí hoặc thanh toán khóa có phí qua cổng VNPAY và tự động ghi danh kèm phân chia doanh thu. |
| **Tiền điều kiện** | Học viên đã đăng nhập; khóa học muốn mua đang ở trạng thái đã xuất bản và chưa thuộc sở hữu của học viên. |
| **Hậu điều kiện** | Đơn hàng hoàn tất, lượt dùng mã giảm giá tăng lên nếu có, quyền ghi danh khóa học được kích hoạt và ví giảng viên được cộng bảy mươi phần trăm giá trị thực thu. |
| **Luồng sự kiện chính** | 1. Học viên thêm khóa học vào giỏ hàng hoặc nhấn mua ngay; hệ thống kiểm tra không trùng khóa đã sở hữu.<br>2. Học viên mở giỏ hàng, có thể xóa bớt khóa học hoặc nhập mã giảm giá; hệ thống xác thực hiệu lực mã và tính lại số tiền thực trả.<br>3. Học viên nhấn xác nhận thanh toán.<br>4. Hệ thống tạo đơn hàng ở trạng thái chờ thanh toán kèm chi tiết khóa học, ký chữ ký số bảo mật cùng thời hạn thanh toán và chuyển hướng sang cổng VNPAY.<br>5. Học viên hoàn tất giao dịch qua ngân hàng nội địa hoặc mã QR trên giao diện VNPAY; cổng VNPAY trả kết quả kèm chữ ký xác thực về hệ thống LMS.<br>6. Hệ thống xác minh chữ ký số, mã giao dịch thành công và đối chiếu khớp số tiền.<br>7. Trong giao dịch nguyên tử, hệ thống chốt đơn hàng thành công, tăng lượt mã giảm giá, tạo bản ghi ghi danh, cộng bảy mươi phần trăm thực thu vào ví giảng viên, làm trống giỏ hàng và hiển thị trang kết quả thành công. |
| **Luồng thay thế và ngoại lệ** | 1a. Khóa học đã được học viên sở hữu từ trước: hệ thống chặn thêm vào giỏ và thông báo đã ghi danh.<br>2a. Mã giảm giá không tồn tại, đã hết hạn hoặc hết lượt dùng: hệ thống thông báo mã không hợp lệ và giữ nguyên tổng tiền.<br>3a. Khóa học miễn phí hoặc tổng tiền sau giảm giá bằng không đồng: hệ thống tạo đơn phương thức miễn phí và ghi danh tức thì không qua VNPAY.<br>6a. Chữ ký số sai lệch, số tiền không khớp hoặc học viên hủy giao dịch tại VNPAY: hệ thống cập nhật đơn hàng thất bại, không ghi danh và không cộng ví giảng viên. |

*Bảng 3-31: Đặc tả chi tiết UC06 — Quản lý giỏ hàng và thanh toán.*

#### 7. UC07 — Học tập trực tuyến và quản lý ghi chú

```mermaid
flowchart LR
    STUDENT["Học viên"]

    subgraph UC07_BOX["UC07. Học tập trực tuyến và quản lý ghi chú"]
        U7A(["Xem danh sách khóa học đã ghi danh"])
        U7B(["Lọc khóa học theo trạng thái"])
        U7C(["Học bài giảng đa khối"])
        U7D(["Làm câu hỏi ôn tập nhanh"])
        U7E(["Tải tài liệu đính kèm"])
        U7F(["Đánh dấu hoặc hủy hoàn thành bài học"])
        U7G(["Quản lý ghi chú mốc thời gian"])
        U7H(["Tạo ghi chú tự động dừng video"])
        U7I(["Tua video đến mốc ghi chú"])
        U7J(["Xóa ghi chú"])
    end

    STUDENT --- U7A
    STUDENT --- U7C
    STUDENT --- U7G
    U7B -. "«extend»" .-> U7A
    U7D -. "«extend»" .-> U7C
    U7E -. "«extend»" .-> U7C
    U7F -. "«extend»" .-> U7C
    U7H -. "«extend»" .-> U7G
    U7I -. "«extend»" .-> U7G
    U7J -. "«extend»" .-> U7G
```

*Hình 3-10: Sơ đồ Use Case phân rã UC07 — Học tập trực tuyến và quản lý ghi chú.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC07 — Học tập trực tuyến và quản lý ghi chú |
| **Tác nhân** | Học viên |
| **Mô tả** | Cho phép học viên theo dõi danh sách khóa đã ghi danh, học bài giảng đa khối kèm tài liệu tải về, tạo và xóa ghi chú tự động bắt mốc thời gian video và cập nhật tiến độ hoàn thành bài học. |
| **Tiền điều kiện** | Học viên đã đăng nhập và có quyền ghi danh hợp lệ đối với khóa học cần truy cập. |
| **Hậu điều kiện** | Trạng thái hoàn thành bài học, phần trăm tiến độ khóa học và danh sách ghi chú mốc thời gian được lưu đồng bộ; chứng chỉ được tự động xét cấp nếu tiến độ đạt một trăm phần trăm. |
| **Luồng sự kiện chính** | 1. Học viên mở khu vực khóa học của tôi, lọc theo trạng thái đang học hoặc đã hoàn thành và chọn khóa học để vào phòng học.<br>2. Hệ thống hiển thị phòng học nền tối gồm mục lục chương bài, nội dung bài giảng đa khối, thẻ tài liệu đính kèm và thẻ ghi chú.<br>3. Học viên xem video, đọc nội dung định dạng phong phú, tương tác câu hỏi ôn tập nhanh tại chỗ hoặc tải tài liệu thực hành.<br>4. Khi muốn ghi chú, học viên nhấn nút thêm ghi chú theo mốc thời gian hiện tại; hệ thống tự động tạm dừng video, lấy chính xác mốc giây, nhận nội dung và lưu bất đồng bộ không tải lại trang.<br>5. Học viên có thể nhấn vào mốc thời gian trên ghi chú đã lưu để tua video về đúng vị trí hoặc xóa ghi chú không còn cần thiết.<br>6. Khi hoàn tất bài giảng, học viên nhấn đánh dấu hoàn thành; hệ thống cập nhật tiến độ phần trăm khóa học và tự động kiểm tra điều kiện cấp chứng chỉ. |
| **Luồng thay thế và ngoại lệ** | 1a. Học viên cố truy cập phòng học của khóa chưa ghi danh: hệ thống từ chối truy cập và điều hướng về trang chi tiết khóa học.<br>4a. Nội dung ghi chú để trống: hệ thống báo lỗi yêu cầu nhập nội dung và không lưu bản ghi.<br>6a. Học viên nhấn bỏ đánh dấu hoàn thành: hệ thống cập nhật lại trạng thái chưa hoàn thành và tính lại phần trăm tiến độ. |

*Bảng 3-32: Đặc tả chi tiết UC07 — Học tập trực tuyến và quản lý ghi chú.*

#### 8. UC08 — Làm bài kiểm tra trắc nghiệm

```mermaid
flowchart LR
    STUDENT["Học viên"]

    subgraph UC08_BOX["UC08. Làm bài kiểm tra trắc nghiệm"]
        U8A(["Làm bài kiểm tra trắc nghiệm"])
        U8B(["Nộp bài và chấm điểm phía máy chủ"])
        U8C(["Xem kết quả và lời giải thích"])
        U8D(["Tự động hoàn thành bài học khi đạt"])
        U8E(["Xem lịch sử các lần làm bài"])
    end

    STUDENT --- U8A
    STUDENT --- U8E
    U8A -. "«include»" .-> U8B
    U8A -. "«include»" .-> U8C
    U8D -. "«extend»" .-> U8B
```

*Hình 3-11: Sơ đồ Use Case phân rã UC08 — Làm bài kiểm tra trắc nghiệm.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC08 — Làm bài kiểm tra trắc nghiệm |
| **Tác nhân** | Học viên |
| **Mô tả** | Cho phép học viên làm bài thi trắc nghiệm chính thức với đồng hồ đếm ngược, chấm điểm tự động phía máy chủ, xem giải thích chi tiết và tự động ghi nhận hoàn thành khi đạt điểm chuẩn. |
| **Tiền điều kiện** | Học viên đã ghi danh khóa học và mở bài học loại trắc nghiệm đã có bộ câu hỏi hợp lệ. |
| **Hậu điều kiện** | Lượt làm bài được lưu vào lịch sử kèm điểm số; nếu đạt ngưỡng điểm chuẩn thì bài học trắc nghiệm tự động đánh dấu hoàn thành và tiến độ toàn khóa được cập nhật. |
| **Luồng sự kiện chính** | 1. Học viên chọn bài học trắc nghiệm trong phòng học.<br>2. Hệ thống hiển thị quy chế điểm đạt, giới hạn thời gian làm bài, lịch sử các lần thi trước và danh sách câu hỏi không kèm đáp án đúng.<br>3. Học viên chọn phương án trả lời cho từng câu hỏi dưới sự theo dõi của đồng hồ đếm ngược và nhấn nộp bài.<br>4. Hệ thống đối chiếu lựa chọn của học viên với đáp án chuẩn hoàn toàn ở phía máy chủ, tính điểm theo thang một trăm phần trăm và lưu lượt nộp bài.<br>5. Hệ thống trả về tổng điểm, trạng thái đạt hay chưa đạt kèm lời giải thích chi tiết cho từng câu hỏi.<br>6. Nếu điểm đạt ngưỡng yêu cầu, hệ thống tự động đánh dấu hoàn thành bài trắc nghiệm và kiểm tra cấp chứng chỉ khi đạt đủ một trăm phần trăm khóa học. |
| **Luồng thay thế và ngoại lệ** | 3a. Đồng hồ đếm ngược hết thời gian quy định: hệ thống tự động thu bài và gửi các phương án đã chọn lên máy chủ để chấm điểm.<br>6a. Điểm bài làm thấp hơn ngưỡng đạt: hệ thống lưu lịch sử lượt chưa đạt, không đánh dấu hoàn thành bài học và cho phép học viên làm lại. |

*Bảng 3-33: Đặc tả chi tiết UC08 — Làm bài kiểm tra trắc nghiệm.*

#### 9. UC09 — Nhận chứng chỉ và đánh giá khóa học

```mermaid
flowchart LR
    STUDENT["Học viên"]

    subgraph UC09_BOX["UC09. Nhận chứng chỉ và đánh giá khóa học"]
        U9A(["Xem chứng chỉ điện tử"])
        U9B(["Kiểm tra hoàn thành 100 phần trăm"])
        U9C(["In hoặc lưu bản PDF kèm mã QR"])
        U9D(["Đánh giá khóa học"])
        U9E(["Gửi đánh giá sao và nhận xét"])
        U9F(["Cập nhật đánh giá đã gửi"])
    end

    STUDENT --- U9A
    STUDENT --- U9D
    U9A -. "«include»" .-> U9B
    U9C -. "«extend»" .-> U9A
    U9E -. "«extend»" .-> U9D
    U9F -. "«extend»" .-> U9D
```

*Hình 3-12: Sơ đồ Use Case phân rã UC09 — Nhận chứng chỉ và đánh giá khóa học.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC09 — Nhận chứng chỉ và đánh giá khóa học |
| **Tác nhân** | Học viên |
| **Mô tả** | Cho phép học viên nhận, xem và in chứng chỉ điện tử gắn mã QR sau khi hoàn thành toàn bộ khóa học, đồng thời gửi hoặc cập nhật đánh giá sao cùng nhận xét. |
| **Tiền điều kiện** | Học viên đã ghi danh khóa học; riêng chức năng nhận chứng chỉ yêu cầu tiến độ hoàn thành khóa học đạt một trăm phần trăm. |
| **Hậu điều kiện** | Chứng chỉ điện tử với mã định danh duy nhất được cấp và hiển thị sẵn sàng in PDF; đánh giá sao cùng nhận xét của học viên được lưu và tính lại điểm trung bình khóa học. |
| **Luồng sự kiện chính** | 1. Khi học viên hoàn thành bài học cuối cùng đạt một trăm phần trăm tiến độ, hệ thống tự động ghi nhận mốc hoàn thành và cấp một chứng chỉ điện tử có mã xác thực duy nhất.<br>2. Học viên mở màn hình xem chứng chỉ từ trang khóa học của tôi hoặc phòng học.<br>3. Hệ thống hiển thị bản chứng chỉ hoàn chỉnh gồm tên học viên, khóa học, ngày cấp, mã định danh và mã QR xác thực công khai.<br>4. Học viên chọn in hoặc lưu bản PDF trực tiếp từ trình duyệt.<br>5. Tại khu vực đánh giá khóa học, học viên chọn số sao từ một đến năm, nhập lời nhận xét và nhấn gửi.<br>6. Hệ thống lưu đánh giá mới hoặc cập nhật bản đánh giá hiện có của học viên và hiển thị công khai trên trang chi tiết khóa học. |
| **Luồng thay thế và ngoại lệ** | 2a. Khóa học chưa đạt đủ một trăm phần trăm tiến độ: hệ thống chưa cấp chứng chỉ và thông báo số bài học còn thiếu.<br>5a. Số sao đánh giá nằm ngoài phạm vi từ một đến năm: hệ thống từ chối lưu và yêu cầu chọn mức sao hợp lệ. |

*Bảng 3-34: Đặc tả chi tiết UC09 — Nhận chứng chỉ và đánh giá khóa học.*

---

### 3.2.3 Nhóm Use Case Giảng viên

#### 10. UC10 — Quản lý hồ sơ giảng viên

```mermaid
flowchart LR
    INSTRUCTOR["Giảng viên"]

    subgraph UC10_BOX["UC10. Quản lý hồ sơ giảng viên"]
        U10A(["Xem hồ sơ giảng viên"])
        U10B(["Cập nhật chuyên môn và ảnh đại diện"])
        U10C(["Đổi mật khẩu"])
        U10D(["Xác minh mật khẩu hiện tại"])
    end

    INSTRUCTOR --- U10A
    U10B -. "«extend»" .-> U10A
    U10C -. "«extend»" .-> U10A
    U10C -. "«include»" .-> U10D
```

*Hình 3-13: Sơ đồ Use Case phân rã UC10 — Quản lý hồ sơ giảng viên.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC10 — Quản lý hồ sơ giảng viên |
| **Tác nhân** | Giảng viên |
| **Mô tả** | Cho phép giảng viên xem và cập nhật họ tên, chức danh nghề nghiệp, tiểu sử giảng dạy, ảnh đại diện và đổi mật khẩu tài khoản. |
| **Tiền điều kiện** | Giảng viên đã đăng nhập tài khoản giảng viên đang hoạt động. |
| **Hậu điều kiện** | Thông tin chuyên môn, ảnh đại diện hoặc mật khẩu mới được lưu và hiển thị nhất quán trên các trang khóa học của giảng viên. |
| **Luồng sự kiện chính** | 1. Giảng viên truy cập trang hồ sơ trong cổng giảng viên.<br>2. Hệ thống hiển thị thông tin tài khoản cùng chức danh, tiểu sử giảng dạy và ảnh đại diện hiện tại.<br>3. Giảng viên chỉnh sửa họ tên, chức danh, tiểu sử hoặc tải tệp ảnh đại diện mới rồi nhấn lưu.<br>4. Hệ thống kiểm tra hợp lệ dữ liệu và cập nhật đồng thời bảng tài khoản và hồ sơ giảng viên.<br>5. Khi đổi mật khẩu, giảng viên nhập mật khẩu hiện tại, mật khẩu mới và xác nhận; hệ thống xác minh mật khẩu hiện tại rồi cập nhật mật khẩu mã hóa mới. |
| **Luồng thay thế và ngoại lệ** | 4a. Tệp ảnh đại diện không đúng định dạng hoặc vượt giới hạn dung lượng: hệ thống báo lỗi và giữ nguyên ảnh cũ.<br>5a. Mật khẩu hiện tại không chính xác hoặc mật khẩu mới không hợp lệ: hệ thống từ chối cập nhật và hiển thị cảnh báo. |

*Bảng 3-35: Đặc tả chi tiết UC10 — Quản lý hồ sơ giảng viên.*

#### 11. UC11 — Quản lý khóa học và soạn giáo trình

```mermaid
flowchart LR
    INSTRUCTOR["Giảng viên"]

    subgraph UC11_BOX["UC11. Quản lý khóa học và soạn giáo trình"]
        U11A(["Quản lý thông tin khóa học"])
        U11A1(["Tìm kiếm và lọc khóa học"])
        U11A2(["Thêm, cập nhật thông tin và định giá"])
        U11A3(["Xóa khóa học chưa có học viên"])
        U11B(["Soạn giáo trình đa khối"])
        U11B1(["Quản lý chương và bài học"])
        U11B2(["Soạn khối nội dung và ôn tập nhanh"])
        U11B3(["Tải ảnh, tài liệu và gắn liên kết"])
        U11B4(["Bật tắt học thử và xem trước phòng học"])
        U11C(["Quản lý đề thi trắc nghiệm"])
        U11C1(["Cấu hình điểm đạt và thời gian"])
        U11C2(["Quản lý câu hỏi và đáp án"])
        U11D(["Gửi yêu cầu phê duyệt khóa học"])
        U11D1(["Kiểm tra tối thiểu một bài học và khóa chỉ đọc"])
    end

    INSTRUCTOR --- U11A
    INSTRUCTOR --- U11B
    INSTRUCTOR --- U11C
    INSTRUCTOR --- U11D
    U11A1 -. "«extend»" .-> U11A
    U11A2 -. "«extend»" .-> U11A
    U11A3 -. "«extend»" .-> U11A
    U11B1 -. "«extend»" .-> U11B
    U11B2 -. "«extend»" .-> U11B
    U11B3 -. "«extend»" .-> U11B
    U11B4 -. "«extend»" .-> U11B
    U11C1 -. "«extend»" .-> U11C
    U11C2 -. "«extend»" .-> U11C
    U11D -. "«include»" .-> U11D1
```

*Hình 3-14: Sơ đồ Use Case phân rã UC11 — Quản lý khóa học và soạn giáo trình.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC11 — Quản lý khóa học và soạn giáo trình |
| **Tác nhân** | Giảng viên |
| **Mô tả** | Cho phép giảng viên khởi tạo và quản lý thông tin khóa học, biên soạn chương bài đa khối kèm tài liệu đính kèm, xây dựng đề thi trắc nghiệm chính thức, xem trước phòng học và gửi yêu cầu phê duyệt. |
| **Tiền điều kiện** | Giảng viên đã đăng nhập; đối với thao tác chỉnh sửa nội dung, khóa học phải thuộc quyền sở hữu của giảng viên và không ở trạng thái chờ duyệt. |
| **Hậu điều kiện** | Thông tin khóa học, cấu trúc chương bài đa khối, tài liệu đính kèm và đề thi trắc nghiệm được lưu đồng bộ; khi gửi duyệt, khóa học chuyển sang trạng thái chờ duyệt và bật chế độ chỉ đọc. |
| **Luồng sự kiện chính** | 1. Giảng viên truy cập danh sách khóa học của mình, tìm kiếm hoặc lọc theo trạng thái và chọn tạo mới hoặc chỉnh sửa khóa học.<br>2. Giảng viên nhập tiêu đề, danh mục, cấp độ, mô tả, ảnh bìa, video giới thiệu và giá bán; hệ thống lưu khóa học mới ở trạng thái bản nháp.<br>3. Giảng viên mở trình biên soạn giáo trình để thêm, đổi tên, sắp xếp hoặc xóa chương học và bài học.<br>4. Tại từng bài học, giảng viên lắp ghép các khối nội dung gồm video, tiêu đề, văn bản định dạng phong phú, hình ảnh tải lên, ghi chú nhấn mạnh, mã nguồn, danh sách thu gọn và câu hỏi ôn tập nhanh, kèm tải tài liệu đính kèm hoặc gắn liên kết ngoài; hệ thống lọc mã độc và lưu cấu trúc nội dung.<br>5. Đối với bài kiểm tra trắc nghiệm, giảng viên cấu hình điểm đạt, thời gian làm bài và quản lý danh sách câu hỏi cùng đáp án đúng và giải thích.<br>6. Giảng viên bật hoặc tắt chế độ học thử miễn phí, nhấn xem trước phòng học để rà soát hiển thị thực tế và nhấn gửi yêu cầu phê duyệt.<br>7. Hệ thống kiểm tra khóa học có tối thiểu một bài học, chuyển trạng thái sang chờ duyệt và tạm khóa toàn bộ quyền chỉnh sửa. |
| **Luồng thay thế và ngoại lệ** | 1a. Giảng viên chọn xóa khóa học đã có học viên ghi danh hoặc đã phát sinh đơn hàng: hệ thống chặn xóa để bảo toàn dữ liệu học tập và tài chính.<br>4a. Tệp hình ảnh hoặc tài liệu tải lên sai định dạng hay vượt dung lượng cho phép: hệ thống từ chối tệp và thông báo lỗi.<br>7a. Khóa học chưa có bài học nào khi gửi duyệt: hệ thống từ chối chuyển trạng thái và yêu cầu bổ sung tối thiểu một bài học.<br>7b. Giảng viên cố chỉnh sửa khóa học đang ở trạng thái chờ duyệt: hệ thống chặn thao tác và giữ nguyên chế độ chỉ đọc. |

*Bảng 3-36: Đặc tả chi tiết UC11 — Quản lý khóa học và soạn giáo trình.*

#### 12. UC12 — Theo dõi học viên và phản hồi đánh giá

```mermaid
flowchart LR
    INSTRUCTOR["Giảng viên"]

    subgraph UC12_BOX["UC12. Theo dõi học viên và phản hồi đánh giá"]
        U12A(["Xem tổng quan giảng dạy"])
        U12B(["Theo dõi tiến độ học viên"])
        U12C(["Tìm kiếm và lọc học viên"])
        U12D(["Quản lý đánh giá khóa học"])
        U12E(["Lọc đánh giá theo khóa học và số sao"])
        U12F(["Phản hồi công khai nhận xét học viên"])
    end

    INSTRUCTOR --- U12A
    INSTRUCTOR --- U12B
    INSTRUCTOR --- U12D
    U12C -. "«extend»" .-> U12B
    U12E -. "«extend»" .-> U12D
    U12F -. "«extend»" .-> U12D
```

*Hình 3-15: Sơ đồ Use Case phân rã UC12 — Theo dõi học viên và phản hồi đánh giá.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC12 — Theo dõi học viên và phản hồi đánh giá |
| **Tác nhân** | Giảng viên |
| **Mô tả** | Cho phép giảng viên xem các chỉ số tổng quan giảng dạy, theo dõi phần trăm tiến độ và trạng thái hoàn thành của từng học viên, cũng như lọc và phản hồi công khai đánh giá khóa học. |
| **Tiền điều kiện** | Giảng viên đã đăng nhập và sở hữu các khóa học trên hệ thống. |
| **Hậu điều kiện** | Dữ liệu thống kê và tiến độ học viên được hiển thị chính xác theo phạm vi khóa học của giảng viên; nội dung phản hồi đánh giá được lưu và hiển thị công khai. |
| **Luồng sự kiện chính** | 1. Giảng viên mở bảng điều khiển tổng quan để theo dõi số dư ví, tổng lượt học viên, điểm đánh giá trung bình, số khóa đang bán và cảnh báo khóa bị từ chối nếu có.<br>2. Giảng viên chuyển sang mục danh sách học viên, nhập từ khóa tìm kiếm hoặc lọc theo khóa học cụ thể.<br>3. Hệ thống hiển thị danh sách học viên đã ghi danh kèm ngày tham gia, phần trăm hoàn thành bài học và trạng thái nhận chứng chỉ.<br>4. Giảng viên truy cập mục đánh giá khóa học, lọc nhận xét theo khóa học hoặc theo mức sao.<br>5. Giảng viên nhập nội dung phản hồi công khai cho một nhận xét và nhấn gửi; hệ thống lưu phản hồi và hiển thị ngay dưới nhận xét của học viên. |
| **Luồng thay thế và ngoại lệ** | 3a. Không có học viên nào khớp từ khóa tìm kiếm hoặc khóa học chưa có lượt ghi danh: hệ thống hiển thị danh sách trống kèm gợi ý.<br>5a. Nội dung phản hồi để trống hoặc đánh giá không thuộc khóa học của giảng viên: hệ thống từ chối lưu và thông báo lỗi. |

*Bảng 3-37: Đặc tả chi tiết UC12 — Theo dõi học viên và phản hồi đánh giá.*

#### 13. UC13 — Quản lý ví doanh thu và yêu cầu rút tiền

```mermaid
flowchart LR
    INSTRUCTOR["Giảng viên"]

    subgraph UC13_BOX["UC13. Quản lý ví doanh thu và yêu cầu rút tiền"]
        U13A(["Xem số dư ví và lịch sử rút tiền"])
        U13B(["Xem ảnh biên lai giải ngân"])
        U13C(["Cập nhật tài khoản ngân hàng thụ hưởng"])
        U13D(["Lập yêu cầu rút tiền"])
        U13E(["Kiểm tra hạn mức, số dư và trừ ví nguyên tử"])
    end

    INSTRUCTOR --- U13A
    INSTRUCTOR --- U13C
    INSTRUCTOR --- U13D
    U13B -. "«extend»" .-> U13A
    U13D -. "«include»" .-> U13E
```

*Hình 3-16: Sơ đồ Use Case phân rã UC13 — Quản lý ví doanh thu và yêu cầu rút tiền.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC13 — Quản lý ví doanh thu và yêu cầu rút tiền |
| **Tác nhân** | Giảng viên |
| **Mô tả** | Cho phép giảng viên theo dõi số dư doanh thu khả dụng, cập nhật thông tin ngân hàng thụ hưởng, lập yêu cầu rút tiền và xem ảnh biên lai sau khi được giải ngân. |
| **Tiền điều kiện** | Giảng viên đã đăng nhập; để lập lệnh rút tiền, hồ sơ giảng viên phải có thông tin ngân hàng đầy đủ và số dư ví đạt tối thiểu năm trăm nghìn đồng. |
| **Hậu điều kiện** | Thông tin ngân hàng mới được lưu; khi lập lệnh rút hợp lệ, yêu cầu trạng thái chờ duyệt được tạo và số tiền tương ứng được trừ nguyên tử khỏi số dư khả dụng. |
| **Luồng sự kiện chính** | 1. Giảng viên mở màn hình ví doanh thu.<br>2. Hệ thống hiển thị số dư khả dụng hiện tại, thông tin ngân hàng thụ hưởng và bảng lịch sử các yêu cầu rút tiền kèm trạng thái.<br>3. Giảng viên cập nhật tên ngân hàng, số tài khoản, tên chủ tài khoản nếu cần và nhấn lưu.<br>4. Giảng viên nhập số tiền cần rút và nhấn gửi yêu cầu rút tiền.<br>5. Hệ thống kiểm tra đầy đủ thông tin ngân hàng, kiểm tra số tiền đạt từ năm trăm nghìn đồng trở lên và không vượt quá số dư ví.<br>6. Trong giao dịch nguyên tử, hệ thống trừ ngay số tiền yêu cầu khỏi ví khả dụng, tạo yêu cầu rút tiền trạng thái chờ duyệt và cập nhật bảng lịch sử.<br>7. Đối với các yêu cầu đã được phê duyệt giải ngân, giảng viên có thể mở xem ảnh biên lai chuyển khoản do quản trị viên tải lên. |
| **Luồng thay thế và ngoại lệ** | 5a. Chưa khai báo đủ thông tin ngân hàng thụ hưởng: hệ thống chặn tạo lệnh và yêu cầu hoàn thiện thông tin ngân hàng trước.<br>5b. Số tiền nhập dưới năm trăm nghìn đồng hoặc vượt quá số dư khả dụng hiện có: hệ thống từ chối yêu cầu, không trừ ví và thông báo lỗi cụ thể. |

*Bảng 3-38: Đặc tả chi tiết UC13 — Quản lý ví doanh thu và yêu cầu rút tiền.*

---

### 3.2.4 Nhóm Use Case Quản trị viên

#### 14. UC14 — Kiểm duyệt và xuất bản khóa học

```mermaid
flowchart LR
    ADMIN["Quản trị viên"]

    subgraph UC14_BOX["UC14. Kiểm duyệt và xuất bản khóa học"]
        U14A(["Xem danh sách khóa học chờ duyệt"])
        U14B(["Lọc khóa học theo trạng thái"])
        U14C(["Thẩm định chi tiết khóa học"])
        U14D(["Xem trước phòng học thực tế"])
        U14E(["Phê duyệt xuất bản khóa học"])
        U14F(["Từ chối khóa học kèm lý do"])
    end

    ADMIN --- U14A
    ADMIN --- U14C
    U14B -. "«extend»" .-> U14A
    U14D -. "«extend»" .-> U14C
    U14E -. "«extend»" .-> U14C
    U14F -. "«extend»" .-> U14C
```

*Hình 3-17: Sơ đồ Use Case phân rã UC14 — Kiểm duyệt và xuất bản khóa học.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC14 — Kiểm duyệt và xuất bản khóa học |
| **Tác nhân** | Quản trị viên |
| **Mô tả** | Cho phép quản trị viên xem danh sách khóa học chờ duyệt, thẩm định giáo trình bằng chế độ xem trước phòng học và quyết định phê duyệt xuất bản hoặc từ chối kèm lý do bắt buộc. |
| **Tiền điều kiện** | Quản trị viên đã đăng nhập vào cổng quản trị và hệ thống có khóa học đang ở trạng thái chờ duyệt. |
| **Hậu điều kiện** | Khóa học chuyển sang trạng thái đã xuất bản hiển thị công khai trên gian hàng, hoặc chuyển sang trạng thái bị từ chối kèm lý do cụ thể và mở khóa chỉnh sửa cho giảng viên. |
| **Luồng sự kiện chính** | 1. Quản trị viên mở mục kiểm duyệt khóa học và lọc danh sách các khóa đang chờ duyệt.<br>2. Quản trị viên chọn một khóa học để xem chi tiết thông tin, mức giá và cấu trúc chương bài.<br>3. Quản trị viên mở chế độ xem trước phòng học để rà soát nội dung bài giảng đa khối, tài liệu đính kèm và đề thi trắc nghiệm như trải nghiệm học viên.<br>4. Khi nội dung đạt yêu cầu, quản trị viên nhấn phê duyệt xuất bản.<br>5. Hệ thống cập nhật trạng thái khóa học thành đã xuất bản, xóa lý do từ chối cũ nếu có và hiển thị công khai khóa học trên gian hàng. |
| **Luồng thay thế và ngoại lệ** | 4a. Khóa học chưa đạt chất lượng, quản trị viên chọn từ chối, nhập lý do chi tiết và xác nhận: hệ thống chuyển khóa học sang trạng thái bị từ chối, lưu lý do để giảng viên theo dõi và mở khóa quyền chỉnh sửa.<br>4b. Quản trị viên chọn từ chối nhưng bỏ trống lý do: hệ thống không thực hiện cập nhật và yêu cầu nhập lý do từ chối bắt buộc. |

*Bảng 3-39: Đặc tả chi tiết UC14 — Kiểm duyệt và xuất bản khóa học.*

#### 15. UC15 — Quản lý danh mục và mã giảm giá

```mermaid
flowchart LR
    ADMIN["Quản trị viên"]

    subgraph UC15_BOX["UC15. Quản lý danh mục và mã giảm giá"]
        U15A(["Quản lý danh mục đào tạo"])
        U15A1(["Xem cây danh mục đa cấp"])
        U15A2(["Thêm mới và cập nhật danh mục"])
        U15A3(["Xóa danh mục hợp lệ"])
        U15B(["Quản lý mã giảm giá"])
        U15B1(["Xem danh sách và lọc mã giảm giá"])
        U15B2(["Thêm mới và cập nhật mã giảm giá"])
        U15B3(["Xóa mã giảm giá"])
    end

    ADMIN --- U15A
    ADMIN --- U15B
    U15A1 -. "«extend»" .-> U15A
    U15A2 -. "«extend»" .-> U15A
    U15A3 -. "«extend»" .-> U15A
    U15B1 -. "«extend»" .-> U15B
    U15B2 -. "«extend»" .-> U15B
    U15B3 -. "«extend»" .-> U15B
```

*Hình 3-18: Sơ đồ Use Case phân rã UC15 — Quản lý danh mục và mã giảm giá.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC15 — Quản lý danh mục và mã giảm giá |
| **Tác nhân** | Quản trị viên |
| **Mô tả** | Cho phép quản trị viên thực hiện xem, thêm mới, cập nhật và xóa cây danh mục đào tạo đa cấp cũng như quản lý toàn bộ chương trình mã giảm giá trên sàn. |
| **Tiền điều kiện** | Quản trị viên đã đăng nhập vào cổng quản trị. |
| **Hậu điều kiện** | Cây danh mục đào tạo hoặc danh sách mã giảm giá được cập nhật đồng bộ và áp dụng tức thì trên khu vực khám phá và giỏ hàng. |
| **Luồng sự kiện chính** | 1. Quản trị viên mở trang quản lý danh mục hoặc trang quản lý mã giảm giá.<br>2. Đối với danh mục, quản trị viên xem cây danh mục cha và con, nhập tên, chọn danh mục cha, biểu tượng và thứ tự để thêm mới hoặc chỉnh sửa; hệ thống tự tạo đường dẫn định danh duy nhất và lưu bản ghi.<br>3. Khi xóa danh mục, hệ thống kiểm tra danh mục không chứa khóa học hay danh mục con ràng buộc rồi thực hiện xóa.<br>4. Đối với mã giảm giá, quản trị viên xem danh sách, lọc theo trạng thái, tạo mới hoặc cập nhật mã ký tự, loại chiết khấu theo phần trăm hay số tiền cố định, giá trị giảm, lượt dùng tối đa và ngày hết hạn.<br>5. Khi xóa mã giảm giá, hệ thống xóa mã và tự động đặt tham chiếu mã giảm giá ở các đơn hàng lịch sử về rỗng mà vẫn giữ nguyên số liệu thanh toán. |
| **Luồng thay thế và ngoại lệ** | 2a. Tên hoặc mã đường dẫn danh mục bị trùng lặp, hoặc chọn chính danh mục đó làm danh mục cha: hệ thống từ chối lưu và thông báo lỗi.<br>3a. Danh mục đang chứa khóa học thuộc về nó: hệ thống chặn xóa theo ràng buộc toàn vẹn tham chiếu và thông báo cho quản trị viên.<br>4a. Mã ký tự khuyến mãi bị trùng hoặc giá trị giảm phần trăm vượt quá một trăm: hệ thống từ chối lưu và yêu cầu nhập lại. |

*Bảng 3-40: Đặc tả chi tiết UC15 — Quản lý danh mục và mã giảm giá.*

#### 16. UC16 — Quản trị tài khoản người dùng

```mermaid
flowchart LR
    ADMIN["Quản trị viên"]

    subgraph UC16_BOX["UC16. Quản trị tài khoản người dùng"]
        U16A(["Xem danh sách người dùng"])
        U16B(["Tìm kiếm và lọc theo vai trò, trạng thái"])
        U16C(["Xem chi tiết hoạt động tài khoản"])
        U16D(["Khóa hoặc mở khóa tài khoản"])
    end

    ADMIN --- U16A
    U16B -. "«extend»" .-> U16A
    U16C -. "«extend»" .-> U16A
    U16D -. "«extend»" .-> U16A
```

*Hình 3-19: Sơ đồ Use Case phân rã UC16 — Quản trị tài khoản người dùng.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC16 — Quản trị tài khoản người dùng |
| **Tác nhân** | Quản trị viên |
| **Mô tả** | Cho phép quản trị viên xem danh sách, tìm kiếm, lọc theo vai trò hoặc trạng thái, xem chi tiết hoạt động và khóa hoặc mở khóa tài khoản người dùng vi phạm. |
| **Tiền điều kiện** | Quản trị viên đã đăng nhập vào cổng quản trị. |
| **Hậu điều kiện** | Trạng thái tài khoản mục tiêu được chuyển sang bị khóa hoặc hoạt động trở lại; tài khoản bị khóa bị chặn đăng nhập ngay lập tức. |
| **Luồng sự kiện chính** | 1. Quản trị viên mở màn hình quản lý người dùng.<br>2. Hệ thống hiển thị danh sách tài khoản kèm vai trò, email, ngày đăng ký và trạng thái hoạt động.<br>3. Quản trị viên tìm kiếm theo tên hoặc email, lọc theo vai trò Học viên, Giảng viên, Quản trị viên hoặc trạng thái.<br>4. Quản trị viên mở hồ sơ chi tiết để xem các khóa học đang sở hữu hoặc giảng dạy cùng hoạt động gần đây của người dùng.<br>5. Quản trị viên nhấn khóa tài khoản vi phạm hoặc mở khóa tài khoản đã xử lý xong.<br>6. Hệ thống cập nhật trạng thái mới của tài khoản và hiển thị thông báo thành công. |
| **Luồng thay thế và ngoại lệ** | 5a. Quản trị viên thao tác khóa chính tài khoản quản trị đang đăng nhập: hệ thống chặn hành động tự khóa để đảm bảo quyền điều hành liên tục và hiển thị cảnh báo. |

*Bảng 3-41: Đặc tả chi tiết UC16 — Quản trị tài khoản người dùng.*

#### 17. UC17 — Đối soát tài chính, duyệt rút tiền và thống kê

```mermaid
flowchart LR
    ADMIN["Quản trị viên"]

    subgraph UC17_BOX["UC17. Đối soát tài chính, duyệt rút tiền và thống kê"]
        U17A(["Tra cứu và đối soát đơn hàng"])
        U17A1(["Tìm kiếm, lọc đơn và xem chia doanh thu"])
        U17B(["Xử lý yêu cầu rút tiền"])
        U17B1(["Phê duyệt kèm tải ảnh biên lai"])
        U17B2(["Từ chối kèm lý do và hoàn ví tự động"])
        U17C(["Xem thống kê báo cáo toàn sàn"])
        U17C1(["Xem biểu đồ doanh thu và phân bổ danh mục"])
        U17C2(["Xem khóa chờ duyệt và khóa bán chạy"])
    end

    ADMIN --- U17A
    ADMIN --- U17B
    ADMIN --- U17C
    U17A1 -. "«extend»" .-> U17A
    U17B1 -. "«extend»" .-> U17B
    U17B2 -. "«extend»" .-> U17B
    U17C1 -. "«extend»" .-> U17C
    U17C2 -. "«extend»" .-> U17C
```

*Hình 3-20: Sơ đồ Use Case phân rã UC17 — Đối soát tài chính, duyệt rút tiền và thống kê.*

| | |
| :--- | :--- |
| **Tên Use Case** | UC17 — Đối soát tài chính, duyệt rút tiền và thống kê |
| **Tác nhân** | Quản trị viên |
| **Mô tả** | Cho phép quản trị viên đối soát lịch sử đơn hàng cùng tỷ lệ chia doanh thu, xử lý duyệt hoặc từ chối yêu cầu rút tiền giảng viên và theo dõi bảng điều khiển thống kê toàn sàn. |
| **Tiền điều kiện** | Quản trị viên đã đăng nhập vào cổng quản trị. |
| **Hậu điều kiện** | Báo cáo thống kê và chi tiết đối soát hiển thị chính xác; yêu cầu rút tiền được chốt trạng thái đã giải ngân kèm ảnh biên lai hoặc bị từ chối kèm hoàn tiền nguyên tử vào ví giảng viên. |
| **Luồng sự kiện chính** | 1. Quản trị viên mở bảng điều khiển tổng quan để theo dõi tổng doanh thu, lợi nhuận ba mươi phần trăm của nền tảng, số lượng người dùng, việc chờ xử lý, biểu đồ doanh thu theo tháng, phân bổ danh mục, khóa học chờ duyệt mới nhất và danh sách khóa học bán chạy.<br>2. Tại mục đối soát đơn hàng, quản trị viên tìm kiếm theo mã đơn hoặc mã giao dịch VNPAY, lọc theo trạng thái và mở chi tiết đối soát để kiểm tra chiết khấu cùng phân bổ bảy mươi phần trăm cho giảng viên và ba mươi phần trăm cho nền tảng.<br>3. Tại mục duyệt rút tiền, quản trị viên lọc các yêu cầu đang chờ duyệt, đối chiếu thông tin ngân hàng thụ hưởng và thực hiện chuyển khoản thực tế.<br>4. Quản trị viên chọn phê duyệt, tải lên ảnh biên lai chuyển khoản và xác nhận.<br>5. Hệ thống lưu ảnh biên lai, cập nhật trạng thái yêu cầu sang đã giải ngân và hiển thị biên lai phía ví giảng viên. |
| **Luồng thay thế và ngoại lệ** | 4a. Phê duyệt yêu cầu rút tiền nhưng chưa tải ảnh biên lai hoặc tệp sai định dạng: hệ thống từ chối chốt duyệt và yêu cầu đính kèm ảnh biên lai hợp lệ.<br>4b. Quản trị viên từ chối yêu cầu rút tiền và nhập lý do: trong giao dịch nguyên tử, hệ thống chuyển trạng thái sang bị từ chối, lưu ghi chú lý do và tự động hoàn lại đúng số tiền đã tạm giữ vào ví khả dụng của giảng viên.<br>4c. Yêu cầu rút tiền đã được xử lý trước đó: hệ thống chặn xử lý lặp nhằm ngăn chặn hoàn ví hoặc duyệt chi hai lần. |

*Bảng 3-42: Đặc tả chi tiết UC17 — Đối soát tài chính, duyệt rút tiền và thống kê.*


---

## 3.3 SƠ ĐỒ TUẦN TỰ

Các sơ đồ tuần tự dưới đây mô hình hóa luồng trao đổi thông điệp theo trình tự thời gian giữa tác nhân và ba lớp kiến trúc tổng quát gồm View, Controller và Model đối với tám nghiệp vụ cốt lõi đã đặc tả ở Mục 3.2. Mỗi sơ đồ được trình bày dưới dạng mã PlantUML để kết xuất hình ảnh bằng công cụ PlantText trước khi chèn vào báo cáo.

### 3.3.1 Sơ đồ tuần tự Giỏ hàng và thanh toán

Luồng mô tả quá trình áp dụng mã giảm giá, phân nhánh ghi danh tức thì cho khóa học miễn phí hoặc thanh toán khóa học có phí qua cổng thanh toán, xác thực giao dịch và phân chia doanh thu bảy mươi ba mươi.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Học viên" as HV
participant "View" as V
participant "Controller" as C
participant "Model" as M
participant "Cổng thanh toán" as VP

HV -> V : Xác nhận thanh toán giỏ hàng
V -> C : Gửi yêu cầu tạo đơn hàng kèm mã giảm giá nếu có
C -> M : Kiểm tra điều kiện mua và hiệu lực mã giảm giá
M --> C : Trả kết quả kiểm tra và số tiền cần trả

alt Tổng tiền bằng 0 đồng
    C -> M : Lưu đơn miễn phí và kích hoạt ghi danh tức thì
    M --> C : Xác nhận hoàn tất
    C --> V : Trả kết quả ghi danh thành công
    V --> HV : Thông báo vào học ngay
else Khóa học có phí
    C -> M : Tạo đơn hàng trạng thái chờ thanh toán
    M --> C : Trả mã đơn hàng
    C --> V : Tạo đường dẫn thanh toán có chữ ký số
    V -> VP : Chuyển hướng sang cổng thanh toán
    HV -> VP : Thực hiện thanh toán ngân hàng hoặc mã QR
    VP --> C : Gửi kết quả giao dịch kèm chữ ký xác thực
    C -> C : Đối chiếu chữ ký số, mã kết quả và số tiền
    alt Giao dịch hợp lệ
        C -> M : Chốt đơn, tăng lượt mã, ghi danh và cộng 70 phần trăm ví giảng viên
        M --> C : Xác nhận giao dịch nguyên tử thành công
        C --> V : Trả kết quả thanh toán thành công
        V --> HV : Hiển thị xác nhận sở hữu khóa học
    else Giao dịch thất bại hoặc bị hủy
        C -> M : Cập nhật trạng thái đơn hàng thất bại
        M --> C : Xác nhận cập nhật
        C --> V : Trả thông báo giao dịch không thành công
        V --> HV : Hiển thị lỗi và giữ nguyên quyền chưa ghi danh
    end
end
@enduml
```

*Hình 3-21: Sơ đồ tuần tự chức năng giỏ hàng và thanh toán.*

### 3.3.2 Sơ đồ tuần tự Soạn giáo trình đa khối và gửi duyệt khóa học

Luồng mô tả hoạt động giảng viên lưu nội dung bài giảng đa khối kèm tài liệu đính kèm và thực hiện gửi yêu cầu phê duyệt khóa học.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Giảng viên" as GV
participant "View" as V
participant "Controller" as C
participant "Model" as M

GV -> V : Biên soạn bài giảng đa khối và tài liệu đính kèm
V -> C : Gửi dữ liệu bài giảng cần lưu
C -> M : Kiểm tra quyền sở hữu và trạng thái khóa học
M --> C : Trả trạng thái khóa học
alt Khóa học đang chờ duyệt
    C --> V : Từ chối chỉnh sửa do chế độ chỉ đọc
    V --> GV : Hiển thị cảnh báo khóa học đang chờ thẩm định
else Khóa học cho phép chỉnh sửa
    C -> C : Lọc mã độc trong nội dung văn bản đa định dạng
    C -> M : Lưu cấu trúc bài giảng đa khối và tài liệu đính kèm
    M --> C : Xác nhận lưu thành công
    C --> V : Phản hồi kết quả lưu
    V --> GV : Cập nhật giao diện soạn thảo
end

GV -> V : Nhấn gửi yêu cầu phê duyệt khóa học
V -> C : Gửi yêu cầu chuyển trạng thái chờ duyệt
C -> M : Kiểm tra số lượng bài học hiện có
M --> C : Trả tổng số bài học
alt Chưa có bài học nào
    C --> V : Báo lỗi chưa đủ điều kiện gửi duyệt
    V --> GV : Yêu cầu bổ sung tối thiểu một bài học
else Có tối thiểu một bài học
    C -> M : Cập nhật trạng thái chờ duyệt và bật khóa chỉ đọc
    M --> C : Xác nhận cập nhật thành công
    C --> V : Trả thông báo đã gửi duyệt
    V --> GV : Hiển thị trạng thái chờ quản trị viên kiểm duyệt
end
@enduml
```

*Hình 3-22: Sơ đồ tuần tự chức năng soạn giáo trình và gửi duyệt khóa học.*

### 3.3.3 Sơ đồ tuần tự Kiểm duyệt và xuất bản khóa học

Luồng mô tả hoạt động quản trị viên xem trước phòng học thực tế và quyết định phê duyệt xuất bản hoặc từ chối khóa học kèm lý do bắt buộc.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Quản trị viên" as AD
participant "View" as V
participant "Controller" as C
participant "Model" as M

AD -> V : Mở khóa học chờ duyệt và chọn xem trước phòng học
V -> C : Yêu cầu dữ liệu thẩm định khóa học
C -> M : Truy xuất giáo trình, bài giảng đa khối và đề thi
M --> C : Trả toàn bộ dữ liệu khóa học
C --> V : Kết xuất giao diện phòng học xem trước
V --> AD : Hiển thị nội dung khóa học như học viên

alt Phê duyệt xuất bản
    AD -> V : Nhấn phê duyệt xuất bản
    V -> C : Gửi quyết định phê duyệt
    C -> M : Cập nhật trạng thái đã xuất bản
    M --> C : Xác nhận cập nhật
    C --> V : Trả kết quả xuất bản thành công
    V --> AD : Thông báo khóa học đã hiển thị công khai
else Từ chối khóa học
    AD -> V : Chọn từ chối và nhập lý do
    V -> C : Gửi quyết định từ chối kèm lý do
    alt Lý do bỏ trống
        C --> V : Báo lỗi thiếu lý do bắt buộc
        V --> AD : Yêu cầu nhập lý do từ chối
    else Lý do hợp lệ
        C -> M : Cập nhật trạng thái bị từ chối và lưu lý do
        M --> C : Xác nhận cập nhật
        C --> V : Trả kết quả từ chối thành công
        V --> AD : Thông báo đã mở khóa để giảng viên sửa lại
    end
end
@enduml
```

*Hình 3-23: Sơ đồ tuần tự chức năng kiểm duyệt và xuất bản khóa học.*

### 3.3.4 Sơ đồ tuần tự Học tập trực tuyến và ghi chú mốc thời gian

Luồng mô tả việc học viên tạo ghi chú tự động dừng video bắt mốc giây không tải lại trang và đánh dấu hoàn thành bài học để cập nhật tiến độ.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Học viên" as HV
participant "View" as V
participant "Controller" as C
participant "Model" as M

HV -> V : Nhấn nút thêm ghi chú khi đang xem video
V -> V : Tự động tạm dừng video và lấy mốc giây hiện tại
HV -> V : Nhập nội dung ghi chú và nhấn lưu
V -> C : Gửi yêu cầu lưu ghi chú bất đồng bộ kèm mốc giây
alt Nội dung ghi chú trống
    C --> V : Trả lỗi dữ liệu không hợp lệ
    V --> HV : Hiển thị thông báo yêu cầu nhập nội dung
else Nội dung hợp lệ
    C -> M : Kiểm tra quyền ghi danh và lưu ghi chú mới
    M --> C : Trả thông tin ghi chú vừa lưu
    C --> V : Phản hồi dữ liệu ghi chú thành công
    V --> HV : Hiển thị ghi chú mới kèm nút tua mốc thời gian
end

HV -> V : Nhấn đánh dấu hoàn thành bài học
V -> C : Gửi yêu cầu cập nhật trạng thái hoàn thành
C -> M : Lưu tiến độ bài học và tính lại phần trăm toàn khóa
M --> C : Trả phần trăm tiến độ mới
C --> V : Phản hồi tiến độ đã cập nhật
V --> HV : Cập nhật thanh tiến độ phòng học
@enduml
```

*Hình 3-24: Sơ đồ tuần tự chức năng học tập trực tuyến và ghi chú mốc thời gian.*

### 3.3.5 Sơ đồ tuần tự Làm bài kiểm tra trắc nghiệm

Luồng mô tả việc học viên làm bài thi có đồng hồ đếm ngược, hệ thống chấm điểm hoàn toàn phía máy chủ và tự động đánh dấu hoàn thành bài học khi đạt điểm chuẩn.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Học viên" as HV
participant "View" as V
participant "Controller" as C
participant "Model" as M

HV -> V : Mở bài kiểm tra trắc nghiệm
V -> C : Yêu cầu dữ liệu đề thi
C -> M : Truy xuất quy chế và câu hỏi không kèm đáp án đúng
M --> C : Trả đề thi và lịch sử làm bài
C --> V : Hiển thị câu hỏi và khởi động đồng hồ đếm ngược
V --> HV : Trình bày giao diện làm bài thi

HV -> V : Chọn các đáp án và nhấn nộp bài hoặc hết giờ tự nộp
V -> C : Gửi danh sách phương án đã chọn
C -> M : Truy xuất đáp án chuẩn và ngưỡng điểm đạt
M --> C : Trả đáp án chuẩn và lời giải thích
C -> C : Chấm điểm phía máy chủ theo thang 100 phần trăm
C -> M : Lưu lượt nộp bài và kết quả điểm số

alt Điểm đạt ngưỡng yêu cầu
    C -> M : Tự động đánh dấu hoàn thành bài thi và cập nhật tiến độ
    M --> C : Xác nhận cập nhật tiến độ
    C --> V : Trả kết quả đạt kèm lời giải thích chi tiết
    V --> HV : Hiển thị điểm đạt và trạng thái hoàn thành
else Điểm chưa đạt
    C --> V : Trả kết quả chưa đạt kèm lời giải thích
    V --> HV : Hiển thị điểm số và cho phép làm lại bài
end
@enduml
```

*Hình 3-25: Sơ đồ tuần tự chức năng làm bài kiểm tra trắc nghiệm.*

### 3.3.6 Sơ đồ tuần tự Nhận chứng chỉ điện tử và đánh giá khóa học

Luồng mô tả việc cấp tự động chứng chỉ kèm mã QR khi học viên hoàn thành toàn bộ khóa học và gửi hoặc cập nhật đánh giá sao cho khóa học.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Học viên" as HV
participant "View" as V
participant "Controller" as C
participant "Model" as M

HV -> V : Mở xem chứng chỉ hoàn thành khóa học
V -> C : Gửi yêu cầu truy xuất chứng chỉ
C -> M : Kiểm tra tiến độ hoàn thành khóa học
M --> C : Trả trạng thái tiến độ và chứng chỉ hiện có

alt Tiến độ chưa đạt 100 phần trăm
    C --> V : Từ chối cấp chứng chỉ và báo số bài còn thiếu
    V --> HV : Hiển thị thông báo cần hoàn thành toàn bộ bài học
else Tiến độ đạt 100 phần trăm
    C -> M : Tạo mới nếu chưa có hoặc lấy chứng chỉ gắn mã QR
    M --> C : Trả thông tin chứng chỉ và mã xác thực
    C --> V : Kết xuất bản chứng chỉ sẵn sàng in hoặc lưu PDF
    V --> HV : Hiển thị chứng chỉ điện tử
end

HV -> V : Chọn số sao, nhập nhận xét và gửi đánh giá
V -> C : Gửi dữ liệu đánh giá khóa học
C -> M : Kiểm tra quyền ghi danh và lưu hoặc cập nhật đánh giá
M --> C : Xác nhận lưu thành công
C --> V : Phản hồi kết quả gửi đánh giá
V --> HV : Hiển thị đánh giá mới trên trang khóa học
@enduml
```

*Hình 3-26: Sơ đồ tuần tự chức năng nhận chứng chỉ điện tử và đánh giá khóa học.*

### 3.3.7 Sơ đồ tuần tự Lập yêu cầu rút tiền giảng viên

Luồng mô tả quá trình giảng viên gửi đề nghị giải ngân doanh thu, kiểm tra điều kiện tài khoản ngân hàng, hạn mức tối thiểu và trừ số dư ví nguyên tử.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Giảng viên" as GV
participant "View" as V
participant "Controller" as C
participant "Model" as M

GV -> V : Nhập số tiền cần rút và gửi yêu cầu
V -> C : Gửi dữ liệu lệnh rút tiền
C -> M : Lấy thông tin ngân hàng thụ hưởng và số dư ví khả dụng
M --> C : Trả hồ sơ ngân hàng và số dư hiện tại

alt Thiếu thông tin ngân hàng hoặc sai hạn mức rút
    C --> V : Từ chối tạo lệnh và nêu rõ lý do lỗi
    V --> GV : Hiển thị cảnh báo yêu cầu bổ sung hoặc nhập lại
else Thông tin hợp lệ và đủ số dư
    C -> M : Trừ số dư ví và tạo yêu cầu trạng thái chờ duyệt trong giao dịch nguyên tử
    M --> C : Xác nhận hoàn tất lưu và cập nhật số dư
    C --> V : Trả thông báo lập yêu cầu thành công
    V --> GV : Cập nhật số dư ví mới và bảng lịch sử rút tiền
end
@enduml
```

*Hình 3-27: Sơ đồ tuần tự chức năng lập yêu cầu rút tiền giảng viên.*

### 3.3.8 Sơ đồ tuần tự Phê duyệt giải ngân và từ chối hoàn ví

Luồng mô tả quá trình quản trị viên xử lý các yêu cầu rút tiền đang chờ duyệt theo hướng phê duyệt kèm ảnh biên lai hoặc từ chối kèm lý do để hoàn tiền tự động về ví giảng viên.

```plantuml
@startuml
skinparam maxMessageSize 160
skinparam wrapWidth 160
skinparam participantPadding 15
skinparam defaultFontSize 12
skinparam dpi 150
autonumber
hide footbox
actor "Quản trị viên" as AD
participant "View" as V
participant "Controller" as C
participant "Model" as M

AD -> V : Mở danh sách yêu cầu rút tiền đang chờ duyệt
V -> C : Yêu cầu dữ liệu các lệnh rút tiền
C -> M : Truy xuất yêu cầu kèm thông tin ngân hàng giảng viên
M --> C : Trả danh sách cần đối soát
C --> V : Hiển thị thông tin chi tiết lệnh rút
V --> AD : Trình bày thông tin chuyển khoản

alt Phê duyệt giải ngân
    AD -> V : Tải ảnh biên lai chuyển khoản và xác nhận phê duyệt
    V -> C : Gửi yêu cầu phê duyệt kèm tệp biên lai
    C -> M : Lưu ảnh biên lai và cập nhật trạng thái đã giải ngân
    M --> C : Xác nhận cập nhật thành công
    C --> V : Trả kết quả hoàn tất giải ngân
    V --> AD : Thông báo đã duyệt chi thành công
else Từ chối yêu cầu rút tiền
    AD -> V : Nhập lý do từ chối và xác nhận
    V -> C : Gửi yêu cầu từ chối kèm lý do
    C -> M : Chuyển trạng thái bị từ chối, lưu lý do và hoàn ví trong giao dịch nguyên tử
    M --> C : Xác nhận đã hoàn lại số dư ví giảng viên
    C --> V : Trả kết quả từ chối và hoàn ví thành công
    V --> AD : Thông báo đã cập nhật trạng thái và hoàn tiền
end
@enduml
```

*Hình 3-28: Sơ đồ tuần tự chức năng phê duyệt giải ngân và từ chối hoàn ví.*


---

## 3.4 SƠ ĐỒ HOẠT ĐỘNG

Các sơ đồ hoạt động dưới đây mô hình hóa chi tiết luồng xử lý nghiệp vụ, các điều kiện rẽ nhánh và sự phối hợp giữa tác nhân với hệ thống LMS đối với tám nghiệp vụ cốt lõi tương ứng với Mục 3.3. Mỗi sơ đồ được viết theo cú pháp PlantUML phân làn để kết xuất hình ảnh trên PlantText trước khi đưa vào báo cáo.

### 3.4.1 Sơ đồ hoạt động Giỏ hàng và thanh toán

Sơ đồ mô tả luồng kiểm tra điều kiện mua, áp dụng mã giảm giá, xử lý nhánh ghi danh tức thì hoặc chuyển hướng sang cổng thanh toán và phân chia doanh thu bảy mươi ba mươi.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Học viên|
start
:Chọn khóa học và thêm vào giỏ hàng;
:Nhập mã giảm giá nếu có và xác nhận thanh toán;

|Hệ thống LMS|
:Kiểm tra quyền mua và hiệu lực mã giảm giá;
if (Tổng tiền bằng 0 đồng?) then (Có)
  :Tạo đơn miễn phí và kích hoạt ghi danh tức thì;
  |Học viên|
  :Nhận thông báo vào học ngay;
  stop
else (Không)
  |Hệ thống LMS|
  :Tạo đơn hàng chờ thanh toán và ký chữ ký số;
  |Cổng thanh toán|
  :Tiếp nhận yêu cầu và hiển thị màn hình thanh toán;
  |Học viên|
  :Thực hiện thanh toán qua ngân hàng hoặc mã QR;
  |Cổng thanh toán|
  :Trả kết quả giao dịch kèm chữ ký xác thực;
  |Hệ thống LMS|
  :Đối chiếu chữ ký số, mã kết quả và số tiền;
  if (Giao dịch hợp lệ?) then (Hợp lệ)
    :Chốt đơn, tăng lượt mã, ghi danh và cộng 70 phần trăm ví giảng viên;
    |Học viên|
    :Nhận xác nhận sở hữu khóa học;
    stop
  else (Thất bại hoặc hủy)
    |Hệ thống LMS|
    :Cập nhật đơn hàng thất bại và không ghi danh;
    |Học viên|
    :Nhận thông báo giao dịch không thành công;
    stop
  endif
endif
@enduml
```

*Hình 3-29: Sơ đồ hoạt động chức năng giỏ hàng và thanh toán.*

### 3.4.2 Sơ đồ hoạt động Soạn giáo trình đa khối và gửi duyệt khóa học

Sơ đồ mô tả quá trình giảng viên lưu bài giảng đa khối kèm tài liệu đính kèm và gửi yêu cầu kiểm duyệt khóa học.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Giảng viên|
start
:Mở trình biên soạn giáo trình khóa học;
:Thêm hoặc chỉnh sửa khối nội dung và tài liệu đính kèm;

|Hệ thống LMS|
:Kiểm tra quyền sở hữu và trạng thái khóa học;
if (Khóa học đang chờ duyệt?) then (Có)
  :Từ chối chỉnh sửa do chế độ chỉ đọc;
  |Giảng viên|
  :Xem cảnh báo khóa học đang chờ thẩm định;
  stop
else (Không)
  |Hệ thống LMS|
  :Lọc mã độc trong nội dung văn bản đa định dạng;
  :Lưu bài giảng đa khối và danh sách tài liệu đính kèm;
  |Giảng viên|
  :Nhấn gửi yêu cầu phê duyệt khóa học;
  |Hệ thống LMS|
  :Kiểm tra số lượng bài học trong giáo trình;
  if (Có tối thiểu 1 bài học?) then (Chưa đủ)
    :Báo lỗi chưa đủ điều kiện gửi duyệt;
    |Giảng viên|
    :Bổ sung tối thiểu một bài học trước khi gửi lại;
    stop
  else (Đủ điều kiện)
    |Hệ thống LMS|
    :Chuyển trạng thái chờ duyệt và bật khóa chỉ đọc;
    |Giảng viên|
    :Nhận thông báo đã gửi kiểm duyệt thành công;
    stop
  endif
endif
@enduml
```

*Hình 3-30: Sơ đồ hoạt động chức năng soạn giáo trình và gửi duyệt khóa học.*

### 3.4.3 Sơ đồ hoạt động Kiểm duyệt và xuất bản khóa học

Sơ đồ mô tả các bước quản trị viên thẩm định khóa học qua chế độ xem trước phòng học và ra quyết định phê duyệt xuất bản hoặc từ chối kèm lý do bắt buộc.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Quản trị viên|
start
:Mở danh sách khóa học chờ duyệt;
:Chọn khóa học và mở chế độ xem trước phòng học;

|Hệ thống LMS|
:Truy xuất giáo trình, bài giảng đa khối và đề thi;
:Kết xuất phòng học xem trước như học viên;

|Quản trị viên|
:Thẩm định chất lượng nội dung khóa học;
if (Đạt tiêu chuẩn xuất bản?) then (Phê duyệt)
  |Hệ thống LMS|
  :Cập nhật trạng thái đã xuất bản và hiển thị công khai;
  |Quản trị viên|
  :Nhận thông báo xuất bản khóa học thành công;
  stop
else (Từ chối)
  |Quản trị viên|
  :Nhập lý do từ chối và xác nhận;
  |Hệ thống LMS|
  if (Lý do từ chối hợp lệ?) then (Bỏ trống)
    :Báo lỗi yêu cầu nhập lý do bắt buộc;
    |Quản trị viên|
    :Bổ sung lý do trước khi xác nhận lại;
    stop
  else (Hợp lệ)
    |Hệ thống LMS|
    :Chuyển trạng thái bị từ chối, lưu lý do và mở khóa sửa;
    |Quản trị viên|
    :Nhận thông báo từ chối khóa học thành công;
    stop
  endif
endif
@enduml
```

*Hình 3-31: Sơ đồ hoạt động chức năng kiểm duyệt và xuất bản khóa học.*

### 3.4.4 Sơ đồ hoạt động Học tập trực tuyến và ghi chú mốc thời gian

Sơ đồ mô tả thao tác học viên tạo ghi chú tự động dừng video bắt mốc giây và đánh dấu hoàn thành bài học để cập nhật tiến độ toàn khóa.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Học viên|
start
:Mở khóa học đã ghi danh trong phòng học;
:Nhấn nút thêm ghi chú khi đang xem video;

|Hệ thống LMS|
:Tự động tạm dừng video và lấy mốc giây hiện tại;

|Học viên|
:Nhập nội dung ghi chú và nhấn lưu;

|Hệ thống LMS|
if (Nội dung ghi chú hợp lệ?) then (Để trống)
  :Báo lỗi yêu cầu nhập nội dung ghi chú;
  |Học viên|
  :Bổ sung nội dung trước khi lưu lại;
else (Hợp lệ)
  |Hệ thống LMS|
  :Lưu ghi chú bất đồng bộ theo mốc giây;
  :Hiển thị ghi chú mới kèm nút tua thời gian;
endif

|Học viên|
:Nhấn đánh dấu hoàn thành bài học;

|Hệ thống LMS|
:Cập nhật trạng thái hoàn thành và tính lại tiến độ;
if (Tiến độ đạt 100 phần trăm?) then (Có)
  :Tự động xét cấp chứng chỉ điện tử;
else (Chưa đủ)
  :Cập nhật thanh tiến độ hiện tại;
endif
|Học viên|
:Tiếp tục học hoặc xem chứng chỉ;
stop
@enduml
```

*Hình 3-32: Sơ đồ hoạt động chức năng học tập trực tuyến và ghi chú mốc thời gian.*

### 3.4.5 Sơ đồ hoạt động Làm bài kiểm tra trắc nghiệm

Sơ đồ mô tả luồng học viên thực hiện bài thi có đồng hồ đếm ngược, nộp bài hoặc hết giờ tự nộp và hệ thống chấm điểm phía máy chủ.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Học viên|
start
:Mở bài kiểm tra trắc nghiệm trong phòng học;

|Hệ thống LMS|
:Hiển thị quy chế, câu hỏi không kèm đáp án và đếm ngược;

|Học viên|
:Chọn phương án trả lời cho từng câu hỏi;
if (Hết thời gian làm bài?) then (Hết giờ)
  :Hệ thống tự động thu bài;
else (Còn giờ)
  :Nhấn nút nộp bài;
endif

|Hệ thống LMS|
:Chấm điểm phía máy chủ theo thang 100 phần trăm;
:Lưu lịch sử lượt nộp bài kiểm tra;
if (Điểm đạt ngưỡng yêu cầu?) then (Đạt)
  :Tự động đánh dấu hoàn thành bài trắc nghiệm;
  :Tính lại phần trăm tiến độ toàn khóa;
  |Học viên|
  :Xem điểm đạt, lời giải thích và trạng thái hoàn thành;
  stop
else (Chưa đạt)
  |Học viên|
  :Xem điểm chưa đạt, lời giải thích và làm lại bài;
  stop
endif
@enduml
```

*Hình 3-33: Sơ đồ hoạt động chức năng làm bài kiểm tra trắc nghiệm.*

### 3.4.6 Sơ đồ hoạt động Nhận chứng chỉ điện tử và đánh giá khóa học

Sơ đồ mô tả điều kiện tự động cấp chứng chỉ gắn mã QR khi hoàn thành toàn bộ khóa học cùng thao tác gửi hoặc cập nhật đánh giá sao.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Học viên|
start
:Chọn xem chứng chỉ hoàn thành khóa học;

|Hệ thống LMS|
:Kiểm tra tiến độ hoàn thành khóa học;
if (Tiến độ đạt 100 phần trăm?) then (Chưa đạt)
  :Thông báo số bài học còn thiếu và chưa cấp chứng chỉ;
else (Đạt 100 phần trăm)
  :Tạo mới nếu chưa có hoặc lấy chứng chỉ kèm mã QR;
  |Học viên|
  :Xem, in hoặc lưu bản chứng chỉ PDF;
endif

|Học viên|
:Chọn số sao, nhập nhận xét và nhấn gửi đánh giá;

|Hệ thống LMS|
if (Số sao từ 1 đến 5 và đã ghi danh?) then (Hợp lệ)
  :Lưu mới hoặc cập nhật đánh giá của học viên;
  :Cập nhật điểm đánh giá trung bình khóa học;
  |Học viên|
  :Xem đánh giá hiển thị công khai trên khóa học;
  stop
else (Không hợp lệ)
  |Hệ thống LMS|
  :Từ chối lưu và yêu cầu kiểm tra lại thông tin;
  |Học viên|
  :Chỉnh sửa lại đánh giá;
  stop
endif
@enduml
```

*Hình 3-34: Sơ đồ hoạt động chức năng nhận chứng chỉ điện tử và đánh giá khóa học.*

### 3.4.7 Sơ đồ hoạt động Lập yêu cầu rút tiền giảng viên

Sơ đồ mô tả quá trình giảng viên gửi đề nghị giải ngân doanh thu, hệ thống kiểm tra điều kiện ngân hàng, hạn mức tối thiểu và trừ số dư ví nguyên tử.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Giảng viên|
start
:Mở khu vực ví doanh thu;
:Nhập số tiền cần rút và nhấn gửi yêu cầu;

|Hệ thống LMS|
:Lấy thông tin ngân hàng thụ hưởng và số dư ví khả dụng;
if (Đã khai báo đủ ngân hàng?) then (Chưa đủ)
  :Chặn tạo lệnh và yêu cầu cập nhật ngân hàng;
  |Giảng viên|
  :Hoàn thiện thông tin tài khoản ngân hàng;
  stop
else (Đủ thông tin)
  |Hệ thống LMS|
  if (Từ 500.000 đồng và trong số dư?) then (Không hợp lệ)
    :Từ chối yêu cầu, không trừ ví và báo lỗi;
    |Giảng viên|
    :Điều chỉnh lại số tiền rút hợp lệ;
    stop
  else (Hợp lệ)
    |Hệ thống LMS|
    :Trừ số dư ví và tạo yêu cầu chờ duyệt nguyên tử;
    |Giảng viên|
    :Xem số dư mới và trạng thái chờ duyệt trong lịch sử;
    stop
  endif
endif
@enduml
```

*Hình 3-35: Sơ đồ hoạt động chức năng lập yêu cầu rút tiền giảng viên.*

### 3.4.8 Sơ đồ hoạt động Phê duyệt giải ngân và từ chối hoàn ví

Sơ đồ mô tả các bước quản trị viên xử lý lệnh rút tiền theo hướng phê duyệt kèm ảnh biên lai chuyển khoản hoặc từ chối kèm lý do để tự động hoàn ví.

```plantuml
@startuml
skinparam wrapWidth 155
skinparam defaultFontSize 12
skinparam activityDiamondFontSize 12
skinparam swimlaneWidth same
skinparam dpi 150
|Quản trị viên|
start
:Mở danh sách yêu cầu rút tiền chờ duyệt;
:Chọn lệnh rút và đối chiếu thông tin ngân hàng;

|Hệ thống LMS|
if (Yêu cầu còn ở trạng thái chờ duyệt?) then (Đã xử lý)
  :Chặn thao tác lặp để tránh xử lý hai lần;
  |Quản trị viên|
  :Xem trạng thái đã chốt của yêu cầu;
  stop
else (Còn chờ duyệt)
  |Quản trị viên|
  if (Quyết định xử lý?) then (Phê duyệt)
    :Chuyển khoản thực tế và tải ảnh biên lai xác nhận;
    |Hệ thống LMS|
    if (Ảnh biên lai hợp lệ?) then (Thiếu hoặc lỗi)
      :Từ chối chốt duyệt và yêu cầu tải lại biên lai;
      |Quản trị viên|
      :Bổ sung ảnh biên lai hợp lệ;
      stop
    else (Hợp lệ)
      |Hệ thống LMS|
      :Lưu ảnh biên lai và cập nhật đã giải ngân;
      |Quản trị viên|
      :Nhận thông báo duyệt chi thành công;
      stop
    endif
  else (Từ chối)
    |Quản trị viên|
    :Nhập lý do từ chối và xác nhận;
    |Hệ thống LMS|
    :Cập nhật bị từ chối, lưu lý do và hoàn ví nguyên tử;
    |Quản trị viên|
    :Nhận thông báo đã từ chối và hoàn tiền về ví giảng viên;
    stop
  endif
endif
@enduml
```

*Hình 3-36: Sơ đồ hoạt động chức năng phê duyệt giải ngân và từ chối hoàn ví.*
