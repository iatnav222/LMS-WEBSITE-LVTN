@extends('layouts.admin')

@section('title', 'Dashboard Toàn sàn')
@section('page_title', 'Dashboard Tổng quan Toàn sàn')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Báo cáo Tổng quan Toàn sàn</h1>
            <p class="text-xs text-slate-500 mt-0.5">Giám sát doanh thu, lợi nhuận nền tảng 30% và các yêu cầu cần kiểm duyệt.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.courses.index', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white text-xs font-semibold shadow-xs transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-clipboard-check"></i>
                <span>Kiểm duyệt Khóa học</span>
                @if ($pendingCoursesCount > 0)
                    <span class="px-1.5 py-0.2 rounded-full bg-white/20 text-[10px] font-bold">{{ $pendingCoursesCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}"
               class="px-3.5 py-2 rounded-lg bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-xs font-semibold shadow-xs transition inline-flex items-center gap-1.5">
                <i class="fa-solid fa-money-bill-transfer text-amber-600"></i>
                <span>Duyệt Rút tiền</span>
            </a>
        </div>
    </div>

    <!-- ROW 1: 4 CORE KPI STAT CARDS -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Gross Revenue -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Tổng doanh thu toàn sàn</span>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-sack-dollar"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($grossRevenue, 0, ',', '.') }} đ</p>
            <p class="text-[11px] text-slate-400 mt-1">Tổng giá trị đơn hàng đã thanh toán</p>
        </div>

        <!-- Card 2: Net Platform Revenue (30%) -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Lợi nhuận sàn (30%)</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-chart-line"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-emerald-700 tracking-tight">{{ number_format($netRevenue, 0, ',', '.') }} đ</p>
            <p class="text-[11px] text-slate-400 mt-1">70% còn lại chia vào Ví Giảng viên</p>
        </div>

        <!-- Card 3: Total Users -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold text-slate-500">Tổng người dùng</span>
                <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                    <i class="fa-solid fa-users"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold text-slate-900 tracking-tight">{{ number_format($totalUsers) }}</p>
            <p class="text-[11px] text-slate-500 mt-1">
                <strong class="text-slate-700">{{ $studentCount }}</strong> Học viên &bull; <strong class="text-slate-700">{{ $instructorCount }}</strong> Giảng viên
            </p>
        </div>

        <!-- Card 4: Action Required -->
        <div class="bg-white rounded-xl border {{ $actionRequiredCount > 0 ? 'border-amber-300 bg-amber-50/30' : 'border-slate-200' }} p-5 shadow-xs">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold {{ $actionRequiredCount > 0 ? 'text-amber-800' : 'text-slate-500' }}">Cần xử lý ngay</span>
                <span class="w-8 h-8 rounded-lg {{ $actionRequiredCount > 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-500' }} flex items-center justify-center text-sm">
                    <i class="fa-solid fa-bell"></i>
                </span>
            </div>
            <p class="text-2xl font-extrabold {{ $actionRequiredCount > 0 ? 'text-amber-700' : 'text-slate-900' }} tracking-tight">{{ $actionRequiredCount }}</p>
            <p class="text-[11px] text-slate-500 mt-1">
                <a href="{{ route('admin.courses.index', ['status' => 'pending']) }}" class="hover:underline font-medium text-rose-600">{{ $pendingCoursesCount }} khóa học</a>
                &bull;
                <a href="{{ route('admin.payouts.index', ['status' => 'pending']) }}" class="hover:underline font-medium text-amber-700">{{ $pendingPayoutsCount }} lệnh rút tiền</a>
            </p>
        </div>
    </div>

    <!-- ROW 2: CHARTS (8/4 GRID) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Monthly Revenue Chart -->
        <div class="lg:col-span-8 bg-white rounded-xl border border-slate-200 p-5 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Biểu đồ Doanh thu 6 tháng gần nhất</h2>
                    <p class="text-[11px] text-slate-400">So sánh Tổng doanh thu toàn sàn và Lợi nhuận thực thu 30%</p>
                </div>
                <span class="text-[11px] font-semibold text-slate-400">Đơn vị: VNĐ</span>
            </div>
            <div class="h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Category Distribution Chart -->
        <div class="lg:col-span-4 bg-white rounded-xl border border-slate-200 p-5 shadow-xs flex flex-col">
            <div class="mb-4">
                <h2 class="text-sm font-bold text-slate-900">Phân bổ Khóa học theo Danh mục</h2>
                <p class="text-[11px] text-slate-400">Số lượng khóa học theo nhóm ngành đào tạo</p>
            </div>
            <div class="flex-1 flex items-center justify-center min-h-[220px]">
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
    </div>

    <!-- ROW 3: QUICK ACTION TABLES (6/6 GRID) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

        <!-- Pending Courses Table -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <h2 class="text-sm font-bold text-slate-900">Khóa học chờ duyệt mới nhất</h2>
                    @if ($pendingCoursesCount > 0)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">{{ $pendingCoursesCount }}</span>
                    @endif
                </div>
                <a href="{{ route('admin.courses.index', ['status' => 'pending']) }}" class="text-xs font-semibold text-primary-600 hover:underline">Xem tất cả &rarr;</a>
            </div>

            @if ($pendingCourses->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400">
                    <i class="fa-solid fa-circle-check text-2xl text-emerald-400 mb-2"></i>
                    <p class="font-medium text-slate-600">Tuyệt vời! Không có khóa học nào đang chờ duyệt.</p>
                </div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($pendingCourses as $course)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}"
                                     alt="{{ $course->title }}"
                                     class="w-14 h-9 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ $course->title }}</p>
                                    <p class="text-[11px] text-slate-500 truncate">
                                        {{ $course->instructor->name ?? 'Giảng viên' }} &bull; {{ $course->chapters_count }} chương, {{ $course->lessons_count }} bài
                                    </p>
                                </div>
                            </div>
                            <a href="{{ route('admin.courses.show', $course->id) }}"
                               class="px-3 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 text-xs font-semibold transition flex-shrink-0">
                                Kiểm duyệt
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Top Best-Selling Courses -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Top 5 Khóa học doanh thu cao nhất</h2>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-primary-600 hover:underline">Xem đơn hàng &rarr;</a>
            </div>

            @if ($topCourses->isEmpty())
                <div class="p-8 text-center text-xs text-slate-400">Chưa có dữ liệu khóa học.</div>
            @else
                <div class="divide-y divide-slate-100">
                    @foreach ($topCourses as $idx => $course)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-slate-50/70 transition">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-6 h-6 rounded-full text-[11px] font-bold flex items-center justify-center flex-shrink-0 {{ $idx === 0 ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $idx + 1 }}
                                </span>
                                <div class="min-w-0">
                                    <a href="{{ route('admin.courses.show', $course->id) }}" class="text-xs font-bold text-slate-800 hover:text-primary-600 truncate block">
                                        {{ $course->title }}
                                    </a>
                                    <p class="text-[11px] text-slate-500 truncate">
                                        {{ $course->instructor->name ?? 'Giảng viên' }} &bull; {{ $course->sales_count }} lượt bán ({{ $course->enrollments_count }} học viên)
                                    </p>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0">
                                <p class="text-xs font-bold text-emerald-700">{{ number_format($course->total_revenue, 0, ',', '.') }} đ</p>
                                <p class="text-[10px] text-slate-400">Giá: {{ number_format($course->price, 0, ',', '.') }} đ</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const revCtx = document.getElementById('revenueChart');
        if (revCtx) {
            new Chart(revCtx, {
                type: 'bar',
                data: {
                    labels: @json($months),
                    datasets: [
                        {
                            label: 'Tổng doanh thu sàn',
                            data: @json($grossChartData),
                            backgroundColor: 'rgba(79, 70, 229, 0.85)',
                            borderRadius: 6,
                            maxBarThickness: 28,
                        },
                        {
                            label: 'Lợi nhuận thực thu (30%)',
                            data: @json($netChartData),
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderRadius: 6,
                            maxBarThickness: 28,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, font: { size: 11, family: 'Plus Jakarta Sans' } }
                        },
                        tooltip: {
                            callbacks: {
                                label: (ctx) => ctx.dataset.label + ': ' + Number(ctx.raw).toLocaleString('vi-VN') + ' đ'
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: {
                                font: { size: 11 },
                                callback: (v) => v >= 1000000 ? (v / 1000000) + 'tr' : v.toLocaleString('vi-VN')
                            }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { size: 11 } }
                        }
                    }
                }
            });
        }

        const catCtx = document.getElementById('categoryChart');
        const catStats = @json($categoryStats);
        if (catCtx && catStats.length > 0) {
            new Chart(catCtx, {
                type: 'doughnut',
                data: {
                    labels: catStats.map(c => c.name),
                    datasets: [{
                        data: catStats.map(c => c.count),
                        backgroundColor: ['#4f46e5', '#10b981', '#f59e0b', '#0ea5e9', '#ec4899', '#8b5cf6'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { boxWidth: 10, padding: 12, font: { size: 11, family: 'Plus Jakarta Sans' } }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush
