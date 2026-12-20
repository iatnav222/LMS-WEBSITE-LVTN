<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\InstructorProfile;
use App\Models\Category;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\LessonVideo;
use App\Models\LessonArticle;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;
use App\Models\Enrollment;
use App\Models\LessonProgress;
use App\Models\CourseReview;
use App\Models\InstructorPayout;
use App\Models\Certificate;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Tạo Danh mục
        $webCat = Category::updateOrCreate(
            ['slug' => 'lap-trinh-web'],
            ['name' => 'Lập trình Web', 'icon' => 'globe', 'order' => 1]
        );

        $mobileCat = Category::updateOrCreate(
            ['slug' => 'lap-trinh-di-dong'],
            ['name' => 'Lập trình Di động', 'icon' => 'smartphone', 'order' => 2]
        );

        $dbCat = Category::updateOrCreate(
            ['slug' => 'co-so-du-lieu'],
            ['name' => 'Cơ sở Dữ liệu & DevOps', 'icon' => 'database', 'order' => 3]
        );

        $aiCat = Category::updateOrCreate(
            ['slug' => 'tri-tue-nhan-tao'],
            ['name' => 'Trí tuệ Nhân tạo & Data', 'icon' => 'cpu', 'order' => 4]
        );

        // 2. Tạo Giảng viên mẫu
        $instructor = User::updateOrCreate(
            ['email' => 'giangvien@edumaster.vn'],
            [
                'name' => 'TS. Nguyễn Văn Quang',
                'password' => Hash::make('password123'),
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256',
                'role' => 'instructor',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        InstructorProfile::updateOrCreate(
            ['user_id' => $instructor->id],
            [
                'headline' => 'Senior Fullstack Architect & Tech Lead',
                'bio' => 'Hơn 10 năm kinh nghiệm phát triển hệ thống Enterprise và đào tạo hơn 20,000 kỹ sư phần mềm trên toàn quốc.',
                'wallet_balance' => 18450000.00,
                'bank_name' => 'Vietcombank (Ngân hàng TMCP Ngoại thương Việt Nam)',
                'bank_account_number' => '9823481923',
                'bank_account_name' => 'NGUYEN VAN QUANG',
            ]
        );

        // 3. Tạo Admin mẫu
        User::updateOrCreate(
            ['email' => 'admin@edumaster.vn'],
            [
                'name' => 'Quản trị viên Hệ thống',
                'password' => Hash::make('password123'),
                'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=256',
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 4. Tạo Học viên mẫu
        $studentsData = [
            ['name' => 'Lê Hoàng Nam', 'email' => 'nam.le@gmail.com', 'avatar' => 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=256'],
            ['name' => 'Trần Thị Bích Ngọc', 'email' => 'ngoc.tran@gmail.com', 'avatar' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&q=80&w=256'],
            ['name' => 'Phạm Đức Thắng', 'email' => 'thang.pham@gmail.com', 'avatar' => 'https://images.unsplash.com/photo-1570295999919-56ceb5ecca61?auto=format&fit=crop&q=80&w=256'],
            ['name' => 'Vũ Minh Anh', 'email' => 'minhanh.vu@gmail.com', 'avatar' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=256'],
            ['name' => 'Đặng Quốc Huy', 'email' => 'huy.dang@gmail.com', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=256'],
        ];

        $students = [];
        foreach ($studentsData as $s) {
            $students[] = User::updateOrCreate(
                ['email' => $s['email']],
                [
                    'name' => $s['name'],
                    'password' => Hash::make('password123'),
                    'avatar' => $s['avatar'],
                    'role' => 'student',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
        }

        // 5. Tạo Khóa học cho Giảng viên
        // Khóa 1: Published
        $course1 = Course::updateOrCreate(
            ['slug' => 'lap-trinh-web-chuyen-sau-laravel-11'],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $webCat->id,
                'title' => 'Lập trình Web Chuyên Sâu với Laravel 11 & Vue.js',
                'summary' => 'Học làm chủ Laravel 11 từ kiến trúc MVC, Service Container, Eloquent nâng cao đến xây dựng RESTful API hoàn chỉnh.',
                'description' => 'Khóa học được thiết kế chuyên sâu dành cho các bạn muốn trở thành Backend Developer chuyên nghiệp với Laravel 11 framework hiện đại nhất...',
                'price' => 499000.00,
                'original_price' => 1200000.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&q=80&w=600',
                'promo_video_url' => 'https://www.youtube.com/watch?v=MYyJ4PuL4pY',
                'level' => 'intermediate',
                'status' => 'published',
            ]
        );

        // Khóa 2: Pending
        Course::updateOrCreate(
            ['slug' => 'xay-dung-restful-api-docker-nodejs'],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $dbCat->id,
                'title' => 'Xây dựng RESTful API chuẩn Microservices với Docker & Node.js',
                'summary' => 'Thiết kế kiến trúc hệ thống phân tán, container hóa ứng dụng với Docker, xử lý tải cao.',
                'description' => 'Khóa học giúp sinh viên và kỹ sư tiếp cận kiến trúc Microservices thực chiến...',
                'price' => 699000.00,
                'original_price' => 1500000.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1605379399642-870262d3d051?auto=format&fit=crop&q=80&w=600',
                'promo_video_url' => 'https://www.youtube.com/watch?v=example2',
                'level' => 'advanced',
                'status' => 'pending',
            ]
        );

        // Khóa 3: Draft
        Course::updateOrCreate(
            ['slug' => 'nhap-mon-co-so-du-lieu-mysql-chuan-3nf'],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $dbCat->id,
                'title' => 'Nhập môn Cơ sở dữ liệu quan hệ MySQL & Thiết kế Schema Chuẩn 3NF',
                'summary' => 'Khóa học nền tảng miễn phí giúp sinh viên nắm vững mô hình thực thể ERD và chuẩn hóa CSDL.',
                'description' => 'Khóa học cơ bản dành cho người mới bắt đầu bước chân vào ngành công nghệ thông tin...',
                'price' => 0.00,
                'original_price' => 350000.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?auto=format&fit=crop&q=80&w=600',
                'level' => 'beginner',
                'status' => 'draft',
            ]
        );

        // Khóa 4: Rejected
        Course::updateOrCreate(
            ['slug' => 'lap-trinh-python-nang-cao-va-ai'],
            [
                'instructor_id' => $instructor->id,
                'category_id' => $aiCat->id,
                'title' => 'Lập trình Python Nâng cao & Ứng dụng AI',
                'summary' => 'Tự xây dựng các ứng dụng trí tuệ nhân tạo và xử lý ngôn ngữ tự nhiên.',
                'description' => 'Khóa học thực chiến với các thư viện PyTorch, LangChain...',
                'price' => 890000.00,
                'original_price' => 1900000.00,
                'thumbnail' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=600',
                'level' => 'intermediate',
                'status' => 'rejected',
                'rejection_reason' => 'Chất lượng âm thanh video chương 1 còn nhiều tạp âm và tiếng ồn nền. Giảng viên vui lòng sử dụng micro lọc tạp âm và cập nhật lại bài giảng.',
            ]
        );

        // 6. Tạo Chương & Bài học cho Khóa 1
        $ch1 = Chapter::updateOrCreate(
            ['course_id' => $course1->id, 'order' => 1],
            ['title' => 'Chương 1: Tổng quan & Kiến trúc Laravel 11']
        );

        $l1 = Lesson::updateOrCreate(
            ['chapter_id' => $ch1->id, 'order' => 1],
            ['title' => 'Cài đặt môi trường PHP 8.2 & Khởi tạo dự án Laravel 11', 'type' => 'video', 'is_free_preview' => true]
        );
        LessonVideo::updateOrCreate(
            ['lesson_id' => $l1->id],
            ['video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4', 'duration_seconds' => 720]
        );

        $l2 = Lesson::updateOrCreate(
            ['chapter_id' => $ch1->id, 'order' => 2],
            ['title' => 'Cấu trúc thư mục & Hệ thống Routing & Middleware', 'type' => 'video', 'is_free_preview' => true]
        );
        LessonVideo::updateOrCreate(
            ['lesson_id' => $l2->id],
            ['video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ElephantsDream.mp4', 'duration_seconds' => 960]
        );

        $l3 = Lesson::updateOrCreate(
            ['chapter_id' => $ch1->id, 'order' => 3],
            ['title' => 'Hướng dẫn cấu hình file môi trường .env và tích hợp MySQL', 'type' => 'article', 'is_free_preview' => false]
        );
        LessonArticle::updateOrCreate(
            ['lesson_id' => $l3->id],
            ['content' => '<h3>1. Giới thiệu về tệp .env</h3><p>Tệp .env trong Laravel lưu trữ toàn bộ các biến môi trường cấu hình ứng dụng như kết nối cơ sở dữ liệu, khoá bí mật ứng dụng...</p>']
        );

        $ch2 = Chapter::updateOrCreate(
            ['course_id' => $course1->id, 'order' => 2],
            ['title' => 'Chương 2: Cơ sở dữ liệu & Eloquent ORM Chuyên sâu']
        );

        $l4 = Lesson::updateOrCreate(
            ['chapter_id' => $ch2->id, 'order' => 1],
            ['title' => 'Database Migration & Thiết kế Schema Chuẩn 3NF', 'type' => 'video', 'is_free_preview' => false]
        );
        LessonVideo::updateOrCreate(
            ['lesson_id' => $l4->id],
            ['video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerBlazes.mp4', 'duration_seconds' => 1100]
        );

        $l5 = Lesson::updateOrCreate(
            ['chapter_id' => $ch2->id, 'order' => 2],
            ['title' => 'Tối ưu quan hệ Eloquent ORM: One-to-Many, Many-to-Many & Eager Loading', 'type' => 'video', 'is_free_preview' => false]
        );
        LessonVideo::updateOrCreate(
            ['lesson_id' => $l5->id],
            ['video_url' => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4', 'duration_seconds' => 1450]
        );

        $l6 = Lesson::updateOrCreate(
            ['chapter_id' => $ch2->id, 'order' => 3],
            ['title' => 'Bài kiểm tra trắc nghiệm: Kiểm tra kiến thức Eloquent ORM', 'type' => 'quiz', 'is_free_preview' => false]
        );
        $quiz = Quiz::updateOrCreate(
            ['lesson_id' => $l6->id],
            ['pass_percentage' => 80, 'time_limit_minutes' => 15]
        );

        // Câu hỏi 1
        $q1 = QuizQuestion::updateOrCreate(
            ['quiz_id' => $quiz->id, 'question_text' => 'Trong Laravel Eloquent, phương thức nào dùng để giải quyết vấn đề truy vấn N+1 khi truy xuất quan hệ?'],
            ['explanation' => 'Phương thức with() cho phép nạp sớm (Eager Loading) các bảng quan hệ chỉ trong 2 câu query thay vì N câu query.']
        );
        QuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'with() hoặc load()'], ['is_correct' => true]);
        QuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'find() hoặc get()'], ['is_correct' => false]);
        QuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'pluck()'], ['is_correct' => false]);
        QuizAnswer::updateOrCreate(['question_id' => $q1->id, 'answer_text' => 'has()'], ['is_correct' => false]);

        // Câu hỏi 2
        $q2 = QuizQuestion::updateOrCreate(
            ['quiz_id' => $quiz->id, 'question_text' => 'Khóa ngoại trong quan hệ 1-N giữa chapters và courses được đặt ở bảng nào?'],
            ['explanation' => 'Trong quan hệ 1-N, khóa ngoại (course_id) luôn được đặt ở bảng nhiều (chapters).']
        );
        QuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'Bảng chapters'], ['is_correct' => true]);
        QuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'Bảng courses'], ['is_correct' => false]);
        QuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'Bảng users'], ['is_correct' => false]);
        QuizAnswer::updateOrCreate(['question_id' => $q2->id, 'answer_text' => 'Tạo thêm bảng trung gian'], ['is_correct' => false]);

        // 7. Tạo Học viên ghi danh & Tiến độ học tập (Module 1: SCR-INS-01B)
        $courseLessons = [$l1->id, $l2->id, $l3->id, $l4->id, $l5->id, $l6->id];

        // Học viên 1: Lê Hoàng Nam (100% hoàn thành, có chứng chỉ)
        $enr1 = Enrollment::updateOrCreate(
            ['user_id' => $students[0]->id, 'course_id' => $course1->id],
            ['enrolled_at' => now()->subDays(15), 'completed_at' => now()->subDays(2)]
        );
        foreach ($courseLessons as $lid) {
            LessonProgress::updateOrCreate(
                ['user_id' => $students[0]->id, 'lesson_id' => $lid],
                ['is_completed' => true, 'last_watch_second' => 700]
            );
        }
        Certificate::updateOrCreate(
            ['certificate_code' => 'CERT-2026-LV-001'],
            [
                'user_id' => $students[0]->id,
                'course_id' => $course1->id,
                'pdf_path' => 'certificates/cert-001.pdf',
                'issued_at' => now()->subDays(2),
            ]
        );

        // Học viên 2: Trần Thị Bích Ngọc (4/6 bài = 67% - Đang học)
        Enrollment::updateOrCreate(
            ['user_id' => $students[1]->id, 'course_id' => $course1->id],
            ['enrolled_at' => now()->subDays(10), 'completed_at' => null]
        );
        for ($i = 0; $i < 4; $i++) {
            LessonProgress::updateOrCreate(
                ['user_id' => $students[1]->id, 'lesson_id' => $courseLessons[$i]],
                ['is_completed' => true, 'last_watch_second' => 600]
            );
        }

        // Học viên 3: Phạm Đức Thắng (2/6 bài = 33% - Đang học)
        Enrollment::updateOrCreate(
            ['user_id' => $students[2]->id, 'course_id' => $course1->id],
            ['enrolled_at' => now()->subDays(5), 'completed_at' => null]
        );
        for ($i = 0; $i < 2; $i++) {
            LessonProgress::updateOrCreate(
                ['user_id' => $students[2]->id, 'lesson_id' => $courseLessons[$i]],
                ['is_completed' => true, 'last_watch_second' => 450]
            );
        }

        // Học viên 4: Vũ Minh Anh (1/6 bài = 17% - Đang học)
        Enrollment::updateOrCreate(
            ['user_id' => $students[3]->id, 'course_id' => $course1->id],
            ['enrolled_at' => now()->subDays(3), 'completed_at' => null]
        );
        LessonProgress::updateOrCreate(
            ['user_id' => $students[3]->id, 'lesson_id' => $courseLessons[0]],
            ['is_completed' => true, 'last_watch_second' => 720]
        );

        // Học viên 5: Đặng Quốc Huy (6/6 bài = 100% - Đã tốt nghiệp)
        Enrollment::updateOrCreate(
            ['user_id' => $students[4]->id, 'course_id' => $course1->id],
            ['enrolled_at' => now()->subDays(20), 'completed_at' => now()->subDays(1)]
        );
        foreach ($courseLessons as $lid) {
            LessonProgress::updateOrCreate(
                ['user_id' => $students[4]->id, 'lesson_id' => $lid],
                ['is_completed' => true, 'last_watch_second' => 800]
            );
        }
        Certificate::updateOrCreate(
            ['certificate_code' => 'CERT-2026-LV-002'],
            [
                'user_id' => $students[4]->id,
                'course_id' => $course1->id,
                'pdf_path' => 'certificates/cert-002.pdf',
                'issued_at' => now()->subDays(1),
            ]
        );

        // 8. Tạo Đánh giá khóa học (Module 4: SCR-INS-05)
        CourseReview::updateOrCreate(
            ['user_id' => $students[0]->id, 'course_id' => $course1->id],
            [
                'rating' => 5,
                'comment' => 'Khóa học cực kỳ chi tiết, giảng viên hỗ trợ tận tình, kiến thức bám sát thực tế tuyển dụng!',
                'instructor_reply' => 'Cảm ơn Nam rất nhiều! Chúc bạn sớm áp dụng thành công kiến thức vào các dự án lớn.',
            ]
        );

        CourseReview::updateOrCreate(
            ['user_id' => $students[1]->id, 'course_id' => $course1->id],
            [
                'rating' => 5,
                'comment' => 'Giáo trình rất bài bản và dễ hiểu. Phần Eloquent relationships giải thích rõ bản chất truy vấn ngầm.',
                'instructor_reply' => null,
            ]
        );

        CourseReview::updateOrCreate(
            ['user_id' => $students[2]->id, 'course_id' => $course1->id],
            [
                'rating' => 4,
                'comment' => 'Khóa học rất hay, mong thầy bổ sung thêm video ví dụ về Event, Listener và Broadcast Socket.',
                'instructor_reply' => 'Chào Thắng, thầy đã ghi nhận và chuẩn bị ra mắt 1 chương bổ sung về Real-time WebSockets trong tuần tới nhé!',
            ]
        );

        // 9. Tạo Lịch sử Rút tiền (Module 5: SCR-INS-06)
        InstructorPayout::updateOrCreate(
            ['instructor_id' => $instructor->id, 'amount' => 5000000.00, 'status' => 'approved'],
            [
                'receipt_image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&q=80&w=400',
                'note' => 'Đã giải ngân qua Internet Banking Vietcombank thành công.',
                'created_at' => now()->subDays(14),
                'updated_at' => now()->subDays(13),
            ]
        );

        InstructorPayout::updateOrCreate(
            ['instructor_id' => $instructor->id, 'amount' => 7000000.00, 'status' => 'approved'],
            [
                'receipt_image' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&q=80&w=400',
                'note' => 'Thanh toán đợt doanh thu khóa học đầu tháng.',
                'created_at' => now()->subDays(7),
                'updated_at' => now()->subDays(6),
            ]
        );

        InstructorPayout::updateOrCreate(
            ['instructor_id' => $instructor->id, 'amount' => 3000000.00, 'status' => 'pending'],
            [
                'receipt_image' => null,
                'note' => 'Yêu cầu rút doanh thu cuối tuần.',
                'created_at' => now()->subHours(8),
                'updated_at' => now()->subHours(8),
            ]
        );
    }
}
