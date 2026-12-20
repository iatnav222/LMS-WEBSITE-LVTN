@extends('layouts.instructor')

@section('title', 'Đánh Giá Từ Học Viên')
@section('page_title', 'Quản lý Đánh giá từ Học viên (SCR-INS-05)')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Đánh giá & Phản hồi từ Học viên</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Theo dõi cảm nhận của học viên và viết câu trả lời phản hồi công khai ra ngoài trang khóa học.
            </p>
        </div>

        <div class="flex items-center gap-3 px-4 py-2.5 rounded-2xl bg-white border border-slate-100 shadow-sm self-start sm:self-auto">
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-lg">
                <i class="fa-solid fa-star"></i>
            </div>
            <div>
                <span class="block text-sm font-extrabold text-slate-900">{{ $avgRating > 0 ? $avgRating : '5.0' }} / 5.0 ★</span>
                <span class="text-[11px] text-slate-400 font-medium">{{ $totalReviews }} lượt đánh giá</span>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-sm space-y-4">
        <form method="GET" action="{{ route('instructor.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <div class="sm:col-span-8">
                <label for="course_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Khóa học</label>
                <select name="course_id" id="course_id" onchange="this.form.submit()" 
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">-- Tất cả khóa học ({{ $instructorCourses->count() }} khóa) --</option>
                    @foreach ($instructorCourses as $c)
                        <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="sm:col-span-4 flex items-end justify-end pt-5 sm:pt-0">
                @if (request()->hasAny(['course_id', 'rating']))
                    <a href="{{ route('instructor.reviews.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition flex items-center gap-1.5">
                        <i class="fa-solid fa-rotate-left"></i>
                        <span>Xóa bộ lọc</span>
                    </a>
                @endif
            </div>
        </form>

        <div class="flex items-center gap-2 pt-2 border-t border-slate-100 text-xs">
            <span class="text-slate-400 font-semibold mr-2">Số sao:</span>
            
            <a href="{{ request()->fullUrlWithQuery(['rating' => null]) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition {{ !request('rating') ? 'bg-primary-50 text-primary-700 border border-primary-200 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                Tất cả
            </a>

            <a href="{{ request()->fullUrlWithQuery(['rating' => '5']) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1 {{ request('rating') === '5' ? 'bg-amber-50 text-amber-800 border border-amber-300 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                <span>5 sao</span>
                <span class="text-amber-500">★</span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['rating' => '4']) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1 {{ request('rating') === '4' ? 'bg-amber-50 text-amber-800 border border-amber-300 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                <span>4 sao</span>
                <span class="text-amber-500">★</span>
            </a>

            <a href="{{ request()->fullUrlWithQuery(['rating' => 'low']) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition flex items-center gap-1 {{ request('rating') === 'low' ? 'bg-amber-50 text-amber-800 border border-amber-300 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                <span>1 - 3 sao</span>
            </a>
        </div>
    </div>

    <!-- REVIEWS LIST -->
    <div class="space-y-4">
        @if ($reviews->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-xl mx-auto mb-3">
                    <i class="fa-regular fa-star"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Chưa có đánh giá nào</h3>
                <p class="text-xs text-slate-500 mt-1">Không tìm thấy nhận xét nào khớp với bộ lọc hiện tại.</p>
            </div>
        @else
            @foreach ($reviews as $rev)
                <div class="bg-white rounded-2xl border border-slate-100 p-5 sm:p-6 shadow-sm space-y-4" x-data="{ replyOpen: false }">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ $rev->user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=128' }}" 
                                 alt="Avatar" class="w-10 h-10 rounded-full object-cover border border-slate-200">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900">{{ $rev->user->name ?? 'Học viên' }}</h3>
                                <p class="text-[11px] text-slate-400">
                                    Đã đánh giá vào ngày {{ $rev->created_at ? $rev->created_at->format('d/m/Y') : '' }} &bull; Khóa: <strong class="text-slate-700">{{ $rev->course->title }}</strong>
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-1 text-amber-400 text-sm">
                            @for ($i = 1; $i <= 5; $i++)
                                <i class="fa-solid fa-star {{ $i <= $rev->rating ? 'text-amber-400' : 'text-slate-200' }}"></i>
                            @endfor
                            <span class="text-xs font-bold text-slate-700 ml-1">({{ $rev->rating }}/5)</span>
                        </div>
                    </div>

                    <div class="text-xs text-slate-700 leading-relaxed bg-slate-50/70 p-3.5 rounded-xl border border-slate-100">
                        "{{ $rev->comment }}"
                    </div>

                    @if ($rev->instructor_reply)
                        <div class="ml-4 sm:ml-8 p-3.5 rounded-xl bg-indigo-50/60 border border-indigo-100 space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="inline-flex items-center gap-1 text-[11px] font-bold text-primary-700">
                                    <i class="fa-solid fa-reply"></i>
                                    Phản hồi từ bạn (Giảng viên)
                                </span>
                                <button type="button" @click="replyOpen = !replyOpen" class="text-[11px] font-bold text-primary-600 hover:underline">
                                    Chỉnh sửa phản hồi
                                </button>
                            </div>
                            <p class="text-xs text-slate-700 leading-relaxed">{{ $rev->instructor_reply }}</p>
                        </div>
                    @else
                        <div class="flex justify-end">
                            <button type="button" @click="replyOpen = !replyOpen" 
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 text-xs font-bold transition">
                                <i class="fa-solid fa-reply"></i>
                                <span>Viết câu trả lời công khai</span>
                            </button>
                        </div>
                    @endif

                    <div x-show="replyOpen" class="pt-2 border-t border-slate-100">
                        <form action="{{ route('instructor.reviews.reply', $rev->id) }}" method="POST" class="space-y-3">
                            @csrf
                            @method('PUT')
                            <label for="instructor_reply_{{ $rev->id }}" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600">
                                Nội dung câu trả lời của giảng viên
                            </label>
                            <textarea name="instructor_reply" id="instructor_reply_{{ $rev->id }}" rows="3" required
                                      placeholder="Cảm ơn bạn đã đóng góp ý kiến..."
                                      class="w-full text-xs bg-white border border-slate-200 rounded-xl p-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">{{ $rev->instructor_reply }}</textarea>
                            <div class="flex items-center justify-end gap-2">
                                <button type="button" @click="replyOpen = false" class="px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-500 hover:bg-slate-100">
                                    Hủy
                                </button>
                                <button type="submit" class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-sm transition">
                                    Đăng câu trả lời
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endforeach

            <div class="p-4 border-t border-slate-100 bg-white rounded-2xl">
                {{ $reviews->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
