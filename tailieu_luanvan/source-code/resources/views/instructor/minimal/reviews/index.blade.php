@extends('layouts.instructor')

@section('title', 'Đánh Giá Học Viên')
@section('page_title', 'Đánh giá từ Học viên')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Đánh giá từ Học viên</h1>
            <p class="text-xs text-slate-500 mt-0.5">Theo dõi cảm nhận của học viên và viết câu trả lời phản hồi công khai.</p>
        </div>
        <div class="text-right text-xs">
            <span class="font-bold text-slate-900 text-sm">{{ $avgRating > 0 ? $avgRating : '5.0' }} ★</span>
            <span class="text-slate-400 block text-[11px]">({{ $totalReviews }} lượt đánh giá)</span>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
        <form method="GET" action="{{ route('instructor.reviews.index') }}" class="flex flex-col sm:flex-row items-center gap-3">
            <div class="flex-1 w-full">
                <select name="course_id" onchange="this.form.submit()" 
                        class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-800">
                    <option value="">-- Tất cả khóa học ({{ $instructorCourses->count() }}) --</option>
                    @foreach ($instructorCourses as $c)
                        <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if (request()->hasAny(['course_id', 'rating']))
                <a href="{{ route('instructor.reviews.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold">
                    Bỏ lọc
                </a>
            @endif
        </form>

        <!-- Rating Filter Tabs -->
        <div class="flex items-center gap-2 pt-2 border-t border-slate-100 text-xs">
            <span class="text-slate-400 text-[11px] font-medium mr-1">Lọc sao:</span>
            
            <a href="{{ request()->fullUrlWithQuery(['rating' => null]) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ !request('rating') ? 'bg-primary-50 text-primary-700 font-bold border border-primary-200' : 'text-slate-500 hover:bg-slate-100' }}">
                Tất cả
            </a>

            <a href="{{ request()->fullUrlWithQuery(['rating' => '5']) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ request('rating') === '5' ? 'bg-amber-50 text-amber-800 font-bold border border-amber-300' : 'text-slate-500 hover:bg-slate-100' }}">
                5 sao ★
            </a>

            <a href="{{ request()->fullUrlWithQuery(['rating' => '4']) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ request('rating') === '4' ? 'bg-amber-50 text-amber-800 font-bold border border-amber-300' : 'text-slate-500 hover:bg-slate-100' }}">
                4 sao ★
            </a>

            <a href="{{ request()->fullUrlWithQuery(['rating' => 'low']) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ request('rating') === 'low' ? 'bg-amber-50 text-amber-800 font-bold border border-amber-300' : 'text-slate-500 hover:bg-slate-100' }}">
                1 - 3 sao
            </a>
        </div>
    </div>

    <!-- REVIEWS LIST -->
    <div class="space-y-3">
        @if ($reviews->isEmpty())
            <div class="bg-white rounded-xl border border-slate-200 p-8 text-center text-xs text-slate-400">
                Chưa có đánh giá nào.
            </div>
        @else
            @foreach ($reviews as $rev)
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3 text-xs" x-data="{ replyOpen: false }">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5">
                            <img src="{{ $rev->user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=128' }}" 
                                 alt="Avatar" class="w-8 h-8 rounded-full object-cover border border-slate-200">
                            <div>
                                <span class="font-bold text-slate-900 block">{{ $rev->user->name ?? 'Học viên' }}</span>
                                <span class="text-[11px] text-slate-400">
                                    {{ $rev->created_at ? $rev->created_at->format('d/m/Y') : '' }} &bull; Khóa: <strong class="text-slate-700">{{ $rev->course->title }}</strong>
                                </span>
                            </div>
                        </div>

                        <!-- Stars -->
                        <div class="flex items-center gap-0.5 text-amber-400 text-xs">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= $rev->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                            @endfor
                        </div>
                    </div>

                    <!-- Comment -->
                    <p class="text-slate-700 bg-slate-50 p-3 rounded-lg border border-slate-100">
                        "{{ $rev->comment }}"
                    </p>

                    <!-- Instructor Reply -->
                    @if ($rev->instructor_reply)
                        <div class="ml-6 p-3 rounded-lg bg-indigo-50/70 border border-indigo-100 space-y-1">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-primary-800 text-[11px]">Phản hồi của giảng viên:</span>
                                <button type="button" @click="replyOpen = !replyOpen" class="text-[11px] text-primary-600 font-semibold hover:underline">
                                    Sửa
                                </button>
                            </div>
                            <p class="text-slate-700">{{ $rev->instructor_reply }}</p>
                        </div>
                    @else
                        <div class="flex justify-end">
                            <button type="button" @click="replyOpen = !replyOpen" class="text-primary-600 font-semibold text-xs hover:underline">
                                + Trả lời nhận xét
                            </button>
                        </div>
                    @endif

                    <!-- Reply Form -->
                    <div x-show="replyOpen" class="pt-2 border-t border-slate-100">
                        <form action="{{ route('instructor.reviews.reply', $rev->id) }}" method="POST" class="space-y-2">
                            @csrf
                            @method('PUT')
                            <textarea name="instructor_reply" rows="2" required placeholder="Nhập câu trả lời của bạn..."
                                      class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900 focus:outline-none focus:ring-1 focus:ring-primary-500">{{ $rev->instructor_reply }}</textarea>
                            <div class="flex justify-end gap-2">
                                <button type="button" @click="replyOpen = false" class="px-3 py-1 text-slate-500 rounded text-xs hover:bg-slate-100">Hủy</button>
                                <button type="submit" class="px-3.5 py-1 bg-primary-600 text-white rounded text-xs font-semibold">Gửi phản hồi</button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="p-3 border-t border-slate-100 bg-white rounded-xl">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
