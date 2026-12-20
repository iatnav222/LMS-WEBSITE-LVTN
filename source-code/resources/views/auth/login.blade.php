@extends('layouts.auth')

@section('title', 'Đăng Nhập Hệ Thống')

@section('content')
<div class="space-y-6">
    <div>
        <h2 class="text-lg font-bold text-slate-900 text-center tracking-tight">Đăng nhập tài khoản</h2>
        <p class="text-xs text-slate-500 text-center mt-1">Đăng nhập để vào không gian học tập hoặc kênh giảng dạy của bạn</p>
    </div>

    <!-- MAIN LOGIN FORM -->
    <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-xs">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="block font-semibold text-slate-700 mb-1">Địa chỉ Email <span class="text-rose-500">*</span></label>
            <div class="relative">
                <i class="fa-regular fa-envelope absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                       placeholder="name@example.com"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>
        </div>

        <!-- Mật khẩu -->
        <div>
            <label for="password" class="block font-semibold text-slate-700 mb-1">Mật khẩu <span class="text-rose-500">*</span></label>
            <div class="relative" x-data="{ showPass: false }">
                <i class="fa-solid fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input :type="showPass ? 'text' : 'password'" name="password" id="password" required
                       placeholder="••••••••"
                       class="w-full bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-10 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                <button type="button" @click="showPass = !showPass" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                    <i class="fa-solid" :class="showPass ? 'fa-eye-slash' : 'fa-eye'"></i>
                </button>
            </div>
        </div>

        <!-- Ghi nhớ -->
        <div class="flex items-center justify-between text-xs pt-1">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" class="w-4 h-4 text-primary-600 rounded border-slate-300 focus:ring-primary-500">
                <span class="text-slate-600">Ghi nhớ đăng nhập</span>
            </label>
            <a href="#" class="text-primary-600 font-semibold hover:underline">Quên mật khẩu?</a>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold text-xs shadow-md shadow-primary-600/30 transition">
            Đăng nhập ngay
        </button>
    </form>

    <!-- SEPARATE REGISTER LINKS -->
    <div class="border-t border-slate-100 pt-4 text-center text-xs space-y-2">
        <span class="text-slate-400 block text-[11px]">Chưa có tài khoản? Chọn phân hệ đăng ký:</span>
        <div class="grid grid-cols-2 gap-2">
            <a href="{{ route('register.student') }}" class="py-2 px-3 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold transition text-[11px] flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-user-graduate text-primary-600"></i>
                <span>Đăng ký Học viên</span>
            </a>
            <a href="{{ route('register.instructor') }}" class="py-2 px-3 rounded-xl border border-primary-200 bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold transition text-[11px] flex items-center justify-center gap-1.5">
                <i class="fa-solid fa-chalkboard-user text-primary-600"></i>
                <span>Đăng ký Giảng viên</span>
            </a>
        </div>
    </div>
</div>
@endsection
