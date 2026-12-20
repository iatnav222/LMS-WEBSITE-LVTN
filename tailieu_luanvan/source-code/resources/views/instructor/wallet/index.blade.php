@extends('layouts.instructor')

@section('title', 'Ví Doanh Thu')
@section('page_title', 'Ví Doanh thu & Rút tiền')

@section('content')
<div class="space-y-6" x-data="{
    payoutModal: false,
    bankModal: false,
    receiptModal: false,
    currentReceipt: '',
    walletBalance: {{ (float) ($profile->wallet_balance ?? 0) }},
    payoutAmount: 1000000,
    get isValidPayout() {
        return this.payoutAmount >= 500000 && this.payoutAmount <= this.walletBalance;
    }
}">

    <!-- PAGE HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Ví Doanh Thu & Rút Tiền</h1>
            <p class="text-xs text-slate-500 mt-0.5">Quản lý số dư thực nhận từ việc bán khóa học và lập lệnh giải ngân về tài khoản ngân hàng.</p>
        </div>
    </div>

    <!-- 2 CARDS TÀI CHÍNH -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- Số dư ví -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs flex flex-col justify-between space-y-3">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Số dư ví khả dụng</span>
                <div class="text-3xl font-extrabold text-slate-900 mt-1">
                    {{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} <span class="text-base font-normal text-slate-500">đ</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Doanh thu thực nhận sau khi trừ 30% phí sàn.</p>
            </div>

            <div>
                <button type="button" @click="payoutModal = true"
                        class="px-4 py-2 bg-emerald-600 hover:bg-emerald-500 text-white rounded-lg text-xs font-semibold shadow-xs">
                    Yêu cầu rút tiền
                </button>
            </div>
        </div>

        <!-- Tài khoản ngân hàng -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs flex flex-col justify-between space-y-3">
            <div>
                <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Tài khoản nhận tiền</span>
                <div class="mt-2 text-xs space-y-1">
                    <p class="font-bold text-slate-900">{{ $profile->bank_name ?? 'Chưa cấu hình ngân hàng' }}</p>
                    <p class="font-mono text-sm font-extrabold text-slate-800">{{ $profile->bank_account_number ?? '----------' }}</p>
                    <p class="text-slate-500 uppercase">{{ $profile->bank_account_name ?? '---' }}</p>
                </div>
            </div>

            <div>
                <button type="button" @click="bankModal = true"
                        class="px-3.5 py-1.5 border border-slate-200 hover:bg-slate-50 text-slate-700 rounded-lg text-xs font-semibold">
                    Thay đổi thông tin ngân hàng
                </button>
            </div>
        </div>
    </div>

    <!-- BẢNG LỊCH SỬ RÚT TIỀN -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="text-sm font-bold text-slate-900">Lịch sử Lệnh rút tiền</h2>
        </div>

        @if ($payouts->isEmpty())
            <div class="p-8 text-center text-xs text-slate-400">
                Chưa có yêu cầu rút tiền nào.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-semibold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-5">Mã đơn</th>
                            <th class="py-3 px-4">Ngày yêu cầu</th>
                            <th class="py-3 px-4">Số tiền</th>
                            <th class="py-3 px-4 text-center">Trạng thái</th>
                            <th class="py-3 px-4">Ghi chú</th>
                            <th class="py-3 px-5 text-right">Biên lai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($payouts as $p)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5 font-mono font-semibold text-slate-900">
                                    PAY-{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="py-3.5 px-4 text-slate-500">
                                    {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : '-' }}
                                </td>

                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    {{ number_format($p->amount, 0, ',', '.') }} đ
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    @if ($p->status === 'approved')
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Đã chuyển tiền
                                        </span>
                                    @elseif ($p->status === 'pending')
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Chờ duyệt
                                        </span>
                                    @elseif ($p->status === 'rejected')
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200">
                                            Bị từ chối
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-500 truncate max-w-xs">
                                    {{ $p->note ?? '-' }}
                                </td>

                                <td class="py-3.5 px-5 text-right">
                                    @if ($p->receipt_image)
                                        <button type="button" @click="currentReceipt = '{{ $p->receipt_image }}'; receiptModal = true"
                                                class="text-primary-600 hover:underline font-semibold">
                                            Xem biên lai
                                        </button>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-t border-slate-100">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL RÚT TIỀN -->
    <div x-show="payoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40" x-cloak>
        <div class="bg-white rounded-xl max-w-sm w-full p-5 shadow-xl border border-slate-200" @click.away="payoutModal = false">
            <h3 class="font-bold text-sm text-slate-900 mb-3">Yêu cầu rút tiền</h3>
            <form action="{{ route('instructor.wallet.request-payout') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                <div class="p-2.5 rounded bg-slate-50 border border-slate-200 flex justify-between">
                    <span class="text-slate-500">Số dư khả dụng:</span>
                    <strong class="text-emerald-700">{{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} đ</strong>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Số tiền muốn rút (VNĐ)</label>
                    <input type="number" name="amount" x-model.number="payoutAmount" min="500000" step="50000" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900 font-bold focus:outline-none focus:ring-1 focus:ring-primary-500">
                    <p class="text-[10px] text-rose-500 mt-1" x-show="!isValidPayout">
                        Tối thiểu 500.000 đ và không vượt quá số dư ví.
                    </p>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Ghi chú</label>
                    <input type="text" name="note" placeholder="Tùy chọn..."
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payoutModal = false" class="px-3 py-1.5 text-slate-500 hover:bg-slate-100 rounded">Hủy</button>
                    <button type="submit" :disabled="!isValidPayout" class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 text-white rounded font-semibold">
                        Xác nhận rút
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL NGÂN HÀNG -->
    <div x-show="bankModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40" x-cloak>
        <div class="bg-white rounded-xl max-w-sm w-full p-5 shadow-xl border border-slate-200" @click.away="bankModal = false">
            <h3 class="font-bold text-sm text-slate-900 mb-3">Cập nhật tài khoản ngân hàng</h3>
            <form action="{{ route('instructor.wallet.update-bank') }}" method="POST" class="space-y-3 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tên ngân hàng</label>
                    <input type="text" name="bank_name" value="{{ $profile->bank_name }}" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Số tài khoản</label>
                    <input type="text" name="bank_account_number" value="{{ $profile->bank_account_number }}" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900 font-mono">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tên chủ tài khoản</label>
                    <input type="text" name="bank_account_name" value="{{ $profile->bank_account_name }}" required
                           class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900 uppercase">
                </div>

                <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="bankModal = false" class="px-3 py-1.5 text-slate-500 hover:bg-slate-100 rounded">Hủy</button>
                    <button type="submit" class="px-3.5 py-1.5 bg-primary-600 text-white rounded font-semibold">Lưu thông tin</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL XEM BIÊN LAI -->
    <div x-show="receiptModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40" x-cloak>
        <div class="bg-white rounded-xl max-w-sm w-full p-4 shadow-xl border border-slate-200" @click.away="receiptModal = false">
            <h3 class="font-bold text-sm text-slate-900 mb-2">Biên lai chuyển khoản</h3>
            <div class="rounded overflow-hidden border border-slate-200">
                <img :src="currentReceipt" alt="Biên lai" class="w-full h-auto">
            </div>
            <div class="mt-3 flex justify-end">
                <button type="button" @click="receiptModal = false" class="px-3 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded text-xs">Đóng</button>
            </div>
        </div>
    </div>

</div>
@endsection
