<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cổng Quản Trị') - EduMaster LMS</title>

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
        $currentAdmin = auth()->user() ?? \App\Models\User::where('role', 'admin')->first();
        $pendingCoursesBadge = \App\Models\Course::where('status', 'pending')->count();
        $pendingPayoutsBadge = \App\Models\InstructorPayout::where('status', 'pending')->count();
    @endphp

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-transition.opacity @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/50 backdrop-blur-sm lg:hidden" x-cloak></div>

    <!-- LEFT SIDEBAR (w=256px, Slate-900 Admin Theme) -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 flex flex-col transition-transform duration-300 lg:static lg:translate-x-0 border-r border-slate-800 flex-shrink-0">

        <!-- Logo & Admin Portal Badge -->
        <div class="h-14 flex items-center justify-between px-5 border-b border-slate-800">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                <div class="w-8 h-8 rounded-lg bg-rose-600 flex items-center justify-center text-white shadow-sm">
                    <i class="fa-solid fa-shield-halved text-sm"></i>
                </div>
                <div>
                    <span class="font-bold text-sm tracking-tight text-white block leading-tight">EduMaster LMS</span>
                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-rose-400">Admin Portal</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-white">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Sidebar Navigation -->
        <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto text-xs">

            <!-- Group 1: Tổng quan -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tổng quan</p>
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-chart-line w-4 text-center text-sm {{ request()->routeIs('admin.dashboard') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Dashboard Toàn sàn</span>
                </a>
            </div>

            <!-- Group 2: Nội dung & Đào tạo -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nội dung & Đào tạo</p>
                <a href="{{ route('admin.courses.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.courses.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-clipboard-check w-4 text-center text-sm {{ request()->routeIs('admin.courses.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Kiểm duyệt Khóa học</span>
                    </span>
                    @if ($pendingCoursesBadge > 0)
                        <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.courses.*') ? 'bg-white text-primary-700' : 'bg-rose-500 text-white' }}">
                            {{ $pendingCoursesBadge }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.categories.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-folder-tree w-4 text-center text-sm {{ request()->routeIs('admin.categories.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Danh mục Đào tạo</span>
                </a>
            </div>

            <!-- Group 3: Tài chính & Vận hành -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tài chính & Vận hành</p>
                <a href="{{ route('admin.orders.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.orders.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-file-invoice-dollar w-4 text-center text-sm {{ request()->routeIs('admin.orders.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Đơn hàng & Đối soát</span>
                </a>

                <a href="{{ route('admin.payouts.index') }}"
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.payouts.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-money-bill-transfer w-4 text-center text-sm {{ request()->routeIs('admin.payouts.*') ? 'text-white' : 'text-slate-400' }}"></i>
                        <span>Phê duyệt Rút tiền</span>
                    </span>
                    @if ($pendingPayoutsBadge > 0)
                        <span class="px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ request()->routeIs('admin.payouts.*') ? 'bg-white text-primary-700' : 'bg-amber-500 text-white' }}">
                            {{ $pendingPayoutsBadge }}
                        </span>
                    @endif
                </a>

                <a href="{{ route('admin.coupons.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.coupons.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-ticket w-4 text-center text-sm {{ request()->routeIs('admin.coupons.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Mã giảm giá (Coupons)</span>
                </a>
            </div>

            <!-- Group 4: Hệ thống -->
            <div class="space-y-1">
                <p class="px-3 text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Hệ thống</p>
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-primary-600 text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fa-solid fa-users-gear w-4 text-center text-sm {{ request()->routeIs('admin.users.*') ? 'text-white' : 'text-slate-400' }}"></i>
                    <span>Quản lý Người dùng</span>
                </a>
            </div>
        </nav>

        <!-- Sidebar Footer / Admin Info -->
        <div class="p-3 border-t border-slate-800">
            <div class="flex items-center gap-2.5 p-2 rounded-lg bg-slate-800/60">
                <img src="{{ $currentAdmin->avatar ?? 'https://ui-avatars.com/api/?name=Admin+LMS&background=e11d48&color=fff' }}"
                     alt="Admin Avatar"
                     class="w-8 h-8 rounded-full object-cover">
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold text-white truncate">{{ $currentAdmin->name ?? 'Quản trị viên Hệ thống' }}</p>
                    <p class="text-[10px] text-rose-400 font-medium truncate">Super Admin</p>
                </div>
                <a href="{{ route('logout') }}" title="Đăng xuất" class="text-slate-400 hover:text-rose-400 p-1.5 transition">
                    <i class="fa-solid fa-arrow-right-from-bracket text-xs"></i>
                </a>
            </div>
        </div>
    </aside>

    <!-- MAIN CONTENT WRAPPER -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">

        <!-- TOPBAR (h=56px) -->
        <header class="h-14 bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between sticky top-0 z-30 flex-shrink-0">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-700 p-1.5 rounded-lg border border-slate-200">
                    <i class="fa-solid fa-bars text-sm"></i>
                </button>
                <div class="flex items-center gap-2 text-xs text-slate-500">
                    <span class="text-rose-600 font-semibold">Quản trị viên</span>
                    <span class="text-slate-300">/</span>
                    <span class="font-semibold text-slate-800">@yield('page_title', 'Dashboard Toàn sàn')</span>
                </div>
            </div>

            <!-- Right Quick Actions -->
            <div class="flex items-center gap-2.5">
                @if ($pendingCoursesBadge > 0)
                    <a href="{{ route('admin.courses.index', ['status' => 'pending']) }}"
                       class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-semibold transition">
                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500 animate-pulse"></span>
                        <span>{{ $pendingCoursesBadge }} khóa chờ duyệt</span>
                    </a>
                @endif

                @if ($pendingPayoutsBadge > 0)
                    <a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}"
                       class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200 text-amber-800 text-xs font-semibold transition">
                        <i class="fa-solid fa-money-bill-transfer text-amber-600"></i>
                        <span>{{ $pendingPayoutsBadge }} lệnh rút tiền</span>
                    </a>
                @endif

                <div class="hidden sm:flex items-center gap-2 pl-2 border-l border-slate-200 text-xs">
                    <span class="font-semibold text-slate-700">{{ $currentAdmin->name ?? 'Admin LMS' }}</span>
                </div>

                <a href="{{ route('logout') }}"
                   title="Đăng xuất khỏi hệ thống"
                   class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-slate-500 hover:text-rose-600 hover:bg-rose-50 text-xs font-medium transition border border-transparent hover:border-rose-200">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span class="hidden md:inline">Đăng xuất</span>
                </a>
            </div>
        </header>

        <!-- FLASH MESSAGES -->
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

        <!-- SCROLLABLE PAGE CONTENT -->
        <main class="flex-1 overflow-y-auto p-4 sm:p-6 bg-slate-50">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
