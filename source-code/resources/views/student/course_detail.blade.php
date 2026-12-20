@extends('layouts.student')

@section('title', $course->title)

@section('content')
@php
    $discountPercent = ($course->original_price > $course->price && $course->original_price > 0)
        ? round((($course->original_price - $course->price) / $course->original_price) * 100)
        : 0;

    $toEmbed = function (?string $url): array {
        if (!$url) return ['type' => 'none', 'src' => ''];
        if (preg_match('/\.(mp4|webm|ogg)$/i', $url)) {
            return ['type' => 'mp4', 'src' => $url];
        }
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $url, $m)) {
            return ['type' => 'iframe', 'src' => 'https://www.youtube.com/embed/' . $m[1] . '?rel=0'];
        }
        if (preg_match('/vimeo\.com\/(?:.*\/)?(\d+)/', $url, $m)) {
            return ['type' => 'iframe', 'src' => 'https://player.vimeo.com/video/' . $m[1]];
        }
        return ['type' => 'iframe', 'src' => $url];
    };
    $trailerMedia = $toEmbed($course->promo_video_url);
@endphp

<div x-data="{
    previewModal: false,
    previewTitle: '',
    previewType: '',
    previewSrc: '',
    previewArticle: '',
    openVideoPreview(title, type, src) {
        this.previewTitle = title;
        this.previewType = type;
        this.previewSrc = src;
        this.previewArticle = '';
        this.previewModal = true;
    },
    openArticlePreview(title, html) {
        this.previewTitle = title;
        this.previewType = 'article';
        this.previewSrc = '';
        this.previewArticle = html;
        this.previewModal = true;
    },
    closePreview() {
        this.previewModal = false;
        this.previewSrc = '';
    }
}">

    <!-- DARK COURSE HERO HEADER -->
    <section class="bg-slate-900 text-white border-b border-slate-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 lg:py-12 grid grid-cols-1 lg:grid-cols-12 gap-8">
            <div class="lg:col-span-8 space-y-4">
                <div class="flex flex-wrap items-center gap-2 text-xs text-indigo-300 font-semibold">
                    <a href="{{ route('courses.catalog') }}" class="hover:underline">Khóa học</a>
                    <span class="text-slate-600">/</span>
                    <span>{{ $course->category->name ?? 'Chuyên ngành' }}</span>
                </div>

                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight leading-snug">{{ $course->title }}</h1>

                @if ($course->summary)
                    <p class="text-sm text-slate-300 leading-relaxed">{{ $course->summary }}</p>
                @endif

                <div class="flex flex-wrap items-center gap-4 text-xs pt-1">
                    <span class="flex items-center gap-1.5 font-bold text-amber-400">
                        <i class="fa-solid fa-star"></i>
                        <span>{{ $avgRating > 0 ? $avgRating : 'Mới' }}</span>
                        <span class="text-slate-400 font-normal">({{ $course->reviews_count }} đánh giá)</span>
                    </span>
                    <span class="text-slate-300"><i class="fa-solid fa-users text-slate-400 mr-1"></i>{{ $course->enrollments_count }} học viên</span>
                    <span class="text-slate-300"><i class="fa-solid fa-chalkboard-user text-slate-400 mr-1"></i>Giảng viên: <strong class="text-white">{{ $course->instructor->name ?? 'N/A' }}</strong></span>
                </div>
            </div>
        </div>
    </section>

    <!-- MAIN CONTENT 2-COLUMN (8/4) -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- LEFT COLUMN (8/12) -->
        <div class="lg:col-span-8 space-y-6">

            <!-- 1. Description -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
                <h2 class="text-base font-extrabold text-slate-900">Giới thiệu chi tiết khóa học</h2>
                <div class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line">
                    {{ $course->description ?: ($course->summary ?: 'Nội dung chi tiết đang được giảng viên cập nhật.') }}
                </div>
            </div>

            <!-- 2. Curriculum Accordion with Free Preview -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-extrabold text-slate-900">Nội dung Giáo trình</h2>
                    <span class="text-xs text-slate-500 font-medium">
                        {{ $course->chapters->count() }} chương &bull; {{ $totalLessons }} bài học
                        @if ($totalDurationSeconds > 0)
                            &bull; {{ gmdate($totalDurationSeconds >= 3600 ? 'H:i:s' : 'i:s', $totalDurationSeconds) }}
                        @endif
                    </span>
                </div>

                @if ($course->chapters->isEmpty())
                    <p class="text-xs text-slate-400 italic">Giáo trình đang được cập nhật.</p>
                @else
                    <div class="space-y-3">
                        @foreach ($course->chapters as $cIndex => $chapter)
                            <div class="border border-slate-200 rounded-xl overflow-hidden" x-data="{ open: {{ $cIndex === 0 ? 'true' : 'false' }} }">
                                <button type="button" @click="open = !open"
                                        class="w-full px-4 py-3 bg-slate-50 hover:bg-slate-100/80 flex items-center justify-between text-left transition">
                                    <span class="text-xs sm:text-sm font-bold text-slate-900">
                                        Chương {{ $cIndex + 1 }}: {{ $chapter->title }}
                                    </span>
                                    <span class="text-[11px] text-slate-500 flex items-center gap-2 flex-shrink-0">
                                        <span>{{ $chapter->lessons->count() }} bài</span>
                                        <i class="fa-solid fa-chevron-down text-[10px] transition" :class="open ? 'rotate-180' : ''"></i>
                                    </span>
                                </button>

                                <div x-show="open" class="divide-y divide-slate-100 bg-white">
                                    @foreach ($chapter->lessons as $lesson)
                                        @php
                                            $media = $lesson->type === 'video' ? $toEmbed($lesson->video?->video_url) : ['type' => 'none', 'src' => ''];
                                        @endphp
                                        <div class="px-4 py-3 flex items-center justify-between gap-3 text-xs">
                                            <div class="flex items-center gap-2.5 min-w-0">
                                                @if ($lesson->type === 'video')
                                                    <i class="fa-solid fa-circle-play text-primary-500"></i>
                                                @elseif ($lesson->type === 'article')
                                                    <i class="fa-solid fa-file-lines text-amber-500"></i>
                                                @else
                                                    <i class="fa-solid fa-list-check text-purple-500"></i>
                                                @endif
                                                <span class="font-medium text-slate-700 truncate">{{ $lesson->title }}</span>
                                            </div>

                                            <div class="flex items-center gap-3 flex-shrink-0">
                                                @if ($lesson->is_free_preview && !$isEnrolled)
                                                    @if ($lesson->type === 'video' && $media['type'] !== 'none')
                                                        <button type="button"
                                                                @click="openVideoPreview(@js($lesson->title), @js($media['type']), @js($media['src']))"
                                                                class="px-2.5 py-1 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-[11px] transition">
                                                            <i class="fa-solid fa-eye mr-1"></i>Xem thử
                                                        </button>
                                                    @elseif ($lesson->type === 'article' && $lesson->article)
                                                        <button type="button"
                                                                @click="openArticlePreview(@js($lesson->title), @js($lesson->getRenderableHtmlForPreview()))"
                                                                class="px-2.5 py-1 rounded-md bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-[11px] transition">
                                                            <i class="fa-solid fa-eye mr-1"></i>Đọc thử
                                                        </button>
                                                    @endif
                                                @elseif ($isEnrolled)
                                                    <a href="{{ route('student.learn', [$course->id, 'lesson' => $lesson->id]) }}"
                                                       class="text-primary-600 font-semibold hover:underline text-[11px]">Học bài</a>
                                                @else
                                                    <i class="fa-solid fa-lock text-slate-300 text-[11px]" title="Cần ghi danh để mở khóa"></i>
                                                @endif

                                                @if ($lesson->type === 'video' && $lesson->video)
                                                    <span class="text-[11px] text-slate-400 font-mono">{{ $lesson->video->formatted_duration }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- 3. Instructor Profile -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3">
                <h2 class="text-base font-extrabold text-slate-900">Thông tin Giảng viên</h2>
                <div class="flex items-start gap-4">
                    <img src="{{ $course->instructor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($course->instructor->name ?? 'GV') }}"
                         alt="{{ $course->instructor->name }}" class="w-14 h-14 rounded-full object-cover border border-slate-200 flex-shrink-0">
                    <div class="space-y-1 text-xs">
                        <h3 class="text-sm font-bold text-slate-900">{{ $course->instructor->name ?? 'Giảng viên' }}</h3>
                        <p class="text-primary-600 font-semibold">{{ $course->instructor?->instructorProfile?->headline ?? 'Giảng viên chuyên môn' }}</p>
                        @if ($course->instructor?->instructorProfile?->bio)
                            <p class="text-slate-600 leading-relaxed pt-1">{{ $course->instructor->instructorProfile->bio }}</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- 4. Student Reviews -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-extrabold text-slate-900">Đánh giá từ Học viên ({{ $course->reviews_count }})</h2>
                    @if ($avgRating > 0)
                        <span class="text-sm font-extrabold text-amber-500"><i class="fa-solid fa-star mr-1"></i>{{ $avgRating }} / 5.0</span>
                    @endif
                </div>

                @if ($course->reviews->isEmpty())
                    <p class="text-xs text-slate-400">Chưa có đánh giá nào cho khóa học này.</p>
                @else
                    <div class="divide-y divide-slate-100 space-y-4">
                        @foreach ($course->reviews as $rev)
                            <div class="pt-4 first:pt-0 space-y-2 text-xs">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $rev->user->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($rev->user->name ?? 'HV') }}"
                                             class="w-8 h-8 rounded-full object-cover">
                                        <div>
                                            <p class="font-bold text-slate-900">{{ $rev->user->name ?? 'Học viên' }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $rev->created_at?->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                    <div class="text-amber-400 text-[11px]">
                                        @for ($s = 1; $s <= 5; $s++)
                                            <i class="{{ $s <= $rev->rating ? 'fa-solid' : 'fa-regular text-slate-300' }} fa-star"></i>
                                        @endfor
                                    </div>
                                </div>
                                @if ($rev->comment)
                                    <p class="text-slate-600 leading-relaxed">{{ $rev->comment }}</p>
                                @endif
                                @if ($rev->instructor_reply)
                                    <div class="ml-6 p-3 rounded-xl bg-slate-50 border border-slate-200 text-slate-600">
                                        <span class="text-[10px] font-bold uppercase text-primary-600 block mb-0.5">Phản hồi từ Giảng viên:</span>
                                        <p>{{ $rev->instructor_reply }}</p>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- RIGHT STICKY PURCHASE CARD (4/12) -->
        <aside class="lg:col-span-4 lg:-mt-32 sticky top-20 z-20">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xl overflow-hidden">
                <!-- Thumbnail / Trailer Preview Trigger -->
                <div class="aspect-video bg-slate-900 relative overflow-hidden group">
                    <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600' }}"
                         alt="{{ $course->title }}" class="w-full h-full object-cover">
                    @if ($trailerMedia['type'] !== 'none')
                        <button type="button"
                                @click="openVideoPreview('Video Giới thiệu: ' + @js($course->title), @js($trailerMedia['type']), @js($trailerMedia['src']))"
                                class="absolute inset-0 bg-slate-950/45 hover:bg-slate-950/60 flex flex-col items-center justify-center gap-2 text-white transition">
                            <span class="w-14 h-14 rounded-full bg-white text-primary-600 flex items-center justify-center text-xl shadow-lg group-hover:scale-110 transition">
                                <i class="fa-solid fa-play ml-1"></i>
                            </span>
                            <span class="text-xs font-bold">Xem video giới thiệu</span>
                        </button>
                    @endif
                </div>

                <!-- Price & Action Buttons -->
                <div class="p-6 space-y-4">
                    <div class="flex items-baseline gap-2.5">
                        @if ($course->price == 0)
                            <span class="text-2xl font-extrabold text-emerald-600">Miễn phí</span>
                        @else
                            <span class="text-2xl font-extrabold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</span>
                            @if ($course->original_price > $course->price)
                                <span class="text-sm text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</span>
                                <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 text-xs font-bold">-{{ $discountPercent }}%</span>
                            @endif
                        @endif
                    </div>

                    <div class="space-y-2.5 text-xs">
                        @if ($isEnrolled)
                            <a href="{{ route('student.learn', $course->id) }}"
                               class="w-full py-3 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-md transition flex items-center justify-center gap-2">
                                <i class="fa-solid fa-play"></i>
                                <span>Tiếp tục vào Phòng học</span>
                            </a>
                        @elseif ($course->price == 0)
                            <form action="{{ route('courses.enroll-free', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full py-3 px-4 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-md shadow-primary-600/30 transition flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-bolt"></i>
                                    <span>Đăng ký học miễn phí ngay</span>
                                </button>
                            </form>
                        @else
                            <form action="{{ route('cart.buy-now', $course->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full py-3 px-4 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-md shadow-primary-600/30 transition flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-credit-card"></i>
                                    <span>Mua ngay qua VNPAY</span>
                                </button>
                            </form>

                            @if ($inCart)
                                <a href="{{ route('cart.index') }}"
                                   class="w-full py-2.5 px-4 rounded-xl border border-primary-300 bg-primary-50 text-primary-700 font-bold flex items-center justify-center gap-2">
                                    <i class="fa-solid fa-cart-shopping"></i>
                                    <span>Đã có trong giỏ — Xem giỏ hàng</span>
                                </a>
                            @else
                                <form action="{{ route('cart.add', $course->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full py-2.5 px-4 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold transition flex items-center justify-center gap-2">
                                        <i class="fa-solid fa-cart-plus"></i>
                                        <span>Thêm vào giỏ hàng</span>
                                    </button>
                                </form>
                            @endif
                        @endif
                    </div>

                    <!-- Course Highlights -->
                    <ul class="pt-3 border-t border-slate-100 space-y-2 text-xs text-slate-600">
                        <li class="flex items-center gap-2.5"><i class="fa-solid fa-video w-4 text-primary-500"></i><span>{{ $totalLessons }} bài giảng & bài kiểm tra</span></li>
                        <li class="flex items-center gap-2.5"><i class="fa-solid fa-infinity w-4 text-primary-500"></i><span>Quyền truy cập học trọn đời</span></li>
                        <li class="flex items-center gap-2.5"><i class="fa-solid fa-award w-4 text-amber-500"></i><span>Cấp Chứng chỉ điện tử khi đạt 100%</span></li>
                        <li class="flex items-center gap-2.5"><i class="fa-solid fa-shield-halved w-4 text-emerald-500"></i><span>Thanh toán an toàn qua cổng VNPAY</span></li>
                    </ul>
                </div>
            </div>
        </aside>
    </section>

    <!-- FREE PREVIEW / TRAILER MODAL -->
    <div x-show="previewModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-xs">
        <div @click.away="closePreview()" class="bg-slate-900 text-white rounded-2xl border border-slate-700 shadow-2xl w-full max-w-3xl overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-800 flex items-center justify-between">
                <div class="flex items-center gap-2 min-w-0">
                    <span class="px-2 py-0.5 rounded bg-emerald-500/20 text-emerald-400 text-[10px] font-bold uppercase">Học thử</span>
                    <h3 class="text-xs sm:text-sm font-bold truncate" x-text="previewTitle"></h3>
                </div>
                <button @click="closePreview()" class="text-slate-400 hover:text-white"><i class="fa-solid fa-xmark text-base"></i></button>
            </div>

            <div class="bg-black">
                <template x-if="previewType === 'iframe'">
                    <div class="aspect-video w-full">
                        <iframe :src="previewSrc" class="w-full h-full border-0" allowfullscreen allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"></iframe>
                    </div>
                </template>
                <template x-if="previewType === 'mp4'">
                    <div class="aspect-video w-full">
                        <video :src="previewSrc" controls autoplay class="w-full h-full"></video>
                    </div>
                </template>
                <template x-if="previewType === 'article'">
                    <div class="bg-white text-slate-800 p-6 max-h-[70vh] overflow-y-auto text-sm leading-relaxed" x-html="previewArticle"></div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
