<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kênh Giảng Viên') - EduMaster LMS</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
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
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
    @stack('styles')
</head>
<body class="h-full flex bg-slate-50 text-slate-800 antialiased" x-data="{ sidebarOpen: false }">

    @php
        $currentInstructor = auth()->user() ?? \App\Models\User::where('role', 'instructor')->first();
        $profile = $currentInstructor?->instructorProfile;
        $instructorCourseIds = $currentInstructor
            ? \App\Models\Course::where('instructor_id', $currentInstructor->id)->pluck('id')
            : collect();
        $rejectedCoursesBadge = $currentInstructor
            ? \App\Models\Course::where('instructor_id', $currentInstructor->id)->where('status', 'rejected')->count()
            : 0;
        $unrepliedReviewsBadge = $instructorCourseIds->isNotEmpty()
            ? \App\Models\CourseReview::whereIn('course_id', $instructorCourseIds)->whereNull('instructor_reply')->count()
            : 0;
    @endphp

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" x-cloak></div>

    <!-- LEFT SIDEBAR (w=256px, Slate-900 Unified Design) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-300 lg:static lg:translate-x-0 border-r border-slate-800 flex-shrink-0">

        <!-- Sidebar Brand Header -->
        <div class="h-14 flex items-center justify-between px-5 border-b border-slate-800">
            <a href="{{ route('instructor.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white shadow-sm">
                    <i class="fa-solid fa-chalkboard-user text-sm"></i>
                </div>
                <div>
                    <span class="font-bold text-sm tracking-tight text-white block leading-tight">EduMaster LMS</span>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-indigo-400">Instructor Portal</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Sidebar Navigation Menu (Grouped cleanly) -->
        <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto text-xs">

            <!-- Group 1: Tổng quan -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tổng quan</p>
                <a href="{{ route('instructor.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.dashboard') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-pie w-4 text-center text-sm {{ request()->routeIs('instructor.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Tổng quan & KPI</span>
                </a>

                <a href="{{ route('instructor.students') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.students') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-graduate w-4 text-center text-sm {{ request()->routeIs('instructor.students') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Tiến độ Học viên</span>
                </a>
            </div>

            <!-- Group 2: Giảng dạy & Nội dung -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Giảng dạy & Nội dung</p>
                <a href="{{ route('instructor.courses.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.courses.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-layer-group w-4 text-center text-sm {{ request()->routeIs('instructor.courses.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Quản lý Khóa học</span>
                    </span>
                    @if ($rejectedCoursesBadge > 0)
                        <span title="{{ $rejectedCoursesBadge }} khóa bị từ chối cần sửa"
                              class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('instructor.courses.*') ? 'bg-white text-primary-700' : 'bg-rose-500 text-white' }}">
                            {{ $rejectedCoursesBadge }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('instructor.quizzes.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.quizzes.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-list-check w-4 text-center text-sm {{ request()->routeIs('instructor.quizzes.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Đề thi Trắc nghiệm</span>
                </a>

                <a href="{{ route('instructor.reviews.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.reviews.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-star w-4 text-center text-sm {{ request()->routeIs('instructor.reviews.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Đánh giá từ Học viên</span>
                    </span>
                    @if ($unrepliedReviewsBadge > 0)
                        <span title="{{ $unrepliedReviewsBadge }} đánh giá chưa phản hồi"
                              class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('instructor.reviews.*') ? 'bg-white text-primary-700' : 'bg-amber-500 text-white' }}">
                            {{ $unrepliedReviewsBadge }}
                        </span>
                    @endif
                </a>
            </div>

            <!-- Group 3: Tài chính & Hồ sơ -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tài chính & Hồ sơ</p>
                <a href="{{ route('instructor.wallet.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.wallet.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-wallet w-4 text-center text-sm {{ request()->routeIs('instructor.wallet.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Ví & Doanh thu</span>
                </a>

                <a href="{{ route('instructor.profile.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('instructor.profile.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-user-gear w-4 text-center text-sm {{ request()->routeIs('instructor.profile.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Hồ sơ & Cài đặt</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer / User Info -->
        <div class="p-3 border-t border-slate-800">
            <div class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-800/60">
                <img src="{{ $currentInstructor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($currentInstructor->name ?? 'GV') . '&background=4f46e5&color=fff' }}"
                     alt="Avatar"
                     class="w-8 h-8 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ $currentInstructor->name ?? 'Giảng viên' }}</p>
                    <p class="text-[10px] text-indigo-400 font-medium truncate">Giảng viên đối tác</p>
                </div>
                <a href="{{ route('logout') }}" title="Đăng xuất" class="text-slate-400 hover:text-rose-400 p-1.5 transition">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- MAIN WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOPBAR (h=56px, Clean & Unified) -->
        <header class="h-14 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 flex-shrink-0">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-700 p-1.5 rounded-lg border border-slate-200">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span class="text-primary-600 font-semibold">Giảng viên</span>
                    <span class="text-slate-300">/</span>
                    <span class="font-semibold text-slate-800">@yield('page_title', 'Bảng điều khiển')</span>
                </div>
            </div>

            <!-- Topbar Right Actions -->
            <div class="flex items-center gap-2.5">
                <!-- Quick View Public Storefront -->
                <a href="{{ route('home') }}" target="_blank"
                   title="Mở trang chủ học viên"
                   class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-600 text-xs font-medium transition">
                    <i class="fa-solid fa-globe text-slate-400"></i>
                    <span>Trang chủ</span>
                </a>

                <!-- Wallet Balance Pill (Real DB value, 0 fallback) -->
                <a href="{{ route('instructor.wallet.index') }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 text-emerald-800 text-xs font-bold transition">
                    <i class="fa-solid fa-wallet text-emerald-600"></i>
                    <span>{{ number_format($profile->wallet_balance ?? 0, 0, ',', '.') }} đ</span>
                </a>

                <!-- Instructor Name -->
                <a href="{{ route('instructor.profile.index') }}" class="hidden sm:flex items-center gap-2 pl-2 border-l border-slate-200 text-xs hover:text-primary-600 transition">
                    <span class="font-semibold text-slate-700">{{ $currentInstructor->name ?? 'Giảng viên' }}</span>
                </a>

                <!-- Logout Button -->
                <a href="{{ route('logout') }}"
                   title="Đăng xuất khỏi hệ thống"
                   class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-xs font-medium transition border border-transparent hover:border-rose-200">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span class="hidden md:inline">Đăng xuất</span>
                </a>
            </div>
        </header>

        <!-- FLASH NOTIFICATIONS -->
        @if (session('success'))
            <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-emerald-800 text-xs" x-data="{ show: true }" x-show="show">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    <span class="font-medium">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-between text-rose-800 text-xs" x-data="{ show: true }" x-show="show">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                    <span class="font-medium">{{ session('error') }}</span>
                </div>
                <button @click="show = false" class="text-rose-500 hover:text-rose-800">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-4 sm:mx-6 mt-4 p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs" x-data="{ show: true }" x-show="show">
                <div class="flex items-center justify-between mb-1">
                    <span class="font-bold">Vui lòng kiểm tra lại thông tin:</span>
                    <button @click="show = false" class="text-amber-500 hover:text-amber-800">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- MAIN SCROLLABLE BODY -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-50">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
