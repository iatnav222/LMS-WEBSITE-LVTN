<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * SCR-STU-01: Trang chủ (Homepage / Storefront)
     */
    public function index()
    {
        $categories = Category::whereNull('parent_id')
            ->with(['children'])
            ->withCount(['courses' => fn ($q) => $q->where('status', 'published')])
            ->orderBy('order', 'asc')
            ->get()
            ->map(function ($cat) {
                $childIds = $cat->children->pluck('id');
                $childCourses = $childIds->isNotEmpty()
                    ? Course::whereIn('category_id', $childIds)->where('status', 'published')->count()
                    : 0;
                $cat->total_published_courses = $cat->courses_count + $childCourses;
                return $cat;
            });

        $featuredCourses = Course::with(['instructor', 'category'])
            ->withCount(['enrollments', 'reviews', 'lessons'])
            ->withAvg('reviews', 'rating')
            ->where('status', 'published')
            ->orderByDesc('enrollments_count')
            ->latest()
            ->take(8)
            ->get();

        $stats = [
            'courses' => Course::where('status', 'published')->count(),
            'students' => User::where('role', 'student')->count(),
            'instructors' => User::where('role', 'instructor')->count(),
        ];

        return view('student.home', compact('categories', 'featuredCourses', 'stats'));
    }

    /**
     * SCR-STU-02: Khám phá & Bộ lọc Khóa học (Course Catalog)
     */
    public function catalog(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = $request->query('category');
        $level = $request->query('level', 'all');
        $priceType = $request->query('price', 'all');
        $sort = $request->query('sort', 'latest');

        $query = Course::with(['instructor', 'category'])
            ->withCount(['enrollments', 'reviews', 'lessons'])
            ->withAvg('reviews', 'rating')
            ->where('status', 'published');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('summary', 'like', "%{$search}%")
                  ->orWhereHas('instructor', fn ($iq) => $iq->where('name', 'like', "%{$search}%"));
            });
        }

        $activeCategory = null;
        if ($categorySlug) {
            $activeCategory = Category::with('children')->where('slug', $categorySlug)->first();
            if ($activeCategory) {
                $catIds = $activeCategory->children->pluck('id')->push($activeCategory->id);
                $query->whereIn('category_id', $catIds);
            }
        }

        if (in_array($level, ['beginner', 'intermediate', 'advanced'])) {
            $query->where('level', $level);
        }

        if ($priceType === 'free') {
            $query->where('price', '=', 0);
        } elseif ($priceType === 'paid') {
            $query->where('price', '>', 0);
        }

        match ($sort) {
            'popular' => $query->orderByDesc('enrollments_count'),
            'price_asc' => $query->orderBy('price', 'asc'),
            'price_desc' => $query->orderBy('price', 'desc'),
            default => $query->latest(),
        };

        $courses = $query->paginate(9)->withQueryString();
        $categories = Category::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->orderBy('order', 'asc')])
            ->orderBy('order', 'asc')
            ->get();

        return view('student.catalog', compact(
            'courses',
            'categories',
            'activeCategory',
            'search',
            'categorySlug',
            'level',
            'priceType',
            'sort'
        ));
    }

    /**
     * SCR-STU-03: Chi tiết Khóa học (Course Landing Page)
     */
    public function show(string $slug)
    {
        $course = Course::with([
            'instructor.instructorProfile',
            'category',
            'chapters' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons.video',
            'chapters.lessons.article',
            'chapters.lessons.quiz',
            'reviews.user',
        ])
        ->withCount(['enrollments', 'reviews'])
        ->withAvg('reviews', 'rating')
        ->where('slug', $slug)
        ->firstOrFail();

        // Chỉ khóa học đã xuất bản mới hiện công khai (trừ Admin hoặc Giảng viên sở hữu)
        $user = auth()->user();
        if ($course->status !== 'published' && (!$user || (!$user->isAdmin() && $user->id !== $course->instructor_id))) {
            abort(404);
        }

        $totalLessons = $course->chapters->sum(fn ($ch) => $ch->lessons->count());
        $totalDurationSeconds = $course->chapters->sum(fn ($ch) => $ch->lessons->sum(fn ($l) => $l->video?->duration_seconds ?? 0));

        $isEnrolled = $user
            ? Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists()
            : false;

        $inCart = in_array($course->id, session('cart', []));
        $avgRating = round((float) ($course->reviews_avg_rating ?? 0), 1);

        return view('student.course_detail', compact(
            'course',
            'totalLessons',
            'totalDurationSeconds',
            'isEnrolled',
            'inCart',
            'avgRating'
        ));
    }
}
