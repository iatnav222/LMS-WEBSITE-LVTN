@extends('layouts.student')

@section('title', 'Hồ sơ Cá nhân & Đơn hàng')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Hồ sơ Cá nhân</h1>
        <p class="text-xs text-slate-500 mt-0.5">Quản lý thông tin tài khoản, bảo mật mật khẩu, lịch sử đơn hàng và kho chứng chỉ.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT SIDEBAR MENU (3/12) -->
        <aside class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-4 shadow-xs space-y-4">
            <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
                <img src="{{ $user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($user->name) }}"
                     class="w-12 h-12 rounded-full object-cover border border-slate-200">
                <div class="min-w-0">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ $user->email }}</p>
                </div>
            </div>

            <nav class="space-y-1 text-xs">
                <a href="{{ route('student.profile', ['tab' => 'profile']) }}"
                   class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg font-semibold transition {{ $tab === 'profile' ? 'bg-primary-50 text-primary-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <i class="fa-regular fa-user w-4"></i>
                    <span>Thông tin & Mật khẩu</span>
                </a>
                <a href="{{ route('student.profile', ['tab' => 'orders']) }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-semibold transition {{ $tab === 'orders' ? 'bg-primary-50 text-primary-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-receipt w-4"></i><span>Lịch sử Đơn hàng</span></span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $orders->count() }}</span>
                </a>
                <a href="{{ route('student.profile', ['tab' => 'certificates']) }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-semibold transition {{ $tab === 'certificates' ? 'bg-primary-50 text-primary-700 font-bold' : 'text-slate-600 hover:bg-slate-50' }}">
                    <span class="flex items-center gap-2.5"><i class="fa-solid fa-award w-4 text-amber-500"></i><span>Chứng chỉ đã đạt</span></span>
                    <span class="text-[10px] px-1.5 py-0.5 rounded-full bg-slate-100 text-slate-600">{{ $certificates->count() }}</span>
                </a>
            </nav>
        </aside>

        <!-- RIGHT TAB CONTENT (9/12) -->
        <div class="lg:col-span-9 space-y-5">

            <!-- TAB 1: PROFILE & PASSWORD -->
            @if ($tab === 'profile')
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">Thông tin tài khoản</h2>

                    <form action="{{ route('student.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Họ và tên <span class="text-rose-500">*</span></label>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            </div>

                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Email (Không thể thay đổi)</label>
                                <input type="email" value="{{ $user->email }}" disabled
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-slate-500 cursor-not-allowed">
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Thay ảnh đại diện (Tối đa 2MB)</label>
                            <input type="file" name="avatar_file" accept="image/*"
                                   class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
                        </div>

                        <div class="text-right">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                                Lưu thông tin
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">Đổi mật khẩu</h2>

                    <form action="{{ route('student.profile.password') }}" method="POST" class="space-y-4 text-xs">
                        @csrf
                        @method('PUT')

                        <div>
                            <label class="block font-semibold text-slate-700 mb-1">Mật khẩu hiện tại <span class="text-rose-500">*</span></label>
                            <input type="password" name="current_password" required
                                   class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Mật khẩu mới (Tối thiểu 6 ký tự) <span class="text-rose-500">*</span></label>
                                <input type="password" name="password" required minlength="6"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900">
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 mb-1">Xác nhận mật khẩu mới <span class="text-rose-500">*</span></label>
                                <input type="password" name="password_confirmation" required minlength="6"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-900">
                            </div>
                        </div>

                        <div class="text-right">
                            <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold shadow-xs transition">
                                Cập nhật mật khẩu
                            </button>
                        </div>
                    </form>
                </div>

            <!-- TAB 2: ORDER HISTORY -->
            @elseif ($tab === 'orders')
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="px-5 py-4 border-b border-slate-100">
                        <h2 class="text-sm font-bold text-slate-900">Lịch sử Đơn hàng & Hóa đơn</h2>
                    </div>

                    @if ($orders->isEmpty())
                        <div class="p-10 text-center text-xs text-slate-400">Bạn chưa có giao dịch mua khóa học nào.</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase text-slate-500 font-bold">
                                    <tr>
                                        <th class="py-3 px-5">Mã đơn & Ngày</th>
                                        <th class="py-3 px-4">Khóa học</th>
                                        <th class="py-3 px-4 text-right">Thanh toán</th>
                                        <th class="py-3 px-4 text-center">Phương thức</th>
                                        <th class="py-3 px-5 text-center">Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    @foreach ($orders as $order)
                                        <tr class="hover:bg-slate-50/70">
                                            <td class="py-3.5 px-5 whitespace-nowrap">
                                                <p class="font-mono font-bold text-slate-900">{{ $order->order_code }}</p>
                                                <p class="text-[10px] text-slate-400">{{ $order->created_at?->format('d/m/Y H:i') }}</p>
                                            </td>
                                            <td class="py-3.5 px-4">
                                                @foreach ($order->items as $it)
                                                    <p class="font-medium text-slate-800">{{ $it->course->title ?? 'Khóa học' }}</p>
                                                @endforeach
                                            </td>
                                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                                <p class="font-extrabold text-slate-900">{{ number_format($order->final_amount, 0, ',', '.') }} đ</p>
                                                @if ($order->coupon)
                                                    <span class="text-[10px] text-emerald-600 font-semibold">Mã: {{ $order->coupon->code }}</span>
                                                @endif
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $order->payment_method === 'vnpay' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-slate-100 text-slate-600' }}">
                                                    {{ $order->payment_method === 'vnpay' ? 'VNPAY' : 'Miễn phí' }}
                                                </span>
                                            </td>
                                            <td class="py-3.5 px-5 text-center">
                                                @if ($order->payment_status === 'completed')
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Hoàn tất</span>
                                                @elseif ($order->payment_status === 'pending')
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Chờ TT</span>
                                                @else
                                                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Thất bại</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            <!-- TAB 3: CERTIFICATES -->
            @elseif ($tab === 'certificates')
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                    <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">Kho Chứng chỉ Điện tử ({{ $certificates->count() }})</h2>

                    @if ($certificates->isEmpty())
                        <div class="py-10 text-center text-xs text-slate-400">
                            Bạn chưa có chứng chỉ nào. Hoàn thành 100% một khóa học để tự động nhận chứng chỉ điện tử!
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach ($certificates as $cert)
                                <div class="p-4 rounded-xl border border-amber-200 bg-amber-50/30 flex flex-col justify-between gap-3 text-xs">
                                    <div class="space-y-1">
                                        <span class="font-mono text-[10px] font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded">{{ $cert->certificate_code }}</span>
                                        <h3 class="font-bold text-slate-900 pt-1">{{ $cert->course->title ?? 'Khóa học' }}</h3>
                                        <p class="text-[11px] text-slate-500">Ngày cấp: {{ $cert->issued_at?->format('d/m/Y') }}</p>
                                    </div>
                                    <a href="{{ route('certificates.show', $cert->certificate_code) }}" target="_blank"
                                       class="inline-flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold transition">
                                        <i class="fa-solid fa-award"></i>
                                        <span>Xem & In Chứng chỉ</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
