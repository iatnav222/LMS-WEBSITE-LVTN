@extends('layouts.instructor')

@section('title', 'Dashboard Giảng Viên')
@section('page_title', 'Tổng quan & KPI')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Xin chào, {{ $instructor->name }}</h1>
            <p class="text-xs text-slate-500 mt-0.5">Theo dõi số dư doanh thu, tiến độ học viên và trạng thái các khóa học của bạn.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('instructor.students') }}"
               class="px-3.5 py-2 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 rounded-lg text-xs font-semibold transition inline-flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-user-graduate text-primary-600"></i>
                <span>Tiến độ học viên</span>
            </a>
            <a href="{{ route('instructor.courses.create') }}"
               class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-lg text-xs font-bold transition inline-flex items-center gap-1.5 shadow-xs">
                <i class="fa-solid fa-plus text-[11px]"></i>
                <span>Tạo khóa học mới</span>
            </a>
        </div>
    </div>

    <!-- REJECTED COURSES ALERT (LIÊN THÔNG TRỰC TIẾP VỚI ADMIN) -->
    @if ($rejectedCourses->isNotEmpty())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-2">
            <div class="flex items-center gap-2 font-bold text-rose-800">
                <i class="fa-solid fa-circle-exclamation text-rose-600"></i>
                <span>Bạn có {{ $rejectedCourses->count() }} khóa học cần chỉnh sửa theo góp ý của Ban quản trị:</span>
            </div>
            <div class="space-y-1.5 pl-5">
                @foreach ($rejectedCourses as $rc)
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-white/80 p-2.5 rounded-lg border border-rose-200/70">
                        <div class="min-w-0">
                            <span class="font-bold text-slate-900">{{ $rc->title }}</span>
                            <p class="text-[11px] text-rose-700 mt-0.5">Lý do: {{ $rc->rejection_reason ?? 'Chưa đạt tiêu chuẩn kiểm duyệt.' }}</p>
                        </div>
                        <a href="{{ route('instructor.courses.curriculum', $rc->id) }}"
                           class="px-3 py-1.5 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-bold text-[11px] flex-shrink-0 text-center transition">
                            Sửa & Gửi lại &rarr;
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- 4 KPI STAT CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Wallet Balance -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Số dư ví khả dụng</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-wallet"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-emerald-700 tracking-tight">{{ number_format($walletBalance, 0, ',', '.') }} đ</p>
            <div class="flex items-center justify-between text-[11px] mt-1.5">
                <span class="text-slate-400">Thực nhận (70% học phí)</span>
                <a href="{{ route('instructor.wallet.index') }}" class="font-bold text-primary-600 hover:underline">Rút tiền &rarr;</a>
            </div>
        </div>

        <!-- Card 2: Total Students -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Tổng học viên ghi danh</span>
                <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-user-graduate"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalStudents) }}</p>
            <div class="flex items-center justify-between text-[11px] mt-1.5">
                <span class="text-slate-400">Trên toàn bộ khóa học</span>
                <a href="{{ route('instructor.students') }}" class="font-bold text-primary-600 hover:underline">Chi tiết &rarr;</a>
            </div>
        </div>

        <!-- Card 3: Average Rating -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Đánh giá trung bình</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-500 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-star"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 tracking-tight flex items-center gap-1">
                <span>{{ $totalReviewsCount > 0 ? $avgRating : 'Chưa có' }}</span>
                @if ($totalReviewsCount > 0)
                    <span class="text-amber-400 text-lg">★</span>
                @endif
            </p>
            <div class="flex items-center justify-between text-[11px] mt-1.5">
                <span class="text-slate-400">{{ $totalReviewsCount }} lượt nhận xét</span>
                <a href="{{ route('instructor.reviews.index') }}" class="font-bold text-primary-600 hover:underline">Xem &rarr;</a>
            </div>
        </div>

        <!-- Card 4: Published Courses -->
        <div class="bg-white rounded-xl p-5 border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Khóa học đang bán</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-book-open"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ $publishedCoursesCount }} <span class="text-xs font-medium text-slate-400">/ {{ $courses->count() }} khóa</span>
            </p>
            <div class="flex items-center justify-between text-[11px] mt-1.5">
                <span class="text-amber-700 font-medium">{{ $courses->where('status', 'pending')->count() }} khóa chờ duyệt</span>
                <a href="{{ route('instructor.courses.index') }}" class="font-bold text-primary-600 hover:underline">Quản lý &rarr;</a>
            </div>
        </div>
    </div>

    <!-- COURSES TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Khóa học của tôi</h2>
            <a href="{{ route('instructor.courses.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">
                Xem tất cả &rarr;
            </a>
        </div>

        @if ($courses->isEmpty())
            <div class="p-10 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-solid fa-layer-group text-3xl text-slate-300"></i>
                <p class="font-semibold text-slate-600">Bạn chưa tạo khóa học nào.</p>
                <a href="{{ route('instructor.courses.create') }}" class="inline-block px-4 py-2 rounded-lg bg-primary-600 text-white font-bold hover:bg-primary-500">
                    + Tạo khóa học đầu tiên
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-5">Khóa học</th>
                            <th class="py-3 px-4 text-right">Học phí</th>
                            <th class="py-3 px-4 text-center">Học viên</th>
                            <th class="py-3 px-4 text-center">Trạng thái</th>
                            <th class="py-3 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($courses->take(6) as $course)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3 max-w-md">
                                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}"
                                             alt="{{ $course->title }}"
                                             class="w-14 h-9 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.courses.curriculum', $course->id) }}" class="font-bold text-slate-900 hover:text-primary-600 truncate block">
                                                {{ $course->title }}
                                            </a>
                                            <span class="text-[11px] text-slate-400">{{ $course->category->name ?? 'Chưa phân loại' }}</span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    @if ($course->price == 0)
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[11px]">Miễn phí</span>
                                    @else
                                        <span class="font-bold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    <a href="{{ route('instructor.students', ['course_id' => $course->id]) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-primary-50 text-slate-700 hover:text-primary-700 font-bold transition">
                                        <i class="fa-solid fa-users text-[10px]"></i>
                                        <span>{{ $course->enrollments->count() }}</span>
                                    </a>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($course->status === 'published')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đang bán</span>
                                    @elseif ($course->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Chờ duyệt</span>
                                    @elseif ($course->status === 'rejected')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Bị từ chối</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Bản nháp</span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($course->status === 'published')
                                            <a href="{{ route('courses.show', $course->slug) }}" target="_blank" title="Xem trang bán ngoài sàn"
                                               class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('instructor.courses.preview', $course->id) }}" target="_blank" title="Xem thử như Học viên"
                                           class="p-1.5 rounded-lg text-indigo-600 hover:bg-indigo-50 transition">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                        <a href="{{ route('instructor.courses.curriculum', $course->id) }}"
                                           class="px-2.5 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold transition">
                                            Giáo trình
                                        </a>
                                        <a href="{{ route('instructor.courses.edit', $course->id) }}" title="Sửa thông tin & giá"
                                           class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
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

    <!-- BOTTOM 2-COLUMN SUMMARY: RECENT REVIEWS & ENROLLMENTS -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        <!-- Recent Reviews -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Đánh giá mới nhất từ Học viên</h2>
                <a href="{{ route('instructor.reviews.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Xem tất cả &rarr;</a>
            </div>
            @if ($recentReviews->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400">Chưa có đánh giá nào từ học viên.</div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentReviews as $rev)
                        <div class="px-5 py-3.5 text-xs space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-slate-800">{{ $rev->user->name ?? 'Học viên' }}</span>
                                <span class="text-amber-500 font-bold">{{ $rev->rating }} ★</span>
                            </div>
                            <p class="text-[11px] text-slate-400 truncate">{{ $rev->course->title ?? '' }}</p>
                            <p class="text-slate-600 line-clamp-2">{{ $rev->comment }}</p>
                            @if (!$rev->instructor_reply)
                                <a href="{{ route('instructor.reviews.index') }}" class="inline-block text-[11px] font-bold text-primary-600 hover:underline pt-0.5">Chưa phản hồi — Trả lời ngay &rarr;</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Recent Enrollments -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Học viên mới ghi danh</h2>
                <a href="{{ route('instructor.students') }}" class="text-xs font-semibold text-primary-600 hover:underline">Xem tiến độ &rarr;</a>
            </div>
            @if ($recentEnrollments->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400">Chưa có học viên ghi danh mới.</div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($recentEnrollments as $enr)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <img src="{{ $enr->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($enr->user->name ?? 'HV') }}"
                                     class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-800 truncate">{{ $enr->user->name ?? 'Học viên' }}</p>
                                    <p class="text-[11px] text-slate-400 truncate">{{ $enr->course->title ?? '' }}</p>
                                </div>
                            </div>
                            <span class="text-[11px] text-slate-400 flex-shrink-0">{{ $enr->enrolled_at ? \Carbon\Carbon::parse($enr->enrolled_at)->format('d/m/Y') : '' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
