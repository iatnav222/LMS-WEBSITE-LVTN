@extends('layouts.instructor')

@section('title', 'Hồ sơ & Cài đặt Giảng viên')
@section('page_title', 'Hồ sơ chuyên môn & Cài đặt')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Hồ sơ Chuyên môn & Cài đặt</h1>
            <p class="text-xs text-slate-500 mt-0.5">Thông tin chức danh và tiểu sử sẽ hiển thị công khai trên trang giới thiệu khóa học để tạo uy tín với học viên.</p>
        </div>
        <a href="{{ route('instructor.wallet.index') }}"
           class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold shadow-xs transition inline-flex items-center gap-1.5 self-start sm:self-auto">
            <i class="fa-solid fa-building-columns text-emerald-600"></i>
            <span>Cấu hình Ngân hàng nhận tiền &rarr;</span>
        </a>
    </div>

    <!-- 1. THÔNG TIN GIẢNG VIÊN & CHUYÊN MÔN -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-5">
        <div class="flex items-center gap-4 pb-4 border-b border-slate-100">
            <img src="{{ $instructor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($instructor->name) . '&background=4f46e5&color=fff' }}"
                 alt="{{ $instructor->name }}"
                 class="w-16 h-16 rounded-full object-cover border-2 border-primary-100 flex-shrink-0">
            <div>
                <h2 class="text-base font-bold text-slate-900">{{ $instructor->name }}</h2>
                <p class="text-xs text-primary-600 font-semibold">{{ $profile->headline ?: 'Chưa cập nhật chức danh chuyên môn' }}</p>
                <p class="text-[11px] text-slate-400 mt-0.5">{{ $instructor->email }}</p>
            </div>
        </div>

        <form action="{{ route('instructor.profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="name" class="block font-semibold text-slate-700 mb-1">Họ và tên hiển thị <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $instructor->name) }}" required
                           class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label for="headline" class="block font-semibold text-slate-700 mb-1">Chức danh / Tiêu đề chuyên môn</label>
                    <input type="text" name="headline" id="headline" value="{{ old('headline', $profile->headline) }}"
                           placeholder="VD: Senior Fullstack Architect & Tech Lead"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div>
                <label for="bio" class="block font-semibold text-slate-700 mb-1">Giới thiệu bản thân & Kinh nghiệm giảng dạy</label>
                <textarea name="bio" id="bio" rows="4"
                          placeholder="Chia sẻ kinh nghiệm làm việc, dự án tiêu biểu và phong cách giảng dạy của bạn..."
                          class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">{{ old('bio', $profile->bio) }}</textarea>
            </div>

            <div>
                <label for="avatar_file" class="block font-semibold text-slate-700 mb-1">Cập nhật ảnh đại diện mới (Tối đa 2MB)</label>
                <input type="file" name="avatar_file" id="avatar_file" accept="image/*"
                       class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i>Lưu hồ sơ Giảng viên
                </button>
            </div>
        </form>
    </div>

    <!-- 2. ĐỔI MẬT KHẨU -->
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">Bảo mật & Đổi mật khẩu</h2>

        <form action="{{ route('instructor.profile.password') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block font-semibold text-slate-700 mb-1">Mật khẩu hiện tại <span class="text-rose-500">*</span></label>
                <input type="password" name="current_password" id="current_password" required
                       class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-900">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block font-semibold text-slate-700 mb-1">Mật khẩu mới (Tối thiểu 6 ký tự) <span class="text-rose-500">*</span></label>
                    <input type="password" name="password" id="password" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-900">
                </div>
                <div>
                    <label for="password_confirmation" class="block font-semibold text-slate-700 mb-1">Xác nhận mật khẩu mới <span class="text-rose-500">*</span></label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required minlength="6"
                           class="w-full px-3.5 py-2.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-900">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-bold shadow-xs transition">
                    Cập nhật mật khẩu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
