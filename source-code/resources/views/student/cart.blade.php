@extends('layouts.student')

@section('title', 'Giỏ hàng & Thanh toán VNPAY')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Giỏ hàng & Thanh toán</h1>
        <p class="text-xs text-slate-500 mt-0.5">Kiểm tra khóa học, áp dụng mã giảm giá và thanh toán an toàn qua cổng VNPAY.</p>
    </div>

    @if ($courses->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center text-2xl">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">Giỏ hàng của bạn đang trống</h2>
                <p class="text-xs text-slate-500 mt-1">Hãy khám phá các khóa học chất lượng cao và bắt đầu hành trình học tập ngay.</p>
            </div>
            <a href="{{ route('courses.catalog') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-xs transition">
                <span>Khám phá Khóa học</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

            <!-- LEFT: CART ITEMS & VNPAY METHOD (7/12) -->
            <div class="lg:col-span-7 space-y-5">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                        <h2 class="text-sm font-bold text-slate-900">Khóa học trong giỏ ({{ $courses->count() }})</h2>
                        <a href="{{ route('courses.catalog') }}" class="text-xs font-semibold text-primary-600 hover:underline">+ Chọn thêm khóa học</a>
                    </div>

                    <div class="divide-y divide-slate-100">
                        @foreach ($courses as $course)
                            <div class="p-4 sm:p-5 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5 min-w-0">
                                    <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}"
                                         class="w-20 h-12 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <a href="{{ route('courses.show', $course->slug) }}" class="text-xs sm:text-sm font-bold text-slate-900 hover:text-primary-600 line-clamp-1">
                                            {{ $course->title }}
                                        </a>
                                        <p class="text-[11px] text-slate-500 mt-0.5">Giảng viên: {{ $course->instructor->name ?? 'N/A' }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-4 flex-shrink-0">
                                    <div class="text-right">
                                        <p class="text-sm font-extrabold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</p>
                                        @if ($course->original_price > $course->price)
                                            <p class="text-[10px] text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</p>
                                        @endif
                                    </div>
                                    <form action="{{ route('cart.remove', $course->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Xóa khỏi giỏ" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                            <i class="fa-regular fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Payment Method: VNPAY Only -->
                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3">
                    <h2 class="text-sm font-bold text-slate-900">Phương thức thanh toán</h2>

                    <div class="p-4 rounded-xl border-2 border-primary-500 bg-primary-50/40 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl bg-sky-600 text-white font-extrabold text-xs flex items-center justify-center shadow-xs flex-shrink-0">
                                VNPAY
                            </div>
                            <div class="text-xs">
                                <p class="font-bold text-slate-900">Cổng thanh toán VNPAY</p>
                                <p class="text-[11px] text-slate-500 mt-0.5">Hỗ trợ VNPAY-QR, Thẻ ATM nội địa & Tài khoản ngân hàng Việt Nam (Bảo mật HMAC-SHA512).</p>
                            </div>
                        </div>
                        <span class="w-5 h-5 rounded-full bg-primary-600 text-white flex items-center justify-center text-[10px] flex-shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </span>
                    </div>

                    @if (!$vnpayConfigured)
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-800 flex items-start gap-2">
                            <i class="fa-solid fa-circle-info text-amber-600 mt-0.5"></i>
                            <span>Chế độ <strong>VNPAY Sandbox nội bộ</strong> đang hoạt động (chưa dán <code>VNP_TMN_CODE</code> &amp; <code>VNP_HASH_SECRET</code> vào <code>.env</code>). Khi bạn dán 2 key VNPAY vào <code>.env</code>, hệ thống sẽ tự động chuyển hướng sang cổng <code>sandbox.vnpayment.vn</code> thật.</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- RIGHT: ORDER SUMMARY & COUPON (5/12) -->
            <aside class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5 sticky top-20">
                <h2 class="text-base font-extrabold text-slate-900 border-b border-slate-100 pb-3">Tóm tắt Đơn hàng</h2>

                <!-- Coupon Box -->
                <div class="space-y-2 text-xs">
                    <label class="block font-bold text-slate-700">Mã giảm giá (Coupon)</label>
                    @if ($coupon)
                        <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                            <div>
                                <span class="font-mono font-extrabold text-emerald-800">{{ $coupon->code }}</span>
                                <span class="text-[11px] text-emerald-700 block">
                                    Đã áp dụng giảm {{ $coupon->discount_type === 'percentage' ? (int)$coupon->discount_value . '%' : number_format($coupon->discount_value, 0, ',', '.') . ' đ' }}
                                </span>
                            </div>
                            <form action="{{ route('cart.coupon.remove') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Gỡ mã</button>
                            </form>
                        </div>
                    @else
                        <form action="{{ route('cart.coupon.apply') }}" method="POST" class="flex gap-2">
                            @csrf
                            <input type="text" name="code" placeholder="Nhập mã (VD: WELCOME20)"
                                   class="flex-1 px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 uppercase font-mono text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold transition">
                                Áp dụng
                            </button>
                        </form>
                    @endif
                </div>

                <!-- Amounts Breakdown -->
                <div class="space-y-2.5 text-xs border-t border-slate-100 pt-4">
                    <div class="flex justify-between text-slate-600">
                        <span>Tạm tính gốc:</span>
                        <span class="font-semibold">{{ number_format($totalAmount, 0, ',', '.') }} đ</span>
                    </div>

                    @if ($discountAmount > 0)
                        <div class="flex justify-between text-emerald-700 font-semibold">
                            <span>Giảm giá Coupon:</span>
                            <span>-{{ number_format($discountAmount, 0, ',', '.') }} đ</span>
                        </div>
                    @endif

                    <div class="flex justify-between items-baseline text-base font-extrabold text-slate-900 border-t border-slate-200 pt-3">
                        <span>Tổng thanh toán:</span>
                        <span class="text-xl text-primary-700">{{ number_format($finalAmount, 0, ',', '.') }} đ</span>
                    </div>
                </div>

                <!-- Checkout Button -->
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="w-full py-3.5 px-5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-sm font-bold shadow-lg shadow-primary-600/30 transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-lock"></i>
                        <span>{{ $finalAmount == 0 ? 'Kích hoạt khóa học ngay (0 đ)' : 'Thanh toán qua VNPAY' }}</span>
                    </button>
                </form>

                <p class="text-[11px] text-center text-slate-400">
                    Khóa học sẽ được tự động mở khóa trong mục <strong>Khóa học của tôi</strong> ngay khi thanh toán hoàn tất.
                </p>
            </aside>
        </div>
    @endif
</div>
@endsection
