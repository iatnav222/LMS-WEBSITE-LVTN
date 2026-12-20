<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseReview;

class ReviewController extends Controller
{
    use HasThemedViews;

    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    /**
     * SCR-INS-05: Danh sách đánh giá & nhận xét từ học viên
     */
    public function index(Request $request)
    {
        $instructor = $this->getInstructor();
        $instructorCourses = Course::where('instructor_id', $instructor->id)->get();
        $courseIds = $instructorCourses->pluck('id')->toArray();

        $query = CourseReview::with(['user', 'course'])
            ->whereIn('course_id', $courseIds);

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by rating
        if ($request->filled('rating')) {
            if ($request->rating == '5') {
                $query->where('rating', 5);
            } elseif ($request->rating == '4') {
                $query->where('rating', 4);
            } elseif ($request->rating == 'low') {
                $query->whereIn('rating', [1, 2, 3]);
            }
        }

        $reviews = $query->latest('created_at')->paginate(10)->withQueryString();

        // Overall stats
        $totalReviews = CourseReview::whereIn('course_id', $courseIds)->count();
        $avgRating = round((float) CourseReview::whereIn('course_id', $courseIds)->avg('rating'), 1);

        return $this->themeView('reviews.index', compact(
            'instructor',
            'instructorCourses',
            'reviews',
            'totalReviews',
            'avgRating'
        ));
    }

    /**
     * Giảng viên phản hồi nhận xét của học viên
     */
    public function reply(Request $request, CourseReview $review)
    {
        $instructor = $this->getInstructor();

        // Đảm bảo review thuộc khóa học của giảng viên này
        if ($review->course->instructor_id !== $instructor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'instructor_reply' => 'required|string|max:1000',
        ]);

        $review->update([
            'instructor_reply' => $validated['instructor_reply'],
        ]);

        return back()->with('success', 'Đã đăng phản hồi cho nhận xét của học viên thành công!');
    }
}
