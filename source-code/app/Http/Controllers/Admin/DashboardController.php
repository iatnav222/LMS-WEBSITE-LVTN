<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\InstructorPayout;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * SCR-ADM-01: Báo cáo Tổng quan Toàn sàn (Admin Executive Dashboard)
     */
    public function index()
    {
        // 1. KPI Cards
        $grossRevenue = (float) Order::where('payment_status', 'completed')->sum('final_amount');
        $netRevenue = $grossRevenue * 0.30; // 30% phí nền tảng

        $totalUsers = User::count();
        $studentCount = User::where('role', 'student')->count();
        $instructorCount = User::where('role', 'instructor')->count();

        $pendingCoursesCount = Course::where('status', 'pending')->count();
        $pendingPayoutsCount = InstructorPayout::where('status', 'pending')->count();
        $actionRequiredCount = $pendingCoursesCount + $pendingPayoutsCount;

        // 2. Biểu đồ Doanh thu 6 tháng gần nhất
        $months = [];
        $grossChartData = [];
        $netChartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $months[] = 'T' . $date->format('m/Y');

            $monthTotal = (float) Order::where('payment_status', 'completed')
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->sum('final_amount');

            $grossChartData[] = round($monthTotal);
            $netChartData[] = round($monthTotal * 0.30);
        }

        // 3. Biểu đồ Phân bổ Khóa học theo Danh mục (Doughnut Chart)
        $categoryStats = Category::whereNull('parent_id')
            ->withCount('courses')
            ->with(['children' => function ($q) {
                $q->withCount('courses');
            }])
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($cat) {
                $total = $cat->courses_count + $cat->children->sum('courses_count');
                return [
                    'name' => $cat->name,
                    'count' => $total,
                ];
            })
            ->filter(fn ($item) => $item['count'] > 0)
            ->values();

        // 4. Khóa học chờ duyệt mới nhất (Quick Review Table)
        $pendingCourses = Course::with(['instructor', 'category'])
            ->withCount(['chapters', 'lessons'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        // 5. Top 5 Khóa học bán chạy nhất (Eloquent thuần tránh lỗi ONLY_FULL_GROUP_BY)
        $topCourses = Course::with([
                'instructor',
                'category',
                'orderItems' => function ($q) {
                    $q->whereHas('order', fn ($oq) => $oq->where('payment_status', 'completed'));
                },
            ])
            ->withCount('enrollments')
            ->get()
            ->map(function ($course) {
                $course->sales_count = $course->orderItems->count();
                $course->total_revenue = (float) $course->orderItems->sum('price');
                return $course;
            })
            ->sortByDesc(fn ($c) => [$c->total_revenue, $c->enrollments_count])
            ->take(5)
            ->values();

        return view('admin.dashboard.index', compact(
            'grossRevenue',
            'netRevenue',
            'totalUsers',
            'studentCount',
            'instructorCount',
            'pendingCoursesCount',
            'pendingPayoutsCount',
            'actionRequiredCount',
            'months',
            'grossChartData',
            'netChartData',
            'categoryStats',
            'pendingCourses',
            'topCourses'
        ));
    }
}
