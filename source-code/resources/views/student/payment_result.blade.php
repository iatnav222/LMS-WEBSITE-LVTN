@extends('layouts.student')

@section('title', 'Kết quả Thanh toán')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-lg p-6 sm:p-8 text-center space-y-5">

        @if ($order->payment_status === 'completed')
            <div class="w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mx-auto flex items-center justify-center text-3xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Thanh toán thành công!</h1>
                <p class="text-xs text-slate-500 mt-1">Khóa học đã được kích hoạt tự động vào tài khoản của bạn.</p>
            </div>
        @else
            <div class="w-16 h-16 rounded-full bg-rose-100 text-rose-600 mx-auto flex items-center justify-center text-3xl">
                <i class="fa-solid fa-circle-xmark"></i>
            </div>
            <div>
                <h1 class="text-xl font-extrabold text-slate-900">Thanh toán chưa hoàn tất</h1>
                <p class="text-xs text-slate-500 mt-1">Giao dịch VNPAY đã bị hủy hoặc xảy ra lỗi xác thực. Bạn có thể thử thanh toán lại.</p>
            </div>
        @endif

        <!-- Invoice Details -->
        <div class="text-left bg-slate-50 rounded-xl border border-slate-200 p-4 space-y-2 text-xs">
            <div class="flex justify-between">
                <span class="text-slate-500">Mã đơn hàng:</span>
                <strong class="font-mono text-slate-900">{{ $order->order_code }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Mã giao dịch VNPAY:</span>
                <strong class="font-mono text-slate-800">{{ $order->transaction_id ?? '—' }}</strong>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500">Phương thức:</span>
                <strong class="uppercase text-sky-700">{{ $order->payment_method === 'free' ? 'Miễn phí' : 'VNPAY' }}</strong>
            </div>
            <div class="flex justify-between border-t border-slate-200 pt-2">
                <span class="font-bold text-slate-700">Tổng thanh toán:</span>
                <strong class="text-sm font-extrabold text-emerald-700">{{ number_format($order->final_amount, 0, ',', '.') }} đ</strong>
            </div>
        </div>

        <!-- Courses List -->
        <div class="text-left space-y-2 text-xs">
            <p class="font-bold text-slate-700">Khóa học trong đơn:</p>
            @foreach ($order->items as $item)
                <div class="p-3 rounded-xl border border-slate-200 flex items-center justify-between gap-3">
                    <span class="font-semibold text-slate-800 truncate">{{ $item->course->title ?? 'Khóa học' }}</span>
                    @if ($order->payment_status === 'completed' && $item->course)
                        <a href="{{ route('student.learn', $item->course->id) }}" class="text-primary-600 font-bold hover:underline flex-shrink-0">Vào học &rarr;</a>
                    @endif
                </div>
            @endforeach
        </div>

        <!-- Bottom CTA -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2 text-xs">
            @if ($order->payment_status === 'completed')
                <a href="{{ route('student.my-learning') }}"
                   class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                    Đến Khóa học của tôi
                </a>
                <a href="{{ route('student.profile', ['tab' => 'orders']) }}"
                   class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold transition">
                    Xem lịch sử đơn hàng
                </a>
            @else
                <a href="{{ route('cart.index') }}"
                   class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                    Thử thanh toán lại
                </a>
                <a href="{{ route('home') }}"
                   class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold transition">
                    Về Trang chủ
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
