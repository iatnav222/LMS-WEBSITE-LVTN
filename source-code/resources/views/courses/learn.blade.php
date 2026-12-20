<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-900">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $currentLesson->title ?? 'Học bài' }} - {{ $course->title }} | EduMaster LMS</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.3/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="h-full flex flex-col bg-slate-950 text-slate-100 antialiased overflow-hidden" 
      x-data="{ 
          sidebarOpen: true, 
          activeTab: 'overview',
          selectedAnswer: null,
          showQuizResult: false
      }">

    @php
        $previewRouteName = $previewRouteName ?? 'instructor.courses.preview';
        $exitPreviewUrl = $exitPreviewUrl ?? route('instructor.courses.curriculum', $course->id);
        $exitPreviewLabel = $exitPreviewLabel ?? 'Thoát xem trước';
        $previewBannerTitle = $previewBannerTitle ?? 'Chế độ Xem trước dành cho Giảng viên (Preview as Student)';
        $previewBannerDesc = $previewBannerDesc ?? 'Bạn đang trải nghiệm giao diện phòng học thực tế của học viên. Tiến độ & kết quả làm bài không lưu vào CSDL.';
        $isAdminInspect = ($previewRole ?? 'instructor') === 'admin';
    @endphp

    <!-- ========================================== -->
    <!-- 1. TOP BANNER: CHẾ ĐỘ XEM TRƯỚC / KIỂM DUYỆT -->
    <!-- ========================================== -->
    @if (isset($isPreviewMode) && $isPreviewMode)
        <header class="{{ $isAdminInspect ? 'bg-gradient-to-r from-rose-600 via-rose-700 to-slate-900' : 'bg-gradient-to-r from-amber-600 via-orange-600 to-amber-700' }} text-white px-4 py-2 sm:px-6 flex items-center justify-between text-xs font-semibold shadow-md z-50 flex-shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-lg bg-white/20 text-white text-xs flex-shrink-0">
                    <i class="fa-solid {{ $isAdminInspect ? 'fa-shield-halved' : 'fa-eye' }} animate-pulse"></i>
                </span>
                <div class="truncate">
                    <span class="font-extrabold uppercase tracking-wide">{{ $previewBannerTitle }}</span>
                    <span class="hidden md:inline font-normal text-white/80 ml-2">&bull; {{ $previewBannerDesc }}</span>
                </div>
            </div>

            <div class="flex items-center gap-2 flex-shrink-0">
                <a href="{{ $exitPreviewUrl }}" 
                   class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-white {{ $isAdminInspect ? 'text-rose-900 hover:bg-rose-50' : 'text-amber-900 hover:bg-amber-50' }} font-bold shadow-xs transition text-xs">
                    <i class="fa-solid fa-arrow-left"></i>
                    <span>{{ $exitPreviewLabel }}</span>
                </a>
            </div>
        </header>
    @endif

    <!-- ========================================== -->
    <!-- 2. MAIN LEARNING ROOM NAVBAR -->
    <!-- ========================================== -->
    <nav class="h-14 bg-slate-900 border-b border-slate-800 px-4 sm:px-6 flex items-center justify-between flex-shrink-0 z-40">
        <!-- Left: Logo & Course Name -->
        <div class="flex items-center gap-3 min-w-0">
            <a href="{{ $exitPreviewUrl }}" 
               title="{{ $exitPreviewLabel }}"
               class="p-2 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <i class="fa-solid fa-arrow-left text-sm"></i>
            </a>

            <div class="h-5 w-px bg-slate-800 hidden sm:block"></div>

            <div class="min-w-0">
                <h1 class="text-xs sm:text-sm font-bold text-white truncate max-w-xs sm:max-w-md lg:max-w-lg" title="{{ $course->title }}">
                    {{ $course->title }}
                </h1>
                <p class="text-[11px] text-slate-400 truncate hidden sm:block">
                    {{ $currentLesson->chapter->title ?? 'Chưa có chương học' }} &bull; {{ $currentLesson->title ?? 'Chưa có bài học' }}
                </p>
            </div>
        </div>

        <!-- Right: Actions & Sidebar Toggle -->
        <div class="flex items-center gap-2 sm:gap-3 flex-shrink-0">
            <!-- Prev & Next Lesson Buttons -->
            <div class="flex items-center bg-slate-800 rounded-lg p-0.5 border border-slate-700/60 text-xs">
                @if ($prevLesson)
                    <a href="{{ route($previewRouteName, [$course->id, 'lesson' => $prevLesson->id]) }}" 
                       class="px-2.5 py-1.5 rounded-md hover:bg-slate-700 text-slate-300 hover:text-white transition flex items-center gap-1"
                       title="Bài trước: {{ $prevLesson->title }}">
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
                    <a href="{{ route($previewRouteName, [$course->id, 'lesson' => $nextLesson->id]) }}" 
                       class="px-2.5 py-1.5 rounded-md hover:bg-slate-700 text-slate-300 hover:text-white transition flex items-center gap-1 font-semibold text-primary-400"
                       title="Bài tiếp theo: {{ $nextLesson->title }}">
                        <span class="hidden md:inline">Bài tiếp theo</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                @else
                    <span class="px-2.5 py-1.5 text-slate-600 cursor-not-allowed flex items-center gap-1">
                        <span class="hidden md:inline">Bài tiếp theo</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </span>
                @endif
            </div>

            <!-- Toggle Sidebar Button -->
            <button @click="sidebarOpen = !sidebarOpen" 
                    title="Đóng / Mở danh sách bài học"
                    class="p-2 rounded-lg bg-slate-800 border border-slate-700/60 text-slate-300 hover:text-white hover:bg-slate-700 transition text-xs flex items-center gap-1.5 font-medium">
                <i class="fa-solid fa-bars-staggered"></i>
                <span class="hidden lg:inline" x-text="sidebarOpen ? 'Ẩn giáo trình' : 'Hiện giáo trình'">Hiện giáo trình</span>
            </button>
        </div>
    </nav>

    <!-- ========================================== -->
    <!-- 3. MAIN WORKSPACE (PLAYER & CURRICULUM SIDEBAR) -->
    <!-- ========================================== -->
    <div class="flex-1 flex overflow-hidden relative">

        <!-- ========================================== -->
        <!-- 3A. MAIN CONTENT AREA (VIDEO / ARTICLE / QUIZ) -->
        <!-- ========================================== -->
        <main class="flex-1 flex flex-col overflow-y-auto bg-slate-900/50">

            <!-- PLAYER / CONTENT CONTAINER -->
            <div class="w-full bg-black flex items-center justify-center relative">
                @php
                    $videoUrl = $currentLesson?->video?->video_url;
                    $embedUrl = null;
                    $isDirectVideo = false;

                    if ($videoUrl) {
                        if (preg_match('/\.(mp4|webm|ogg)$/i', $videoUrl)) {
                            $isDirectVideo = true;
                        } elseif (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $videoUrl, $matches)) {
                            $embedUrl = 'https://www.youtube.com/embed/' . $matches[1] . '?enablejsapi=1&rel=0&modestbranding=1';
                        } elseif (preg_match('/vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)/', $videoUrl, $matches)) {
                            $embedUrl = 'https://player.vimeo.com/video/' . $matches[3];
                        } else {
                            $embedUrl = $videoUrl;
                        }
                    }
                @endphp

                <!-- 0. NỘI DUNG BÀI GIẢNG ĐA KHỐI (EDUMASTER STUDIO) -->
                @if ($currentLesson && $currentLesson->type !== 'quiz' && $currentLesson->isStudioLesson())
                    <div class="w-full bg-slate-950/90 border-b border-slate-800/80">
                        @include('partials.studio-lesson-stage', ['lesson' => $currentLesson, 'course' => $course])
                    </div>

                <!-- 1. NỘI DUNG DẠNG VIDEO (LEGACY) -->
                @elseif ($currentLesson && $currentLesson->type === 'video')
                    <div class="w-full max-w-5xl aspect-video bg-black relative flex items-center justify-center">
                        @if ($isDirectVideo)
                            <video controls class="w-full h-full object-contain focus:outline-none" poster="{{ $course->thumbnail }}">
                                <source src="{{ $videoUrl }}" type="video/mp4">
                                Trình duyệt của bạn không hỗ trợ thẻ video HTML5.
                            </video>
                        @elseif ($embedUrl)
                            <iframe 
                                src="{{ $embedUrl }}" 
                                class="w-full h-full border-0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                                allowfullscreen>
                            </iframe>
                        @else
                            <!-- Placeholder khi chưa có video -->
                            <div class="text-center p-8 text-slate-500 space-y-3">
                                <div class="w-16 h-16 rounded-2xl bg-slate-800 text-slate-400 mx-auto flex items-center justify-center text-2xl">
                                    <i class="fa-solid fa-film"></i>
                                </div>
                                <h3 class="text-sm font-bold text-slate-300">Bài học này chưa được gắn link Video</h3>
                                <p class="text-xs text-slate-400 max-w-sm">Giảng viên có thể vào phần Soạn giáo trình để cập nhật link nhúng YouTube hoặc đường dẫn video.</p>
                                <a href="{{ route('instructor.courses.curriculum', $course->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold text-xs transition">
                                    <i class="fa-solid fa-pen"></i>
                                    <span>Cập nhật video ngay</span>
                                </a>
                            </div>
                        @endif
                    </div>

                <!-- 2. NỘI DUNG DẠNG BÀI ĐỌC (ARTICLE) -->
                @elseif ($currentLesson && $currentLesson->type === 'article')
                    <div class="w-full max-w-4xl py-12 px-6 sm:px-12 bg-white text-slate-900 rounded-none sm:rounded-2xl my-4 sm:my-8 shadow-2xl border border-slate-200">
                        <div class="border-b border-slate-100 pb-5 mb-6 flex items-center justify-between">
                            <div>
                                <span class="px-2.5 py-1 rounded-md bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-book-open mr-1"></i> Bài đọc tài liệu
                                </span>
                                <h2 class="text-2xl font-extrabold text-slate-900 mt-2">{{ $currentLesson->title }}</h2>
                            </div>
                            <span class="text-xs text-slate-400"><i class="fa-regular fa-clock mr-1"></i> Ước tính: 10 phút đọc</span>
                        </div>

                        <article class="prose prose-slate max-w-none text-sm leading-relaxed space-y-4">
                            @if ($currentLesson->article && !empty($currentLesson->article->content))
                                {!! $currentLesson->article->content !!}
                            @else
                                <p class="text-slate-500 italic">Bài đọc này hiện chưa có nội dung chi tiết.</p>
                            @endif
                        </article>
                    </div>

                <!-- 3. NỘI DUNG DẠNG BÀI THI QUIZ TRẮC NGHIỆM -->
                @elseif ($currentLesson && $currentLesson->type === 'quiz')
                    <div class="w-full max-w-4xl py-10 px-6 sm:px-10 bg-slate-900 text-slate-100 rounded-2xl my-6 border border-slate-800 shadow-2xl space-y-6">
                        @php
                            $quiz = $currentLesson->quiz;
                            $questions = $quiz ? $quiz->questions : collect();
                        @endphp

                        <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                            <div>
                                <span class="px-2.5 py-1 rounded-md bg-purple-500/20 text-purple-300 border border-purple-500/30 text-xs font-bold uppercase tracking-wider">
                                    <i class="fa-solid fa-list-check mr-1"></i> Bài thi Trắc nghiệm Đánh giá
                                </span>
                                <h2 class="text-xl font-bold text-white mt-2">{{ $currentLesson->title }}</h2>
                            </div>
                            <div class="text-right text-xs text-slate-400 space-y-0.5">
                                <p>Điểm đạt: <strong class="text-emerald-400">{{ $quiz->pass_percentage ?? 80 }}%</strong></p>
                                <p>Thời gian: <strong class="text-slate-300">{{ $quiz->time_limit_minutes ?? 15 }} phút</strong></p>
                                <p>Tổng số: <strong class="text-white">{{ $questions->count() }} câu hỏi</strong></p>
                            </div>
                        </div>

                        @if ($questions->isEmpty())
                            <div class="text-center py-8 text-slate-400 space-y-2">
                                <i class="fa-solid fa-clipboard-question text-3xl text-purple-400"></i>
                                <p class="text-xs">Đề thi này chưa có câu hỏi trắc nghiệm nào.</p>
                                @if ($quiz)
                                    <a href="{{ route('instructor.quizzes.builder', $quiz->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-600 hover:bg-purple-500 text-white font-bold text-xs transition">
                                        <i class="fa-solid fa-pen-ruler"></i>
                                        <span>Soạn câu hỏi cho đề thi này</span>
                                    </a>
                                @endif
                            </div>
                        @else
                            <div class="space-y-6">
                                @foreach ($questions as $qIndex => $question)
                                    <div class="p-4 rounded-xl bg-slate-800/60 border border-slate-700 space-y-3">
                                        <div class="flex items-start gap-2.5">
                                            <span class="w-6 h-6 rounded-full bg-purple-500 text-white text-xs font-bold flex items-center justify-center flex-shrink-0 mt-0.5">
                                                {{ $qIndex + 1 }}
                                            </span>
                                            <h4 class="text-xs sm:text-sm font-semibold text-slate-100 leading-snug">
                                                {{ $question->question_text }}
                                            </h4>
                                        </div>

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pt-1 pl-8">
                                            @foreach ($question->answers as $ans)
                                                <div class="p-2.5 rounded-lg border text-xs flex items-center justify-between {{ $ans->is_correct ? 'bg-emerald-950/40 border-emerald-500/50 text-emerald-200' : 'bg-slate-900 border-slate-700/60 text-slate-300' }}">
                                                    <span>{{ $ans->answer_text }}</span>
                                                    @if ($ans->is_correct)
                                                        <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-400 bg-emerald-500/20 px-1.5 py-0.5 rounded">
                                                            Đáp án đúng
                                                        </span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>

                                        @if ($question->explanation)
                                            <div class="pl-8 pt-1">
                                                <p class="text-[11px] text-slate-400 bg-slate-900/60 p-2.5 rounded-lg border border-slate-800">
                                                    <strong class="text-amber-400"><i class="fa-solid fa-lightbulb mr-1"></i>Giải thích:</strong> {{ $question->explanation }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="w-full max-w-4xl py-16 px-6 text-center text-slate-400 space-y-3">
                        <div class="w-16 h-16 rounded-2xl bg-slate-800 text-slate-500 mx-auto flex items-center justify-center text-2xl">
                            <i class="fa-solid fa-book-open"></i>
                        </div>
                        <h3 class="text-sm font-bold text-slate-200">Khóa học này chưa có bài học nào</h3>
                        <p class="text-xs text-slate-400">Giảng viên chưa bổ sung nội dung bài giảng cho khóa học này.</p>
                    </div>
                @endif
            </div>

            <!-- LESSON DETAILS & TAB NAVIGATION -->
            <div class="max-w-5xl mx-auto w-full p-4 sm:p-6 space-y-6">
                <!-- Lesson Header Info -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-800">
                    <div>
                        <div class="flex items-center gap-2 mb-1">
                            <span class="text-xs font-semibold text-primary-400">{{ $currentLesson?->chapter?->title ?? 'Chương học' }}</span>
                            @if ($currentLesson && $currentLesson->is_free_preview)
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-500/20 text-emerald-400 border border-emerald-500/30">
                                    <i class="fa-solid fa-unlock-keyhole mr-1"></i>Học thử miễn phí
                                </span>
                            @endif
                        </div>
                        <h2 class="text-lg sm:text-xl font-bold text-white tracking-tight">{{ $currentLesson->title ?? 'Chưa có bài học' }}</h2>
                    </div>

                    <!-- Complete button simulator for instructor -->
                    <div class="flex items-center gap-2.5">
                        @if ($nextLesson)
                            <a href="{{ route($previewRouteName, [$course->id, 'lesson' => $nextLesson->id]) }}" 
                               class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-md shadow-primary-600/30 transition flex items-center gap-1.5">
                                <span>Bài tiếp theo</span>
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <!-- Tabs: Overview, Resources, Instructor -->
                @php
                    $previewResources = $currentLesson ? $currentLesson->getResources() : [];
                @endphp
                <div class="border-b border-slate-800 flex items-center gap-6 text-xs font-bold">
                    <button @click="activeTab = 'overview'" 
                            :class="activeTab === 'overview' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                        <i class="fa-solid fa-circle-info mr-1.5"></i>Tổng quan bài học
                    </button>
                    <button @click="activeTab = 'curriculum'" 
                            :class="activeTab === 'curriculum' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                        <i class="fa-solid fa-paperclip mr-1.5"></i>Tài liệu đính kèm ({{ count($previewResources) }})
                    </button>
                    <button @click="activeTab = 'instructor'" 
                            :class="activeTab === 'instructor' ? 'text-primary-400 border-b-2 border-primary-500 pb-2.5' : 'text-slate-400 hover:text-slate-200 pb-2.5 transition'">
                        <i class="fa-solid fa-chalkboard-user mr-1.5"></i>Thông tin Giảng viên
                    </button>
                </div>

                <!-- Tab Contents -->
                <div class="text-xs text-slate-300 leading-relaxed min-h-[160px]">
                    <!-- Tab 1: Overview -->
                    <div x-show="activeTab === 'overview'" class="space-y-3">
                        <h4 class="font-bold text-white text-sm">Về bài học này</h4>
                        <p class="text-slate-400 leading-relaxed">
                            {{ $course->summary ?? 'Bài học này cung cấp kiến thức nền tảng và bài tập thực hành ứng dụng thực tế theo chuẩn giáo trình.' }}
                        </p>
                        <div class="p-3.5 rounded-xl bg-slate-800/60 border border-slate-700/60 text-slate-300 space-y-1">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-primary-400 block">Thông tin kỹ thuật:</span>
                            <p>&bull; Loại bài học: <strong class="text-white uppercase">{{ $currentLesson->type ?? 'Chưa xác định' }}</strong></p>
                            @if ($currentLesson && $currentLesson->type === 'video' && $currentLesson->video)
                                <p>&bull; Thời lượng: <strong class="text-white">{{ $currentLesson->video->formatted_duration }}</strong> ({{ $currentLesson->video->duration_seconds }} giây)</p>
                                <p>&bull; Nguồn Video Embed: <span class="text-indigo-300 break-all">{{ $currentLesson->video->video_url }}</span></p>
                            @endif
                        </div>
                    </div>

                    <!-- Tab 2: Resources -->
                    <div x-show="activeTab === 'curriculum'" class="space-y-3" x-cloak>
                        <h4 class="font-bold text-white text-sm">Tài liệu &amp; Mã nguồn đính kèm bài học</h4>
                        @include('partials.lesson-resources-list', ['resources' => $previewResources, 'compact' => true])
                    </div>

                    <!-- Tab 3: Instructor -->
                    <div x-show="activeTab === 'instructor'" class="space-y-3" x-cloak>
                        <div class="flex items-start gap-4 p-4 rounded-xl bg-slate-800/40 border border-slate-800">
                            <img src="{{ $course->instructor->avatar ?? 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=256' }}" 
                                 alt="Instructor" 
                                 class="w-12 h-12 rounded-full object-cover">
                            <div>
                                <h4 class="font-bold text-white text-sm">{{ $course->instructor->name }}</h4>
                                <p class="text-xs text-primary-400 font-medium">{{ $course->instructor->instructorProfile->headline ?? 'Giảng viên chuyên môn' }}</p>
                                <p class="text-xs text-slate-400 mt-2 leading-relaxed">
                                    {{ $course->instructor->instructorProfile->bio ?? 'Hơn 10 năm kinh nghiệm phát triển phần mềm và đào tạo chuyên sâu.' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- ========================================== -->
        <!-- 3B. CURRICULUM ACCORDION SIDEBAR (RIGHT) -->
        <!-- ========================================== -->
        <aside x-show="sidebarOpen" 
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="opacity-0 translate-x-full"
               x-transition:enter-end="opacity-100 translate-x-0"
               x-transition:leave="transition ease-in duration-150"
               x-transition:leave-start="opacity-100 translate-x-0"
               x-transition:leave-end="opacity-0 translate-x-full"
               class="w-80 lg:w-96 bg-slate-900 border-l border-slate-800 flex flex-col flex-shrink-0 z-30 overflow-hidden shadow-2xl">
            
            <!-- Sidebar Header -->
            <div class="p-4 border-b border-slate-800 flex-shrink-0 bg-slate-900">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="font-bold text-xs uppercase tracking-wider text-slate-200 flex items-center gap-2">
                        <i class="fa-solid fa-list-ul text-primary-500"></i>
                        <span>Nội dung khóa học</span>
                    </h3>
                    <span class="text-[11px] font-semibold text-slate-400">
                        {{ $allLessons->count() }} bài học
                    </span>
                </div>

                <!-- Simulated Progress Bar -->
                @php
                    $currentIndexPos = $currentLesson ? $allLessons->search(fn($l) => $l->id === $currentLesson->id) : false;
                    $simulatedPercent = ($allLessons->count() > 0 && $currentIndexPos !== false) ? round((($currentIndexPos + 1) / $allLessons->count()) * 100) : 0;
                @endphp
                <div class="space-y-1">
                    <div class="flex items-center justify-between text-[11px] text-slate-400">
                        <span>Tiến độ xem thử:</span>
                        <span class="font-bold text-primary-400">{{ $currentIndexPos !== false ? $currentIndexPos + 1 : 0 }}/{{ $allLessons->count() }} bài ({{ $simulatedPercent }}%)</span>
                    </div>
                    <div class="w-full h-1.5 bg-slate-800 rounded-full overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-primary-600 to-indigo-400 rounded-full transition-all duration-300" style="width: {{ $simulatedPercent }}%"></div>
                    </div>
                </div>
            </div>

            <!-- Chapters & Lessons Accordion List -->
            <div class="flex-1 overflow-y-auto divide-y divide-slate-800/60 text-xs">
                @foreach ($course->chapters as $cIndex => $chapter)
                    <div x-data="{ open: true }" class="bg-slate-900/80">
                        <!-- Chapter Header Accordion Toggle -->
                        <button type="button" @click="open = !open" 
                                class="w-full p-3.5 flex items-center justify-between text-left hover:bg-slate-800/60 transition group">
                            <div class="min-w-0 pr-2">
                                <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 group-hover:text-slate-400 block">
                                    Chương {{ $cIndex + 1 }}
                                </span>
                                <h4 class="font-bold text-slate-200 truncate group-hover:text-white mt-0.5">
                                    {{ $chapter->title }}
                                </h4>
                            </div>
                            <div class="flex items-center gap-2 flex-shrink-0 text-slate-400">
                                <span class="text-[11px] text-slate-500">{{ $chapter->lessons->count() }} bài</span>
                                <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                            </div>
                        </button>

                        <!-- Lessons in Chapter -->
                        <div x-show="open" class="bg-slate-950/60 divide-y divide-slate-800/40">
                            @foreach ($chapter->lessons as $lIndex => $lesson)
                                @php
                                    $isCurrent = $currentLesson && $lesson->id === $currentLesson->id;
                                @endphp
                                <a href="{{ route($previewRouteName, [$course->id, 'lesson' => $lesson->id]) }}" 
                                   class="p-3 pl-4 flex items-start gap-3 hover:bg-slate-800/70 transition group {{ $isCurrent ? 'bg-primary-950/50 border-l-4 border-primary-500' : '' }}">
                                    
                                    <!-- Lesson Type Icon / Status -->
                                    <div class="w-6 h-6 rounded-md flex items-center justify-center flex-shrink-0 mt-0.5 {{ $isCurrent ? 'bg-primary-600 text-white' : 'bg-slate-800 text-slate-400 group-hover:text-white' }}">
                                        @if ($lesson->type === 'video')
                                            <i class="fa-solid fa-play text-[10px] {{ $isCurrent ? '' : 'ml-0.5' }}"></i>
                                        @elseif ($lesson->type === 'article')
                                            <i class="fa-solid fa-file-lines text-[10px]"></i>
                                        @elseif ($lesson->type === 'quiz')
                                            <i class="fa-solid fa-list-check text-[10px]"></i>
                                        @endif
                                    </div>

                                    <!-- Lesson Title & Metadata -->
                                    <div class="min-w-0 flex-1">
                                        <p class="font-medium text-xs truncate leading-snug {{ $isCurrent ? 'text-primary-300 font-bold' : 'text-slate-300 group-hover:text-white' }}">
                                            {{ $lesson->title }}
                                        </p>
                                        <div class="flex items-center gap-2 text-[10px] text-slate-500 mt-1">
                                            @if ($lesson->type === 'video' && $lesson->video)
                                                <span><i class="fa-regular fa-clock mr-1"></i>{{ $lesson->video->formatted_duration }}</span>
                                            @elseif ($lesson->type === 'quiz')
                                                <span class="text-purple-400">Trắc nghiệm</span>
                                            @else
                                                <span class="text-amber-400">Bài đọc</span>
                                            @endif

                                            @if ($lesson->is_free_preview)
                                                <span class="text-emerald-400 font-semibold">&bull; Học thử</span>
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Sidebar Footer -->
            <div class="p-3 border-t border-slate-800 bg-slate-900 text-center text-[11px] text-slate-500 flex-shrink-0">
                <a href="{{ $exitPreviewUrl }}" class="text-primary-400 hover:underline font-semibold">
                    &larr; {{ $exitPreviewLabel }}
                </a>
            </div>
        </aside>
    </div>

</body>
</html>
