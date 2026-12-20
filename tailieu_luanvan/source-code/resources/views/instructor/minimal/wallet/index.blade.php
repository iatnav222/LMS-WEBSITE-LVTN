@extends('layouts.instructor')

@section('title', 'Ví Doanh Thu')
@section('page_title', 'Ví Doanh thu & Rút tiền')

@section('content')
@php
    $hasBankInfo = !empty($profile?->bank_name) && !empty($profile?->bank_account_number) && !empty($profile?->bank_account_name);
    $pendingAmount = $pendingAmount ?? 0;
    $approvedAmount = $approvedAmount ?? 0;
@endphp

<div class="max-w-7xl mx-auto space-y-6" x-data="{
    payoutModal: false,
    bankModal: false,
    receiptModal: false,
    currentReceipt: '',
    walletBalance: {{ (float) ($profile->wallet_balance ?? 0) }},
    payoutAmount: {{ min(1000000, max(500000, (int) ($profile->wallet_balance ?? 0))) }},
    get isValidPayout() {
        return this.payoutAmount >= 500000 && this.payoutAmount <= this.walletBalance;
    }
}">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Ví Doanh thu & Lệnh Rút tiền</h1>
            <p class="text-xs text-slate-500 mt-0.5">Theo dõi thu nhập thực nhận (70% doanh số bán khóa học), cấu hình ngân hàng và gửi lệnh giải ngân.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" @click="bankModal = true"
                    class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold shadow-xs transition">
                <i class="fa-solid fa-building-columns text-slate-500 mr-1"></i>Cài đặt ngân hàng
            </button>
            <button type="button" @click="{{ $hasBankInfo ? 'payoutModal = true' : 'bankModal = true' }}"
                    class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-xs transition">
                <i class="fa-solid fa-money-bill-transfer mr-1"></i>Yêu cầu rút tiền
            </button>
        </div>
    </div>

    <!-- BANK NOT CONFIGURED WARNING -->
    @if (!$hasBankInfo)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-start gap-2.5">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-base mt-0.5"></i>
                <div>
                    <p class="font-bold">Bạn chưa thiết lập tài khoản ngân hàng thụ hưởng</p>
                    <p class="text-amber-800 mt-0.5">Hãy cập nhật tên ngân hàng, số tài khoản và tên chủ tài khoản để có thể gửi lệnh rút tiền doanh thu về tài khoản.</p>
                </div>
            </div>
            <button type="button" @click="bankModal = true"
                    class="px-3.5 py-1.5 rounded-lg bg-amber-600 hover:bg-amber-500 text-white font-bold flex-shrink-0 transition">
                Cập nhật ngay
            </button>
        </div>
    @endif

    <!-- 3 FINANCIAL KPI CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl p-5 border border-emerald-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Số dư khả dụng có thể rút</span>
            <p class="text-2xl font-extrabold text-emerald-700 mt-1.5">{{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} đ</p>
            <p class="text-[11px] text-slate-400 mt-1">Tự động cộng 70% khi học viên mua khóa học</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Đang chờ Admin giải ngân</span>
            <p class="text-2xl font-extrabold text-amber-700 mt-1.5">{{ number_format($pendingAmount, 0, ',', '.') }} đ</p>
            <p class="text-[11px] text-slate-400 mt-1">Thời gian xử lý đối soát: 24 – 48h</p>
        </div>

        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
            <span class="text-xs font-semibold text-slate-500">Tổng doanh thu đã giải ngân</span>
            <p class="text-2xl font-extrabold text-slate-900 mt-1.5">{{ number_format($approvedAmount, 0, ',', '.') }} đ</p>
            <p class="text-[11px] text-slate-400 mt-1">Đã chuyển khoản thành công về ngân hàng</p>
        </div>
    </div>

    <!-- BANK INFO CARD -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4 text-xs">
        <div class="flex items-center gap-4">
            <div class="w-11 h-11 rounded-xl bg-indigo-50 text-primary-600 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fa-solid fa-building-columns"></i>
            </div>
            <div>
                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tài khoản ngân hàng thụ hưởng</span>
                @if ($hasBankInfo)
                    <p class="font-bold text-slate-900 mt-0.5">{{ $profile->bank_name }}</p>
                    <p class="text-slate-600 mt-0.5">
                        STK: <strong class="font-mono text-primary-700 text-sm">{{ $profile->bank_account_number }}</strong>
                        &bull; Chủ TK: <strong class="uppercase text-slate-800">{{ $profile->bank_account_name }}</strong>
                    </p>
                @else
                    <p class="text-rose-600 font-semibold mt-0.5">Chưa thiết lập thông tin ngân hàng</p>
                @endif
            </div>
        </div>
        <button type="button" @click="bankModal = true"
                class="px-3.5 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold transition self-start sm:self-auto">
            Chỉnh sửa tài khoản
        </button>
    </div>

    <!-- PAYOUT HISTORY TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h2 class="text-sm font-bold text-slate-900">Lịch sử Yêu cầu Rút tiền</h2>
        </div>

        @if ($payouts->isEmpty())
            <div class="p-10 text-center text-xs text-slate-400">Chưa có lệnh rút tiền nào được tạo.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3.5 px-5">Mã lệnh</th>
                            <th class="py-3.5 px-4">Thời gian gửi</th>
                            <th class="py-3.5 px-4 text-right">Số tiền rút</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-4">Ghi chú / Lý do</th>
                            <th class="py-3.5 px-5 text-right">Biên lai CK</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($payouts as $p)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5 font-mono font-bold text-slate-900">PAY-{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">{{ $p->created_at?->format('d/m/Y H:i') }}</td>
                                <td class="py-3.5 px-4 text-right font-extrabold text-slate-900 whitespace-nowrap">{{ number_format($p->amount, 0, ',', '.') }} đ</td>
                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($p->status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đã giải ngân</span>
                                    @elseif ($p->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Chờ Admin xử lý</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Bị từ chối (Đã hoàn ví)</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-slate-500 max-w-xs">{{ $p->note ?: '—' }}</td>
                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    @if ($p->receipt_image)
                                        <button type="button" @click="currentReceipt = @js($p->receipt_image); receiptModal = true"
                                                class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold transition">
                                            <i class="fa-regular fa-image mr-1"></i>Xem biên lai
                                        </button>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($payouts->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">{{ $payouts->links() }}</div>
            @endif
        @endif
    </div>

    <!-- PAYOUT REQUEST MODAL -->
    <div x-show="payoutModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="payoutModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Lập lệnh Yêu cầu Rút tiền</h3>
                <button @click="payoutModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('instructor.wallet.request-payout') }}" method="POST" class="p-5 space-y-4 text-xs">
                @csrf
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between">
                    <span class="text-emerald-800 font-medium">Số dư khả dụng:</span>
                    <strong class="text-sm font-extrabold text-emerald-800">{{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} đ</strong>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Số tiền muốn rút (VNĐ) <span class="text-rose-500">*</span></label>
                    <input type="number" name="amount" x-model.number="payoutAmount" min="500000" max="{{ (float) ($profile->wallet_balance ?? 0) }}" step="50000" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border text-sm font-bold text-slate-900 focus:outline-none focus:ring-2"
                           :class="isValidPayout ? 'border-slate-200 focus:ring-emerald-500' : 'border-rose-400 focus:ring-rose-500'">
                    <p x-show="!isValidPayout" class="text-[11px] text-rose-600 mt-1 font-medium">
                        Số tiền rút tối thiểu 500.000 đ và không vượt quá số dư ví hiện tại.
                    </p>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Ghi chú gửi Ban quản trị</label>
                    <input type="text" name="note" placeholder="VD: Rút doanh thu tháng này..."
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="payoutModal = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">Hủy</button>
                    <button type="submit" :disabled="!isValidPayout"
                            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 disabled:opacity-40 text-white font-bold shadow-xs transition">
                        Xác nhận gửi yêu cầu
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- BANK CONFIG MODAL -->
    <div x-show="bankModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="bankModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Cài đặt Tài khoản Ngân hàng</h3>
                <button @click="bankModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('instructor.wallet.update-bank') }}" method="POST" class="p-5 space-y-4 text-xs">
                @csrf
                @method('PUT')

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tên ngân hàng <span class="text-rose-500">*</span></label>
                    <input type="text" name="bank_name" value="{{ old('bank_name', $profile->bank_name ?? '') }}" required
                           placeholder="VD: Vietcombank, Techcombank, MB Bank..."
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-900">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Số tài khoản <span class="text-rose-500">*</span></label>
                    <input type="text" name="bank_account_number" value="{{ old('bank_account_number', $profile->bank_account_number ?? '') }}" required
                           placeholder="9823481923"
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 font-mono font-bold text-slate-900">
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Tên chủ tài khoản (Không dấu) <span class="text-rose-500">*</span></label>
                    <input type="text" name="bank_account_name" value="{{ old('bank_account_name', $profile->bank_account_name ?? '') }}" required
                           placeholder="NGUYEN VAN QUANG"
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 uppercase font-bold text-slate-900">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="bankModal = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                        Lưu tài khoản ngân hàng
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RECEIPT LIGHTBOX MODAL -->
    <div x-show="receiptModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-xs">
        <div @click.away="receiptModal = false" class="bg-white rounded-2xl p-4 max-w-lg w-full shadow-2xl space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Biên lai chuyển khoản từ Ban quản trị</h3>
                <button @click="receiptModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <img :src="currentReceipt" alt="Biên lai" class="w-full max-h-[70vh] object-contain rounded-xl border border-slate-200">
        </div>
    </div>
</div>
@endsection
