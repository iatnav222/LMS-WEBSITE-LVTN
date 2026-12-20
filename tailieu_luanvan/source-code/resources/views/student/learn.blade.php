<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $currentLesson->title ?? 'Phòng học' }} - {{ $course->title }} | EduMaster LMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] },
                    colors: {
                        primary: {
                            50: '#eef2ff', 100: '#e0e7ff', 200: '#c7d2fe', 300: '#a5b4fc',
                            400: '#818cf8', 500: '#6366f1', 600: '#4f46e5', 700: '#4338ca',
                            800: '#3730a3', 900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
    </style>
</head>
@php
    $isLessonDone = $currentLesson && in_array($currentLesson->id, $completedLessonIds);
    $quizResult = session('quiz_result');
    $initialNotes = $notes->map(fn ($n) => [
        'id' => $n->id,
        'timestamp_second' => (int) $n->timestamp_second,
        'formatted_time' => $n->timestamp_second >= 3600
            ? gmdate('H:i:s', $n->timestamp_second)
            : gmdate('i:s', $n->timestamp_second),
        'content' => $n->content,
        'delete_url' => route('student.notes.destroy', $n->id),
    ])->values()->all();

    $playerConfig = [
        'csrf' => csrf_token(),
        'ratingVal' => (int) ($userReview->rating ?? 5),
        'storeNoteUrl' => $currentLesson ? route('student.notes.store', [$course->id, $currentLesson->id]) : null,
        'notes' => $initialNotes,
    ];
@endphp
<body class="h-full flex flex-col bg-slate-950 text-slate-100 antialiased overflow-hidden"
      x-data="learningRoomPlayer(@js($playerConfig))">

    <!-- 1. TOP LEARNING NAVBAR -->
    <nav class="h-14 bg-slate-900 border-b border-slate-800 px-4 sm:px-6 flex items-center justify-between flex-shrink-0 z-40">
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ route('student.my-learning') }}" title="Quay về Khóa học của tôi"
               class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>
            <div class="h-5 w-px bg-slate-800 hidden sm:block"></div>
            <div class="min-w-0">
                <h1 class="text-xs sm:text-sm font-bold text-white truncate max-w-xs sm:max-w-md lg:max-w-lg">{{ $course->title }}</h1>
                <p class="text-[11px] text-slate-400 truncate hidden sm:block">
                    Tiến độ của bạn: <strong class="text-emerald-400">{{ $completedCount }}/{{ $totalLessons }} bài ({{ $progressPercent }}%)</strong>
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
            @if ($certificate)
                <a href="{{ route('certificates.show', $certificate->certificate_code) }}" target="_blank"
                   class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-amber-500/20 border border-amber-400/40 text-amber-300 hover:bg-amber-500/30 text-xs font-bold transition">
                    <i class="fa-solid fa-award"></i>
                    <span>Xem Chứng chỉ</span>
                </a>
            @endif

            <!-- Prev / Next -->
            <div class="flex items-center bg-slate-800 rounded-lg p-0.5 border border-slate-700/60 text-xs">
                @if ($prevLesson)
                    <a href="{{ route('student.learn', [$course->id, 'lesson' => $prevLesson->id]) }}"
                       class="px-2.5 py-1.5 rounded-md hover:bg-slate-700 text-slate-300 hover:text-white transition flex items-center gap-1">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        <span class="hidden md:inline">Bài trước</span>
                    </a>
                @else
                    <span class="px-2.5 py-1.5 text-slate-600 cursor-not-allowed flex items-center gap-1">
                        <i class="fa-solid fa-chevron-left text-[10px]"></i>
                        <span class="hidden md:inline">Bài trước</span>
                    </span>
                @endif
                <div class="w-px h-4 bg-slate-700"></div>
                @if ($nextLesson)
                    <a href="{{ route('student.learn', [$course->id, 'lesson' => $nextLesson->id]) }}"
                       class="px-2.5 py-1.5 rounded-md hover:bg-slate-700 text-primary-400 hover:text-white transition flex items-center gap-1 font-semibold">
                        <span class="hidden md:inline">Bài tiếp</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                @else
                    <span class="px-2.5 py-1.5 text-slate-600 cursor-not-allowed flex items-center gap-1">
                        <span class="hidden md:inline">Bài tiếp</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </span>
                @endif
            </div>

            <button @click="sidebarOpen = !sidebarOpen"
                    class="p-2 rounded-lg bg-slate-800 border border-slate-700/60 text-slate-300 hover:text-white hover:bg-slate-700 transition text-xs flex items-center gap-1.5 font-medium">
                <i class="fa-solid fa-bars-staggered"></i>
                <span class="hidden lg:inline" x-text="sidebarOpen ? 'Ẩn mục lục' : 'Hiện mục lục'">Ẩn mục lục</span>
            </button>
        </div>
    </nav>

    <!-- FLASH BANNER INSIDE LEARNING ROOM -->
    @if (session('success'))
        <div class="bg-emerald-600 text-white px-4 py-2 text-xs font-semibold flex items-center justify-between flex-shrink-0" x-data="{ s: true }" x-show="s">
            <span><i class="fa-solid fa-circle-check mr-1.5"></i>{{ session('success') }}</span>
            <button @click="s = false"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif
    @if (session('error'))
        <div class="bg-rose-600 text-white px-4 py-2 text-xs font-semibold flex items-center justify-between flex-shrink-0" x-data="{ s: true }" x-show="s">
            <span><i class="fa-solid fa-triangle-exclamation mr-1.5"></i>{{ session('error') }}</span>
            <button @click="s = false"><i class="fa-solid fa-xmark"></i></button>
        </div>
    @endif

    <!-- 2. MAIN WORKSPACE -->
    <div class="flex-1 flex overflow-hidden">

        <!-- 2A. LEFT PLAYER & TABS AREA -->
        <main x-ref="mainScroll" class="flex-1 flex flex-col overflow-y-auto bg-slate-900/50">

            <!-- CONTENT PLAYER STAGE -->
            <div class="w-full bg-black flex items-center justify-center">
                @php
                    $videoUrl = $currentLesson?->video?->video_url;
                    $embedUrl = null;
                    $isDirectVideo = false;
                    $isYoutubeVideo = false;
                    $originParam = urlencode(request()->getSchemeAndHttpHost());
                    if ($videoUrl) {
                        if (preg_match('/\.(mp4|webm|ogg)(\?.*)?$/i', $videoUrl)) {
                            $isDirectVideo = true;
                        } elseif (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $videoUrl, $m)) {
                            $isYoutubeVideo = true;
                            $embedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?enablejsapi=1&rel=0&modestbranding=1&origin=' . $originParam;
                        } elseif (preg_match('/vimeo\.com\/(?:.*\/)?(\d+)/', $videoUrl, $m)) {
                            $embedUrl = 'https://player.vimeo.com/video/' . $m[1];
                        } else {
                            $embedUrl = $videoUrl;
                        }
                    }
                @endphp

                <!-- TYPE 0: MULTI-BLOCK STUDIO LESSON (EDUMASTER STUDIO) -->
                @if ($currentLesson && $currentLesson->type !== 'quiz' && $currentLesson->isStudioLesson())
                    <div class="w-full bg-slate-950/90 border-b border-slate-800/80">
                        @include('partials.studio-lesson-stage', ['lesson' => $currentLesson, 'course' => $course])
                    </div>

                <!-- TYPE 1: VIDEO (LEGACY) -->
                @elseif ($currentLesson && $currentLesson->type === 'video')
                    <div class="w-full max-w-5xl aspect-video bg-black flex items-center justify-center">
                        @if ($isDirectVideo)
                            <video id="edumaster-html5-player" controls class="w-full h-full object-contain" poster="{{ $course->thumbnail }}">
                                <source src="{{ $videoUrl }}" type="video/mp4">
                            </video>
                        @elseif ($embedUrl)
                            <iframe @if($isYoutubeVideo) id="edumaster-yt-player" @endif src="{{ $embedUrl }}" class="w-full h-full border-0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        @else
                            <div class="text-center p-10 text-slate-500 text-xs">
                                <i class="fa-solid fa-film text-3xl mb-2"></i>
                                <p>Video bài học đang được cập nhật.</p>
                            </div>
                        @endif
                    </div>

                <!-- TYPE 2: ARTICLE -->
                @elseif ($currentLesson && $currentLesson->type === 'article')
                    <div class="w-full max-w-4xl py-10 px-6 sm:px-10 bg-white text-slate-900 rounded-none sm:rounded-2xl my-4 sm:my-6 shadow-2xl">
                        <span class="px-2.5 py-1 rounded bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold uppercase">Bài đọc tài liệu</span>
                        <h2 class="text-2xl font-extrabold text-slate-900 mt-3 mb-5 border-b border-slate-100 pb-4">{{ $currentLesson->title }}</h2>
                        <article class="text-sm leading-relaxed text-slate-700 space-y-4">
                            {!! $currentLesson->article->content ?? '<p class="italic text-slate-400">Chưa có nội dung bài đọc.</p>' !!}
                        </article>
                    </div>

                <!-- TYPE 3: INTERACTIVE QUIZ ASSESSMENT (SCR-STU-08) -->
                @elseif ($currentLesson && $currentLesson->type === 'quiz')
                    @php
                        $quiz = $currentLesson->quiz;
                        $questions = $quiz ? $quiz->questions : collect();
                        $hasResult = $quizResult && ($quizResult['quiz_id'] ?? null) === $quiz?->id;
                        $limitSeconds = ($quiz?->time_limit_minutes ?? 0) * 60;
                    @endphp
                    <div class="w-full max-w-4xl py-8 px-6 sm:px-8 bg-slate-900 text-slate-100 rounded-2xl my-6 border border-slate-800 shadow-2xl space-y-6"
                         x-data="{
                             remaining: {{ $limitSeconds }},
                             started: {{ $hasResult ? 'false' : 'true' }},
                             init() {
                                 if (this.remaining > 0 && this.started) {
                                     let timer = setInterval(() => {
                                         if (this.remaining > 0) { this.remaining--; }
                                         else { clearInterval(timer); }
                                     }, 1000);
                                 }
                             },
                             formatTime(s) {
                                 let m = Math.floor(s / 60);
                                 let sec = s % 60;
                                 return String(m).padStart(2, '0') + ':' + String(sec).padStart(2, '0');
                             }
                         }">

                        <!-- Quiz Header -->
                        <div class="flex flex-wrap items-center justify-between gap-4 border-b border-slate-800 pb-4">
                            <div>
                                <span class="px-2.5 py-1 rounded bg-purple-500/20 text-purple-300 border border-purple-500/30 text-[11px] font-bold uppercase">
                                    <i class="fa-solid fa-list-check mr-1"></i>Bài kiểm tra Trắc nghiệm
                                </span>
                                <h2 class="text-lg sm:text-xl font-bold text-white mt-2">{{ $currentLesson->title }}</h2>
                            </div>

                            <div class="flex items-center gap-4 text-xs">
                                @if ($limitSeconds > 0 && !$hasResult)
                                    <div class="px-3 py-1.5 rounded-xl bg-slate-800 border border-slate-700 font-mono font-bold text-amber-400">
                                        <i class="fa-regular fa-clock mr-1"></i><span x-text="formatTime(remaining)"></span>
                                    </div>
                                @endif
                                <div class="text-right text-slate-400">
                                    <p>Điểm đạt: <strong class="text-emerald-400">{{ $quiz->pass_percentage ?? 80 }}%</strong></p>
                                    <p>{{ $questions->count() }} câu hỏi</p>
                                </div>
                            </div>
                        </div>

                        <!-- Result Banner if just submitted -->
                        @if ($hasResult)
                            <div class="p-5 rounded-xl border {{ $quizResult['is_passed'] ? 'bg-emerald-950/50 border-emerald-500/50' : 'bg-rose-950/50 border-rose-500/50' }} flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="w-14 h-14 rounded-2xl {{ $quizResult['is_passed'] ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white' }} flex items-center justify-center text-lg font-extrabold">
                                        {{ $quizResult['score'] }}%
                                    </div>
                                    <div>
                                        <span class="text-xs font-extrabold uppercase tracking-wider {{ $quizResult['is_passed'] ? 'text-emerald-400' : 'text-rose-400' }}">
                                            {{ $quizResult['is_passed'] ? 'XUẤT SẮC — ĐẠT YÊU CẦU' : 'CHƯA ĐẠT — HÃY THỬ LẠI' }}
                                        </span>
                                        <p class="text-xs text-slate-300 mt-0.5">
                                            Bạn trả lời đúng <strong>{{ $quizResult['correct_count'] }}/{{ $quizResult['total_questions'] }}</strong> câu hỏi.
                                        </p>
                                    </div>
                                </div>
                                <a href="{{ route('student.learn', [$course->id, 'lesson' => $currentLesson->id]) }}"
                                   class="px-4 py-2 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
                                    <i class="fa-solid fa-rotate-right mr-1"></i>Làm lại bài thi
                                </a>
                            </div>
                        @endif

                        <!-- Questions Form / Review -->
                        @if ($questions->isEmpty())
                            <p class="text-center text-xs text-slate-400 py-8">Đề thi này chưa có câu hỏi.</p>
                        @else
                            <form action="{{ route('student.quizzes.submit', [$course->id, $quiz->id]) }}" method="POST" class="space-y-5">
                                @csrf
                                @foreach ($questions as $qIdx => $question)
                                    @php
                                        $qDetail = $hasResult ? ($quizResult['details'][$question->id] ?? null) : null;
                                    @endphp
                                    <div class="p-4 rounded-xl bg-slate-800/60 border border-slate-700 space-y-3">
                                        <div class="flex items-start gap-2.5">
                                            <span class="w-6 h-6 rounded-full bg-purple-600 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">{{ $qIdx + 1 }}</span>
                                            <p class="text-xs sm:text-sm font-semibold text-white leading-snug">{{ $question->question_text }}</p>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pl-8 text-xs">
                                            @foreach ($question->answers as $ans)
                                                @php
                                                    $chosen = $qDetail && $qDetail['chosen_id'] === $ans->id;
                                                    $isCorrectAns = $ans->is_correct;
                                                    $cardStyle = 'bg-slate-900 border-slate-700 hover:border-primary-500 text-slate-200';
                                                    if ($hasResult) {
                                                        if ($isCorrectAns) {
                                                            $cardStyle = 'bg-emerald-950/60 border-emerald-500 text-emerald-200';
                                                        } elseif ($chosen && !$isCorrectAns) {
                                                            $cardStyle = 'bg-rose-950/60 border-rose-500 text-rose-200';
                                                        }
                                                    }
                                                @endphp
                                                <label class="p-3 rounded-lg border cursor-pointer flex items-center gap-2.5 transition {{ $cardStyle }}">
                                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $ans->id }}"
                                                           {{ $chosen ? 'checked' : '' }} {{ $hasResult ? 'disabled' : 'required' }}
                                                           class="text-primary-600 focus:ring-primary-500">
                                                    <span class="flex-1">{{ $ans->answer_text }}</span>
                                                    @if ($hasResult && $isCorrectAns)
                                                        <i class="fa-solid fa-circle-check text-emerald-400"></i>
                                                    @elseif ($hasResult && $chosen && !$isCorrectAns)
                                                        <i class="fa-solid fa-circle-xmark text-rose-400"></i>
                                                    @endif
                                                </label>
                                            @endforeach
                                        </div>

                                        @if ($hasResult && $question->explanation)
                                            <div class="pl-8 pt-1">
                                                <p class="text-[11px] text-slate-300 bg-slate-900/80 p-2.5 rounded-lg border border-slate-700">
                                                    <strong class="text-amber-400"><i class="fa-solid fa-lightbulb mr-1"></i>Giải thích:</strong> {{ $question->explanation }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach

                                @if (!$hasResult)
                                    <div class="flex justify-end pt-2">
                                        <button type="submit" class="px-6 py-3 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-lg shadow-primary-600/30 transition">
                                            <i class="fa-solid fa-paper-plane mr-1.5"></i>Nộp bài & Chấm điểm ngay
                                        </button>
                                    </div>
                                @endif
                            </form>
                        @endif

                        <!-- Quiz Submission History -->
                        @if ($quizSubmissions->isNotEmpty())
                            <div class="pt-4 border-t border-slate-800 space-y-2 text-xs">
                                <p class="text-[11px] font-bold uppercase text-slate-400">Lịch sử làm bài gần nhất</p>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($quizSubmissions as $sub)
                                        <span class="px-3 py-1 rounded-lg border text-[11px] font-semibold {{ $sub->is_passed ? 'bg-emerald-950/40 border-emerald-500/40 text-emerald-300' : 'bg-slate-800 border-slate-700 text-slate-400' }}">
                                            {{ $sub->score }}% ({{ $sub->is_passed ? 'Đạt' : 'Chưa đạt' }}) &bull; {{ $sub->created_at?->format('d/m H:i') }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                @else
                    <div class="py-16 text-center text-slate-400 text-xs">Khóa học chưa có bài học nào.</div>
                @endif
            </div>

            <!-- LESSON HEADER & COMPLETION BAR -->
            @if ($currentLesson)
                <div class="max-w-5xl mx-auto w-full p-4 sm:p-6 space-y-6">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-800">
                        <div>
                            <span class="text-xs font-semibold text-primary-400">{{ $currentLesson->chapter->title ?? '' }}</span>
                            <h2 class="text-lg sm:text-xl font-bold text-white mt-0.5">{{ $currentLesson->title }}</h2>
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 flex-shrink-0">
                            <!-- Nút tạo ghi chú tự động bắt mốc thời gian & dừng video (Chuẩn F8) -->
                            <button type="button" @click="openQuickNote()"
                                    class="px-3.5 py-2 rounded-xl bg-amber-500/15 hover:bg-amber-500/25 border border-amber-400/40 text-amber-300 text-xs font-bold transition flex items-center gap-2">
                                <i class="fa-solid fa-plus"></i>
                                <span x-text="hasVideo ? ('Thêm ghi chú tại ' + formatTimestamp(liveVideoSeconds)) : 'Thêm ghi chú'">Thêm ghi chú</span>
                            </button>

                            <form action="{{ route('student.lessons.complete', [$course->id, $currentLesson->id]) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 rounded-xl text-xs font-bold transition flex items-center gap-2 {{ $isLessonDone ? 'bg-emerald-600 hover:bg-emerald-500 text-white' : 'bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700' }}">
                                    <i class="fa-solid {{ $isLessonDone ? 'fa-circle-check' : 'fa-check' }}"></i>
                                    <span>{{ $isLessonDone ? 'Đã hoàn thành' : 'Đánh dấu hoàn thành' }}</span>
                                </button>
                            </form>

                            @if ($nextLesson)
                                <a href="{{ route('student.learn', [$course->id, 'lesson' => $nextLesson->id]) }}"
                                   class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold transition flex items-center gap-1.5">
                                    <span>Bài tiếp theo</span>
                                    <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- CLEAN TABS: OVERVIEW, RESOURCES, NOTES, REVIEW (NO Q&A per GVHD) -->
                    @php
                        $lessonResources = $currentLesson ? $currentLesson->getResources() : [];
                    @endphp
                    <div class="border-b border-slate-800 flex flex-wrap items-center gap-6 text-xs font-bold">
                        <button @click="activeTab = 'overview'"
                                :class="activeTab === 'overview' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                            <i class="fa-solid fa-circle-info mr-1.5"></i>Tổng quan
                        </button>
                        <button @click="activeTab = 'resources'"
                                :class="activeTab === 'resources' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                            <i class="fa-solid fa-paperclip text-amber-400 mr-1.5"></i>Tài liệu ({{ count($lessonResources) }})
                        </button>
                        <button @click="activeTab = 'notes'"
                                :class="activeTab === 'notes' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                            <i class="fa-regular fa-note-sticky mr-1.5"></i>Ghi chú cá nhân (<span x-text="notes.length">{{ $notes->count() }}</span>)
                        </button>
                        <button @click="activeTab = 'review'"
                                :class="activeTab === 'review' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                            <i class="fa-solid fa-star text-amber-400 mr-1.5"></i>Đánh giá khóa học
                        </button>
                    </div>

                    <div class="text-xs text-slate-300 min-h-[180px]">
                        <!-- TAB 1: OVERVIEW -->
                        <div x-show="activeTab === 'overview'" class="space-y-4">
                            <p class="text-slate-400 leading-relaxed">{{ $course->summary ?? $course->description }}</p>
                            <div class="flex items-center gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-800">
                                <img src="{{ $course->instructor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($course->instructor->name ?? 'GV') }}"
                                     class="w-10 h-10 rounded-full object-cover">
                                <div>
                                    <p class="font-bold text-white">{{ $course->instructor->name ?? 'Giảng viên' }}</p>
                                    <p class="text-[11px] text-primary-400">{{ $course->instructor?->instructorProfile?->headline ?? 'Giảng viên chuyên môn' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- TAB 1.5: LESSON RESOURCES (Tài liệu đính kèm bài học) -->
                        <div x-show="activeTab === 'resources'" x-cloak class="space-y-3">
                            <h4 class="font-bold text-white text-sm">Tài liệu &amp; Mã nguồn đính kèm bài học</h4>
                            @include('partials.lesson-resources-list', ['resources' => $lessonResources, 'compact' => true])
                        </div>

                        <!-- TAB 2: AUTOMATIC TIMESTAMP NOTES (lesson_notes — Auto Pause, AJAX Save, Click-to-Seek) -->
                        <div x-show="activeTab === 'notes'" x-cloak class="space-y-4" x-ref="notesSection">
                            <!-- Trigger bar khi form chưa mở -->
                            <div x-show="!noteComposerOpen" class="flex flex-wrap items-center justify-between gap-3 p-4 rounded-xl bg-slate-800/50 border border-slate-800">
                                <div>
                                    <p class="font-bold text-white text-xs sm:text-sm">Ghi chú bài giảng tự động theo mốc thời gian</p>
                                    <p class="text-[11px] text-slate-400 mt-0.5" x-text="hasVideo ? 'Nhấn nút bên phải để tự động dừng video, bắt đúng giây hiện tại và ghi chú không bị tải lại trang.' : 'Lưu lại các ý chính hoặc đoạn code quan trọng trong bài học này.'"></p>
                                </div>
                                <button type="button" @click="openQuickNote()"
                                        class="px-4 py-2 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold text-xs transition flex items-center gap-1.5 flex-shrink-0">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                    <span x-text="hasVideo ? ('Tạo ghi chú tại ' + formatTimestamp(liveVideoSeconds)) : 'Tạo ghi chú mới'"></span>
                                </button>
                            </div>

                            <!-- Form soạn ghi chú (tự động bắt mốc giây + AJAX không reload video) -->
                            <form x-show="noteComposerOpen" x-transition @submit.prevent="saveNoteAjax()"
                                  class="p-4 rounded-xl bg-slate-800/70 border border-amber-500/40 space-y-3 shadow-lg">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-white">Ghi chú mới</span>
                                        <span x-show="hasVideo"
                                              class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-500/20 border border-amber-400/40 text-amber-300 font-mono text-[11px] font-bold">
                                            <i class="fa-regular fa-clock"></i>
                                            <span x-text="'Mốc: ' + formatTimestamp(capturedSecond)"></span>
                                        </span>
                                        <button type="button" x-show="hasVideo" @click="recaptureSecond()"
                                                title="Lấy lại mốc thời gian hiện tại của video"
                                                class="text-[11px] text-slate-400 hover:text-primary-300 underline">
                                            Cập nhật mốc hiện tại
                                        </button>
                                    </div>
                                    <button type="button" @click="cancelNoteComposer()" class="text-slate-400 hover:text-white text-xs">
                                        <i class="fa-solid fa-xmark mr-1"></i>Đóng
                                    </button>
                                </div>

                                <textarea x-ref="noteInput" x-model="noteContent" rows="3" required
                                          @keydown.ctrl.enter.prevent="saveNoteAjax()"
                                          placeholder="Nhập ghi chú, ý chính hoặc đoạn code cần nhớ... (Ctrl + Enter để lưu nhanh)"
                                          class="w-full rounded-lg bg-slate-900 border border-slate-700 p-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-amber-400"></textarea>

                                <p x-show="noteError" x-text="noteError" class="text-[11px] text-rose-400 font-semibold"></p>

                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-slate-400">
                                        <i class="fa-solid fa-bolt text-amber-400 mr-1"></i>Lưu tức thì không tải lại video
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="cancelNoteComposer()"
                                                class="px-3.5 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-slate-200 font-semibold transition">
                                            Hủy
                                        </button>
                                        <button type="submit" :disabled="noteSaving"
                                                class="px-4 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 disabled:opacity-50 text-white font-bold transition flex items-center gap-1.5">
                                            <i class="fa-solid" :class="noteSaving ? 'fa-spinner fa-spin' : 'fa-floppy-disk'"></i>
                                            <span x-text="noteSaving ? 'Đang lưu...' : 'Lưu ghi chú'"></span>
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Toast xác nhận sau khi lưu thành công -->
                            <div x-show="noteToast" x-transition
                                 class="px-4 py-2.5 rounded-xl bg-emerald-950/60 border border-emerald-500/40 text-emerald-300 text-xs flex flex-wrap items-center justify-between gap-2">
                                <span><i class="fa-solid fa-circle-check mr-1.5"></i><span x-text="noteToast"></span></span>
                                <button type="button" x-show="hasVideo" @click="resumeVideo(); noteToast = ''"
                                        class="px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-[11px] transition">
                                    <i class="fa-solid fa-play mr-1"></i>Tiếp tục phát video
                                </button>
                            </div>

                            <!-- Danh sách ghi chú đã lưu -->
                            <template x-if="notes.length === 0">
                                <p class="text-slate-500 italic py-2">Bạn chưa có ghi chú nào cho bài học này.</p>
                            </template>

                            <div x-show="notes.length > 0" class="space-y-2.5">
                                <template x-for="note in notes" :key="note.id">
                                    <div class="p-3.5 rounded-xl bg-slate-800/40 border border-slate-800 hover:border-slate-700 flex items-start justify-between gap-3 transition">
                                        <div class="space-y-1.5 min-w-0 flex-1">
                                            <button type="button" @click="seekToNote(note.timestamp_second)"
                                                    :title="hasVideo ? ('Nhấn để tua video tới mốc ' + note.formatted_time) : 'Mốc ghi chú'"
                                                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-indigo-500/20 hover:bg-indigo-500/40 border border-indigo-400/30 text-indigo-300 hover:text-white font-mono text-[11px] font-bold transition">
                                                <i class="fa-solid fa-play text-[9px]" x-show="hasVideo"></i>
                                                <span x-text="note.formatted_time"></span>
                                            </button>
                                            <p class="text-slate-200 leading-relaxed whitespace-pre-line break-words" x-text="note.content"></p>
                                        </div>
                                        <button type="button" @click="deleteNoteAjax(note)" title="Xóa ghi chú"
                                                class="text-slate-500 hover:text-rose-400 p-1.5 rounded-lg hover:bg-rose-500/10 transition flex-shrink-0">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- TAB 3: COURSE REVIEW (course_reviews) -->
                        <div x-show="activeTab === 'review'" x-cloak class="space-y-4">
                            <form action="{{ route('student.reviews.store', $course->id) }}" method="POST"
                                  class="p-4 rounded-xl bg-slate-800/50 border border-slate-800 space-y-3">
                                @csrf
                                <p class="font-bold text-white">{{ $userReview ? 'Cập nhật đánh giá của bạn' : 'Gửi đánh giá của bạn về khóa học' }}</p>

                                <div class="flex items-center gap-2">
                                    <input type="hidden" name="rating" :value="ratingVal">
                                    <template x-for="star in [1,2,3,4,5]" :key="star">
                                        <button type="button" @click="ratingVal = star" class="text-xl transition">
                                            <i class="fa-star" :class="star <= ratingVal ? 'fa-solid text-amber-400' : 'fa-regular text-slate-600'"></i>
                                        </button>
                                    </template>
                                    <span class="text-amber-400 font-bold ml-1" x-text="ratingVal + ' / 5 sao'"></span>
                                </div>

                                <textarea name="comment" rows="3" placeholder="Chia sẻ cảm nhận của bạn về chất lượng nội dung và giảng viên..."
                                          class="w-full rounded-lg bg-slate-900 border border-slate-700 p-3 text-slate-100 focus:outline-none focus:ring-2 focus:ring-primary-500">{{ old('comment', $userReview->comment ?? '') }}</textarea>

                                <div class="text-right">
                                    <button type="submit" class="px-4 py-2 rounded-lg bg-amber-500 hover:bg-amber-400 text-slate-950 font-bold transition">
                                        {{ $userReview ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}
                                    </button>
                                </div>
                            </form>

                            @if ($userReview && $userReview->instructor_reply)
                                <div class="p-3.5 rounded-xl bg-indigo-950/40 border border-indigo-500/30">
                                    <p class="text-[11px] font-bold text-indigo-300 mb-1">Phản hồi từ Giảng viên:</p>
                                    <p class="text-slate-200">{{ $userReview->instructor_reply }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </main>

        <!-- 2B. RIGHT CURRICULUM SIDEBAR -->
        <aside x-show="sidebarOpen"
               class="w-80 lg:w-96 bg-slate-900 border-l border-slate-800 flex flex-col flex-shrink-0 z-30 overflow-hidden">
            <div class="p-4 border-b border-slate-800 space-y-2 flex-shrink-0">
                <div class="flex items-center justify-between">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-200">Nội dung khóa học</h3>
                    <span class="text-[11px] font-bold text-emerald-400">{{ $progressPercent }}%</span>
                </div>
                <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                    <div class="h-full bg-emerald-500 rounded-full transition-all duration-300" style="width: {{ $progressPercent }}%"></div>
                </div>
                <p class="text-[11px] text-slate-400">Đã hoàn thành {{ $completedCount }}/{{ $totalLessons }} bài học</p>
            </div>

            <div class="flex-1 overflow-y-auto divide-y divide-slate-800/60 text-xs">
                @foreach ($course->chapters as $cIndex => $chapter)
                    <div x-data="{ open: true }">
                        <button type="button" @click="open = !open"
                                class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-800/60 transition">
                            <div class="min-w-0 pr-2">
                                <span class="text-[10px] font-bold uppercase text-slate-500 block">Chương {{ $cIndex + 1 }}</span>
                                <h4 class="font-bold text-slate-200 truncate">{{ $chapter->title }}</h4>
                            </div>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-show="open" class="bg-slate-950/60 divide-y divide-slate-800/40">
                            @foreach ($chapter->lessons as $lesson)
                                @php
                                    $isCurrent = $currentLesson && $lesson->id === $currentLesson->id;
                                    $done = in_array($lesson->id, $completedLessonIds);
                                @endphp
                                <a href="{{ route('student.learn', [$course->id, 'lesson' => $lesson->id]) }}"
                                   class="p-3 pl-4 flex items-start gap-3 hover:bg-slate-800/70 transition {{ $isCurrent ? 'bg-primary-950/50 border-l-4 border-primary-500' : '' }}">
                                    <div class="w-6 h-6 rounded-md flex items-center justify-center flex-shrink-0 mt-0.5 {{ $done ? 'bg-emerald-600 text-white' : ($isCurrent ? 'bg-primary-600 text-white' : 'bg-slate-800 text-slate-400') }}">
                                        @if ($done)
                                            <i class="fa-solid fa-check text-[10px]"></i>
                                        @elseif ($lesson->type === 'video')
                                            <i class="fa-solid fa-play text-[10px]"></i>
                                        @elseif ($lesson->type === 'article')
                                            <i class="fa-solid fa-file-lines text-[10px]"></i>
                                        @else
                                            <i class="fa-solid fa-list-check text-[10px]"></i>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <p class="text-xs truncate {{ $isCurrent ? 'text-primary-300 font-bold' : ($done ? 'text-slate-300' : 'text-slate-400') }}">
                                            {{ $lesson->title }}
                                        </p>
                                        <span class="text-[10px] text-slate-500">
                                            @if ($lesson->type === 'video' && $lesson->video)
                                                {{ $lesson->video->formatted_duration }}
                                            @elseif ($lesson->type === 'quiz')
                                                Trắc nghiệm Quiz
                                            @else
                                                Bài đọc
                                            @endif
                                        </span>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </aside>
    </div>

    <script>
        function learningRoomPlayer(cfg) {
            return {
                sidebarOpen: true,
                activeTab: 'overview',
                ratingVal: cfg.ratingVal || 5,
                csrf: cfg.csrf,
                storeNoteUrl: cfg.storeNoteUrl,
                notes: cfg.notes || [],

                hasVideo: false,
                html5Video: null,
                ytPlayer: null,
                ytReady: false,
                liveVideoSeconds: 0,

                noteComposerOpen: false,
                capturedSecond: 0,
                noteContent: '',
                noteSaving: false,
                noteError: '',
                noteToast: '',

                init() {
                    this.$nextTick(() => {
                        this.attachVideoPlayer();
                    });
                },

                attachVideoPlayer() {
                    const html5 = document.getElementById('edumaster-html5-player');
                    const ytIframe = document.getElementById('edumaster-yt-player');

                    if (html5) {
                        this.html5Video = html5;
                        this.hasVideo = true;
                        html5.addEventListener('timeupdate', () => {
                            this.liveVideoSeconds = Math.floor(html5.currentTime || 0);
                        });
                        return;
                    }

                    if (ytIframe) {
                        this.hasVideo = true;
                        const mountYt = () => {
                            try {
                                this.ytPlayer = new YT.Player('edumaster-yt-player', {
                                    events: {
                                        onReady: () => {
                                            this.ytReady = true;
                                        },
                                    },
                                });
                            } catch (e) {}
                        };

                        if (window.YT && window.YT.Player) {
                            mountYt();
                        } else {
                            const prevCb = window.onYouTubeIframeAPIReady;
                            window.onYouTubeIframeAPIReady = () => {
                                if (typeof prevCb === 'function') prevCb();
                                mountYt();
                            };
                            if (!document.getElementById('yt-iframe-api-script')) {
                                const tag = document.createElement('script');
                                tag.id = 'yt-iframe-api-script';
                                tag.src = 'https://www.youtube.com/iframe_api';
                                document.head.appendChild(tag);
                            }
                        }

                        setInterval(() => {
                            if (this.ytReady && this.ytPlayer && typeof this.ytPlayer.getCurrentTime === 'function') {
                                try {
                                    const t = Math.floor(this.ytPlayer.getCurrentTime() || 0);
                                    if (!Number.isNaN(t)) this.liveVideoSeconds = t;
                                } catch (e) {}
                            }
                        }, 500);
                    }
                },

                readExactVideoSecond() {
                    if (this.html5Video) {
                        return Math.floor(this.html5Video.currentTime || 0);
                    }
                    if (this.ytReady && this.ytPlayer && typeof this.ytPlayer.getCurrentTime === 'function') {
                        try {
                            return Math.floor(this.ytPlayer.getCurrentTime() || 0);
                        } catch (e) {}
                    }
                    return this.liveVideoSeconds || 0;
                },

                pauseVideo() {
                    if (this.html5Video) {
                        try { this.html5Video.pause(); } catch (e) {}
                    } else if (this.ytReady && this.ytPlayer && typeof this.ytPlayer.pauseVideo === 'function') {
                        try { this.ytPlayer.pauseVideo(); } catch (e) {}
                    }
                },

                resumeVideo() {
                    if (this.html5Video) {
                        try { this.html5Video.play(); } catch (e) {}
                    } else if (this.ytReady && this.ytPlayer && typeof this.ytPlayer.playVideo === 'function') {
                        try { this.ytPlayer.playVideo(); } catch (e) {}
                    }
                },

                seekToNote(seconds) {
                    if (!this.hasVideo) return;
                    const sec = Math.max(0, parseInt(seconds || 0, 10));
                    if (this.$refs.mainScroll) {
                        this.$refs.mainScroll.scrollTo({ top: 0, behavior: 'smooth' });
                    }
                    if (this.html5Video) {
                        try {
                            this.html5Video.currentTime = sec;
                            this.html5Video.play();
                        } catch (e) {}
                    } else if (this.ytReady && this.ytPlayer && typeof this.ytPlayer.seekTo === 'function') {
                        try {
                            this.ytPlayer.seekTo(sec, true);
                            this.ytPlayer.playVideo();
                        } catch (e) {}
                    }
                },

                formatTimestamp(totalSeconds) {
                    const sec = Math.max(0, Math.floor(totalSeconds || 0));
                    const h = Math.floor(sec / 3600);
                    const m = Math.floor((sec % 3600) / 60);
                    const s = sec % 60;
                    if (h > 0) {
                        return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                    }
                    return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                },

                openQuickNote() {
                    const sec = this.readExactVideoSecond();
                    this.liveVideoSeconds = sec;
                    this.capturedSecond = sec;
                    this.pauseVideo();
                    this.activeTab = 'notes';
                    this.noteComposerOpen = true;
                    this.noteError = '';
                    this.noteToast = '';
                    this.$nextTick(() => {
                        if (this.$refs.notesSection) {
                            this.$refs.notesSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                        if (this.$refs.noteInput) {
                            this.$refs.noteInput.focus();
                        }
                    });
                },

                recaptureSecond() {
                    const sec = this.readExactVideoSecond();
                    this.liveVideoSeconds = sec;
                    this.capturedSecond = sec;
                    this.pauseVideo();
                },

                cancelNoteComposer() {
                    this.noteComposerOpen = false;
                    this.noteContent = '';
                    this.noteError = '';
                },

                async saveNoteAjax() {
                    const text = this.noteContent.trim();
                    if (!text || !this.storeNoteUrl || this.noteSaving) return;

                    this.noteSaving = true;
                    this.noteError = '';
                    try {
                        const res = await fetch(this.storeNoteUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                            },
                            body: JSON.stringify({
                                timestamp_second: this.capturedSecond,
                                content: text,
                            }),
                        });
                        const data = await res.json();
                        if (!res.ok) throw new Error(data.message || 'Không thể lưu ghi chú.');
                        this.notes.unshift(data.note);
                        this.noteContent = '';
                        this.noteComposerOpen = false;
                        this.noteToast = this.hasVideo
                            ? ('Đã lưu ghi chú tại mốc ' + data.note.formatted_time + '!')
                            : 'Đã lưu ghi chú thành công!';
                    } catch (err) {
                        this.noteError = err.message || 'Có lỗi xảy ra khi lưu ghi chú.';
                    } finally {
                        this.noteSaving = false;
                    }
                },

                async deleteNoteAjax(note) {
                    if (!confirm('Xóa ghi chú này?')) return;
                    try {
                        const res = await fetch(note.delete_url, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': this.csrf,
                            },
                        });
                        if (!res.ok) throw new Error('Không thể xóa ghi chú.');
                        this.notes = this.notes.filter(n => n.id !== note.id);
                    } catch (err) {
                        alert(err.message || 'Lỗi khi xóa ghi chú.');
                    }
                },
            };
        }
    </script>
</body>
</html>
