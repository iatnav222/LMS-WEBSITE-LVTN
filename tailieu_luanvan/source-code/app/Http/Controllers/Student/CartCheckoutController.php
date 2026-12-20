<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\InstructorProfile;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CartCheckoutController extends Controller
{
    /**
     * SCR-STU-04: Giỏ hàng & Thanh toán (Cart & Checkout VNPAY)
     */
    public function index()
    {
        $cartIds = session('cart', []);
        $user = auth()->user();

        $courses = Course::with(['instructor', 'category'])
            ->whereIn('id', $cartIds)
            ->where('status', 'published')
            ->get();

        // Loại bỏ các khóa học đã sở hữu (nếu học viên đã đăng nhập)
        if ($user) {
            $enrolledIds = Enrollment::where('user_id', $user->id)->pluck('course_id')->toArray();
            $courses = $courses->reject(fn ($c) => in_array($c->id, $enrolledIds))->values();
            session(['cart' => $courses->pluck('id')->toArray()]);
        }

        $totalAmount = (float) $courses->sum('price');

        // Kiểm tra mã giảm giá trong session (nếu có)
        $coupon = null;
        $discountAmount = 0.0;
        $couponCode = session('cart_coupon');

        if ($couponCode && $totalAmount > 0) {
            $found = Coupon::where('code', $couponCode)->first();
            if ($found && $this->isCouponValid($found)) {
                $coupon = $found;
                $discountAmount = $this->calculateDiscount($found, $totalAmount);
            } else {
                session()->forget('cart_coupon');
            }
        }

        $finalAmount = max(0.0, $totalAmount - $discountAmount);
        $vnpayConfigured = !empty(config('services.vnpay.tmn_code')) && !empty(config('services.vnpay.hash_secret'));

        return view('student.cart', compact(
            'courses',
            'totalAmount',
            'coupon',
            'discountAmount',
            'finalAmount',
            'vnpayConfigured'
        ));
    }

    /**
     * Thêm khóa học vào giỏ hàng
     */
    public function add(Course $course)
    {
        if ($course->status !== 'published') {
            return back()->with('error', 'Khóa học hiện chưa được mở bán.');
        }

        $user = auth()->user();
        if ($user) {
            if ($course->instructor_id === $user->id) {
                return back()->with('error', 'Bạn là tác giả của khóa học này.');
            }
            if (Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
                return redirect()->route('student.learn', $course->id)
                    ->with('success', 'Bạn đã sở hữu khóa học này rồi!');
            }
        }

        $cart = session('cart', []);
        if (!in_array($course->id, $cart)) {
            $cart[] = $course->id;
            session(['cart' => $cart]);
        }

        return back()->with('success', "Đã thêm \"{$course->title}\" vào giỏ hàng.");
    }

    /**
     * Mua ngay -> Thêm vào giỏ và chuyển thẳng sang trang Thanh toán
     */
    public function buyNow(Course $course)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập tài khoản Học viên để mua khóa học.');
        }

        $this->add($course);

        return redirect()->route('cart.index');
    }

    /**
     * Xóa khóa học khỏi giỏ hàng
     */
    public function remove(Course $course)
    {
        $cart = array_values(array_filter(session('cart', []), fn ($id) => (int) $id !== $course->id));
        session(['cart' => $cart]);

        if (empty($cart)) {
            session()->forget('cart_coupon');
        }

        return back()->with('success', 'Đã xóa khóa học khỏi giỏ hàng.');
    }

    /**
     * Áp dụng Mã giảm giá (Coupon)
     */
    public function applyCoupon(Request $request)
    {
        $code = strtoupper(trim((string) $request->input('code')));
        if ($code === '') {
            return back()->with('error', 'Vui lòng nhập mã giảm giá.');
        }

        $coupon = Coupon::where('code', $code)->first();
        if (!$coupon) {
            return back()->with('error', "Mã giảm giá \"{$code}\" không tồn tại.");
        }

        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return back()->with('error', "Mã giảm giá \"{$code}\" đã hết hạn sử dụng.");
        }

        if ($coupon->used_count >= $coupon->max_uses) {
            return back()->with('error', "Mã giảm giá \"{$code}\" đã hết lượt sử dụng.");
        }

        session(['cart_coupon' => $coupon->code]);

        return back()->with('success', "Đã áp dụng mã giảm giá \"{$coupon->code}\" thành công!");
    }

    /**
     * Gỡ mã giảm giá
     */
    public function removeCoupon()
    {
        session()->forget('cart_coupon');
        return back()->with('success', 'Đã gỡ mã giảm giá.');
    }

    /**
     * Ghi danh tức thì cho khóa học Miễn phí (price = 0)
     */
    public function enrollFree(Course $course)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đăng ký khóa học miễn phí.');
        }

        if ($course->status !== 'published' || (float) $course->price > 0) {
            return back()->with('error', 'Khóa học này không thuộc diện đăng ký miễn phí.');
        }

        $user = auth()->user();

        if (Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists()) {
            return redirect()->route('student.learn', $course->id);
        }

        DB::transaction(function () use ($user, $course) {
            $order = Order::create([
                'order_code' => 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'coupon_id' => null,
                'total_amount' => 0,
                'discount_amount' => 0,
                'final_amount' => 0,
                'payment_method' => 'free',
                'payment_status' => 'completed',
                'transaction_id' => 'FREE-' . strtoupper(Str::random(8)),
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'course_id' => $course->id,
                'price' => 0,
            ]);

            Enrollment::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['enrolled_at' => now()]
            );
        });

        return redirect()->route('student.learn', $course->id)
            ->with('success', "Đăng ký miễn phí thành công! Chúc bạn học tốt khóa \"{$course->title}\".");
    }

    /**
     * Khởi tạo đơn hàng & Chuyển hướng sang Cổng thanh toán VNPAY (hoặc Sandbox nội bộ khi chưa dán key)
     */
    public function checkout(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để tiến hành thanh toán.');
        }

        $user = auth()->user();
        $cartIds = session('cart', []);

        $courses = Course::whereIn('id', $cartIds)->where('status', 'published')->get();
        $enrolledIds = Enrollment::where('user_id', $user->id)->pluck('course_id')->toArray();
        $courses = $courses->reject(fn ($c) => in_array($c->id, $enrolledIds) || $c->instructor_id === $user->id)->values();

        if ($courses->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống hoặc các khóa học đã được ghi danh.');
        }

        $totalAmount = (float) $courses->sum('price');
        $coupon = null;
        $discountAmount = 0.0;

        if ($code = session('cart_coupon')) {
            $found = Coupon::where('code', $code)->first();
            if ($found && $this->isCouponValid($found)) {
                $coupon = $found;
                $discountAmount = $this->calculateDiscount($found, $totalAmount);
            }
        }

        $finalAmount = max(0.0, round($totalAmount - $discountAmount, 2));

        $order = DB::transaction(function () use ($user, $courses, $coupon, $totalAmount, $discountAmount, $finalAmount) {
            $order = Order::create([
                'order_code' => 'ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'user_id' => $user->id,
                'coupon_id' => $coupon?->id,
                'total_amount' => $totalAmount,
                'discount_amount' => $discountAmount,
                'final_amount' => $finalAmount,
                'payment_method' => $finalAmount == 0 ? 'free' : 'vnpay',
                'payment_status' => 'pending',
                'transaction_id' => null,
            ]);

            foreach ($courses as $course) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'course_id' => $course->id,
                    'price' => $course->price,
                ]);
            }

            return $order;
        });

        // Trường hợp đơn hàng 0đ (áp coupon giảm 100% hoặc khóa miễn phí)
        if ($finalAmount == 0) {
            $this->completeOrder($order, 'FREE-' . strtoupper(Str::random(8)));
            return redirect()->route('payment.result', $order->id);
        }

        // Kiểm tra cấu hình Key VNPAY Sandbox trong .env
        $tmnCode = trim((string) config('services.vnpay.tmn_code'));
        $hashSecret = trim((string) config('services.vnpay.hash_secret'));

        if ($tmnCode !== '' && $hashSecret !== '') {
            // Chuyển hướng sang Cổng VNPAY Sandbox thật với chữ ký bảo mật HMAC-SHA512
            $vnpUrl = $this->buildVnpayPaymentUrl($order, $request->ip() ?: '127.0.0.1');
            return redirect()->away($vnpUrl);
        }

        // Nếu chưa dán 2 key VNPAY vào .env -> mở trang VNPAY Sandbox Preview nội bộ để test ngay
        return redirect()->route('payment.vnpay.sandbox', $order->id);
    }

    /**
     * Xử lý kết quả trả về từ Cổng VNPAY Sandbox thật (/payment/vnpay-return)
     */
    public function vnpayReturn(Request $request)
    {
        $hashSecret = trim((string) config('services.vnpay.hash_secret'));
        $vnpSecureHash = (string) $request->query('vnp_SecureHash', '');

        $inputData = [];
        foreach ($request->query() as $key => $value) {
            if (str_starts_with($key, 'vnp_') && $key !== 'vnp_SecureHash' && $key !== 'vnp_SecureHashType') {
                $inputData[$key] = $value;
            }
        }
        ksort($inputData);

        $hashData = '';
        $i = 0;
        foreach ($inputData as $key => $value) {
            $hashData .= ($i === 1 ? '&' : '') . urlencode($key) . '=' . urlencode((string) $value);
            $i = 1;
        }

        $expectedHash = hash_hmac('sha512', $hashData, $hashSecret);
        $orderCode = (string) $request->query('vnp_TxnRef', '');
        $order = Order::where('order_code', $orderCode)->first();

        if (!$order) {
            return redirect()->route('home')->with('error', 'Không tìm thấy đơn hàng tương ứng với giao dịch VNPAY.');
        }

        $expectedAmount = (int) round(((float) $order->final_amount) * 100);
        $returnedAmount = $request->query('vnp_Amount');
        $amountMatches = ($returnedAmount === null) || ((int) $returnedAmount === $expectedAmount);

        if ($hashSecret !== '' && hash_equals($expectedHash, $vnpSecureHash) && $request->query('vnp_ResponseCode') === '00' && $amountMatches) {
            $txNo = (string) $request->query('vnp_TransactionNo', 'VNP' . time());
            $this->completeOrder($order, $txNo);
        } else {
            if ($order->payment_status === 'pending') {
                $order->update(['payment_status' => 'failed']);
            }
        }

        return redirect()->route('payment.result', $order->id);
    }

    /**
     * Trang VNPAY Sandbox Preview (dùng khi chưa dán VNP_TMN_CODE & VNP_HASH_SECRET vào .env)
     */
    public function vnpaySandbox(Order $order)
    {
        if (!auth()->check() || ($order->user_id !== auth()->id() && !auth()->user()->isAdmin())) {
            abort(403);
        }

        $order->load(['items.course', 'coupon']);

        return view('student.vnpay_sandbox', compact('order'));
    }

    /**
     * Giả lập phản hồi VNPAY (Thành công / Hủy giao dịch) trong chế độ chưa dán Key
     */
    public function vnpaySandboxSimulate(Request $request, Order $order)
    {
        if (!auth()->check() || ($order->user_id !== auth()->id() && !auth()->user()->isAdmin())) {
            abort(403);
        }

        $outcome = $request->input('outcome', 'success');

        if ($outcome === 'success') {
            $this->completeOrder($order, 'VNP' . date('YmdHis') . rand(10, 99));
        } else {
            if ($order->payment_status === 'pending') {
                $order->update(['payment_status' => 'failed']);
            }
        }

        return redirect()->route('payment.result', $order->id);
    }

    /**
     * SCR-STU-05: Màn hình Kết quả Thanh toán (Payment Status)
     */
    public function result(Order $order)
    {
        if (!auth()->check() || ($order->user_id !== auth()->id() && !auth()->user()->isAdmin())) {
            abort(403);
        }

        $order->load(['items.course', 'coupon']);

        return view('student.payment_result', compact('order'));
    }

    /**
     * Hoàn tất đơn hàng nguyên tử (Atomic DB Transaction):
     * - Cập nhật đơn hàng -> completed
     * - Tăng used_count của coupon (nếu có)
     * - Ghi danh tự động vào enrollments
     * - Cộng 70% thực thu vào instructor_profiles.wallet_balance
     */
    protected function completeOrder(Order $order, string $transactionId): void
    {
        DB::transaction(function () use ($order, $transactionId) {
            $lockedOrder = Order::with(['items.course', 'coupon'])->lockForUpdate()->findOrFail($order->id);

            if ($lockedOrder->payment_status === 'completed') {
                return; // Idempotent: không cộng ví 2 lần nếu F5 return URL
            }

            $lockedOrder->update([
                'payment_status' => 'completed',
                'transaction_id' => $transactionId,
            ]);

            if ($lockedOrder->coupon) {
                Coupon::where('id', $lockedOrder->coupon_id)->increment('used_count');
            }

            $totalItemsPrice = (float) $lockedOrder->items->sum('price');

            foreach ($lockedOrder->items as $item) {
                if (!$item->course) {
                    continue;
                }

                // 1. Ghi danh học viên vào khóa học
                Enrollment::firstOrCreate(
                    ['user_id' => $lockedOrder->user_id, 'course_id' => $item->course_id],
                    ['enrolled_at' => now()]
                );

                // 2. Chia doanh thu: 70% thực thu vào Ví Giảng viên, 30% phí sàn
                if ((float) $lockedOrder->final_amount > 0 && $totalItemsPrice > 0) {
                    $ratio = (float) $item->price / $totalItemsPrice;
                    $netForCourse = (float) $lockedOrder->final_amount * $ratio;
                    $instructorShare = round($netForCourse * 0.70, 2);

                    $profile = InstructorProfile::lockForUpdate()
                        ->where('user_id', $item->course->instructor_id)
                        ->first();

                    if ($profile) {
                        $profile->increment('wallet_balance', $instructorShare);
                    }
                }
            }
        });

        session()->forget(['cart', 'cart_coupon']);
    }

    /**
     * Sinh URL chuyển hướng chuẩn VNPAY v2.1.0 (HMAC-SHA512)
     */
    protected function buildVnpayPaymentUrl(Order $order, string $clientIp): string
    {
        $vnpUrl = config('services.vnpay.url');
        $vnpReturnUrl = config('services.vnpay.return_url');
        $vnpTmnCode = config('services.vnpay.tmn_code');
        $vnpHashSecret = config('services.vnpay.hash_secret');

        $nowVn = now('Asia/Ho_Chi_Minh');

        $inputData = [
            'vnp_Version' => '2.1.0',
            'vnp_TmnCode' => $vnpTmnCode,
            'vnp_Amount' => (int) round($order->final_amount * 100),
            'vnp_Command' => 'pay',
            'vnp_CreateDate' => $nowVn->format('YmdHis'),
            'vnp_CurrCode' => 'VND',
            'vnp_ExpireDate' => $nowVn->copy()->addMinutes(15)->format('YmdHis'),
            'vnp_IpAddr' => $clientIp,
            'vnp_Locale' => 'vn',
            'vnp_OrderInfo' => 'Thanh toan don hang ' . $order->order_code . ' EduMaster LMS',
            'vnp_OrderType' => 'other',
            'vnp_ReturnUrl' => $vnpReturnUrl,
            'vnp_TxnRef' => $order->order_code,
        ];

        ksort($inputData);
        $query = '';
        $hashdata = '';
        $i = 0;

        foreach ($inputData as $key => $value) {
            if ($i === 1) {
                $hashdata .= '&' . urlencode($key) . '=' . urlencode((string) $value);
            } else {
                $hashdata .= urlencode($key) . '=' . urlencode((string) $value);
                $i = 1;
            }
            $query .= urlencode($key) . '=' . urlencode((string) $value) . '&';
        }

        $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnpHashSecret);

        return $vnpUrl . '?' . $query . 'vnp_SecureHash=' . $vnpSecureHash;
    }

    protected function isCouponValid(Coupon $coupon): bool
    {
        if ($coupon->expires_at && $coupon->expires_at->isPast()) {
            return false;
        }
        return $coupon->used_count < $coupon->max_uses;
    }

    protected function calculateDiscount(Coupon $coupon, float $totalAmount): float
    {
        if ($coupon->discount_type === 'percentage') {
            return min($totalAmount, round($totalAmount * ((float) $coupon->discount_value / 100), 2));
        }
        return min($totalAmount, (float) $coupon->discount_value);
    }
}
