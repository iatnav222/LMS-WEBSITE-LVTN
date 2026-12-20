<!DOCTYPE html>
<html lang="vi" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EduMaster LMS') - Nền tảng Học tập Trực tuyến</title>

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
    </style>
    @stack('styles')
</head>
<body class="min-h-full flex flex-col bg-slate-50 text-slate-800 antialiased">

    @php
        $navCategories = \App\Models\Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->orderBy('order', 'asc')])
            ->orderBy('order', 'asc')
            ->get();
        $cartCount = count(session('cart', []));
        $currentUser = auth()->user();
    @endphp

    <!-- TOP NAVIGATION BAR (Sticky h=64px) -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200" x-data="{ mobileOpen: false, catOpen: false, userOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">

            <!-- Left: Brand + Categories Dropdown -->
            <div class="flex items-center gap-5">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 flex-shrink-0">
                    <div class="w-9 h-9 rounded-xl bg-primary-600 flex items-center justify-center text-white shadow-sm shadow-primary-600/30">
                        <i class="fa-solid fa-graduation-cap text-base"></i>
                    </div>
                    <span class="font-extrabold text-base tracking-tight text-slate-900">EduMaster <span class="text-primary-600">LMS</span></span>
                </a>

                <!-- Categories Dropdown -->
                <div class="relative hidden lg:block" @mouseenter="catOpen = true" @mouseleave="catOpen = false">
                    <button type="button" class="flex items-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold text-slate-700 hover:text-primary-600 hover:bg-slate-50 transition">
                        <i class="fa-solid fa-grid-2 text-slate-400"></i>
                        <span>Danh mục</span>
                        <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                    </button>

                    <div x-show="catOpen" x-transition x-cloak
                         class="absolute left-0 top-full pt-2 w-64 z-50">
                        <div class="bg-white rounded-xl border border-slate-200 shadow-xl py-2 text-xs">
                            @foreach ($navCategories as $cat)
                                <a href="{{ route('courses.catalog', ['category' => $cat->slug]) }}"
                                   class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-primary-50 hover:text-primary-700 font-semibold transition">
                                    <i class="fa-solid fa-{{ $cat->icon ?? 'folder' }} w-4 text-center text-slate-400"></i>
                                    <span>{{ $cat->name }}</span>
                                </a>
                                @foreach ($cat->children as $child)
                                    <a href="{{ route('courses.catalog', ['category' => $child->slug]) }}"
                                       class="flex items-center gap-2 pl-10 pr-4 py-1.5 text-[11px] text-slate-500 hover:bg-slate-50 hover:text-primary-600 transition">
                                        <span>↳ {{ $child->name }}</span>
                                    </a>
                                @endforeach
                            @endforeach
                            <div class="border-t border-slate-100 mt-1 pt-1 px-4">
                                <a href="{{ route('courses.catalog') }}" class="block py-1.5 text-primary-600 font-bold hover:underline">
                                    Xem tất cả khóa học &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Center: Quick Search Bar -->
            <form action="{{ route('courses.catalog') }}" method="GET" class="hidden md:flex flex-1 max-w-md relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Tìm khóa học Laravel, Docker, Python, MySQL..."
                       class="w-full pl-9 pr-4 py-2 rounded-full bg-slate-100 border border-transparent focus:bg-white focus:border-primary-400 focus:ring-2 focus:ring-primary-100 text-xs text-slate-800 outline-none transition">
            </form>

            <!-- Right: Nav Links + Cart + User Menu -->
            <div class="flex items-center gap-2 sm:gap-3 text-xs">
                <a href="{{ route('courses.catalog') }}" class="hidden xl:inline-flex px-2.5 py-2 rounded-lg font-semibold text-slate-600 hover:text-primary-600 transition">
                    Khóa học
                </a>
                <a href="{{ route('certificates.verify') }}" class="hidden xl:inline-flex px-2.5 py-2 rounded-lg font-semibold text-slate-600 hover:text-primary-600 transition">
                    Tra cứu chứng chỉ
                </a>

                <!-- Cart Icon -->
                <a href="{{ route('cart.index') }}" title="Giỏ hàng"
                   class="relative p-2 rounded-lg text-slate-600 hover:text-primary-600 hover:bg-slate-100 transition">
                    <i class="fa-solid fa-cart-shopping text-sm"></i>
                    @if ($cartCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 w-4 h-4 rounded-full bg-rose-600 text-white text-[10px] font-bold flex items-center justify-center">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                @if ($currentUser)
                    @if ($currentUser->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-rose-50 text-rose-700 border border-rose-200 font-bold hover:bg-rose-100 transition">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Cổng Admin</span>
                        </a>
                    @elseif ($currentUser->isInstructor())
                        <a href="{{ route('instructor.dashboard') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-indigo-50 text-indigo-700 border border-indigo-200 font-bold hover:bg-indigo-100 transition">
                            <i class="fa-solid fa-chalkboard-user"></i>
                            <span>Cổng Giảng viên</span>
                        </a>
                    @else
                        <a href="{{ route('student.my-learning') }}" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-bold transition {{ request()->routeIs('student.my-learning') ? 'bg-primary-50 text-primary-700' : 'text-slate-700 hover:text-primary-600 hover:bg-slate-100' }}">
                            <i class="fa-solid fa-book-open-reader text-primary-600"></i>
                            <span>Khóa học của tôi</span>
                        </a>
                    @endif

                    <!-- User Dropdown -->
                    <div class="relative" @click.away="userOpen = false">
                        <button type="button" @click="userOpen = !userOpen"
                                class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-full border border-slate-200 hover:border-slate-300 bg-white transition">
                            <img src="{{ $currentUser->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($currentUser->name) . '&background=6366f1&color=fff' }}"
                                 alt="{{ $currentUser->name }}" class="w-7 h-7 rounded-full object-cover">
                            <span class="hidden sm:inline font-semibold text-slate-700 max-w-[110px] truncate">{{ $currentUser->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        </button>

                        <div x-show="userOpen" x-transition x-cloak
                             class="absolute right-0 mt-2 w-56 bg-white rounded-xl border border-slate-200 shadow-xl py-2 z-50 text-xs">
                            <div class="px-4 py-2 border-b border-slate-100">
                                <p class="font-bold text-slate-900 truncate">{{ $currentUser->name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ $currentUser->email }}</p>
                            </div>
                            <a href="{{ route('student.my-learning') }}" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-slate-50 font-medium">
                                <i class="fa-solid fa-graduation-cap w-4 text-primary-600"></i>
                                <span>Khóa học của tôi</span>
                            </a>
                            <a href="{{ route('student.profile') }}" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-slate-50 font-medium">
                                <i class="fa-regular fa-user w-4 text-slate-400"></i>
                                <span>Hồ sơ & Đơn hàng</span>
                            </a>
                            <a href="{{ route('certificates.verify') }}" class="flex items-center gap-2.5 px-4 py-2 text-slate-700 hover:bg-slate-50 font-medium">
                                <i class="fa-solid fa-award w-4 text-amber-500"></i>
                                <span>Tra cứu chứng chỉ</span>
                            </a>
                            <div class="border-t border-slate-100 mt-1 pt-1">
                                <a href="{{ route('logout') }}" class="flex items-center gap-2.5 px-4 py-2 text-rose-600 hover:bg-rose-50 font-semibold">
                                    <i class="fa-solid fa-arrow-right-from-bracket w-4"></i>
                                    <span>Đăng xuất</span>
                                </a>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-lg border border-slate-200 hover:bg-slate-50 text-slate-700 font-bold transition">
                        Đăng nhập
                    </a>
                    <a href="{{ route('register.student') }}" class="px-3.5 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                        Đăng ký
                    </a>
                @endif

                <button type="button" @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg border border-slate-200 text-slate-600">
                    <i class="fa-solid fa-bars"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-3 text-xs">
            <form action="{{ route('courses.catalog') }}" method="GET" class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" name="search" placeholder="Tìm khóa học..." class="w-full pl-9 pr-3 py-2 rounded-lg bg-slate-100 text-slate-800">
            </form>
            <div class="flex flex-col space-y-1.5 font-semibold text-slate-700">
                <a href="{{ route('courses.catalog') }}" class="py-1.5">Khám phá Khóa học</a>
                <a href="{{ route('certificates.verify') }}" class="py-1.5">Tra cứu Chứng chỉ</a>
                @if ($currentUser)
                    <a href="{{ route('student.my-learning') }}" class="py-1.5 text-primary-600">Khóa học của tôi</a>
                    <a href="{{ route('student.profile') }}" class="py-1.5">Hồ sơ & Đơn hàng</a>
                @endif
            </div>
        </div>
    </header>

    <!-- FLASH NOTIFICATIONS -->
    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 pt-4 space-y-2">
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center justify-between text-emerald-800 text-xs" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span class="font-medium">{{ session('success') }}</span>
                    </div>
                    <button @click="show = false" class="text-emerald-500 hover:text-emerald-800"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 flex items-center justify-between text-rose-800 text-xs" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation text-rose-600"></i>
                        <span class="font-medium">{{ session('error') }}</span>
                    </div>
                    <button @click="show = false" class="text-rose-500 hover:text-rose-800"><i class="fa-solid fa-xmark"></i></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs" x-data="{ show: true }" x-show="show">
                    <div class="flex items-center justify-between mb-1">
                        <span class="font-bold">Vui lòng kiểm tra lại thông tin:</span>
                        <button @click="show = false" class="text-amber-500 hover:text-amber-800"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- MAIN CONTENT -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- CLEAN FOOTER -->
    <footer class="bg-slate-900 text-slate-400 border-t border-slate-800 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-xs">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-primary-600 flex items-center justify-center text-white">
                        <i class="fa-solid fa-graduation-cap text-sm"></i>
                    </div>
                    <span class="font-bold text-sm text-white">EduMaster LMS</span>
                </div>
                <p class="leading-relaxed text-slate-400">
                    Hệ thống Quản lý Học tập Trực tuyến chuẩn mực với lộ trình bài bản, kiểm tra trắc nghiệm tự động, thanh toán VNPAY và cấp chứng chỉ điện tử xác thực QR.
                </p>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold text-white uppercase tracking-wider text-[11px]">Khám phá</h4>
                <ul class="space-y-1.5">
                    <li><a href="{{ route('courses.catalog') }}" class="hover:text-white transition">Tất cả khóa học</a></li>
                    <li><a href="{{ route('certificates.verify') }}" class="hover:text-white transition">Tra cứu & Xác thực Chứng chỉ</a></li>
                    <li><a href="{{ route('cart.index') }}" class="hover:text-white transition">Giỏ hàng & Thanh toán VNPAY</a></li>
                </ul>
            </div>

            <div class="space-y-2">
                <h4 class="font-bold text-white uppercase tracking-wider text-[11px]">Dành cho Đối tác</h4>
                <ul class="space-y-1.5">
                    <li><a href="{{ route('register.instructor') }}" class="hover:text-white transition">Đăng ký trở thành Giảng viên đối tác</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-white transition">Đăng nhập Hệ thống</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-4 text-center text-[11px] text-slate-500">
            &copy; {{ date('Y') }} EduMaster LMS &bull; Đồ án Tốt nghiệp Ngành Công nghệ Thông tin
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
