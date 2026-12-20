@extends('layouts.instructor')

@section('title', 'Dashboard Giảng Viên')
@section('page_title', 'Tổng quan & KPI')

@section('content')
<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Tổng quan Giảng dạy</h1>
            <p class="text-xs text-slate-500 mt-0.5">Theo dõi số liệu doanh số, lượng học viên và quản lý các khóa học đang hoạt động.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('instructor.courses.create') }}" class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-lg text-xs font-semibold transition flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-plus text-[11px]"></i>
                <span>Tạo khóa học mới</span>
            </a>
        </div>
    </div>

    <!-- 4 THẺ CHỈ SỐ KPI (Clean & Minimalist) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Doanh thu khả dụng -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Doanh thu khả dụng</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-wallet"></i>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl font-bold text-slate-900">{{ number_format($walletBalance, 0, ',', '.') }} đ</div>
                <div class="text-[11px] text-slate-400 mt-1">Đã trừ 30% phí sàn</div>
            </div>
        </div>

        <!-- Tổng học viên -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Tổng học viên</span>
                <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-user-graduate"></i>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl font-bold text-slate-900">{{ number_format($totalStudents) }}</div>
                <div class="text-[11px] text-slate-400 mt-1">Lượt ghi danh</div>
            </div>
        </div>

        <!-- Đánh giá trung bình -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Đánh giá trung bình</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-star"></i>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl font-bold text-slate-900 flex items-center gap-1">
                    <span>{{ $avgRating > 0 ? $avgRating : '5.0' }}</span>
                    <span class="text-amber-400 text-sm">★</span>
                </div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $recentReviews->count() }} lượt nhận xét</div>
            </div>
        </div>

        <!-- Khóa học hoạt động -->
        <div class="bg-white rounded-xl p-4 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-slate-500">Khóa học xuất bản</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-book-open"></i>
                </span>
            </div>
            <div class="mt-2">
                <div class="text-xl font-bold text-slate-900">{{ $publishedCoursesCount }} <span class="text-xs font-normal text-slate-400">/ {{ $courses->count() }} khóa</span></div>
                <div class="text-[11px] text-slate-400 mt-1">{{ $courses->where('status', 'pending')->count() }} khóa chờ duyệt</div>
            </div>
        </div>
    </div>

    <!-- DANH SÁCH KHÓA HỌC -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Danh sách Khóa học</h2>
            <a href="{{ route('instructor.courses.create') }}" class="text-xs font-semibold text-primary-600 hover:text-primary-700">
                + Thêm mới
            </a>
        </div>

        @if ($courses->isEmpty())
            <div class="p-8 text-center text-xs text-slate-400">
                <p>Bạn chưa tạo khóa học nào.</p>
                <a href="{{ route('instructor.courses.create') }}" class="mt-2 inline-block font-semibold text-primary-600 hover:underline">Tạo khóa học ngay</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-semibold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-5">Khóa học</th>
                            <th class="py-3 px-4">Giá bán</th>
                            <th class="py-3 px-4 text-center">Học viên</th>
                            <th class="py-3 px-4 text-center">Trạng thái</th>
                            <th class="py-3 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($courses as $course)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}" 
                                             alt="Thumbnail" 
                                             class="w-12 h-8 rounded object-cover border border-slate-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.courses.edit', $course->id) }}" class="font-bold text-slate-900 hover:text-primary-600 truncate block max-w-sm">
                                                {{ $course->title }}
                                            </a>
                                            <span class="text-[11px] text-slate-400">
                                                {{ $course->category->name ?? 'Chưa phân loại' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 font-semibold text-slate-900 whitespace-nowrap">
                                    @if ($course->price == 0)
                                        <span class="text-emerald-600 font-bold">Miễn phí</span>
                                    @else
                                        <span>{{ number_format($course->price, 0, ',', '.') }} đ</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    <a href="{{ route('instructor.students', ['course_id' => $course->id]) }}" 
                                       class="font-semibold text-primary-600 hover:underline">
                                        {{ $course->enrollments->count() }}
                                    </a>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($course->status === 'published')
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Đang bán
                                        </span>
                                    @elseif ($course->status === 'pending')
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                            Chờ duyệt
                                        </span>
                                    @elseif ($course->status === 'draft')
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                            Bản nháp
                                        </span>
                                    @elseif ($course->status === 'rejected')
                                        <span class="inline-block px-2.5 py-0.5 rounded text-[11px] font-semibold bg-rose-50 text-rose-700 border border-rose-200" title="{{ $course->rejection_reason }}">
                                            Bị từ chối
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('instructor.courses.curriculum', $course->id) }}" 
                                           class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                            Giáo trình
                                        </a>
                                        <a href="{{ route('instructor.courses.edit', $course->id) }}" 
                                           class="p-1.5 text-slate-400 hover:text-slate-700 rounded transition" title="Sửa">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
@endsection
