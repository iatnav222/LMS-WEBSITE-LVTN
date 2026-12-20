@extends('layouts.admin')

@section('title', 'Quản lý Người dùng')
@section('page_title', 'Quản trị Người dùng & Phân quyền')

@section('content')
<div class="max-w-7xl mx-auto space-y-5" x-data="{ detailModal: false, selectedUser: null }">

    <!-- HEADER -->
    <div>
        <h1 class="text-xl font-bold text-slate-900 tracking-tight">Quản trị Người dùng & Phân quyền</h1>
        <p class="text-xs text-slate-500 mt-0.5">Giám sát tài khoản Học viên, Giảng viên (2 Actor độc lập) và kiểm soát trạng thái truy cập hệ thống.</p>
    </div>

    <!-- ROLE TABS -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3 text-xs">
        @php
            $roleTabs = [
                'all' => ['label' => 'Tất cả', 'count' => $counts['all'], 'active' => 'bg-primary-600 text-white'],
                'student' => ['label' => 'Học viên', 'count' => $counts['student'], 'active' => 'bg-sky-600 text-white'],
                'instructor' => ['label' => 'Giảng viên', 'count' => $counts['instructor'], 'active' => 'bg-indigo-600 text-white'],
                'admin' => ['label' => 'Quản trị viên', 'count' => $counts['admin'], 'active' => 'bg-rose-600 text-white'],
            ];
        @endphp
        @foreach ($roleTabs as $key => $tab)
            <a href="{{ route('admin.users.index', array_filter(['role' => $key, 'search' => $search, 'status' => $status !== 'all' ? $status : null])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg font-semibold transition {{ $role === $key ? $tab['active'] . ' shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $role === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    <!-- FILTER BAR -->
    <form method="GET" action="{{ route('admin.users.index') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-xs flex flex-col sm:flex-row items-center gap-3 text-xs">
        <input type="hidden" name="role" value="{{ $role }}">

        <div class="relative flex-1 w-full">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Tìm kiếm theo họ tên hoặc địa chỉ email..."
                   class="w-full pl-9 pr-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>

        <select name="status" class="w-full sm:w-44 py-2 px-3 rounded-lg bg-slate-50 border border-slate-200 text-slate-700">
            <option value="all" {{ $status === 'all' ? 'selected' : '' }}>Mọi trạng thái</option>
            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Đang hoạt động</option>
            <option value="banned" {{ $status === 'banned' ? 'selected' : '' }}>Đã bị khóa</option>
        </select>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold">Lọc</button>
            @if ($search || $status !== 'all')
                <a href="{{ route('admin.users.index', ['role' => $role]) }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Đặt lại</a>
            @endif
        </div>
    </form>

    <!-- USERS TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($users->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400">Không tìm thấy tài khoản nào phù hợp.</div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <tr>
                            <th class="py-3.5 px-5">Người dùng</th>
                            <th class="py-3.5 px-4 text-center">Vai trò</th>
                            <th class="py-3.5 px-4">Hoạt động tóm tắt</th>
                            <th class="py-3.5 px-4">Ngày tham gia</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $u)
                            @php
                                $isSelf = auth()->id() === $u->id;
                                $userPayload = [
                                    'name' => $u->name,
                                    'email' => $u->email,
                                    'role' => $u->role,
                                    'status' => $u->status,
                                    'created_at' => $u->created_at?->format('d/m/Y H:i'),
                                    'courses_count' => $u->courses_count,
                                    'enrollments_count' => $u->enrollments_count,
                                    'orders_count' => $u->orders_count,
                                    'headline' => $u->instructorProfile?->headline,
                                    'wallet_balance' => (float) ($u->instructorProfile?->wallet_balance ?? 0),
                                    'bank_name' => $u->instructorProfile?->bank_name,
                                    'bank_account_number' => $u->instructorProfile?->bank_account_number,
                                ];
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition {{ $u->status === 'banned' ? 'bg-rose-50/30' : '' }}">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $u->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($u->name) . '&background=6366f1&color=fff' }}"
                                             class="w-8 h-8 rounded-full object-cover border border-slate-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 truncate">
                                                {{ $u->name }}
                                                @if ($isSelf)
                                                    <span class="text-[10px] font-semibold text-primary-600 ml-1">(Bạn)</span>
                                                @endif
                                            </p>
                                            <p class="text-[11px] text-slate-400 truncate">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($u->role === 'admin')
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Quản trị viên</span>
                                    @elseif ($u->role === 'instructor')
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">Giảng viên</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 text-sky-700 border border-sky-200">Học viên</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-600">
                                    @if ($u->role === 'instructor')
                                        <span><strong>{{ $u->courses_count }}</strong> khóa giảng dạy</span>
                                        <span class="text-slate-300 mx-1">&bull;</span>
                                        <span class="text-emerald-700 font-semibold">Ví {{ number_format($u->instructorProfile->wallet_balance ?? 0, 0, ',', '.') }} đ</span>
                                    @elseif ($u->role === 'student')
                                        <span><strong>{{ $u->enrollments_count }}</strong> khóa ghi danh &bull; <strong>{{ $u->orders_count }}</strong> đơn hàng</span>
                                    @else
                                        <span class="text-slate-400">Toàn quyền quản trị hệ thống</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    {{ $u->created_at?->format('d/m/Y') }}
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($u->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Hoạt động
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <i class="fa-solid fa-ban text-[10px]"></i> Bị khóa
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="selectedUser = @js($userPayload); detailModal = true"
                                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold transition">
                                            Hồ sơ
                                        </button>

                                        @if (!$isSelf)
                                            <form action="{{ route('admin.users.toggle-status', $u->id) }}" method="POST"
                                                  onsubmit="return confirm('{{ $u->status === 'active' ? 'Xác nhận KHÓA tài khoản ' . $u->email . '? Người dùng sẽ không thể đăng nhập.' : 'Xác nhận MỞ KHÓA cho tài khoản ' . $u->email . '?' }}')">
                                                @csrf
                                                @method('PATCH')
                                                @if ($u->status === 'active')
                                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold transition">
                                                        <i class="fa-solid fa-lock mr-1"></i>Khóa
                                                    </button>
                                                @else
                                                    <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-xs transition">
                                                        <i class="fa-solid fa-unlock mr-1"></i>Mở khóa
                                                    </button>
                                                @endif
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">{{ $users->links() }}</div>
            @endif
        @endif
    </div>

    <!-- USER PROFILE MODAL -->
    <div x-show="detailModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="detailModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-md overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <h3 class="text-sm font-bold text-slate-900">Hồ sơ Tài khoản Chi tiết</h3>
                <button @click="detailModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div class="p-5 space-y-3 text-xs" x-show="selectedUser">
                <div class="space-y-1">
                    <p class="text-base font-bold text-slate-900" x-text="selectedUser?.name"></p>
                    <p class="text-slate-500" x-text="selectedUser?.email"></p>
                </div>

                <div class="grid grid-cols-2 gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Vai trò</span>
                        <span class="font-bold uppercase text-primary-700" x-text="selectedUser?.role"></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-bold text-slate-400 block">Ngày tham gia</span>
                        <span class="font-semibold text-slate-700" x-text="selectedUser?.created_at"></span>
                    </div>
                </div>

                <template x-if="selectedUser?.role === 'instructor'">
                    <div class="p-3.5 rounded-xl bg-indigo-50/60 border border-indigo-100 space-y-1.5">
                        <p class="font-bold text-indigo-900">Thông tin Giảng viên đối tác</p>
                        <p class="text-slate-600">Chuyên môn: <strong x-text="selectedUser?.headline || 'Chưa cập nhật'"></strong></p>
                        <p class="text-slate-600">Số khóa học: <strong x-text="selectedUser?.courses_count"></strong></p>
                        <p class="text-slate-600">Số dư ví: <strong class="text-emerald-700" x-text="Number(selectedUser?.wallet_balance || 0).toLocaleString('vi-VN') + ' đ'"></strong></p>
                        <p class="text-slate-600">Ngân hàng: <strong x-text="(selectedUser?.bank_name || 'Chưa thiết lập') + (selectedUser?.bank_account_number ? ' (' + selectedUser.bank_account_number + ')' : '')"></strong></p>
                    </div>
                </template>

                <template x-if="selectedUser?.role === 'student'">
                    <div class="p-3.5 rounded-xl bg-sky-50/60 border border-sky-100 space-y-1">
                        <p class="font-bold text-sky-900">Hoạt động Học viên</p>
                        <p class="text-slate-600">Khóa học đã ghi danh: <strong x-text="selectedUser?.enrollments_count"></strong></p>
                        <p class="text-slate-600">Đơn hàng đã tạo: <strong x-text="selectedUser?.orders_count"></strong></p>
                    </div>
                </template>

                <div class="text-right pt-2">
                    <button type="button" @click="detailModal = false" class="px-4 py-2 rounded-lg bg-slate-900 text-white font-semibold hover:bg-slate-800">Đóng</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
