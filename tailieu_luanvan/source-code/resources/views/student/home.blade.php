@extends('layouts.student')

@section('title', 'Trang chủ')

@section('content')
<!-- 1. HERO SECTION -->
<section class="bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-6">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-indigo-500/20 border border-indigo-400/30 text-indigo-200 text-xs font-semibold">
                <i class="fa-solid fa-sparkles text-amber-400"></i>
                <span>Nền tảng Học lập trình & Công nghệ Thực chiến</span>
            </span>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold tracking-tight leading-tight">
                Nâng tầm kỹ năng với lộ trình học <span class="text-indigo-400">chuẩn doanh nghiệp</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-300 leading-relaxed max-w-2xl">
                Học trực tuyến qua bài giảng video chất lượng cao, bài kiểm tra trắc nghiệm chấm điểm tự động và nhận chứng chỉ điện tử xác thực QR sau khi hoàn thành.
            </p>

            <!-- Hero Search Form -->
            <form action="{{ route('courses.catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-2.5 max-w-xl">
                <div class="relative flex-1">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
                    <input type="text" name="search"
                           placeholder="Bạn muốn học kỹ năng gì hôm nay? (VD: Laravel, MySQL...)"
                           class="w-full pl-11 pr-4 py-3 rounded-xl bg-white text-slate-900 text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <button type="submit" class="px-6 py-3 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs sm:text-sm font-bold shadow-lg shadow-primary-600/30 transition">
                    Tìm khóa học
                </button>
            </form>

            <!-- Platform Stats -->
            <div class="flex flex-wrap items-center gap-6 pt-2 text-xs text-slate-300">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-indigo-300"><i class="fa-solid fa-book-open"></i></span>
                    <div>
                        <p class="font-extrabold text-white text-sm">{{ $stats['courses'] }}+</p>
                        <p class="text-[11px] text-slate-400">Khóa học xuất bản</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-emerald-300"><i class="fa-solid fa-user-graduate"></i></span>
                    <div>
                        <p class="font-extrabold text-white text-sm">{{ $stats['students'] }}+</p>
                        <p class="text-[11px] text-slate-400">Học viên đang học</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-lg bg-white/10 flex items-center justify-center text-amber-300"><i class="fa-solid fa-chalkboard-user"></i></span>
                    <div>
                        <p class="font-extrabold text-white text-sm">{{ $stats['instructors'] }}+</p>
                        <p class="text-[11px] text-slate-400">Giảng viên chuyên gia</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Visual Highlight Card -->
        <div class="lg:col-span-5 hidden lg:block">
            <div class="bg-white/5 backdrop-blur border border-white/10 rounded-2xl p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-bold uppercase tracking-wider text-indigo-300">Quy trình học khép kín</span>
                    <span class="px-2 py-0.5 rounded-full bg-emerald-500/20 text-emerald-300 text-[10px] font-bold">EduMaster LMS</span>
                </div>
                <div class="space-y-3 text-xs">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white/5">
                        <span class="w-7 h-7 rounded-lg bg-indigo-500/30 text-indigo-300 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-play"></i></span>
                        <div>
                            <p class="font-bold text-white">Xem thử miễn phí trước khi mua</p>
                            <p class="text-slate-400 text-[11px] mt-0.5">Kiểm chứng chất lượng bài giảng ngay trên trang chi tiết khóa học.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white/5">
                        <span class="w-7 h-7 rounded-lg bg-emerald-500/30 text-emerald-300 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-list-check"></i></span>
                        <div>
                            <p class="font-bold text-white">Trắc nghiệm Quiz chấm điểm tức thì</p>
                            <p class="text-slate-400 text-[11px] mt-0.5">Đánh giá kiến thức ngay sau mỗi chương kèm lời giải chi tiết.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white/5">
                        <span class="w-7 h-7 rounded-lg bg-amber-500/30 text-amber-300 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-award"></i></span>
                        <div>
                            <p class="font-bold text-white">Chứng chỉ điện tử kèm mã QR</p>
                            <p class="text-slate-400 text-[11px] mt-0.5">Tự động cấp khi đạt 100% tiến độ, tra cứu công khai chống giả mạo.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. FEATURED CATEGORIES -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-12">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Danh mục Đào tạo</h2>
            <p class="text-xs text-slate-500 mt-0.5">Chọn lĩnh vực công nghệ bạn muốn bắt đầu</p>
        </div>
        <a href="{{ route('courses.catalog') }}" class="text-xs font-bold text-primary-600 hover:underline">Xem tất cả &rarr;</a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        @foreach ($categories as $cat)
            <a href="{{ route('courses.catalog', ['category' => $cat->slug]) }}"
               class="bg-white rounded-xl border border-slate-200 p-4 hover:border-primary-400 hover:shadow-md transition group flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-xl bg-primary-50 group-hover:bg-primary-600 text-primary-600 group-hover:text-white flex items-center justify-center text-base transition flex-shrink-0">
                    <i class="fa-solid fa-{{ $cat->icon ?? 'folder' }}"></i>
                </div>
                <div class="min-w-0">
                    <h3 class="text-xs sm:text-sm font-bold text-slate-900 group-hover:text-primary-700 truncate">{{ $cat->name }}</h3>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ $cat->total_published_courses }} khóa học</p>
                </div>
            </a>
        @endforeach
    </div>
</section>

<!-- 3. FEATURED COURSES GRID -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-12">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">Khóa học Nổi bật</h2>
            <p class="text-xs text-slate-500 mt-0.5">Các khóa học đã qua kiểm duyệt chất lượng từ đội ngũ giảng viên</p>
        </div>
        <a href="{{ route('courses.catalog') }}" class="text-xs font-bold text-primary-600 hover:underline">Khám phá thêm &rarr;</a>
    </div>

    @if ($featuredCourses->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-xs text-slate-400">
            <i class="fa-solid fa-book-open text-3xl text-slate-300 mb-2"></i>
            <p class="font-semibold text-slate-600">Hiện chưa có khóa học nào được xuất bản.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($featuredCourses as $course)
                @php
                    $rating = round((float) ($course->reviews_avg_rating ?? 0), 1);
                    $levelLabel = match($course->level) {
                        'beginner' => 'Cơ bản',
                        'intermediate' => 'Trung cấp',
                        'advanced' => 'Nâng cao',
                        default => 'Mọi cấp độ',
                    };
                @endphp
                <a href="{{ route('courses.show', $course->slug) }}"
                   class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg hover:border-primary-300 transition flex flex-col group">
                    <!-- Thumbnail -->
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' }}"
                             alt="{{ $course->title }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-2.5 left-2.5 px-2 py-0.5 rounded-md bg-slate-900/75 text-white text-[10px] font-bold backdrop-blur-xs">
                            {{ $levelLabel }}
                        </span>
                    </div>

                    <!-- Card Body -->
                    <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                        <div class="space-y-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600">
                                {{ $course->category->name ?? 'Khóa học' }}
                            </span>
                            <h3 class="text-sm font-bold text-slate-900 group-hover:text-primary-700 line-clamp-2 leading-snug">
                                {{ $course->title }}
                            </h3>
                            <p class="text-[11px] text-slate-500 truncate">{{ $course->instructor->name ?? 'Giảng viên' }}</p>
                        </div>

                        <div class="space-y-2 pt-2 border-t border-slate-100">
                            <div class="flex items-center justify-between text-[11px] text-slate-500">
                                <span class="flex items-center gap-1 font-bold text-amber-500">
                                    <i class="fa-solid fa-star"></i>
                                    <span>{{ $rating > 0 ? $rating : 'Mới' }}</span>
                                    @if ($course->reviews_count > 0)
                                        <span class="text-slate-400 font-normal">({{ $course->reviews_count }})</span>
                                    @endif
                                </span>
                                <span><i class="fa-solid fa-users text-slate-400 mr-1"></i>{{ $course->enrollments_count }} học viên</span>
                            </div>

                            <div class="flex items-baseline gap-2">
                                @if ($course->price == 0)
                                    <span class="text-sm font-extrabold text-emerald-600">Miễn phí</span>
                                @else
                                    <span class="text-sm font-extrabold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</span>
                                    @if ($course->original_price > $course->price)
                                        <span class="text-[11px] text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</span>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
</section>

<!-- 4. BOTTOM CTA BANNER -->
<section class="max-w-7xl mx-auto px-4 sm:px-6 pt-14">
    <div class="rounded-2xl bg-indigo-600 text-white p-8 sm:p-10 flex flex-col md:flex-row items-center justify-between gap-6 shadow-xl shadow-indigo-600/20">
        <div class="space-y-2 text-center md:text-left">
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Bạn là chuyên gia muốn chia sẻ kiến thức?</h2>
            <p class="text-xs sm:text-sm text-indigo-100 max-w-xl">
                Trở thành Giảng viên đối tác của EduMaster LMS, xuất bản khóa học và nhận 70% doanh thu thực tế minh bạch.
            </p>
        </div>
        <a href="{{ route('register.instructor') }}"
           class="px-6 py-3 rounded-xl bg-white text-indigo-700 hover:bg-indigo-50 text-xs sm:text-sm font-extrabold shadow-sm transition flex-shrink-0">
            Đăng ký Giảng viên ngay &rarr;
        </a>
    </div>
</section>
@endsection
