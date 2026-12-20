<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Instructor\DashboardController;
use App\Http\Controllers\Instructor\CourseController;
use App\Http\Controllers\Instructor\ChapterController;
use App\Http\Controllers\Instructor\LessonController;
use App\Http\Controllers\Instructor\QuizController;
use App\Http\Controllers\Instructor\ReviewController;
use App\Http\Controllers\Instructor\WalletController;
use App\Http\Controllers\Instructor\ProfileController as InstructorProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\CourseModerationController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PayoutController as AdminPayoutController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Student\HomeController as StudentHomeController;
use App\Http\Controllers\Student\CartCheckoutController;
use App\Http\Controllers\Student\LearningController;
use App\Http\Controllers\Student\CertificateController;
use App\Http\Controllers\Student\ProfileController;

/*
|--------------------------------------------------------------------------
| PUBLIC & STUDENT STOREFRONT ROUTES (PHÂN HỆ HỌC VIÊN & CÔNG CỘNG)
|--------------------------------------------------------------------------
| 1. SCR-STU-01, 02, 03: Trang chủ, Danh mục & Bộ lọc, Chi tiết Khóa học
| 2. SCR-STU-04, 05: Giỏ hàng, Coupon, Thanh toán VNPAY & Kích hoạt tự động
| 3. SCR-STU-06: Khóa học của tôi (My Learning)
| 4. SCR-STU-07, 08: Phòng học Trực tuyến, Ghi chú, Đánh giá & Quiz tự động
| 5. SCR-STU-09: Chứng chỉ Điện tử & Tra cứu Xác thực QR công khai
| 6. SCR-STU-10: Hồ sơ Cá nhân & Lịch sử Đơn hàng
*/

// MODULE 1: PUBLIC STOREFRONT
Route::get('/', [StudentHomeController::class, 'index'])->name('home');
Route::get('/courses', [StudentHomeController::class, 'catalog'])->name('courses.catalog');
Route::get('/courses/{slug}', [StudentHomeController::class, 'show'])->name('courses.show');

// MODULE 5: PUBLIC CERTIFICATE & VERIFICATION
Route::get('/verify-certificate', [CertificateController::class, 'verifyForm'])->name('certificates.verify');
Route::get('/certificates/{code}', [CertificateController::class, 'show'])->name('certificates.show');

// MODULE 2: CART, COUPON & VNPAY CHECKOUT
Route::get('/cart', [CartCheckoutController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{course}', [CartCheckoutController::class, 'add'])->name('cart.add');
Route::delete('/cart/remove/{course}', [CartCheckoutController::class, 'remove'])->name('cart.remove');
Route::post('/cart/buy-now/{course}', [CartCheckoutController::class, 'buyNow'])->name('cart.buy-now');
Route::post('/cart/coupon', [CartCheckoutController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::delete('/cart/coupon', [CartCheckoutController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/checkout', [CartCheckoutController::class, 'checkout'])->name('checkout.process');
Route::post('/courses/{course}/enroll-free', [CartCheckoutController::class, 'enrollFree'])->name('courses.enroll-free');
Route::get('/payment/vnpay-return', [CartCheckoutController::class, 'vnpayReturn'])->name('payment.vnpay.return');
Route::get('/payment/vnpay-sandbox/{order}', [CartCheckoutController::class, 'vnpaySandbox'])->name('payment.vnpay.sandbox');
Route::post('/payment/vnpay-sandbox/{order}/simulate', [CartCheckoutController::class, 'vnpaySandboxSimulate'])->name('payment.vnpay.simulate');
Route::get('/payment/result/{order}', [CartCheckoutController::class, 'result'])->name('payment.result');

// MODULE 3 & 4: MY LEARNING, LEARNING PLAYER, NOTES, REVIEWS & QUIZ
Route::get('/my-learning', [LearningController::class, 'myLearning'])->name('student.my-learning');
Route::get('/learn/{course}', [LearningController::class, 'watch'])->name('student.learn');
Route::post('/learn/{course}/lessons/{lesson}/complete', [LearningController::class, 'toggleComplete'])->name('student.lessons.complete');
Route::post('/learn/{course}/lessons/{lesson}/notes', [LearningController::class, 'storeNote'])->name('student.notes.store');
Route::delete('/learn/notes/{note}', [LearningController::class, 'destroyNote'])->name('student.notes.destroy');
Route::post('/learn/{course}/review', [LearningController::class, 'storeReview'])->name('student.reviews.store');
Route::post('/learn/{course}/quizzes/{quiz}/submit', [LearningController::class, 'submitQuiz'])->name('student.quizzes.submit');

// MODULE 6: STUDENT PROFILE & ORDER HISTORY
Route::get('/profile', [ProfileController::class, 'index'])->name('student.profile');
Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('student.profile.update');
Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('student.profile.password');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES (XÁC THỰC: 1 ĐĂNG NHẬP + 2 ĐĂNG KÝ RIÊNG BIỆT)
|--------------------------------------------------------------------------
| Theo đề xuất của Giảng viên hướng dẫn:
| 1. Form Đăng nhập chung: /login (tự động điều hướng theo Role)
| 2. Form 1: Đăng ký Học viên: /register/student (hoặc /register)
| 3. Form 2: Đăng ký Giảng viên Đối tác: /register/instructor
| 4. Đăng xuất: /logout
*/
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/register', [AuthController::class, 'showStudentRegisterForm'])->name('register');
Route::get('/register/student', [AuthController::class, 'showStudentRegisterForm'])->name('register.student');
Route::post('/register/student', [AuthController::class, 'registerStudent'])->name('register.student.post');

Route::get('/register/instructor', [AuthController::class, 'showInstructorRegisterForm'])->name('register.instructor');
Route::post('/register/instructor', [AuthController::class, 'registerInstructor'])->name('register.instructor.post');

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| INSTRUCTOR PORTAL ROUTES (PHÂN HỆ GIẢNG VIÊN)
|--------------------------------------------------------------------------
| Toàn bộ 5 Modules chức năng cho Giảng viên:
| 1. Dashboard KPI & Tiến độ Học viên (SCR-INS-01A, SCR-INS-01B)
| 2. Quản lý Khóa học & Soạn Giáo trình (SCR-INS-02, SCR-INS-03)
| 3. Ngân hàng Đề thi Trắc nghiệm (SCR-INS-04)
| 4. Quản lý Đánh giá từ Học viên (SCR-INS-05)
| 5. Ví Doanh thu & Lệnh Rút tiền (SCR-INS-06)
*/

Route::prefix('instructor')->name('instructor.')->group(function () {

    // Chuyển đổi giao diện qua lại (Theme Switcher: 'modern' <-> 'minimal')
    Route::get('/switch-theme/{theme}', function ($theme) {
        if (in_array($theme, ['modern', 'minimal'])) {
            session(['ui_theme' => $theme]);
        }
        return back();
    })->name('switch-theme');

    // MODULE 1: DASHBOARD & HỌC VIÊN
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/students', [DashboardController::class, 'students'])->name('students');

    // MODULE 2: KHÓA HỌC & GIÁO TRÌNH
    Route::resource('courses', CourseController::class);
    Route::get('/courses/{course}/curriculum', [CourseController::class, 'curriculum'])->name('courses.curriculum');
    Route::get('/courses/{course}/preview', [CourseController::class, 'previewAsStudent'])->name('courses.preview');
    Route::post('/courses/{course}/submit-review', [CourseController::class, 'submitForReview'])->name('courses.submit-for-review');

    // Chương học (Chapters)
    Route::post('/courses/{course}/chapters', [ChapterController::class, 'store'])->name('chapters.store');
    Route::put('/chapters/{chapter}', [ChapterController::class, 'update'])->name('chapters.update');
    Route::delete('/chapters/{chapter}', [ChapterController::class, 'destroy'])->name('chapters.destroy');

    // Bài học (Lessons & EduMaster Lesson Studio)
    Route::post('/chapters/{chapter}/lessons', [LessonController::class, 'store'])->name('lessons.store');
    Route::put('/lessons/{lesson}', [LessonController::class, 'update'])->name('lessons.update');
    Route::put('/lessons/{lesson}/studio', [LessonController::class, 'saveStudio'])->name('lessons.studio-save');
    Route::post('/lessons/upload-asset', [LessonController::class, 'uploadAsset'])->name('lessons.upload-asset');
    Route::patch('/lessons/{lesson}/toggle-preview', [LessonController::class, 'togglePreview'])->name('lessons.toggle-preview');
    Route::delete('/lessons/{lesson}', [LessonController::class, 'destroy'])->name('lessons.destroy');

    // MODULE 3: ĐỀ THI QUIZ
    Route::get('/quizzes', [QuizController::class, 'index'])->name('quizzes.index');
    Route::get('/quizzes/{quiz}/builder', [QuizController::class, 'builder'])->name('quizzes.builder');
    Route::put('/quizzes/{quiz}', [QuizController::class, 'update'])->name('quizzes.update');
    Route::post('/quizzes/{quiz}/questions', [QuizController::class, 'storeQuestion'])->name('quizzes.questions.store');
    Route::delete('/quizzes/questions/{question}', [QuizController::class, 'destroyQuestion'])->name('quizzes.questions.destroy');

    // MODULE 4: ĐÁNH GIÁ & NHẬN XÉT
    Route::get('/reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::put('/reviews/{review}/reply', [ReviewController::class, 'reply'])->name('reviews.reply');

    // MODULE 5: VÍ & RÚT TIỀN
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');
    Route::put('/wallet/bank', [WalletController::class, 'updateBank'])->name('wallet.update-bank');
    Route::post('/wallet/payout', [WalletController::class, 'requestPayout'])->name('wallet.request-payout');

    // MODULE 6: HỒ SƠ & CÀI ĐẶT GIẢNG VIÊN
    Route::get('/profile', [InstructorProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [InstructorProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [InstructorProfileController::class, 'updatePassword'])->name('profile.password');
});

/*
|--------------------------------------------------------------------------
| ADMIN PORTAL ROUTES (PHÂN HỆ QUẢN TRỊ VIÊN - 7 MODULES)
|--------------------------------------------------------------------------
| 1. SCR-ADM-01: Dashboard Tổng quan Toàn sàn
| 2. SCR-ADM-02: Kiểm duyệt & Xuất bản Khóa học (+ Preview Player)
| 3. SCR-ADM-03: Quản lý Cây Danh mục Đào tạo
| 4. SCR-ADM-04: Quản lý Mã giảm giá (Coupons)
| 5. SCR-ADM-05: Quản trị Đơn hàng & Đối soát Giao dịch
| 6. SCR-ADM-06: Phê duyệt Yêu cầu Rút tiền Giảng viên
| 7. SCR-ADM-07: Quản trị Người dùng & Phân quyền
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // MODULE 1: DASHBOARD TOÀN SÀN
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // MODULE 2: KIỂM DUYỆT KHÓA HỌC
    Route::get('/courses', [CourseModerationController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [CourseModerationController::class, 'show'])->name('courses.show');
    Route::get('/courses/{course}/preview', [CourseModerationController::class, 'preview'])->name('courses.preview');
    Route::post('/courses/{course}/approve', [CourseModerationController::class, 'approve'])->name('courses.approve');
    Route::post('/courses/{course}/reject', [CourseModerationController::class, 'reject'])->name('courses.reject');

    // MODULE 3: QUẢN LÝ DANH MỤC ĐÀO TẠO
    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    // MODULE 4: QUẢN LÝ MÃ GIẢM GIÁ (COUPONS)
    Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
    Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
    Route::put('/coupons/{coupon}', [AdminCouponController::class, 'update'])->name('coupons.update');
    Route::delete('/coupons/{coupon}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');

    // MODULE 5: QUẢN TRỊ ĐƠN HÀNG & ĐỐI SOÁT
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');

    // MODULE 6: PHÊ DUYỆT YÊU CẦU RÚT TIỀN
    Route::get('/payouts', [AdminPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{payout}/approve', [AdminPayoutController::class, 'approve'])->name('payouts.approve');
    Route::post('/payouts/{payout}/reject', [AdminPayoutController::class, 'reject'])->name('payouts.reject');

    // MODULE 7: QUẢN TRỊ NGƯỜI DÙNG & PHÂN QUYỀN
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle-status');
});
