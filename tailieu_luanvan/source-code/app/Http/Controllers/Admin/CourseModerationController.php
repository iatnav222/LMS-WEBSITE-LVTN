<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseModerationController extends Controller
{
    /**
     * SCR-ADM-02A: Danh sách Khóa học cần kiểm duyệt & quản lý trạng thái
     */
    public function index(Request $request)
    {
        $counts = [
            'all' => Course::count(),
            'pending' => Course::where('status', 'pending')->count(),
            'published' => Course::where('status', 'published')->count(),
            'rejected' => Course::where('status', 'rejected')->count(),
            'draft' => Course::where('status', 'draft')->count(),
        ];

        // Mặc định hiển thị tab Chờ duyệt nếu có khóa đang chờ, ngược lại hiển thị Tất cả
        $status = $request->query('status');
        if ($status === null) {
            $status = $counts['pending'] > 0 ? 'pending' : 'all';
        }

        $search = trim((string) $request->query('search', ''));
        $categoryId = $request->query('category_id');

        $query = Course::with(['instructor', 'category'])
            ->withCount(['chapters', 'lessons', 'enrollments']);

        if (in_array($status, ['pending', 'published', 'rejected', 'draft'])) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhereHas('instructor', function ($iq) use ($search) {
                      $iq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::orderBy('order', 'asc')->get();

        return view('admin.courses.index', compact(
            'courses',
            'counts',
            'status',
            'search',
            'categoryId',
            'categories'
        ));
    }

    /**
     * SCR-ADM-02B: Màn hình Chi tiết Thẩm định & Ra quyết định Xuất bản
     */
    public function show(Course $course)
    {
        $course->load([
            'instructor.instructorProfile',
            'category',
            'chapters' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons.video',
            'chapters.lessons.article',
            'chapters.lessons.quiz.questions',
        ]);

        $totalLessons = $course->chapters->sum(fn ($ch) => $ch->lessons->count());
        $totalDurationSeconds = $course->chapters->sum(function ($ch) {
            return $ch->lessons->sum(fn ($l) => $l->video?->duration_seconds ?? 0);
        });

        return view('admin.courses.show', compact('course', 'totalLessons', 'totalDurationSeconds'));
    }

    /**
     * Xem trước toàn bộ phòng học để Admin thẩm định nội dung Video / Bài đọc / Quiz
     */
    public function preview(Course $course, Request $request)
    {
        $course->load([
            'category',
            'instructor.instructorProfile',
            'chapters' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons.video',
            'chapters.lessons.article',
            'chapters.lessons.quiz.questions.answers',
        ]);

        $allLessons = collect();
        foreach ($course->chapters as $chapter) {
            foreach ($chapter->lessons as $lesson) {
                $allLessons->push($lesson);
            }
        }

        $lessonId = $request->query('lesson');
        $currentLesson = $allLessons->firstWhere('id', (int) $lessonId) ?? $allLessons->first();

        $currentIndex = $allLessons->search(function ($item) use ($currentLesson) {
            return $item && $currentLesson && $item->id === $currentLesson->id;
        });

        $prevLesson = ($currentIndex !== false && $currentIndex > 0) ? $allLessons->get($currentIndex - 1) : null;
        $nextLesson = ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) ? $allLessons->get($currentIndex + 1) : null;

        return view('courses.learn', [
            'course' => $course,
            'currentLesson' => $currentLesson,
            'allLessons' => $allLessons,
            'prevLesson' => $prevLesson,
            'nextLesson' => $nextLesson,
            'isPreviewMode' => true,
            'previewRole' => 'admin',
            'previewRouteName' => 'admin.courses.preview',
            'exitPreviewUrl' => route('admin.courses.show', $course->id),
            'exitPreviewLabel' => 'Quay lại Thẩm định',
            'previewBannerTitle' => 'Chế độ Kiểm duyệt Nội dung dành cho Admin',
            'previewBannerDesc' => 'Kiểm tra chất lượng Video, Bài đọc và Đề thi Quiz trước khi ra quyết định phê duyệt.',
        ]);
    }

    /**
     * Phê duyệt xuất bản khóa học (pending/rejected/draft -> published)
     */
    public function approve(Course $course)
    {
        $course->update([
            'status' => 'published',
            'rejection_reason' => null,
        ]);

        return redirect()->route('admin.courses.show', $course->id)
            ->with('success', "Đã phê duyệt và xuất bản khóa học \"{$course->title}\" thành công!");
    }

    /**
     * Từ chối xuất bản khóa học & gửi lý do cho Giảng viên
     */
    public function reject(Request $request, Course $course)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|min:10|max:1000',
        ], [
            'rejection_reason.required' => 'Vui lòng nhập lý do từ chối để Giảng viên biết cần chỉnh sửa nội dung nào.',
            'rejection_reason.min' => 'Lý do từ chối cần chi tiết hơn (tối thiểu 10 ký tự).',
        ]);

        $course->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
        ]);

        return redirect()->route('admin.courses.show', $course->id)
            ->with('success', "Đã từ chối khóa học \"{$course->title}\" và gửi phản hồi cho Giảng viên.");
    }
}
