@extends('layouts.student')

@section('title', 'Khám phá Khóa học')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-200 pb-4">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('home') }}" class="hover:text-primary-600">Trang chủ</a>
                <span>/</span>
                <span class="text-slate-600 font-semibold">{{ $activeCategory ? $activeCategory->name : 'Tất cả khóa học' }}</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                {{ $activeCategory ? 'Danh mục: ' . $activeCategory->name : 'Khám phá Khóa học' }}
            </h1>
        </div>
        <p class="text-xs text-slate-500">Tìm thấy <strong class="text-slate-900">{{ $courses->total() }}</strong> khóa học phù hợp</p>
    </div>

    <!-- MAIN 2-COLUMN LAYOUT -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        <!-- LEFT FILTER SIDEBAR (3/12) -->
        <aside class="lg:col-span-3 bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-5 text-xs">
            <form action="{{ route('courses.catalog') }}" method="GET" class="space-y-5">
                @if ($sort !== 'latest')
                    <input type="hidden" name="sort" value="{{ $sort }}">
                @endif

                <!-- Search -->
                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Từ khóa tìm kiếm</label>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Tên khóa học, giảng viên..."
                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <!-- Category -->
                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Danh mục đào tạo</label>
                    <select name="category" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-700">
                        <option value="">Tất cả danh mục</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}" {{ $categorySlug === $cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @foreach ($cat->children as $child)
                                <option value="{{ $child->slug }}" {{ $categorySlug === $child->slug ? 'selected' : '' }}>↳ {{ $child->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>

                <!-- Level -->
                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Cấp độ</label>
                    <div class="space-y-1.5">
                        @foreach (['all' => 'Mọi cấp độ', 'beginner' => 'Người mới bắt đầu', 'intermediate' => 'Trung cấp', 'advanced' => 'Nâng cao'] as $lvKey => $lvLabel)
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                                <input type="radio" name="level" value="{{ $lvKey }}" {{ $level === $lvKey ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-500">
                                <span>{{ $lvLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Price -->
                <div>
                    <label class="block font-bold text-slate-800 mb-1.5">Học phí</label>
                    <div class="space-y-1.5">
                        @foreach (['all' => 'Tất cả mức giá', 'free' => 'Miễn phí (0 đ)', 'paid' => 'Có phí'] as $pKey => $pLabel)
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600">
                                <input type="radio" name="price" value="{{ $pKey }}" {{ $priceType === $pKey ? 'checked' : '' }} class="text-primary-600 focus:ring-primary-500">
                                <span>{{ $pLabel }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                        Áp dụng lọc
                    </button>
                    <a href="{{ route('courses.catalog') }}" class="px-3 py-2.5 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold">
                        Đặt lại
                    </a>
                </div>
            </form>
        </aside>

        <!-- RIGHT COURSE GRID (9/12) -->
        <div class="lg:col-span-9 space-y-5">
            <!-- Sort Bar -->
            <div class="bg-white rounded-xl border border-slate-200 px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
                <span class="text-slate-500">Hiển thị <strong>{{ $courses->count() }}</strong> / {{ $courses->total() }} khóa học</span>

                <form method="GET" action="{{ route('courses.catalog') }}" class="flex items-center gap-2">
                    <input type="hidden" name="search" value="{{ $search }}">
                    <input type="hidden" name="category" value="{{ $categorySlug }}">
                    <input type="hidden" name="level" value="{{ $level }}">
                    <input type="hidden" name="price" value="{{ $priceType }}">
                    <label for="sort_select" class="text-slate-500 font-medium">Sắp xếp:</label>
                    <select name="sort" id="sort_select" onchange="this.form.submit()"
                            class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 font-semibold">
                        <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="popular" {{ $sort === 'popular' ? 'selected' : '' }}>Nhiều học viên nhất</option>
                        <option value="price_asc" {{ $sort === 'price_asc' ? 'selected' : '' }}>Giá thấp đến cao</option>
                        <option value="price_desc" {{ $sort === 'price_desc' ? 'selected' : '' }}>Giá cao đến thấp</option>
                    </select>
                </form>
            </div>

            @if ($courses->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
                    <i class="fa-solid fa-magnifying-glass text-3xl text-slate-300"></i>
                    <p class="text-sm font-bold text-slate-700">Không tìm thấy khóa học nào phù hợp với bộ lọc của bạn.</p>
                    <a href="{{ route('courses.catalog') }}" class="inline-block px-4 py-2 rounded-lg bg-primary-600 text-white text-xs font-bold hover:bg-primary-500">
                        Xem tất cả khóa học
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($courses as $course)
                        @php
                            $rating = round((float) ($course->reviews_avg_rating ?? 0), 1);
                        @endphp
                        <a href="{{ route('courses.show', $course->slug) }}"
                           class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg hover:border-primary-300 transition flex flex-col group">
                            <div class="aspect-video bg-slate-100 relative overflow-hidden">
                                <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' }}"
                                     alt="{{ $course->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                            </div>

                            <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                                <div class="space-y-1.5">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600">{{ $course->category->name ?? 'Khóa học' }}</span>
                                    <h3 class="text-sm font-bold text-slate-900 group-hover:text-primary-700 line-clamp-2">{{ $course->title }}</h3>
                                    <p class="text-[11px] text-slate-500">{{ $course->instructor->name ?? 'Giảng viên' }} &bull; {{ $course->lessons_count }} bài học</p>
                                </div>

                                <div class="space-y-2 pt-2 border-t border-slate-100">
                                    <div class="flex items-center justify-between text-[11px] text-slate-500">
                                        <span class="font-bold text-amber-500">
                                            <i class="fa-solid fa-star"></i> {{ $rating > 0 ? $rating : 'Mới' }}
                                            @if ($course->reviews_count > 0)
                                                <span class="text-slate-400 font-normal">({{ $course->reviews_count }})</span>
                                            @endif
                                        </span>
                                        <span>{{ $course->enrollments_count }} học viên</span>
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

                @if ($courses->hasPages())
                    <div class="pt-2">{{ $courses->links() }}</div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
