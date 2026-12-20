@extends('layouts.auth')

@section('title', 'Đăng Ký Giảng Viên Đối Tác')
@section('card_width', 'sm:max-w-md')

@section('content')
<div class="space-y-6">

    <!-- 2 TABS CHUYỂN ĐỔI FORM ĐĂNG KÝ -->
    <div class="grid grid-cols-2 p-1 bg-slate-100 rounded-xl text-xs font-bold text-center">
        <a href="{{ route('register.student') }}" class="py-2 rounded-lg text-slate-500 hover:text-slate-800 flex items-center justify-center gap-1.5 transition">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Dành cho Học viên</span>
        </a>
        <a href="{{ route('register.instructor') }}" class="py-2 rounded-lg bg-white text-primary-700 shadow-xs flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>Dành cho Giảng viên</span>
        </a>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900 text-center tracking-tight">Đăng ký Kênh Giảng Viên</h2>
        <p class="text-xs text-slate-500 text-center mt-1">Đóng gói tri thức, xuất bản khóa học và bắt đầu hành trình giảng dạy</p>
    </div>

    <!-- INSTRUCTOR REGISTRATION FORM -->
    <form action="{{ route('register.instructor.post') }}" method="POST" class="space-y-4 text-xs">
        @csrf

        <!-- Họ và tên -->
        <div>
            <label for="name" class="block font-semibold text-slate-700 mb-1">Họ và tên Giảng viên <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       placeholder="VD: TS. Nguyễn Văn Quang"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block font-semibold text-slate-700 mb-1">Địa chỉ Email công việc <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       placeholder="giangvien@edumaster.vn"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>

        <!-- Mật khẩu -->
        <div>
            <label for="password" class="block font-semibold text-slate-700 mb-1">Mật khẩu (Tối thiểu 6 ký tự) <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="password" name="password" id="password" required
                       placeholder="••••••••"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>

        <!-- Xác nhận mật khẩu -->
        <div>
            <label for="password_confirmation" class="block font-semibold text-slate-700 mb-1">Xác nhận mật khẩu <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-solid fa-shield-halved absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="password" name="password_confirmation" id="password_confirmation" required
                       placeholder="••••••••"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>

        <!-- Note info -->
        <div class="p-3 rounded-xl bg-indigo-50/70 border border-indigo-100 text-[11px] text-indigo-700 flex items-start gap-2">
            <i class="fa-solid fa-circle-info text-indigo-500 mt-0.5 flex-shrink-0"></i>
            <span>Thông tin tài khoản ngân hàng nhận tiền doanh thu và hồ sơ chuyên môn có thể cập nhật linh hoạt sau này trong mục <strong>Ví & Cài đặt</strong>.</span>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold text-xs shadow-md shadow-primary-600/30 transition flex items-center justify-center gap-2">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>Đăng ký Kênh Giảng Viên</span>
        </button>
    </form>

    <!-- Back to login link -->
    <div class="border-t border-slate-100 pt-4 text-center text-xs">
        <span class="text-slate-500">Đã có tài khoản?</span>
        <a href="{{ route('login') }}" class="font-bold text-primary-600 hover:underline ml-1">Đăng nhập ngay</a>
    </div>

</div>
@endsection
