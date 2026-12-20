@extends('layouts.instructor')

@section('title', 'Dashboard Tổng Quan KPI')
@section('page_title', 'Tổng quan & KPI Giảng dạy')

@section('content')
<div class="space-y-6">

    <!-- HERO GREETING BANNER (Bản Hiện Đại) -->
    <div class="bg-gradient-to-r from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="absolute -right-10 -bottom-10 w-64 h-64 bg-primary-600/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-primary-500/20 border border-primary-500/30 text-primary-300 text-xs font-semibold mb-3">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    Hệ thống Giảng dạy Trực tuyến EduMaster
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Xin chào, {{ $instructor->name }}! 👋</h1>
                <p class="text-slate-300 text-sm mt-1 max-w-2xl leading-relaxed">
                    {{ $profile->headline ?? 'Chào mừng bạn đến với Studio giảng dạy. Giám sát doanh thu thực nhận, theo dõi tiến độ học tập và hoàn thiện các bài giảng hôm nay.' }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('instructor.students') }}" class="px-4 py-2.5 rounded-xl bg-slate-800/80 hover:bg-slate-700/80 border border-slate-700 text-white text-sm font-semibold transition flex items-center gap-2">
                    <i class="fa-solid fa-users-viewfinder text-primary-400"></i>
                    <span>Xem tiến độ học viên</span>
                </a>
                <a href="{{ route('instructor.courses.create') }}" class="px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-sm font-bold shadow-lg shadow-primary-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tạo khóa học mới</span>
                </a>
            </div>
        </div>
    </div>

    <!-- HÀNG 1: 4 STAT CARDS (KPIs) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Doanh thu khả dụng -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Doanh thu khả dụng</span>
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($walletBalance, 0, ',', '.') }} đ</div>
                <div class="flex items-center justify-between mt-2 text-xs">
                    <span class="text-slate-500">Đã trừ 30% phí sàn</span>
                    <a href="{{ route('instructor.wallet.index') }}" class="font-bold text-primary-600 hover:text-primary-700">Rút tiền &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Card 2: Tổng học viên ghi danh -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tổng học viên</span>
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-extrabold text-slate-900">{{ number_format($totalStudents) }}</div>
                <div class="flex items-center justify-between mt-2 text-xs">
                    <span class="text-emerald-600 font-semibold"><i class="fa-solid fa-arrow-trend-up"></i> Tăng trưởng đều</span>
                    <a href="{{ route('instructor.students') }}" class="font-bold text-primary-600 hover:text-primary-700">Chi tiết &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Card 3: Đánh giá trung bình -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Đánh giá trung bình</span>
                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-star"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-extrabold text-slate-900 flex items-center gap-1.5">
                    <span>{{ $avgRating > 0 ? $avgRating : '5.0' }}</span>
                    <span class="text-amber-400 text-lg">★</span>
                </div>
                <div class="flex items-center justify-between mt-2 text-xs">
                    <span class="text-slate-500">{{ $recentReviews->count() }} lượt nhận xét</span>
                    <a href="{{ route('instructor.reviews.index') }}" class="font-bold text-primary-600 hover:text-primary-700">Xem phản hồi &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Card 4: Khóa học đang xuất bản -->
        <div class="bg-white rounded-2xl p-5 border border-slate-100 shadow-sm hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider">Khóa học hoạt động</span>
                <div class="w-10 h-10 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-book-open"></i>
                </div>
            </div>
            <div class="mt-3">
                <div class="text-2xl font-extrabold text-slate-900">{{ $publishedCoursesCount }} <span class="text-sm font-normal text-slate-500">/ {{ $courses->count() }} khóa</span></div>
                <div class="flex items-center justify-between mt-2 text-xs">
                    <span class="text-purple-600 font-semibold">{{ $courses->where('status', 'pending')->count() }} khóa chờ duyệt</span>
                    <a href="{{ route('instructor.courses.index') }}" class="font-bold text-primary-600 hover:text-primary-700">Tất cả &rarr;</a>
                </div>
            </div>
        </div>
    </div>

    <!-- HÀNG 2: DANH SÁCH KHÓA HỌC CỦA TÔI (CORE TABLE) -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Khóa học của tôi</h2>
                <p class="text-xs text-slate-500 mt-0.5">Danh sách toàn bộ các khóa học bạn đã tạo kèm trạng thái và lượng học viên</p>
            </div>
            <a href="{{ route('instructor.courses.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold transition shadow-sm self-start sm:self-auto">
                <i class="fa-solid fa-plus"></i>
                <span>Tạo khóa học mới</span>
            </a>
        </div>

        @if ($courses->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900">Bạn chưa có khóa học nào</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Bắt đầu đóng gói kiến thức chuyên môn của bạn thành các khóa học chất lượng cao ngay hôm nay.</p>
                <a href="{{ route('instructor.courses.create') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 text-white text-xs font-bold">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tạo khóa học đầu tiên</span>
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-xs uppercase font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-6">Khóa học</th>
                            <th class="py-3.5 px-4">Giá bán</th>
                            <th class="py-3.5 px-4 text-center">Học viên</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-6 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($courses as $course)
                            <tr class="hover:bg-slate-50/60 transition group">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}" 
                                             alt="Thumbnail" 
                                             class="w-16 h-11 rounded-lg object-cover border border-slate-200 shadow-xs flex-shrink-0">
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.courses.edit', $course->id) }}" class="font-bold text-slate-900 group-hover:text-primary-600 transition block truncate max-w-md">
                                                {{ $course->title }}
                                            </a>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-medium">
                                                    {{ $course->category->name ?? 'Chưa phân loại' }}
                                                </span>
                                                <span class="text-[11px] text-slate-400 capitalize">
                                                    Cấp độ: {{ $course->level }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 font-semibold text-slate-900">
                                    @if ($course->price == 0)
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-bold">Miễn phí</span>
                                    @else
                                        <span>{{ number_format($course->price, 0, ',', '.') }} đ</span>
                                        @if ($course->original_price > $course->price)
                                            <span class="block text-[11px] text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</span>
                                        @endif
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-center">
                                    <a href="{{ route('instructor.students', ['course_id' => $course->id]) }}" 
                                       title="Xem danh sách và tiến độ học viên"
                                       class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-primary-700 font-bold text-xs transition">
                                        <i class="fa-solid fa-users text-[11px]"></i>
                                        <span>{{ $course->enrollments->count() }}</span>
                                    </a>
                                </td>

                                <td class="py-4 px-4 text-center">
                                    @if ($course->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Đang bán
                                        </span>
                                    @elseif ($course->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Chờ duyệt
                                        </span>
                                    @elseif ($course->status === 'draft')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Bản nháp
                                        </span>
                                    @elseif ($course->status === 'rejected')
                                        <div class="relative group/tooltip inline-block">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 cursor-pointer">
                                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                                Bị từ chối
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover/tooltip:block w-64 p-3 bg-slate-900 text-white text-xs rounded-xl shadow-xl z-50 text-left">
                                                <p class="font-bold text-rose-400 mb-1">Lý do từ chối:</p>
                                                <p class="text-slate-300">{{ $course->rejection_reason ?? 'Khóa học chưa đáp ứng tiêu chuẩn kiểm duyệt.' }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('instructor.courses.curriculum', $course->id) }}" 
                                           class="px-3 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold text-xs transition inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-bars-staggered"></i>
                                            <span>Giáo trình</span>
                                        </a>

                                        <a href="{{ route('instructor.students', ['course_id' => $course->id]) }}" 
                                           title="Xem tiến độ học viên"
                                           class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                            <i class="fa-solid fa-user-graduate"></i>
                                        </a>

                                        <a href="{{ route('instructor.courses.edit', $course->id) }}" 
                                           title="Sửa thông tin & định giá"
                                           class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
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

    <!-- HÀNG 3: PREVIEWS (ĐÁNH GIÁ MỚI & TIẾN ĐỘ HỌC VIÊN GẦN ĐÂY) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Đánh giá mới từ học viên -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-star text-amber-400"></i>
                    <h3 class="font-bold text-slate-900 text-sm">Đánh giá mới nhất</h3>
                </div>
                <a href="{{ route('instructor.reviews.index') }}" class="text-xs font-bold text-primary-600 hover:text-primary-700">Xem tất cả &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100 mt-2">
                @forelse ($recentReviews as $rev)
                    <div class="py-3.5 space-y-2">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <img src="{{ $rev->user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=128' }}" 
                                     alt="Avatar" class="w-7 h-7 rounded-full object-cover">
                                <div>
                                    <span class="text-xs font-bold text-slate-800">{{ $rev->user->name ?? 'Học viên' }}</span>
                                    <span class="text-[10px] text-slate-400 ml-1.5">{{ $rev->created_at ? $rev->created_at->diffForHumans() : '' }}</span>
                                </div>
                            </div>
                            <div class="flex items-center gap-0.5 text-amber-400 text-xs">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fa-solid fa-star {{ $i <= $rev->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-slate-600 italic">"{{ Str::limit($rev->comment, 100) }}"</p>
                        @if ($rev->instructor_reply)
                            <div class="pl-3 border-l-2 border-primary-300 text-[11px] text-slate-500">
                                <span class="font-semibold text-primary-700">Phản hồi của bạn:</span> {{ Str::limit($rev->instructor_reply, 70) }}
                            </div>
                        @else
                            <a href="{{ route('instructor.reviews.index') }}" class="inline-block text-[11px] font-bold text-primary-600 hover:underline">
                                + Viết câu trả lời
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Chưa có đánh giá nào từ học viên.</div>
                @endforelse
            </div>
        </div>

        <!-- Học viên ghi danh & tiến độ gần đây -->
        <div class="bg-white rounded-2xl border border-slate-100 p-5 sm:p-6 shadow-sm">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-user-graduate text-primary-600"></i>
                    <h3 class="font-bold text-slate-900 text-sm">Học viên ghi danh gần đây</h3>
                </div>
                <a href="{{ route('instructor.students') }}" class="text-xs font-bold text-primary-600 hover:text-primary-700">Quản lý tiến độ &rarr;</a>
            </div>

            <div class="divide-y divide-slate-100 mt-2">
                @forelse ($recentEnrollments as $enr)
                    <div class="py-3 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $enr->user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=128' }}" 
                                 alt="Avatar" class="w-8 h-8 rounded-full object-cover flex-shrink-0">
                            <div class="min-w-0">
                                <p class="text-xs font-bold text-slate-900 truncate">{{ $enr->user->name ?? 'Học viên' }}</p>
                                <p class="text-[11px] text-slate-500 truncate">{{ $enr->course->title ?? 'Khóa học' }}</p>
                            </div>
                        </div>
                        <div class="text-right flex-shrink-0">
                            <span class="block text-xs font-bold text-slate-800">{{ $enr->progress_percentage }}%</span>
                            <span class="text-[10px] text-slate-400">{{ $enr->enrolled_at ? $enr->enrolled_at->format('d/m/Y') : '' }}</span>
                        </div>
                    </div>
                @empty
                    <div class="py-8 text-center text-xs text-slate-400">Chưa có lượt ghi danh mới.</div>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
