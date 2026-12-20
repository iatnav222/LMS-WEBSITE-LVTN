@extends('layouts.student')

@section('title', 'Khóa học của tôi')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 space-y-6">

    <!-- HEADER + STATS -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Khóa học của tôi</h1>
            <p class="text-xs text-slate-500 mt-0.5">Theo dõi tiến độ học tập, tiếp tục bài giảng dang dở và nhận chứng chỉ hoàn thành.</p>
        </div>

        <div class="flex items-center gap-3 text-xs">
            <div class="px-4 py-2 rounded-xl bg-white border border-slate-200 shadow-xs">
                <span class="text-slate-400 block text-[10px] font-bold uppercase">Đang học</span>
                <strong class="text-sm font-extrabold text-primary-700">{{ $inProgressCount }} khóa</strong>
            </div>
            <div class="px-4 py-2 rounded-xl bg-white border border-slate-200 shadow-xs">
                <span class="text-slate-400 block text-[10px] font-bold uppercase">Hoàn thành</span>
                <strong class="text-sm font-extrabold text-emerald-700">{{ $completedCount }} khóa</strong>
            </div>
        </div>
    </div>

    <!-- FILTER TABS -->
    <div class="flex items-center gap-2 border-b border-slate-200 pb-3 text-xs">
        <a href="{{ route('student.my-learning', ['tab' => 'all']) }}"
           class="px-3.5 py-2 rounded-lg font-bold transition {{ $tab === 'all' ? 'bg-primary-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Tất cả ({{ $totalEnrolled }})
        </a>
        <a href="{{ route('student.my-learning', ['tab' => 'in_progress']) }}"
           class="px-3.5 py-2 rounded-lg font-bold transition {{ $tab === 'in_progress' ? 'bg-sky-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Đang học ({{ $inProgressCount }})
        </a>
        <a href="{{ route('student.my-learning', ['tab' => 'completed']) }}"
           class="px-3.5 py-2 rounded-lg font-bold transition {{ $tab === 'completed' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
            Đã hoàn thành ({{ $completedCount }})
        </a>
    </div>

    <!-- ENROLLED COURSES GRID -->
    @if ($filteredItems->isEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-4">
            <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-primary-500 mx-auto flex items-center justify-center text-2xl">
                <i class="fa-solid fa-book-open-reader"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-slate-800">Bạn chưa có khóa học nào trong mục này</h2>
                <p class="text-xs text-slate-500 mt-1">Hãy chọn ngay một khóa học yêu thích để bắt đầu học tập.</p>
            </div>
            <a href="{{ route('courses.catalog') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-xs transition">
                <span>Khám phá Khóa học</span>
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($filteredItems as $item)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs hover:shadow-md transition flex flex-col">
                    <div class="aspect-video bg-slate-100 relative overflow-hidden">
                        <img src="{{ $item->course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' }}"
                             alt="{{ $item->course->title }}" class="w-full h-full object-cover">
                        @if ($item->is_completed)
                            <span class="absolute top-2.5 right-2.5 px-2.5 py-1 rounded-full bg-emerald-600 text-white text-[10px] font-bold shadow-sm">
                                <i class="fa-solid fa-award mr-1"></i>Hoàn thành 100%
                            </span>
                        @endif
                    </div>

                    <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                        <div class="space-y-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-primary-600">{{ $item->course->category->name ?? 'Khóa học' }}</span>
                            <h3 class="text-sm font-bold text-slate-900 line-clamp-2">{{ $item->course->title }}</h3>
                            <p class="text-[11px] text-slate-500">Giảng viên: {{ $item->course->instructor->name ?? 'N/A' }}</p>
                        </div>

                        <div class="space-y-3">
                            <!-- Real Progress Bar -->
                            <div class="space-y-1">
                                <div class="flex items-center justify-between text-[11px]">
                                    <span class="text-slate-500">{{ $item->completed_lessons }}/{{ $item->total_lessons }} bài học</span>
                                    <strong class="{{ $item->is_completed ? 'text-emerald-600' : 'text-primary-600' }}">{{ $item->percent }}%</strong>
                                </div>
                                <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full transition-all duration-300 {{ $item->is_completed ? 'bg-emerald-500' : 'bg-primary-600' }}"
                                         style="width: {{ $item->percent }}%"></div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="flex items-center gap-2 text-xs">
                                <a href="{{ route('student.learn', $item->course->id) }}"
                                   class="flex-1 py-2.5 px-3 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold text-center shadow-xs transition">
                                    <i class="fa-solid fa-play mr-1"></i>{{ $item->percent > 0 ? 'Tiếp tục học' : 'Bắt đầu học' }}
                                </a>

                                @if ($item->certificate)
                                    <a href="{{ route('certificates.show', $item->certificate->certificate_code) }}"
                                       target="_blank"
                                       title="Xem & In Chứng chỉ"
                                       class="py-2.5 px-3 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold transition">
                                        <i class="fa-solid fa-award"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
