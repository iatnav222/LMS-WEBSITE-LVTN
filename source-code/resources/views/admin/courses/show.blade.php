@extends('layouts.admin')

@section('title', 'Thẩm định: ' . $course->title)
@section('page_title', 'Chi tiết Thẩm định Khóa học')

@section('content')
<div class="max-w-6xl mx-auto space-y-5" x-data="{ rejectModal: false }">

    <!-- STICKY MODERATION ACTION BAR -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 sm:p-5 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-1">
                <a href="{{ route('admin.courses.index') }}" class="text-primary-600 font-semibold hover:underline">&larr; Danh sách kiểm duyệt</a>
                <span>/</span>
                <span>Khóa học #{{ $course->id }}</span>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-lg font-bold text-slate-900">{{ $course->title }}</h1>
                @if ($course->status === 'published')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đang xuất bản</span>
                @elseif ($course->status === 'pending')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Đang chờ duyệt</span>
                @elseif ($course->status === 'rejected')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Đã từ chối</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Bản nháp</span>
                @endif
            </div>
        </div>

        <!-- Moderation Decision Buttons -->
        <div class="flex flex-wrap items-center gap-2 flex-shrink-0">
            <a href="{{ route('admin.courses.preview', $course->id) }}"
               target="_blank"
               class="px-3.5 py-2 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-play"></i>
                <span>Mở Phòng học Xem thử</span>
            </a>

            @if ($course->status !== 'published')
                <form action="{{ route('admin.courses.approve', $course->id) }}" method="POST" onsubmit="return confirm('Xác nhận phê duyệt và xuất bản khóa học này ra toàn sàn?')">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5">
                        <i class="fa-solid fa-check"></i>
                        <span>Phê duyệt Xuất bản</span>
                    </button>
                </form>
            @endif

            <button type="button" @click="rejectModal = true"
                    class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-xmark"></i>
                <span>{{ $course->status === 'published' ? 'Gỡ & Từ chối' : 'Từ chối & Gửi lý do' }}</span>
            </button>
        </div>
    </div>

    <!-- PREVIOUS REJECTION ALERT (IF ANY) -->
    @if ($course->status === 'rejected' && $course->rejection_reason)
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation text-rose-600 text-base mt-0.5"></i>
            <div>
                <p class="font-bold text-rose-800">Lý do từ chối đã gửi cho Giảng viên:</p>
                <p class="mt-1 leading-relaxed">{{ $course->rejection_reason }}</p>
            </div>
        </div>
    @endif

    <!-- MAIN 2-COLUMN INSPECTION GRID (8/4) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- LEFT COLUMN (8/12): OVERVIEW + FULL CURRICULUM -->
        <div class="lg:col-span-8 space-y-5">

            <!-- Course Media & Description -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
                <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">1. Thông tin giới thiệu & Đa phương tiện</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-[11px] font-semibold text-slate-500 mb-1.5">Ảnh bìa Thumbnail (16:9)</p>
                        <div class="aspect-video rounded-xl overflow-hidden border border-slate-200 bg-slate-100">
                            <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' }}"
                                 alt="{{ $course->title }}" class="w-full h-full object-cover">
                        </div>
                    </div>

                    <div class="space-y-3 text-xs">
                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 block">Danh mục đào tạo</span>
                            <span class="font-bold text-slate-800">{{ $course->category->name ?? 'Chưa phân loại' }}</span>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 block">Cấp độ học viên</span>
                            <span class="font-bold text-slate-800 capitalize">{{ $course->level }}</span>
                        </div>
                        <div>
                            <span class="text-[11px] font-semibold text-slate-500 block">Link Video Trailer</span>
                            @if ($course->promo_video_url)
                                <a href="{{ $course->promo_video_url }}" target="_blank" class="text-primary-600 hover:underline break-all font-medium">
                                    {{ $course->promo_video_url }}
                                </a>
                            @else
                                <span class="text-slate-400 italic">Không có video trailer</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($course->summary)
                    <div class="text-xs">
                        <p class="text-[11px] font-semibold text-slate-500 mb-1">Tóm tắt ngắn</p>
                        <p class="text-slate-700 leading-relaxed bg-slate-50 p-3 rounded-lg border border-slate-100">{{ $course->summary }}</p>
                    </div>
                @endif

                @if ($course->description)
                    <div class="text-xs">
                        <p class="text-[11px] font-semibold text-slate-500 mb-1">Mô tả chi tiết</p>
                        <div class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $course->description }}</div>
                    </div>
                @endif
            </div>

            <!-- Full Curriculum Accordion -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-2.5">
                    <h2 class="text-sm font-bold text-slate-900">2. Cấu trúc Giáo trình kiểm duyệt</h2>
                    <span class="text-xs text-slate-500 font-medium">
                        {{ $course->chapters->count() }} chương &bull; {{ $totalLessons }} bài học
                        @if ($totalDurationSeconds > 0)
                            &bull; {{ gmdate($totalDurationSeconds >= 3600 ? 'H:i:s' : 'i:s', $totalDurationSeconds) }} video
                        @endif
                    </span>
                </div>

                @if ($course->chapters->isEmpty())
                    <div class="p-8 text-center text-xs text-amber-700 bg-amber-50 rounded-xl border border-amber-200">
                        <i class="fa-solid fa-triangle-exclamation text-xl mb-1"></i>
                        <p class="font-bold">Khóa học này chưa có chương hoặc bài giảng nào!</p>
                    </div>
                @else
                    <div class="space-y-3">
                        @foreach ($course->chapters as $cIndex => $chapter)
                            <div class="border border-slate-200 rounded-xl overflow-hidden" x-data="{ open: true }">
                                <button type="button" @click="open = !open"
                                        class="w-full px-4 py-3 bg-slate-50 hover:bg-slate-100/80 flex items-center justify-between text-left transition">
                                    <span class="text-xs font-bold text-slate-800">
                                        Chương {{ $cIndex + 1 }}: {{ $chapter->title }}
                                    </span>
                                    <span class="text-[11px] text-slate-500 flex items-center gap-2">
                                        <span>{{ $chapter->lessons->count() }} bài</span>
                                        <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open ? 'rotate-180' : ''"></i>
                                    </span>
                                </button>

                                <div x-show="open" class="divide-y divide-slate-100 bg-white">
                                    @forelse ($chapter->lessons as $lesson)
                                        <div class="px-4 py-2.5 flex items-center justify-between gap-3 text-xs hover:bg-slate-50/60">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                @if ($lesson->type === 'video')
                                                    <span class="w-6 h-6 rounded-md bg-indigo-50 text-indigo-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-play text-[10px]"></i></span>
                                                @elseif ($lesson->type === 'article')
                                                    <span class="w-6 h-6 rounded-md bg-amber-50 text-amber-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-file-lines text-[10px]"></i></span>
                                                @else
                                                    <span class="w-6 h-6 rounded-md bg-purple-50 text-purple-600 flex items-center justify-center flex-shrink-0"><i class="fa-solid fa-list-check text-[10px]"></i></span>
                                                @endif

                                                <div class="min-w-0">
                                                    <p class="font-semibold text-slate-800 truncate">{{ $lesson->title }}</p>
                                                    <div class="flex items-center gap-2 text-[10px] text-slate-400">
                                                        @if ($lesson->type === 'video' && $lesson->video)
                                                            <span>Video &bull; {{ $lesson->video->formatted_duration }}</span>
                                                        @elseif ($lesson->type === 'quiz' && $lesson->quiz)
                                                            <span>Quiz &bull; {{ $lesson->quiz->questions->count() }} câu hỏi (Đạt {{ $lesson->quiz->pass_percentage }}%)</span>
                                                        @else
                                                            <span>Bài đọc tài liệu</span>
                                                        @endif

                                                        @if ($lesson->is_free_preview)
                                                            <span class="text-emerald-600 font-bold">&bull; Học thử Free</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <a href="{{ route('admin.courses.preview', [$course->id, 'lesson' => $lesson->id]) }}"
                                               target="_blank"
                                               class="px-2.5 py-1 rounded-md bg-slate-100 hover:bg-indigo-100 text-slate-700 hover:text-indigo-700 font-semibold text-[11px] transition flex-shrink-0">
                                                Xem bài
                                            </a>
                                        </div>
                                    @empty
                                        <div class="px-4 py-3 text-xs text-slate-400 italic">Chương này chưa có bài học nào.</div>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT COLUMN (4/12): INSTRUCTOR CARD, PRICING & QUALITY CHECKLIST -->
        <div class="lg:col-span-4 space-y-5">

            <!-- Pricing Summary -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Định giá khóa học</h3>
                <div class="flex items-baseline justify-between">
                    <span class="text-slate-500">Giá bán thực tế:</span>
                    @if ($course->price == 0)
                        <span class="text-base font-extrabold text-emerald-600">Miễn phí</span>
                    @else
                        <span class="text-lg font-extrabold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</span>
                    @endif
                </div>
                <div class="flex items-center justify-between text-slate-500">
                    <span>Giá gốc niêm yết:</span>
                    <span class="font-semibold">{{ number_format($course->original_price, 0, ',', '.') }} đ</span>
                </div>
                @if ($course->price > 0)
                    <div class="pt-2 border-t border-slate-100 space-y-1 text-[11px] text-slate-500">
                        <div class="flex justify-between">
                            <span>Giảng viên nhận (70%):</span>
                            <strong class="text-slate-700">{{ number_format($course->price * 0.7, 0, ',', '.') }} đ</strong>
                        </div>
                        <div class="flex justify-between">
                            <span>Phí nền tảng LMS (30%):</span>
                            <strong class="text-emerald-700">{{ number_format($course->price * 0.3, 0, ',', '.') }} đ</strong>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Automated Quality Checklist -->
            @php
                $checks = [
                    ['label' => 'Đã có ảnh bìa Thumbnail', 'ok' => !empty($course->thumbnail)],
                    ['label' => 'Đã có mô tả khóa học', 'ok' => !empty($course->summary) || !empty($course->description)],
                    ['label' => 'Có tối thiểu 1 chương học', 'ok' => $course->chapters->count() > 0],
                    ['label' => 'Có tối thiểu 1 bài giảng', 'ok' => $totalLessons > 0],
                ];
            @endphp
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Tiêu chí kiểm duyệt nhanh</h3>
                <ul class="space-y-2">
                    @foreach ($checks as $check)
                        <li class="flex items-center gap-2">
                            @if ($check['ok'])
                                <i class="fa-solid fa-circle-check text-emerald-500"></i>
                                <span class="text-slate-700">{{ $check['label'] }}</span>
                            @else
                                <i class="fa-solid fa-circle-xmark text-rose-500"></i>
                                <span class="text-rose-700 font-medium">{{ $check['label'] }}</span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Instructor Card -->
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-3 text-xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2">Giảng viên biên soạn</h3>
                <div class="flex items-center gap-3">
                    <img src="{{ $course->instructor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($course->instructor->name ?? 'GV') }}"
                         class="w-11 h-11 rounded-full object-cover border border-slate-200">
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 truncate">{{ $course->instructor->name ?? 'N/A' }}</p>
                        <p class="text-[11px] text-slate-500 truncate">{{ $course->instructor->email ?? '' }}</p>
                    </div>
                </div>
                @if ($course->instructor?->instructorProfile?->headline)
                    <p class="text-[11px] text-primary-700 font-semibold">{{ $course->instructor->instructorProfile->headline }}</p>
                @endif
            </div>
        </div>
    </div>

    <!-- REJECT MODAL -->
    <div x-show="rejectModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div @click.away="rejectModal = false" class="bg-white rounded-2xl border border-slate-200 shadow-2xl w-full max-w-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between bg-rose-50/50">
                <h3 class="text-sm font-bold text-rose-900 flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                    <span>Từ chối xuất bản khóa học</span>
                </h3>
                <button @click="rejectModal = false" class="text-slate-400 hover:text-slate-700"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <form action="{{ route('admin.courses.reject', $course->id) }}" method="POST" class="p-5 space-y-4 text-xs">
                @csrf
                <p class="text-slate-600 leading-relaxed">
                    Vui lòng nêu rõ lý do từ chối cho khóa học <strong>{{ $course->title }}</strong>. Giảng viên sẽ nhận được phản hồi này trên Cổng Giảng viên để chỉnh sửa và gửi duyệt lại.
                </p>

                <div>
                    <label for="rejection_reason" class="block font-bold text-slate-700 mb-1.5">Lý do từ chối <span class="text-rose-500">*</span></label>
                    <textarea name="rejection_reason" id="rejection_reason" rows="4" required minlength="10"
                              placeholder="VD: Chất lượng âm thanh video bài 2 bị rè, hoặc thiếu bài kiểm tra cuối chương..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-slate-800 focus:outline-none focus:ring-2 focus:ring-rose-500">{{ old('rejection_reason', $course->rejection_reason) }}</textarea>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button" @click="rejectModal = false" class="px-4 py-2 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">
                        Hủy bỏ
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-lg bg-rose-600 hover:bg-rose-500 text-white font-bold shadow-xs transition">
                        Xác nhận Từ chối
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
