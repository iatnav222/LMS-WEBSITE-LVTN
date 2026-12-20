@extends('layouts.auth')

@section('title', 'Đăng Ký Học Viên')

@section('content')
<div class="space-y-6">

    <!-- 2 TABS CHUYỂN ĐỔI FORM ĐĂNG KÝ -->
    <div class="grid grid-cols-2 p-1 bg-slate-100 rounded-xl text-xs font-bold text-center">
        <a href="{{ route('register.student') }}" class="py-2 rounded-lg bg-white text-primary-700 shadow-xs flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-user-graduate"></i>
            <span>Dành cho Học viên</span>
        </a>
        <a href="{{ route('register.instructor') }}" class="py-2 rounded-lg text-slate-500 hover:text-slate-800 flex items-center justify-center gap-1.5 transition">
            <i class="fa-solid fa-chalkboard-user"></i>
            <span>Dành cho Giảng viên</span>
        </a>
    </div>

    <div>
        <h2 class="text-lg font-bold text-slate-900 text-center tracking-tight">Tạo tài khoản Học viên</h2>
        <p class="text-xs text-slate-500 text-center mt-1">Gia nhập cộng đồng học tập trực tuyến, tích lũy kiến thức và nhận chứng chỉ</p>
    </div>

    <!-- STUDENT REGISTRATION FORM -->
    <form action="{{ route('register.student.post') }}" method="POST" class="space-y-4 text-xs">
        @csrf

        <!-- Họ và tên -->
        <div>
            <label for="name" class="block font-semibold text-slate-700 mb-1">Họ và tên <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-regular fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required autofocus
                       placeholder="VD: Lê Hoàng Nam"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block font-semibold text-slate-700 mb-1">Địa chỉ Email <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required
                       placeholder="nam.le@gmail.com"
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

        <!-- Submit Button -->
        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold text-xs shadow-md shadow-primary-600/30 transition">
            Đăng ký tài khoản Học viên
        </button>
    </form>

    <!-- Back to login link -->
    <div class="border-t border-slate-100 pt-4 text-center text-xs">
        <span class="text-slate-500">Đã có tài khoản?</span>
        <a href="{{ route('login') }}" class="font-bold text-primary-600 hover:underline ml-1">Đăng nhập ngay</a>
    </div>

</div>
@endsection
