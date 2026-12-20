@extends('layouts.admin')

@section('title', 'Quản trị Đơn hàng')
@section('page_title', 'Quản trị Đơn hàng & Đối soát Giao dịch')

@section('content')
<div class="max-w-7xl mx-auto space-y-5" x-data="{ detailModal: false, selectedOrder: null }">

    <!-- HEADER -->
    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Quản trị Đơn hàng & Đối soát</h1>
        <p class="text-xs text-slate-500 mt-0.5">Tra cứu lịch sử giao dịch thanh toán khóa học, mã tham chiếu VNPAY và phân tách doanh thu 70/30.</p>
    </div>

    <!-- 3 SUMMARY CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Tổng số đơn hàng</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ number_format($totalOrders) }}</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center"><i class="fa-solid fa-receipt"></i></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Đơn thanh toán thành công</p>
                <p class="text-xl font-extrabold text-emerald-700 mt-0.5">{{ number_format($completedOrders) }}</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-circle-check"></i></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Tổng thực thu toàn sàn</p>
                <p class="text-xl font-extrabold text-primary-700 mt-0.5">{{ number_format($totalCollected, 0, ',', '.') }} đ</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center"><i class="fa-solid fa-coins"></i></span>
        </div>
    </div>

    <!-- FILTER BAR -->
    <form method="GET" action="{{ route('admin.orders.index') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-xs flex flex-col md:flex-row items-center gap-3 text-xs">
        <div class="relative flex-1 w-full">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Tìm theo mã đơn (ORD-...), mã giao dịch VNPAY hoặc tên học viên..."
                   class="w-full pl-9 pr-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>

        <select name="status" class="w-full md:w-44 py-2 px-3 rounded-lg bg-slate-50 border border-slate-200 text-slate-700">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Tất cả trạng thái</option>
            <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Hoàn tất</option>
            <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Chờ thanh toán</option>
            <option value="failed" {{ $status === 'failed' ? 'selected' : '' }}>Thất bại</option>
            <option value="refunded" {{ $status === 'refunded' ? 'selected' : '' }}>Đã hoàn tiền</option>
        </select>

        <select name="method" class="w-full md:w-40 py-2 px-3 rounded-lg bg-slate-50 border border-slate-200 text-slate-700">
            <option value="all" {{ $method === 'all' ? 'selected' : '' }}>Mọi cổng TT</option>
            <option value="vnpay" {{ $method === 'vnpay' ? 'selected' : '' }}>VNPAY</option>
            <option value="free" {{ $method === 'free' ? 'selected' : '' }}>Miễn phí</option>
        </select>

        <div class="flex items-center gap-2 w-full md:w-auto">
            <button type="submit" class="flex-1 md:flex-none px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold">Lọc</button>
            @if ($search || $status !== 'all' || $method !== 'all')
                <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Xóa lọc</a>
            @endif
        </div>
    </form>

    <!-- ORDERS TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($orders->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-solid fa-file-invoice text-3xl text-slate-300"></i>
                <p class="font-semibold text-slate-600">Không tìm thấy đơn hàng nào.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <tr>
                            <th class="py-3.5 px-5">Mã đơn & Mã GD</th>
                            <th class="py-3.5 px-4">Học viên</th>
                            <th class="py-3.5 px-4">Khóa học</th>
                            <th class="py-3.5 px-4 text-right">Thanh toán</th>
                            <th class="py-3.5 px-4 text-center">Cổng TT</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-5 text-right">Đối soát</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            @php
                                $orderPayload = [
                                    'order_code' => $order->order_code,
                                    'transaction_id' => $order->transaction_id ?? 'N/A',
                                    'student_name' => $order->user->name ?? 'N/A',
                                    'student_email' => $order->user->email ?? '',
                                    'payment_method' => strtoupper($order->payment_method),
                                    'payment_status' => $order->payment_status,
                                    'total_amount' => (float) $order->total_amount,
                                    'discount_amount' => (float) $order->discount_amount,
                                    'final_amount' => (float) $order->final_amount,
                                    'coupon_code' => $order->coupon?->code,
                                    'created_at' => $order->created_at?->format('d/m/Y H:i'),
                                    'items' => $order->items->map(fn ($i) => [
                                        'title' => $i->course->title ?? 'Khóa học',
                                        'instructor' => $i->course?->instructor?->name ?? 'Giảng viên',
                                        'price' => (float) $i->price,
                                    ])->values(),
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <p class="font-mono font-bold text-slate-900">{{ $order->order_code }}</p>
                                    <p class="text-[10px] font-mono text-slate-400">GD: {{ $order->transaction_id ?? '—' }}</p>
                                    <p class="text-[10px] text-slate-400 mt-0.5">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
                                </td>

                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-slate-800">{{ $order->user->name ?? 'N/A' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $order->user->email ?? '' }}</p>
                                </td>

                                <td class="py-3.5 px-4 max-w-xs">
                                    @if ($order->items->isNotEmpty())
                                        <p class="font-medium text-slate-800 truncate">{{ $order->items->first()->course->title ?? 'Khóa học' }}</p>
                                        @if ($order->items->count() > 1)
                                            <span class="text-[10px] text-primary-600 font-semibold">+ {{ $order->items->count() - 1 }} khóa học khác</span>
                                        @endif
                                    @else
                                        <span class="text-slate-400 italic">—</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <p class="font-extrabold text-slate-900">{{ number_format($order->final_amount, 0, ',', '.') }} đ</p>
                                    @if ($order->discount_amount > 0)
                                        <p class="text-[10px] text-emerald-600 font-semibold">
                                            -{{ number_format($order->discount_amount, 0, ',', '.') }} đ
                                            @if ($order->coupon)
                                                ({{ $order->coupon->code }})
                                            @endif
                                        </p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($order->payment_method === 'vnpay')
                                        <span class="px-2 py-0.5 rounded bg-sky-50 text-sky-700 border border-sky-200 font-bold text-[10px]">VNPAY</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600 font-bold text-[10px]">Miễn phí</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($order->payment_status === 'completed')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Hoàn tất</span>
                                    @elseif ($order->payment_status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Chờ TT</span>
                                    @elseif ($order->payment_status === 'failed')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Thất bại</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Hoàn tiền</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <button type="button"
                                            @click="selectedOrder = @js($orderPayload); detailModal = true"
                                            class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-primary-50 text-slate-700 hover:text-primary-700 font-semibold transition">
                                        Chi tiết
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($orders->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">{{ $orders->links() }}</div>
            @endif
        @endif
    </div>

    <!-- ORDER AUDIT DETAIL MODAL -->
    <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="detailModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden" x-if="selectedOrder">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Chi tiết Đối soát Đơn hàng</h3>
                    <p class="text-[11px] font-mono text-slate-500" x-text="selectedOrder?.order_code + ' • ' + selectedOrder?.created_at"></p>
                </div>
                <button @click="detailModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="p-5 space-y-4 text-xs" x-show="selectedOrder">
                <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Học viên</span>
                        <span class="font-bold text-slate-800" x-text="selectedOrder?.student_name"></span>
                        <span class="text-[11px] text-slate-500 block" x-text="selectedOrder?.student_email"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Cổng & Mã giao dịch</span>
                        <span class="font-bold text-slate-800" x-text="selectedOrder?.payment_method"></span>
                        <span class="text-[11px] font-mono text-slate-500 block" x-text="selectedOrder?.transaction_id"></span>
                    </div>
                </div>

                <div>
                    <p class="text-[11px] font-bold uppercase text-slate-500 mb-2">Khóa học trong đơn</p>
                    <div class="divide-y divide-slate-100 border border-slate-200 rounded-xl overflow-hidden">
                        <template x-for="(item, idx) in (selectedOrder?.items || [])" :key="idx">
                            <div class="p-3 flex items-center justify-between gap-3 bg-white">
                                <div class="min-w-0">
                                    <p class="font-semibold text-slate-800 truncate" x-text="item.title"></p>
                                    <p class="text-[10px] text-slate-400" x-text="'GV: ' + item.instructor"></p>
                                </div>
                                <span class="font-bold text-slate-900 whitespace-nowrap" x-text="Number(item.price).toLocaleString('vi-VN') + ' đ'"></span>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-indigo-50/60 border border-indigo-100 space-y-1.5">
                    <div class="flex justify-between text-slate-600">
                        <span>Tạm tính gốc:</span>
                        <span x-text="Number(selectedOrder?.total_amount || 0).toLocaleString('vi-VN') + ' đ'"></span>
                    </div>
                    <div class="flex justify-between text-emerald-700" x-show="(selectedOrder?.discount_amount || 0) > 0">
                        <span>Chiết khấu Coupon (<strong x-text="selectedOrder?.coupon_code"></strong>):</span>
                        <span x-text="'-' + Number(selectedOrder?.discount_amount || 0).toLocaleString('vi-VN') + ' đ'"></span>
                    </div>
                    <div class="flex justify-between text-sm font-extrabold text-slate-900 border-t border-indigo-200 pt-1.5">
                        <span>Tổng thực thu:</span>
                        <span x-text="Number(selectedOrder?.final_amount || 0).toLocaleString('vi-VN') + ' đ'"></span>
                    </div>
                    <div class="flex justify-between text-[11px] text-slate-500 pt-1">
                        <span>Phân bổ Ví Giảng viên (70%):</span>
                        <strong class="text-slate-700" x-text="Math.round((selectedOrder?.final_amount || 0) * 0.7).toLocaleString('vi-VN') + ' đ'"></strong>
                    </div>
                    <div class="flex justify-between text-[11px] text-emerald-700">
                        <span>Lợi nhuận Nền tảng (30%):</span>
                        <strong x-text="Math.round((selectedOrder?.final_amount || 0) * 0.3).toLocaleString('vi-VN') + ' đ'"></strong>
                    </div>
                </div>

                <div class="text-right">
                    <button type="button" @click="detailModal = false" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800">Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
