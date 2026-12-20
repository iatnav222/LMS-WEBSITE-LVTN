<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\CourseReview;
use App\Models\Enrollment;
use App\Models\InstructorProfile;
use App\Models\Lesson;
use App\Models\LessonNote;
use App\Models\LessonProgress;
use App\Models\Order;
use App\Models\QuizSubmission;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndCourseLifecycleTest extends TestCase
{
    public function test_full_e2e_course_lifecycle_from_creation_to_certificate(): void
    {
        Storage::fake('public');

        $instructor = User::where('role', 'instructor')->firstOrFail();
        $admin = User::where('role', 'admin')->firstOrFail();
        $student = User::where('role', 'student')->firstOrFail();
        $category = Category::firstOrFail();

        $profile = InstructorProfile::firstOrCreate(
            ['user_id' => $instructor->id],
            ['wallet_balance' => 0]
        );
        $walletBefore = (float) $profile->wallet_balance;

        $course = null;
        $coupon = null;
        $order = null;

        try {
            // =====================================================================
            // GIAI ĐOẠN 1: GIẢNG VIÊN TẠO KHÓA HỌC, SOẠN STUDIO & GỬI DUYỆT
            // =====================================================================

            // 1.1 Đăng nhập Giảng viên
            $this->post('/login', [
                'email' => $instructor->email,
                'password' => 'password123',
            ])->assertRedirect(route('instructor.dashboard'));

            // 1.2 Tạo khóa học mới (giá gốc 1.000.000đ, giá bán 500.000đ)
            $slug = 'khoa-hoc-e2e-full-' . uniqid();
            $createRes = $this->actingAs($instructor)->post(route('instructor.courses.store'), [
                'title' => 'Khóa học Kiểm thử E2E Toàn Quy Trình',
                'slug' => $slug,
                'category_id' => $category->id,
                'level' => 'beginner',
                'summary' => 'Khóa học kiểm thử toàn bộ vòng đời từ tạo -> duyệt -> mua -> học -> chứng chỉ.',
                'description' => 'Mô tả chi tiết khóa học E2E.',
                'original_price' => 1000000,
                'price' => 500000,
            ]);

            $course = Course::where('slug', $slug)->firstOrFail();
            $createRes->assertRedirect(route('instructor.courses.curriculum', $course->id));
            $this->assertEquals('draft', $course->status);

            // 1.3 Mở trình soạn thảo Lesson Studio
            $this->actingAs($instructor)
                ->get(route('instructor.courses.curriculum', $course->id))
                ->assertOk()
                ->assertSee('Khóa học Kiểm thử E2E Toàn Quy Trình');

            // 1.4 Tạo Chương 1
            $chRes = $this->actingAs($instructor)
                ->postJson(route('instructor.chapters.store', $course->id), [
                    'title' => 'Chương 1: Kiến thức nền tảng & Đánh giá',
                ])
                ->assertCreated();
            $chapterId = $chRes->json('chapter.id');

            // 1.5 Upload tài liệu PDF thật & tạo Bài giảng 1 (đa khối + Ôn tập nhanh + Tài liệu + Học thử)
            $pdfFile = UploadedFile::fake()->create('Tai-Lieu-E2E.pdf', 150, 'application/pdf');
            $uploadRes = $this->actingAs($instructor)
                ->postJson(route('instructor.lessons.upload-asset'), [
                    'category' => 'resource',
                    'file' => $pdfFile,
                ])
                ->assertOk();

            $lesson1Res = $this->actingAs($instructor)
                ->postJson(route('instructor.lessons.store', $chapterId), [
                    'title' => 'Bài 1: Giới thiệu & Kiến trúc hệ thống',
                    'type' => 'article',
                ])
                ->assertCreated();
            $lesson1Id = $lesson1Res->json('lesson.id');

            $this->actingAs($instructor)
                ->putJson(route('instructor.lessons.studio-save', $lesson1Id), [
                    'title' => 'Bài 1: Giới thiệu & Kiến trúc hệ thống',
                    'duration' => 12,
                    'freePreview' => true,
                    'kind' => 'content',
                    'blocks' => [
                        ['id' => 'b1', 'type' => 'video', 'url' => 'https://www.youtube.com/watch?v=MYyJ4PuL4pY', 'caption' => 'Video Bài 1'],
                        ['id' => 'b2', 'type' => 'heading', 'text' => '1. Tổng quan kiến trúc MVC'],
                        ['id' => 'b3', 'type' => 'text', 'text' => 'Laravel tổ chức mã nguồn rõ ràng theo mô hình MVC.'],
                        ['id' => 'b4', 'type' => 'callout', 'style' => 'tip', 'text' => 'Mẹo: Luôn tách logic rõ ràng.'],
                        ['id' => 'b5', 'type' => 'code', 'language' => 'php', 'code' => 'return view("student.learn");'],
                        [
                            'id' => 'b6',
                            'type' => 'quick_check',
                            'question' => 'Ôn tập nhanh: MVC gồm mấy thành phần?',
                            'options' => ['2 thành phần', '3 thành phần (Model - View - Controller)'],
                            'correctIndex' => 1,
                            'explanation' => 'MVC gồm Model, View và Controller.',
                        ],
                    ],
                    'resources' => [
                        [
                            'id' => 'r1',
                            'kind' => 'file',
                            'title' => $uploadRes->json('title'),
                            'ext' => $uploadRes->json('ext'),
                            'size' => $uploadRes->json('size'),
                            'url' => $uploadRes->json('url'),
                        ],
                    ],
                ])
                ->assertOk();

            // 1.6 Tạo Bài 2: Đề thi Quiz chính thức (2 câu hỏi, điểm đạt 80%)
            $lesson2Res = $this->actingAs($instructor)
                ->postJson(route('instructor.lessons.store', $chapterId), [
                    'title' => 'Bài 2: Kiểm tra cuối khóa',
                    'type' => 'quiz',
                ])
                ->assertCreated();
            $lesson2Id = $lesson2Res->json('lesson.id');

            $this->actingAs($instructor)
                ->putJson(route('instructor.lessons.studio-save', $lesson2Id), [
                    'title' => 'Bài 2: Kiểm tra cuối khóa',
                    'duration' => 15,
                    'freePreview' => false,
                    'kind' => 'exam',
                    'exam' => [
                        'passPercentage' => 80,
                        'timeLimit' => 15,
                        'questions' => [
                            [
                                'id' => 'q1',
                                'question' => 'Câu 1: Cổng thanh toán chính của EduMaster LMS là gì?',
                                'options' => ['VNPAY', 'PayPal', 'Stripe', 'Bitcoin'],
                                'correctIndex' => 0,
                                'explanation' => 'Hệ thống chuẩn hóa cổng thanh toán VNPAY.',
                            ],
                            [
                                'id' => 'q2',
                                'question' => 'Câu 2: Tỷ lệ chia sẻ doanh thu Giảng viên / Sàn là bao nhiêu?',
                                'options' => ['50/50', '70/30', '60/40', '80/20'],
                                'correctIndex' => 1,
                                'explanation' => 'Giảng viên nhận 70%, sàn giữ 30% phí vận hành.',
                            ],
                        ],
                    ],
                ])
                ->assertOk();

            // 1.7 Giảng viên xem trước phòng học như Học viên
            $this->actingAs($instructor)
                ->get(route('instructor.courses.preview', [$course->id, 'lesson' => $lesson1Id]))
                ->assertOk()
                ->assertSee('1. Tổng quan kiến trúc MVC')
                ->assertSee('Tai-Lieu-E2E.pdf');

            // 1.8 Giảng viên bấm Gửi duyệt -> status = pending & bị khóa chỉnh sửa
            $this->actingAs($instructor)
                ->post(route('instructor.courses.submit-for-review', $course->id))
                ->assertRedirect();

            $course->refresh();
            $this->assertEquals('pending', $course->status);

            $this->actingAs($instructor)
                ->putJson(route('instructor.lessons.studio-save', $lesson1Id), [
                    'title' => 'Thử sửa trái phép khi pending',
                    'kind' => 'content',
                ])
                ->assertForbidden();

            // =====================================================================
            // GIAI ĐOẠN 2: ADMIN KIỂM DUYỆT (THỬ TỪ CHỐI -> GỬI LẠI -> PHÊ DUYỆT)
            // =====================================================================

            // 2.1 Admin xem danh sách chờ duyệt & trang chi tiết thẩm định + Preview Player
            $this->actingAs($admin)
                ->get(route('admin.courses.index', ['status' => 'pending']))
                ->assertOk()
                ->assertSee('Khóa học Kiểm thử E2E Toàn Quy Trình');

            $this->actingAs($admin)
                ->get(route('admin.courses.show', $course->id))
                ->assertOk()
                ->assertSee('Bài 1: Giới thiệu & Kiến trúc hệ thống')
                ->assertSee('Bài 2: Kiểm tra cuối khóa');

            $this->actingAs($admin)
                ->get(route('admin.courses.preview', [$course->id, 'lesson' => $lesson1Id]))
                ->assertOk()
                ->assertSee('Tai-Lieu-E2E.pdf');

            // 2.2 Admin thử Từ chối (Reject) kèm lý do
            $this->actingAs($admin)
                ->post(route('admin.courses.reject', $course->id), [
                    'rejection_reason' => 'Cần bổ sung thêm ví dụ minh họa ở bài 1.',
                ])
                ->assertRedirect();

            $course->refresh();
            $this->assertEquals('rejected', $course->status);
            $this->assertEquals('Cần bổ sung thêm ví dụ minh họa ở bài 1.', $course->rejection_reason);

            // 2.3 Giảng viên gửi duyệt lại & Admin Phê duyệt Xuất bản (Approve)
            $this->actingAs($instructor)
                ->post(route('instructor.courses.submit-for-review', $course->id))
                ->assertRedirect();
            $this->assertEquals('pending', $course->fresh()->status);

            $this->actingAs($admin)
                ->post(route('admin.courses.approve', $course->id))
                ->assertRedirect();

            $course->refresh();
            $this->assertEquals('published', $course->status);
            $this->assertNull($course->rejection_reason);

            // =====================================================================
            // GIAI ĐOẠN 3: HỌC VIÊN MUA KHÓA HỌC, ÁP COUPON & THANH TOÁN VNPAY
            // =====================================================================

            // Tạo mã Coupon test giảm 20% (500.000đ -> giảm 100.000đ -> còn 400.000đ)
            $coupon = Coupon::create([
                'code' => 'E2ETEST20_' . rand(100, 999),
                'discount_type' => 'percentage',
                'discount_value' => 20,
                'max_uses' => 10,
                'used_count' => 0,
                'expires_at' => now()->addDays(7),
            ]);

            // 3.1 Học viên xem Trang chi tiết khóa học công khai (chưa mua)
            $this->actingAs($student)
                ->get(route('courses.show', $course->slug))
                ->assertOk()
                ->assertSee('Khóa học Kiểm thử E2E Toàn Quy Trình')
                ->assertSee('Xem thử');

            // 3.2 Học viên thêm khóa vào giỏ hàng & áp mã giảm giá 20%
            $this->actingAs($student)
                ->post(route('cart.add', $course->id))
                ->assertRedirect();

            $this->actingAs($student)
                ->post(route('cart.coupon.apply'), ['code' => $coupon->code])
                ->assertRedirect();

            $this->actingAs($student)
                ->get(route('cart.index'))
                ->assertOk()
                ->assertSee($coupon->code)
                ->assertSee('400.000');

            // 3.3 Học viên bấm Thanh toán -> kiểm tra chuyển hướng VNPAY thật (nếu đã cấu hình key) hoặc Sandbox nội bộ
            $checkoutRes = $this->actingAs($student)->post(route('checkout.process'));
            $order = Order::where('user_id', $student->id)
                ->whereHas('items', fn ($q) => $q->where('course_id', $course->id))
                ->latest('id')
                ->firstOrFail();

            $this->assertEquals('pending', $order->payment_status);
            $this->assertEquals('vnpay', $order->payment_method);
            $this->assertEquals(500000.00, (float) $order->total_amount);
            $this->assertEquals(100000.00, (float) $order->discount_amount);
            $this->assertEquals(400000.00, (float) $order->final_amount);

            $tmnCode = trim((string) config('services.vnpay.tmn_code'));
            $hashSecret = trim((string) config('services.vnpay.hash_secret'));

            if ($tmnCode !== '' && $hashSecret !== '') {
                // Kiểm tra URL chuyển hướng sang cổng VNPAY Sandbox thật có đầy đủ chữ ký HMAC-SHA512 & vnp_ExpireDate
                $redirectUrl = (string) $checkoutRes->headers->get('Location');
                $this->assertStringContainsString('vnpayment.vn', $redirectUrl);
                $this->assertStringContainsString('vnp_Amount=40000000', $redirectUrl);
                $this->assertStringContainsString('vnp_ExpireDate=', $redirectUrl);
                $this->assertStringContainsString('vnp_SecureHash=', $redirectUrl);

                // 3.4 Giả lập VNPAY gọi về /payment/vnpay-return với chữ ký HMAC-SHA512 hợp lệ & vnp_ResponseCode=00
                $returnParams = [
                    'vnp_Amount' => '40000000',
                    'vnp_BankCode' => 'NCB',
                    'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->order_code . ' EduMaster LMS',
                    'vnp_ResponseCode' => '00',
                    'vnp_TmnCode' => $tmnCode,
                    'vnp_TransactionNo' => '14998877',
                    'vnp_TxnRef' => $order->order_code,
                ];
                ksort($returnParams);
                $hashData = '';
                $i = 0;
                foreach ($returnParams as $k => $v) {
                    $hashData .= ($i === 1 ? '&' : '') . urlencode($k) . '=' . urlencode($v);
                    $i = 1;
                }
                $returnParams['vnp_SecureHash'] = hash_hmac('sha512', $hashData, $hashSecret);

                $this->actingAs($student)
                    ->get(route('payment.vnpay.return', $returnParams))
                    ->assertRedirect(route('payment.result', $order->id));

                // Kiểm tra chống cộng tiền 2 lần (Idempotency) nếu F5 lại Return URL
                $this->actingAs($student)
                    ->get(route('payment.vnpay.return', $returnParams))
                    ->assertRedirect(route('payment.result', $order->id));
            } else {
                $checkoutRes->assertRedirect(route('payment.vnpay.sandbox', $order->id));

                $this->actingAs($student)
                    ->get(route('payment.vnpay.sandbox', $order->id))
                    ->assertOk()
                    ->assertSee($order->order_code);

                $this->actingAs($student)
                    ->post(route('payment.vnpay.simulate', $order->id), ['outcome' => 'success'])
                    ->assertRedirect(route('payment.result', $order->id));
            }

            // 3.5 Kiểm tra trang kết quả thanh toán & đối soát ACID (Đơn hàng, Coupon, Ghi danh, Ví 70%)
            $this->actingAs($student)
                ->get(route('payment.result', $order->id))
                ->assertOk()
                ->assertSee('Thanh toán thành công');

            $order->refresh();
            $coupon->refresh();
            $profile->refresh();

            $this->assertEquals('completed', $order->payment_status);
            $this->assertNotNull($order->transaction_id);
            $this->assertEquals(1, $coupon->used_count);
            $this->assertTrue(
                Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->exists(),
                'Học viên phải được tự động ghi danh sau khi thanh toán'
            );
            // 70% của 400.000đ = 280.000đ
            $this->assertEquals($walletBefore + 280000.00, (float) $profile->wallet_balance);

            // Admin kiểm tra thấy đơn hàng trong SCR-ADM-05
            $this->actingAs($admin)
                ->get(route('admin.orders.index', ['search' => $order->order_code]))
                ->assertOk()
                ->assertSee($order->order_code);

            // =====================================================================
            // GIAI ĐOẠN 4: HỌC VIÊN HỌC BÀI, GHI CHÚ, LÀM QUIZ & NHẬN CHỨNG CHỈ
            // =====================================================================

            // 4.1 Vào "Khóa học của tôi" (My Learning) -> thấy 0/2 bài (0%)
            $this->actingAs($student)
                ->get(route('student.my-learning'))
                ->assertOk()
                ->assertSee('Khóa học Kiểm thử E2E Toàn Quy Trình');

            // 4.2 Vào Phòng học trực tuyến Bài 1 (Dark Mode Studio + Ôn tập nhanh + Tài liệu)
            $this->actingAs($student)
                ->get(route('student.learn', [$course->id, 'lesson' => $lesson1Id]))
                ->assertOk()
                ->assertSee('1. Tổng quan kiến trúc MVC')
                ->assertSee('Ôn tập nhanh: MVC gồm mấy thành phần?')
                ->assertSee('Tai-Lieu-E2E.pdf')
                ->assertSee('Tài liệu (1)');

            // 4.3 Học viên tạo Ghi chú tự động qua AJAX (bắt mốc 02:35 = 155s không reload trang) & kiểm tra xóa AJAX
            $noteRes = $this->actingAs($student)
                ->postJson(route('student.notes.store', [$course->id, $lesson1Id]), [
                    'timestamp_second' => 155,
                    'content' => 'Ghi chú quan trọng về mô hình MVC.',
                ])
                ->assertCreated()
                ->assertJsonPath('success', true)
                ->assertJsonPath('note.formatted_time', '02:35');

            $createdNoteId = $noteRes->json('note.id');

            $this->assertTrue(
                LessonNote::where('id', $createdNoteId)
                    ->where('user_id', $student->id)
                    ->where('lesson_id', $lesson1Id)
                    ->where('timestamp_second', 155)
                    ->exists()
            );

            $this->actingAs($student)
                ->deleteJson(route('student.notes.destroy', $createdNoteId))
                ->assertOk()
                ->assertJsonPath('success', true);

            // 4.4 Học viên đánh dấu hoàn thành Bài 1 (50% - chưa đủ cấp chứng chỉ)
            $this->actingAs($student)
                ->post(route('student.lessons.complete', [$course->id, $lesson1Id]))
                ->assertRedirect();

            $this->assertTrue(
                LessonProgress::where('user_id', $student->id)
                    ->where('lesson_id', $lesson1Id)
                    ->where('is_completed', true)
                    ->exists()
            );
            $this->assertNull(
                Certificate::where('user_id', $student->id)->where('course_id', $course->id)->first(),
                'Chưa hoàn thành 100% thì chưa được cấp chứng chỉ'
            );

            // 4.5 Học viên làm Bài 2 (Đề thi Quiz chính thức)
            $lesson2 = Lesson::with('quiz.questions.answers')->findOrFail($lesson2Id);
            $quiz = $lesson2->quiz;

            // 4.5a Thử nộp sai hết (0% < 80%) -> Chưa đạt, chưa cấp chứng chỉ
            $wrongAnswers = [];
            foreach ($quiz->questions as $q) {
                $wrongAns = $q->answers->firstWhere('is_correct', false);
                $wrongAnswers[$q->id] = $wrongAns->id;
            }

            $this->actingAs($student)
                ->post(route('student.quizzes.submit', [$course->id, $quiz->id]), [
                    'answers' => $wrongAnswers,
                ])
                ->assertRedirect(route('student.learn', [$course->id, 'lesson' => $lesson2Id]));

            $failedSub = QuizSubmission::where('user_id', $student->id)->where('quiz_id', $quiz->id)->latest('id')->firstOrFail();
            $this->assertEquals(0, $failedSub->score);
            $this->assertFalse((bool) $failedSub->is_passed);
            $this->assertNull(
                Certificate::where('user_id', $student->id)->where('course_id', $course->id)->first()
            );

            // 4.5b Làm lại & nộp đúng 2/2 câu (100% >= 80%) -> Đạt Quiz -> Tự hoàn thành 100% -> Cấp Chứng chỉ tự động!
            $correctAnswers = [];
            foreach ($quiz->questions as $q) {
                $rightAns = $q->answers->firstWhere('is_correct', true);
                $correctAnswers[$q->id] = $rightAns->id;
            }

            $this->actingAs($student)
                ->post(route('student.quizzes.submit', [$course->id, $quiz->id]), [
                    'answers' => $correctAnswers,
                ])
                ->assertRedirect(route('student.learn', [$course->id, 'lesson' => $lesson2Id]));

            $passedSub = QuizSubmission::where('user_id', $student->id)->where('quiz_id', $quiz->id)->latest('id')->firstOrFail();
            $this->assertEquals(100, $passedSub->score);
            $this->assertTrue((bool) $passedSub->is_passed);

            // 4.6 Xác minh hoàn thành 100% & Chứng chỉ điện tử + Tra cứu QR công khai
            $enrollment = Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->firstOrFail();
            $this->assertNotNull($enrollment->completed_at);

            $certificate = Certificate::where('user_id', $student->id)->where('course_id', $course->id)->firstOrFail();
            $this->assertStringStartsWith('CERT-', $certificate->certificate_code);

            // Xem trang Chứng chỉ (có tên học viên, tên khóa, mã chứng chỉ)
            $this->actingAs($student)
                ->get(route('certificates.show', $certificate->certificate_code))
                ->assertOk()
                ->assertSee($student->name)
                ->assertSee('Khóa học Kiểm thử E2E Toàn Quy Trình')
                ->assertSee($certificate->certificate_code);

            // Tra cứu xác thực công khai (Khách vãng lai không cần đăng nhập)
            auth()->logout();
            $this->get(route('certificates.verify', ['code' => $certificate->certificate_code]))
                ->assertOk()
                ->assertSee($student->name)
                ->assertSee($certificate->certificate_code);

            // 4.7 Học viên gửi đánh giá 5 sao & Giảng viên xem được đánh giá
            $this->actingAs($student)
                ->post(route('student.reviews.store', $course->id), [
                    'rating' => 5,
                    'comment' => 'Khóa học rất chi tiết, thực hành dễ hiểu!',
                ])
                ->assertRedirect();

            $this->assertTrue(
                CourseReview::where('user_id', $student->id)->where('course_id', $course->id)->where('rating', 5)->exists()
            );

            $this->actingAs($instructor)
                ->get(route('instructor.reviews.index'))
                ->assertOk()
                ->assertSee('Khóa học rất chi tiết, thực hành dễ hiểu!');
        } finally {
            // Dọn dẹp sạch dữ liệu kiểm thử và hoàn nguyên số dư ví giảng viên về đúng ban đầu
            if ($order) {
                $order->items()->delete();
                $order->delete();
            }
            if ($course) {
                Certificate::where('course_id', $course->id)->delete();
                Enrollment::where('course_id', $course->id)->delete();
                CourseReview::where('course_id', $course->id)->delete();
                $course->delete();
            }
            if ($coupon) {
                $coupon->delete();
            }
            $profile->update(['wallet_balance' => $walletBefore]);
        }
    }
}
