<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\CourseReview;
use App\Models\LessonProgress;
use App\Models\Lesson;

class DashboardController extends Controller
{
    use HasThemedViews;

    /**
     * Get the authenticated instructor (or fallback for thesis demo)
     */
    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    /**
     * SCR-INS-01A: Dashboard Tổng quan KPI & Khóa học
     */
    public function index()
    {
        $instructor = $this->getInstructor();
        $profile = $instructor->instructorProfile;

        // Instructor courses
        $courses = Course::with(['category', 'enrollments'])
            ->where('instructor_id', $instructor->id)
            ->latest()
            ->get();

        $courseIds = $courses->pluck('id')->toArray();

        // 1. KPI Stats
        $walletBalance = $profile->wallet_balance ?? 0.00;
        $totalStudents = Enrollment::whereIn('course_id', $courseIds)->count();
        $totalReviewsCount = CourseReview::whereIn('course_id', $courseIds)->count();
        $avgRating = round((float) CourseReview::whereIn('course_id', $courseIds)->avg('rating'), 1);
        $publishedCoursesCount = $courses->where('status', 'published')->count();
        $rejectedCourses = $courses->where('status', 'rejected')->values();

        // 2. Recent reviews
        $recentReviews = CourseReview::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest('created_at')
            ->take(4)
            ->get();

        // 3. Recent enrollments
        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->whereIn('course_id', $courseIds)
            ->latest('enrolled_at')
            ->take(5)
            ->get();

        return $this->themeView('dashboard.index', compact(
            'instructor',
            'profile',
            'courses',
            'walletBalance',
            'totalStudents',
            'totalReviewsCount',
            'avgRating',
            'publishedCoursesCount',
            'rejectedCourses',
            'recentReviews',
            'recentEnrollments'
        ));
    }

    /**
     * SCR-INS-01B: Quản lý Học viên & Báo cáo Tiến độ (Student Progress)
     */
    public function students(Request $request)
    {
        $instructor = $this->getInstructor();
        $instructorCourses = Course::where('instructor_id', $instructor->id)->get();
        $courseIds = $instructorCourses->pluck('id')->toArray();

        $query = Enrollment::with(['user', 'course.chapters.lessons'])
            ->whereIn('course_id', $courseIds);

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Search by student name or email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter by progress status
        if ($request->filled('status')) {
            if ($request->status === 'completed') {
                $query->whereNotNull('completed_at');
            } elseif ($request->status === 'in_progress') {
                $query->whereNull('completed_at');
            }
        }

        $enrollments = $query->latest('enrolled_at')->paginate(10)->withQueryString();

        // Enhance each enrollment with exact lesson count and completed count
        $enrollments->getCollection()->transform(function ($enrollment) {
            $courseId = $enrollment->course_id;
            $userId = $enrollment->user_id;

            $totalLessons = Lesson::whereHas('chapter', function ($q) use ($courseId) {
                $q->where('course_id', $courseId);
            })->count();

            $completedLessons = LessonProgress::where('user_id', $userId)
                ->where('is_completed', true)
                ->whereHas('lesson.chapter', function ($q) use ($courseId) {
                    $q->where('course_id', $courseId);
                })->count();

            $percentage = $totalLessons > 0 ? min(100, (int) round(($completedLessons / $totalLessons) * 100)) : 0;

            $enrollment->total_lessons = $totalLessons;
            $enrollment->completed_lessons = $completedLessons;
            $enrollment->progress_percentage = $percentage;

            return $enrollment;
        });

        return $this->themeView('dashboard.students', compact(
            'instructor',
            'instructorCourses',
            'enrollments'
        ));
    }
}
