@extends('layouts.admin')

@section('title', 'Phê duyệt Rút tiền')
@section('page_title', 'Phê duyệt Yêu cầu Rút tiền Giảng viên')

@section('content')
<div class="max-w-7xl mx-auto space-y-5" x-data="{
    approveModal: false,
    rejectModal: false,
    receiptModal: false,
    receiptPreviewUrl: '',
    uploadPreview: '',
    currentPayout: null,
    openApprove(p) {
        this.currentPayout = p;
        this.uploadPreview = '';
        this.approveModal = true;
    },
    openReject(p) {
        this.currentPayout = p;
        this.rejectModal = true;
    },
    openReceipt(url) {
        this.receiptPreviewUrl = url;
        this.receiptModal = true;
    },
    previewReceiptFile(e) {
        let f = e.target.files[0];
        if (f) this.uploadPreview = URL.createObjectURL(f);
    }
}">

    <!-- HEADER -->
    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Phê duyệt Yêu cầu Rút tiền Giảng viên</h1>
        <p class="text-xs text-slate-500 mt-0.5">Đối soát tài khoản ngân hàng, xác nhận chuyển khoản kèm biên lai hoặc từ chối hoàn tiền về ví.</p>
    </div>

    <!-- 3 FINANCIAL SUMMARY CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-xl border border-amber-200 p-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-amber-800">Đang chờ giải ngân</p>
                <p class="text-xl font-extrabold text-amber-700 mt-0.5">{{ number_format($pendingAmount, 0, ',', '.') }} đ</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center"><i class="fa-solid fa-hourglass-half"></i></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Tổng đã giải ngân</p>
                <p class="text-xl font-extrabold text-emerald-700 mt-0.5">{{ number_format($approvedAmount, 0, ',', '.') }} đ</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="fa-solid fa-money-bill-trend-up"></i></span>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs font-medium text-slate-500">Lệnh chờ xử lý</p>
                <p class="text-xl font-extrabold text-slate-900 mt-0.5">{{ $counts['pending'] }} lệnh</p>
            </div>
            <span class="w-9 h-9 rounded-lg bg-slate-100 text-slate-600 flex items-center justify-center"><i class="fa-solid fa-list-check"></i></span>
        </div>
    </div>

    <!-- STATUS TABS -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3 text-xs">
        @php
            $tabs = [
                'pending' => ['label' => 'Chờ xử lý', 'count' => $counts['pending'], 'active' => 'bg-amber-600 text-white'],
                'approved' => ['label' => 'Đã giải ngân', 'count' => $counts['approved'], 'active' => 'bg-emerald-600 text-white'],
                'rejected' => ['label' => 'Đã từ chối', 'count' => $counts['rejected'], 'active' => 'bg-rose-600 text-white'],
                'all' => ['label' => 'Tất cả', 'count' => $counts['all'], 'active' => 'bg-primary-600 text-white'],
            ];
        @endphp
        @foreach ($tabs as $key => $tab)
            <a href="{{ route('admin.payouts.index', ['status' => $key]) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg font-semibold transition {{ $status === $key ? $tab['active'] . ' shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    <!-- PAYOUTS TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($payouts->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-solid fa-circle-check text-3xl text-emerald-400"></i>
                <p class="font-semibold text-slate-600">Không có yêu cầu rút tiền nào trong mục này.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <tr>
                            <th class="py-3.5 px-5">Mã lệnh & Ngày tạo</th>
                            <th class="py-3.5 px-4">Giảng viên</th>
                            <th class="py-3.5 px-4 text-right">Số tiền rút</th>
                            <th class="py-3.5 px-4">Tài khoản Ngân hàng thụ hưởng</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-5 text-right">Xử lý</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($payouts as $payout)
                            @php
                                $prof = $payout->instructor?->instructorProfile;
                                $payoutPayload = [
                                    'id' => $payout->id,
                                    'amount' => (float) $payout->amount,
                                    'instructor_name' => $payout->instructor->name ?? 'Giảng viên',
                                    'bank_name' => $prof->bank_name ?? 'Chưa cập nhật',
                                    'bank_account_number' => $prof->bank_account_number ?? 'Chưa cập nhật',
                                    'bank_account_name' => $prof->bank_account_name ?? 'Chưa cập nhật',
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <p class="font-mono font-bold text-slate-900">PAY-{{ str_pad($payout->id, 5, '0', STR_PAD_LEFT) }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $payout->created_at?->format('d/m/Y H:i') }}</p>
                                </td>

                                <td class="py-3.5 px-4">
                                    <p class="font-semibold text-slate-800">{{ $payout->instructor->name ?? 'N/A' }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $payout->instructor->email ?? '' }}</p>
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <span class="text-sm font-extrabold text-slate-900">{{ number_format($payout->amount, 0, ',', '.') }} đ</span>
                                </td>

                                <td class="py-3.5 px-4">
                                    @if ($prof && $prof->bank_account_number)
                                        <p class="font-semibold text-slate-800">{{ $prof->bank_name }}</p>
                                        <p class="font-mono text-primary-700 font-bold">{{ $prof->bank_account_number }} <span class="font-sans text-slate-500 font-normal">&bull; {{ $prof->bank_account_name }}</span></p>
                                    @else
                                        <span class="text-rose-600 italic font-medium">Chưa cấu hình tài khoản NH</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($payout->status === 'approved')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đã giải ngân</span>
                                    @elseif ($payout->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Chờ xử lý</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Đã từ chối</span>
                                    @endif
                                    @if ($payout->note)
                                        <p class="text-[10px] text-slate-400 mt-1 max-w-[180px] mx-auto truncate" title="{{ $payout->note }}">{{ $payout->note }}</p>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    @if ($payout->status === 'pending')
                                        <div class="inline-flex items-center gap-1.5">
                                            <button type="button" @click="openApprove(@js($payoutPayload))"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-xs transition">
                                                <i class="fa-solid fa-check mr-1"></i>Duyệt CK
                                            </button>
                                            <button type="button" @click="openReject(@js($payoutPayload))"
                                                    class="px-3 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold transition">
                                                Từ chối
                                            </button>
                                        </div>
                                    @elseif ($payout->status === 'approved' && $payout->receipt_image)
                                        <button type="button" @click="openReceipt(@js($payout->receipt_image))"
                                                class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold transition">
                                            <i class="fa-regular fa-image mr-1"></i>Xem biên lai
                                        </button>
                                    @else
                                        <span class="text-slate-400 text-[11px]">Đã đóng</span>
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

    <!-- APPROVE & UPLOAD RECEIPT MODAL -->
    <div x-show="approveModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="approveModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-emerald-50/50">
                <h3 class="text-sm font-bold text-emerald-900 flex items-center gap-2">
                    <i class="fa-solid fa-money-check-dollar text-emerald-600"></i>
                    <span>Xác nhận Chuyển khoản Giải ngân</span>
                </h3>
                <button @click="approveModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="'{{ url('/admin/payouts') }}/' + (currentPayout?.id || 0) + '/approve'" method="POST" enctype="multipart/form-data" class="p-5 space-y-4 text-xs">
                @csrf
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 space-y-1">
                    <p class="text-slate-500">Giảng viên: <strong class="text-slate-900" x-text="currentPayout?.instructor_name"></strong></p>
                    <p class="text-slate-500">Số tiền chuyển: <strong class="text-emerald-700 text-sm" x-text="Number(currentPayout?.amount || 0).toLocaleString('vi-VN') + ' đ'"></strong></p>
                    <p class="text-slate-500">Ngân hàng: <strong class="text-slate-800" x-text="currentPayout?.bank_name"></strong></p>
                    <p class="text-slate-500">Số TK: <strong class="font-mono text-primary-700" x-text="currentPayout?.bank_account_number"></strong> (<span x-text="currentPayout?.bank_account_name"></span>)</p>
                </div>

                <div>
                    <label for="receipt_file" class="block font-semibold text-slate-700 mb-1.5">Tải ảnh biên lai / Ủy nhiệm chi (Tùy chọn)</label>
                    <label for="receipt_file" class="cursor-pointer border-2 border-dashed border-slate-300 hover:border-emerald-400 rounded-xl p-4 flex flex-col items-center justify-center text-center bg-slate-50 transition">
                        <template x-if="!uploadPreview">
                            <div>
                                <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-400 mb-1"></i>
                                <p class="font-semibold text-slate-700">Chọn ảnh chụp chuyển khoản (JPG, PNG)</p>
                            </div>
                        </template>
                        <template x-if="uploadPreview">
                            <img :src="uploadPreview" class="max-h-36 rounded-lg object-contain">
                        </template>
                        <input type="file" name="receipt_file" id="receipt_file" accept="image/*" class="hidden" @change="previewReceiptFile($event)">
                    </label>
                </div>

                <div>
                    <label for="approve_note" class="block font-semibold text-slate-700 mb-1">Ghi chú giao dịch</label>
                    <input type="text" name="note" id="approve_note" placeholder="VD: Đã chuyển khoản qua Vietcombank lúc 15:00"
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800">
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="approveModal = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-xs transition">
                        Hoàn tất Giải ngân
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- REJECT & REFUND MODAL -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="rejectModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-rose-50/60">
                <h3 class="text-sm font-bold text-rose-900 flex items-center gap-2">
                    <i class="fa-solid fa-rotate-left text-rose-600"></i>
                    <span>Từ chối & Hoàn tiền về Ví</span>
                </h3>
                <button @click="rejectModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="'{{ url('/admin/payouts') }}/' + (currentPayout?.id || 0) + '/reject'" method="POST" class="p-5 space-y-4 text-xs">
                @csrf
                <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-amber-900">
                    Hệ thống sẽ tự động hoàn lại <strong x-text="Number(currentPayout?.amount || 0).toLocaleString('vi-VN') + ' đ'"></strong> vào số dư ví khả dụng của <strong x-text="currentPayout?.instructor_name"></strong>.
                </div>

                <div>
                    <label for="reject_note" class="block font-semibold text-slate-700 mb-1">Lý do từ chối <span class="text-rose-500">*</span></label>
                    <textarea name="note" id="reject_note" rows="3" required minlength="5"
                              placeholder="VD: Số tài khoản ngân hàng không chính xác hoặc tên chủ tài khoản không khớp..."
                              class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500"></textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-bold shadow-xs transition">
                        Xác nhận Từ chối & Hoàn tiền
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- RECEIPT LIGHTBOX MODAL -->
    <div x-show="receiptModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-xs">
        <div @click.away="receiptModal = false" class="bg-white rounded-2xl p-4 max-w-lg w-full shadow-2xl space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900">Biên lai chuyển khoản</h3>
                <button @click="receiptModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <img :src="receiptPreviewUrl" alt="Biên lai" class="w-full max-h-[70vh] object-contain rounded-xl border border-slate-200">
        </div>
    </div>
</div>
@endsection
