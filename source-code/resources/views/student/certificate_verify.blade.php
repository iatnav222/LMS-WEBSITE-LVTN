@extends('layouts.student')

@section('title', 'Tra cứu & Xác thực Chứng chỉ')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 py-12 space-y-6">

    <div class="text-center space-y-2">
        <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-primary-600 mx-auto flex items-center justify-center text-2xl">
            <i class="fa-solid fa-award"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Tra cứu & Xác thực Chứng chỉ</h1>
        <p class="text-xs text-slate-500">Nhập mã định danh chứng chỉ (VD: <code>CERT-2026-LV-001</code>) để xác minh văn bằng chính thức của EduMaster LMS.</p>
    </div>

    <!-- Search Box -->
    <form method="GET" action="{{ route('certificates.verify') }}" class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs flex flex-col sm:flex-row gap-2.5 text-xs">
        <input type="text" name="code" value="{{ $code }}" required
               placeholder="Nhập mã chứng chỉ (VD: CERT-2026-LV-001)"
               class="flex-1 px-4 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-mono uppercase font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
            <i class="fa-solid fa-magnifying-glass mr-1"></i>Xác thực
        </button>
    </form>

    <!-- Verification Result -->
    @if ($searched)
        @if ($certificate)
            <div class="bg-white rounded-2xl border-2 border-emerald-300 p-6 shadow-md space-y-4 text-xs">
                <div class="flex items-center gap-3 text-emerald-700">
                    <i class="fa-solid fa-circle-check text-2xl"></i>
                    <div>
                        <p class="text-sm font-extrabold">Chứng chỉ Hợp lệ!</p>
                        <p class="text-[11px] text-emerald-600">Thông tin khớp 100% với cơ sở dữ liệu hệ thống EduMaster LMS.</p>
                    </div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Mã chứng chỉ:</span>
                        <strong class="font-mono text-primary-700">{{ $certificate->certificate_code }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Học viên được cấp:</span>
                        <strong class="text-slate-900">{{ $certificate->user->name ?? 'N/A' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Khóa học:</span>
                        <strong class="text-slate-900 text-right max-w-xs">{{ $certificate->course->title ?? 'N/A' }}</strong>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Ngày cấp:</span>
                        <strong class="text-slate-800">{{ $certificate->issued_at?->format('d/m/Y') }}</strong>
                    </div>
                </div>

                <div class="text-right">
                    <a href="{{ route('certificates.show', $certificate->certificate_code) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold transition">
                        <span>Xem bản chứng chỉ đầy đủ</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        @else
            <div class="bg-rose-50 rounded-2xl border border-rose-200 p-6 text-center space-y-2 text-xs text-rose-800">
                <i class="fa-solid fa-circle-xmark text-2xl text-rose-500"></i>
                <p class="font-bold text-sm">Không tìm thấy chứng chỉ với mã "{{ $code }}"</p>
                <p class="text-rose-600">Vui lòng kiểm tra lại ký tự mã chứng chỉ và thử lại.</p>
            </div>
        @endif
    @endif
</div>
@endsection
