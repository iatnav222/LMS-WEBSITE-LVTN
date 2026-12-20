@extends('layouts.admin')

@section('title', 'Quản lý Mã giảm giá')
@section('page_title', 'Quản lý Mã giảm giá (Coupons)')

@section('content')
<div class="max-w-7xl mx-auto space-y-5" x-data="{
    modalOpen: false,
    isEditing: false,
    editId: null,
    code: '',
    discount_type: 'percentage',
    discount_value: 20,
    max_uses: 100,
    expires_at: '',
    openCreate() {
        this.isEditing = false;
        this.editId = null;
        this.code = '';
        this.discount_type = 'percentage';
        this.discount_value = 20;
        this.max_uses = 100;
        this.expires_at = '';
        this.modalOpen = true;
    },
    openEdit(c) {
        this.isEditing = true;
        this.editId = c.id;
        this.code = c.code;
        this.discount_type = c.discount_type;
        this.discount_value = parseInt(c.discount_value);
        this.max_uses = c.max_uses;
        this.expires_at = c.expires_at || '';
        this.modalOpen = true;
    }
}">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Quản lý Mã giảm giá (Coupons)</h1>
            <p class="text-xs text-slate-500 mt-0.5">Phát hành và kiểm soát các mã khuyến mãi áp dụng trên toàn hệ thống ({{ $activeCount }}/{{ $totalCount }} mã đang hoạt động).</p>
        </div>

        <button type="button" @click="openCreate()"
                class="px-4 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5 self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Tạo mã giảm giá mới</span>
        </button>
    </div>

    <!-- FILTER TABS -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-3 text-xs">
        <a href="{{ route('admin.coupons.index', ['filter' => 'all']) }}"
           class="px-3.5 py-2 rounded-lg font-semibold transition {{ $filter === 'all' ? 'bg-primary-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Tất cả ({{ $totalCount }})
        </a>
        <a href="{{ route('admin.coupons.index', ['filter' => 'active']) }}"
           class="px-3.5 py-2 rounded-lg font-semibold transition {{ $filter === 'active' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Đang hoạt động ({{ $activeCount }})
        </a>
        <a href="{{ route('admin.coupons.index', ['filter' => 'inactive']) }}"
           class="px-3.5 py-2 rounded-lg font-semibold transition {{ $filter === 'inactive' ? 'bg-slate-700 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Hết hạn / Hết lượt ({{ max(0, $totalCount - $activeCount) }})
        </a>
    </div>

    <!-- COUPONS TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($coupons->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-solid fa-ticket text-3xl text-slate-300"></i>
                <p class="font-semibold text-slate-600">Chưa có mã giảm giá nào trong mục này.</p>
                <button type="button" @click="openCreate()" class="text-primary-600 font-bold hover:underline">+ Tạo mã đầu tiên ngay</button>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <tr>
                            <th class="py-3.5 px-5">Mã Code</th>
                            <th class="py-3.5 px-4">Mức giảm</th>
                            <th class="py-3.5 px-4">Tiến độ sử dụng</th>
                            <th class="py-3.5 px-4">Hạn sử dụng</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($coupons as $coupon)
                            @php
                                $isExpired = $coupon->expires_at && $coupon->expires_at->isPast();
                                $isFull = $coupon->used_count >= $coupon->max_uses;
                                $usagePercent = $coupon->max_uses > 0 ? min(100, round(($coupon->used_count / $coupon->max_uses) * 100)) : 0;
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 border border-dashed border-indigo-300 font-mono font-extrabold text-indigo-700 tracking-wide">
                                        <i class="fa-solid fa-tag text-[10px]"></i>
                                        {{ $coupon->code }}
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 font-bold text-slate-900">
                                    @if ($coupon->discount_type === 'percentage')
                                        <span class="text-emerald-700">Giảm {{ (int) $coupon->discount_value }}%</span>
                                    @else
                                        <span class="text-primary-700">Giảm {{ number_format($coupon->discount_value, 0, ',', '.') }} đ</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 w-48">
                                    <div class="flex items-center justify-between text-[11px] mb-1">
                                        <span class="font-semibold text-slate-700">{{ $coupon->used_count }} / {{ $coupon->max_uses }} lượt</span>
                                        <span class="text-slate-400">{{ $usagePercent }}%</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full rounded-full {{ $isFull ? 'bg-amber-500' : 'bg-primary-600' }}" style="width: {{ $usagePercent }}%"></div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-slate-600">
                                    @if ($coupon->expires_at)
                                        {{ $coupon->expires_at->format('d/m/Y H:i') }}
                                    @else
                                        <span class="text-slate-400 italic">Không giới hạn</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    @if ($isExpired)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Đã hết hạn</span>
                                    @elseif ($isFull)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Hết lượt</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đang hoạt động</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <button type="button"
                                            @click="openEdit({
                                                id: {{ $coupon->id }},
                                                code: @js($coupon->code),
                                                discount_type: @js($coupon->discount_type),
                                                discount_value: {{ (float) $coupon->discount_value }},
                                                max_uses: {{ $coupon->max_uses }},
                                                expires_at: @js($coupon->expires_at ? $coupon->expires_at->format('Y-m-d\TH:i') : '')
                                            })"
                                            title="Sửa mã"
                                            class="p-1.5 rounded-lg text-slate-500 hover:text-primary-600 hover:bg-primary-50 transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <form action="{{ route('admin.coupons.destroy', $coupon->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Xác nhận xóa mã giảm giá {{ $coupon->code }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Xóa mã" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($coupons->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">{{ $coupons->links() }}</div>
            @endif
        @endif
    </div>

    <!-- CREATE / EDIT MODAL -->
    <div x-show="modalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="modalOpen = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900" x-text="isEditing ? 'Chỉnh sửa Mã giảm giá' : 'Tạo Mã giảm giá mới'"></h3>
                <button @click="modalOpen = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form :action="isEditing ? '{{ url('/admin/coupons') }}/' + editId : '{{ route('admin.coupons.store') }}'" method="POST" class="p-5 space-y-4 text-xs">
                @csrf
                <template x-if="isEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label for="coupon_code" class="block font-semibold text-slate-700 mb-1">Mã giảm giá (Tự động viết hoa) <span class="text-rose-500">*</span></label>
                    <input type="text" name="code" id="coupon_code" x-model="code" required
                           placeholder="VD: WELCOME20, SUMMER100K"
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 font-mono uppercase font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="discount_type" class="block font-semibold text-slate-700 mb-1">Loại chiết khấu</label>
                        <select name="discount_type" id="discount_type" x-model="discount_type"
                                class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="percentage">Phần trăm (%)</option>
                            <option value="fixed">Số tiền cố định (VNĐ)</option>
                        </select>
                    </div>

                    <div>
                        <label for="discount_value" class="block font-semibold text-slate-700 mb-1">
                            Giá trị giảm <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" name="discount_value" id="discount_value" x-model="discount_value" min="1" :max="discount_type === 'percentage' ? 100 : 10000000" required
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="max_uses" class="block font-semibold text-slate-700 mb-1">Giới hạn lượt dùng <span class="text-rose-500">*</span></label>
                        <input type="number" name="max_uses" id="max_uses" x-model="max_uses" min="1" required
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>

                    <div>
                        <label for="expires_at" class="block font-semibold text-slate-700 mb-1">Ngày hết hạn</label>
                        <input type="datetime-local" name="expires_at" id="expires_at" x-model="expires_at"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="modalOpen = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">Hủy</button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                        <span x-text="isEditing ? 'Lưu cập nhật' : 'Tạo mã giảm giá'"></span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
