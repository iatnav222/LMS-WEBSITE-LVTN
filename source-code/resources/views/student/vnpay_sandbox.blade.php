@extends('layouts.student')

@section('title', 'Cổng Thanh toán VNPAY Sandbox')

@section('content')
<div class="max-w-xl mx-auto px-4 py-12">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
        <!-- VNPAY Header -->
        <div class="bg-gradient-to-r from-sky-700 to-indigo-700 text-white px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="px-3 py-1.5 rounded-lg bg-white text-sky-700 font-extrabold text-sm tracking-tight">VNPAY</div>
                <div>
                    <h1 class="text-sm font-bold">Cổng Thanh toán VNPAY Sandbox</h1>
                    <p class="text-[11px] text-sky-100">Chế độ thử nghiệm nội bộ (chưa dán Key .env)</p>
                </div>
            </div>
            <i class="fa-solid fa-shield-halved text-xl text-sky-200"></i>
        </div>

        <div class="p-6 space-y-5 text-xs">
            <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 leading-relaxed">
                <strong>Lưu ý cấu hình:</strong> File <code>.env</code> chưa có <code>VNP_TMN_CODE</code> và <code>VNP_HASH_SECRET</code>. Sau khi bạn dán 2 key từ email VNPAY Sandbox vào <code>.env</code>, bước này sẽ tự động chuyển hướng thẳng sang trang thanh toán thật <code>sandbox.vnpayment.vn</code>.
            </div>

            <!-- Order Info -->
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                <div class="flex justify-between">
                    <span class="text-slate-500">Mã đơn hàng (vnp_TxnRef):</span>
                    <strong class="font-mono text-slate-900">{{ $order->order_code }}</strong>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Số lượng khóa học:</span>
                    <strong class="text-slate-800">{{ $order->items->count() }} khóa học</strong>
                </div>
                <div class="flex justify-between border-t border-slate-200 pt-2">
                    <span class="text-slate-600 font-bold">Số tiền thanh toán:</span>
                    <strong class="text-base text-sky-700 font-extrabold">{{ number_format($order->final_amount, 0, ',', '.') }} đ</strong>
                </div>
            </div>

            <!-- Simulate Actions -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                <form action="{{ route('payment.vnpay.simulate', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="outcome" value="success">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-md transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>Thanh toán Thành công</span>
                    </button>
                </form>

                <form action="{{ route('payment.vnpay.simulate', $order->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="outcome" value="failed">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold transition flex items-center justify-center gap-2">
                        <i class="fa-solid fa-circle-xmark"></i>
                        <span>Hủy / Thất bại</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
