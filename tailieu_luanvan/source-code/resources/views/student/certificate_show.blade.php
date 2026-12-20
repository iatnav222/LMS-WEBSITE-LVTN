@extends('layouts.student')

@section('title', 'Chứng chỉ ' . $certificate->certificate_code)

@push('styles')
<style>
    @media print {
        header, footer, .no-print { display: none !important; }
        body { background: #ffffff !important; }
        .certificate-frame { box-shadow: none !important; margin: 0 !important; border-width: 6px !important; }
    }
</style>
@endpush

@section('content')
@php
    $verifyUrl = route('certificates.show', $certificate->certificate_code);
    $qrUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=140x140&data=' . urlencode($verifyUrl);
@endphp

<div class="max-w-4xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <!-- ACTION BAR (HIDDEN WHEN PRINTING) -->
    <div class="no-print flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('student.my-learning') }}" class="text-xs font-bold text-primary-600 hover:underline">&larr; Quay lại Khóa học của tôi</a>
        <div class="flex items-center gap-2 text-xs">
            <button type="button" onclick="navigator.clipboard?.writeText('{{ $verifyUrl }}'); alert('Đã sao chép liên kết xác thực chứng chỉ!');"
                    class="px-3.5 py-2 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold shadow-xs transition">
                <i class="fa-solid fa-link mr-1"></i>Sao chép link xác thực
            </button>
            <button type="button" onclick="window.print()"
                    class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                <i class="fa-solid fa-print mr-1.5"></i>In / Lưu PDF
            </button>
        </div>
    </div>

    <!-- VERIFIED BADGE -->
    <div class="no-print p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center justify-between">
        <span class="font-semibold"><i class="fa-solid fa-circle-check text-emerald-600 mr-1.5"></i>Chứng chỉ điện tử hợp lệ — Đã xác thực trên hệ thống EduMaster LMS.</span>
        <span class="font-mono font-bold">{{ $certificate->certificate_code }}</span>
    </div>

    <!-- OFFICIAL CERTIFICATE FRAME -->
    <div class="certificate-frame bg-white rounded-2xl border-8 border-double border-indigo-900/90 shadow-2xl p-8 sm:p-14 text-center relative overflow-hidden">
        <!-- Subtle Corner Accents -->
        <div class="absolute top-4 left-4 w-10 h-10 border-t-2 border-l-2 border-amber-500"></div>
        <div class="absolute top-4 right-4 w-10 h-10 border-t-2 border-r-2 border-amber-500"></div>
        <div class="absolute bottom-4 left-4 w-10 h-10 border-b-2 border-l-2 border-amber-500"></div>
        <div class="absolute bottom-4 right-4 w-10 h-10 border-b-2 border-r-2 border-amber-500"></div>

        <div class="space-y-6 relative z-10">
            <!-- Brand Header -->
            <div class="space-y-2">
                <div class="w-12 h-12 rounded-2xl bg-indigo-900 text-amber-400 mx-auto flex items-center justify-center text-xl shadow-md">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <p class="text-xs font-extrabold uppercase tracking-[0.25em] text-indigo-900">EduMaster Learning Management System</p>
                <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight uppercase pt-2">
                    Chứng Chỉ Hoàn Thành
                </h1>
                <p class="text-xs uppercase tracking-[0.2em] text-amber-600 font-bold">Certificate of Completion</p>
            </div>

            <div class="w-24 h-0.5 bg-amber-400 mx-auto"></div>

            <!-- Recipient -->
            <div class="space-y-2">
                <p class="text-xs text-slate-500">Chứng nhận học viên</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-indigo-900">{{ $certificate->user->name ?? 'Học viên' }}</p>
                <p class="text-xs text-slate-500 pt-1">đã hoàn thành xuất sắc 100% chương trình đào tạo và bài kiểm tra của khóa học</p>
                <h2 class="text-lg sm:text-xl font-bold text-slate-900 max-w-2xl mx-auto pt-1">
                    “{{ $certificate->course->title ?? 'Khóa học' }}”
                </h2>
            </div>

            <!-- Signatures & QR Code -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-end pt-8 border-t border-slate-100 text-xs">
                <div class="text-center space-y-1">
                    <p class="font-bold text-slate-900">{{ $certificate->course?->instructor?->name ?? 'Giảng viên phụ trách' }}</p>
                    <div class="w-32 h-px bg-slate-300 mx-auto"></div>
                    <p class="text-[11px] text-slate-500">Giảng viên hướng dẫn</p>
                </div>

                <div class="flex flex-col items-center space-y-1.5">
                    <img src="{{ $qrUrl }}" alt="QR Xác thực" class="w-24 h-24 rounded-lg border border-slate-200 p-1 bg-white">
                    <span class="font-mono text-[10px] font-bold text-slate-600">{{ $certificate->certificate_code }}</span>
                </div>

                <div class="text-center space-y-1">
                    <p class="font-bold text-slate-900">{{ $certificate->issued_at?->format('d/m/Y') }}</p>
                    <div class="w-32 h-px bg-slate-300 mx-auto"></div>
                    <p class="text-[11px] text-slate-500">Ngày cấp chính thức</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
