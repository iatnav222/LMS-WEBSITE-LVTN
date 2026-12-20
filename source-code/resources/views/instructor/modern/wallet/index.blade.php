@extends('layouts.instructor')

@section('title', 'Ví Doanh Thu & Rút Tiền')
@section('page_title', 'Tài chính & Ví Doanh thu (SCR-INS-06)')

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

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Ví Doanh Thu & Lập Lệnh Rút Tiền</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Quản lý số dư thực nhận từ doanh số bán khóa học, thiết lập tài khoản ngân hàng và yêu cầu giải ngân tiền về tài khoản.
            </p>
        </div>
    </div>

    <!-- 2 THẺ TÀI CHÍNH QUAN TRỌNG -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Thẻ Số dư ví khả dụng (Gradient Xanh Lục) -->
        <div class="bg-gradient-to-br from-emerald-50 via-teal-50 to-emerald-100/60 rounded-3xl p-6 sm:p-7 border border-emerald-200/80 shadow-sm relative overflow-hidden flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-emerald-800">Số dư khả dụng có thể rút</span>
                <div class="w-10 h-10 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-md shadow-emerald-600/30">
                    <i class="fa-solid fa-wallet"></i>
                </div>
            </div>

            <div class="my-4">
                <div class="text-3xl sm:text-4xl font-black text-emerald-950 tracking-tight">
                    {{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} <span class="text-xl font-bold text-emerald-700">đ</span>
                </div>
                <p class="text-xs text-emerald-800/80 mt-1.5 flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span>Doanh thu thực nhận sau khi đã trừ 30% phí vận hành sàn LMS.</span>
                </p>
            </div>

            <div class="pt-2">
                <button type="button" @click="payoutModal = true"
                        class="w-full sm:w-auto px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-extrabold shadow-lg shadow-emerald-600/30 transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                    <span>Yêu cầu rút tiền về tài khoản</span>
                </button>
            </div>
        </div>

        <!-- Thẻ Tài khoản ngân hàng thụ hưởng -->
        <div class="bg-white rounded-3xl p-6 sm:p-7 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Tài khoản ngân hàng thụ hưởng</span>
                <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-building-columns"></i>
                </div>
            </div>

            <div class="my-4 space-y-2">
                <div>
                    <span class="text-[11px] text-slate-400 uppercase font-semibold">Ngân hàng</span>
                    <p class="text-sm font-bold text-slate-900">{{ $profile->bank_name ?? 'Chưa cấu hình ngân hàng' }}</p>
                </div>
                <div class="flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 uppercase font-semibold">Số tài khoản</span>
                        <p class="text-lg font-black text-slate-900 tracking-wider font-mono">{{ $profile->bank_account_number ?? '----------' }}</p>
                    </div>
                    <div class="text-right">
                        <span class="text-[11px] text-slate-400 uppercase font-semibold">Chủ tài khoản</span>
                        <p class="text-xs font-bold text-slate-800 uppercase">{{ $profile->bank_account_name ?? '---' }}</p>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <button type="button" @click="bankModal = true"
                        class="w-full sm:w-auto px-5 py-2.5 rounded-xl border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold transition flex items-center justify-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-primary-600"></i>
                    <span>Thay đổi thông tin ngân hàng</span>
                </button>
            </div>
        </div>
    </div>

    <!-- HÀNG 2: BẢNG LỊCH SỬ RÚT TIỀN -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h2 class="text-base font-bold text-slate-900">Lịch sử giao dịch giải ngân (Lệnh rút tiền)</h2>
            <p class="text-xs text-slate-500 mt-0.5">Danh sách các yêu cầu chuyển doanh thu đã gửi lên Ban quản trị hệ thống.</p>
        </div>

        @if ($payouts->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400">
                <i class="fa-solid fa-receipt text-3xl mb-2 text-slate-300"></i>
                <p>Bạn chưa lập yêu cầu rút tiền nào.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-xs uppercase font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-6">Mã giao dịch</th>
                            <th class="py-3.5 px-4">Ngày yêu cầu</th>
                            <th class="py-3.5 px-4">Số tiền rút</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-4">Ghi chú</th>
                            <th class="py-3.5 px-6 text-right">Biên lai</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($payouts as $p)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-6 font-mono font-bold text-xs text-slate-900">
                                    PAY-{{ str_pad($p->id, 5, '0', STR_PAD_LEFT) }}
                                </td>

                                <td class="py-4 px-4 text-xs text-slate-500">
                                    {{ $p->created_at ? $p->created_at->format('d/m/Y H:i') : '-' }}
                                </td>

                                <td class="py-4 px-4 font-bold text-slate-900 text-xs">
                                    {{ number_format($p->amount, 0, ',', '.') }} đ
                                </td>

                                <td class="py-4 px-4 text-center">
                                    @if ($p->status === 'approved')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                            Đã chuyển tiền
                                        </span>
                                    @elseif ($p->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Chờ Admin xử lý
                                        </span>
                                    @elseif ($p->status === 'rejected')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                            Bị từ chối
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-xs text-slate-500 max-w-xs truncate">
                                    {{ $p->note ?? '-' }}
                                </td>

                                <td class="py-4 px-6 text-right">
                                    @if ($p->receipt_image)
                                        <button type="button" @click="currentReceipt = '{{ $p->receipt_image }}'; receiptModal = true"
                                                class="px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-primary-700 font-bold text-xs transition inline-flex items-center gap-1">
                                            <i class="fa-solid fa-file-invoice text-[11px]"></i>
                                            <span>Xem biên lai</span>
                                        </button>
                                    @else
                                        <span class="text-slate-300 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $payouts->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL 1: YÊU CẦU RÚT TIỀN -->
    <div x-show="payoutModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" x-cloak>
        <div class="bg-white rounded-2xl max-w-lg w-full p-6 sm:p-7 shadow-2xl border border-slate-100" @click.away="payoutModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-base text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-money-bill-transfer text-emerald-600"></i>
                    <span>Tạo yêu cầu rút tiền từ ví</span>
                </h3>
                <button @click="payoutModal = false" class="text-slate-400 hover:text-slate-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('instructor.wallet.request-payout') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 flex items-center justify-between text-xs">
                    <span class="text-slate-500 font-medium">Số dư khả dụng hiện tại:</span>
                    <strong class="text-emerald-700 font-bold text-sm">{{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} đ</strong>
                </div>

                <div>
                    <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Số tiền muốn rút (VNĐ) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="amount" id="amount" x-model.number="payoutAmount" min="500000" step="50000" required
                               :class="isValidPayout ? 'border-slate-200 focus:ring-primary-500' : 'border-rose-300 bg-rose-50/50 focus:ring-rose-500'"
                               class="w-full text-base font-extrabold bg-slate-50 border rounded-xl pl-4 pr-12 py-2.5 text-slate-900 focus:outline-none focus:ring-2">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">VNĐ</span>
                    </div>

                    <p class="text-[11px] text-rose-600 mt-1.5 font-medium flex items-center gap-1" x-show="!isValidPayout">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>Số tiền rút tối thiểu là 500,000 đ và không vượt quá số dư ví khả dụng.</span>
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-indigo-50/60 border border-indigo-100 text-xs space-y-1">
                    <span class="font-bold text-primary-900 block">Tài khoản nhận tiền:</span>
                    <p class="text-slate-700">{{ $profile->bank_name ?? 'Chưa cài đặt ngân hàng' }}</p>
                    <p class="font-mono font-bold text-slate-900">{{ $profile->bank_account_number }} - {{ $profile->bank_account_name }}</p>
                </div>

                <div>
                    <label for="payout_note" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Ghi chú (Tùy chọn)</label>
                    <input type="text" name="note" id="payout_note" placeholder="VD: Rút tiền thanh toán đợt tháng 11"
                           class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="payoutModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 transition">
                        Hủy
                    </button>
                    <button type="submit" :disabled="!isValidPayout"
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 disabled:opacity-50 disabled:cursor-not-allowed text-white text-xs font-bold transition shadow-sm">
                        Xác nhận rút tiền
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: CẬP NHẬT NGÂN HÀNG -->
    <div x-show="bankModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100" @click.away="bankModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-base text-slate-900">Cập nhật tài khoản ngân hàng</h3>
                <button @click="bankModal = false" class="text-slate-400 hover:text-slate-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('instructor.wallet.update-bank') }}" method="POST" class="mt-4 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="bank_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Tên ngân hàng thụ hưởng <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="bank_name" id="bank_name" value="{{ $profile->bank_name }}" required
                           class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label for="bank_account_number" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Số tài khoản <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="bank_account_number" id="bank_account_number" value="{{ $profile->bank_account_number }}" required
                           class="w-full text-xs font-mono font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label for="bank_account_name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                        Tên chủ tài khoản (In hoa không dấu) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="bank_account_name" id="bank_account_name" value="{{ $profile->bank_account_name }}" required
                           class="w-full text-xs uppercase font-bold bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-100">
                    <button type="button" @click="bankModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 transition">
                        Hủy
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold transition shadow-sm">
                        Lưu thông tin ngân hàng
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 3: XEM BIÊN LAI -->
    <div x-show="receiptModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-100" @click.away="receiptModal = false">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h3 class="font-bold text-base text-slate-900">Biên lai chuyển tiền thành công</h3>
                <button @click="receiptModal = false" class="text-slate-400 hover:text-slate-700">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            <div class="mt-4 rounded-xl overflow-hidden border border-slate-200">
                <img :src="currentReceipt" alt="Biên lai ủy nhiệm chi" class="w-full h-auto object-cover">
            </div>
            <div class="mt-4 flex justify-end">
                <button type="button" @click="receiptModal = false" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold">
                    Đóng
                </button>
            </div>
        </div>
    </div>

</div>
@endsection
