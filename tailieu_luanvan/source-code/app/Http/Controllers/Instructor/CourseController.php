<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Course;
use App\Models\Category;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\LessonVideo;
use App\Models\LessonArticle;
use App\Models\Quiz;

class CourseController extends Controller
{
    use HasThemedViews;

    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    /**
     * Danh sách khóa học (Có lọc theo trạng thái & tìm kiếm)
     */
    public function index(Request $request)
    {
        $instructor = $this->getInstructor();
        $status = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $counts = [
            'all' => Course::where('instructor_id', $instructor->id)->count(),
            'published' => Course::where('instructor_id', $instructor->id)->where('status', 'published')->count(),
            'pending' => Course::where('instructor_id', $instructor->id)->where('status', 'pending')->count(),
            'draft' => Course::where('instructor_id', $instructor->id)->where('status', 'draft')->count(),
            'rejected' => Course::where('instructor_id', $instructor->id)->where('status', 'rejected')->count(),
        ];

        $query = Course::with(['category', 'enrollments'])
            ->withCount(['chapters', 'lessons'])
            ->where('instructor_id', $instructor->id);

        if (in_array($status, ['published', 'pending', 'draft', 'rejected'])) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where('title', 'like', "%{$search}%");
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        return $this->themeView('courses.index', compact('courses', 'counts', 'status', 'search'));
    }

    /**
     * SCR-INS-02: Form tạo khóa học mới
     */
    public function create()
    {
        $categories = Category::orderBy('order', 'asc')->get();
        return $this->themeView('courses.create', compact('categories'));
    }

    /**
     * Lưu khóa học mới
     */
    public function store(Request $request)
    {
        $instructor = $this->getInstructor();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:courses,slug',
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|in:all,beginner,intermediate,advanced',
            'summary' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'original_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'thumbnail' => 'nullable|string|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'promo_video_url' => 'nullable|string|max:255',
        ]);

        // Xử lý upload ảnh trực tiếp từ máy tính
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('courses', 'public');
            $validated['thumbnail'] = '/storage/' . $path;
        }

        // Nếu không có ảnh nào, dùng ảnh nền mặc định
        if (empty($validated['thumbnail'])) {
            $validated['thumbnail'] = 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=600';
        }

        unset($validated['thumbnail_file']);

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . rand(100, 999);
        }

        $validated['instructor_id'] = $instructor->id;
        $validated['status'] = 'draft';

        $course = Course::create($validated);

        return redirect()->route('instructor.courses.curriculum', $course->id)
            ->with('success', 'Đã khởi tạo khóa học thành công! Hãy bắt đầu thiết kế giáo trình bài học.');
    }

    /**
     * SCR-INS-02: Chỉnh sửa thông tin & định giá
     */
    public function edit(Course $course)
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403);
        }

        $categories = Category::orderBy('order', 'asc')->get();
        return $this->themeView('courses.edit', compact('course', 'categories'));
    }

    /**
     * Cập nhật thông tin khóa học
     */
    public function update(Request $request, Course $course)
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:courses,slug,' . $course->id,
            'category_id' => 'required|exists:categories,id',
            'level' => 'required|in:all,beginner,intermediate,advanced',
            'summary' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'original_price' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
            'thumbnail' => 'nullable|string|max:500',
            'thumbnail_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'promo_video_url' => 'nullable|string|max:255',
        ]);

        // Xử lý upload ảnh trực tiếp từ máy tính
        if ($request->hasFile('thumbnail_file')) {
            $path = $request->file('thumbnail_file')->store('courses', 'public');
            $validated['thumbnail'] = '/storage/' . $path;
        }

        unset($validated['thumbnail_file']);

        $course->update($validated);

        return back()->with('success', 'Đã cập nhật thông tin và định giá khóa học thành công.');
    }

    /**
     * SCR-INS-03: Trình soạn thảo Giáo trình Đa khối & Đề thi (EduMaster Studio)
     */
    public function curriculum(Course $course)
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403);
        }

        $course->load([
            'chapters' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons' => fn ($q) => $q->orderBy('order', 'asc'),
            'chapters.lessons.video',
            'chapters.lessons.article',
            'chapters.lessons.quiz.questions.answers',
        ]);

        $studioChapters = $course->chapters->map(function ($chapter) {
            return [
                'id' => $chapter->id,
                'title' => $chapter->title,
                'order' => $chapter->order,
                'collapsed' => false,
                'lessons' => $chapter->lessons->map(fn ($lesson) => LessonController::formatLessonForStudio($lesson))->values()->all(),
            ];
        })->values()->all();

        return $this->themeView('courses.curriculum', compact('course', 'studioChapters'));
    }

    /**
     * Chế độ Xem trước như Học viên (Preview as Student - Tính năng chuẩn Udemy)
     * Cho phép Giảng viên kiểm tra trải nghiệm phòng học thực tế trước khi xuất bản.
     */
    public function previewAsStudent(Course $course, Request $request)
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id && !$instructor->isAdmin()) {
            abort(403, 'Bạn không có quyền xem trước khóa học này.');
        }

        $course->load([
            'category',
            'instructor.instructorProfile',
            'chapters' => function ($q) {
                $q->orderBy('order', 'asc');
            },
            'chapters.lessons' => function ($q) {
                $q->orderBy('order', 'asc');
            },
            'chapters.lessons.video',
            'chapters.lessons.article',
            'chapters.lessons.quiz.questions.answers',
        ]);

        // Danh sách phẳng tất cả bài học trong khóa để tính chuyển bài trước / sau
        $allLessons = collect();
        foreach ($course->chapters as $chapter) {
            foreach ($chapter->lessons as $lesson) {
                $allLessons->push($lesson);
            }
        }

        // Chọn bài học hiện tại: qua ?lesson={id} hoặc mặc định lấy bài đầu tiên
        $lessonId = $request->query('lesson');
        $currentLesson = $allLessons->firstWhere('id', (int) $lessonId) ?? $allLessons->first();

        // Xác định bài trước và bài tiếp theo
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
        ]);
    }

    /**
     * Gửi yêu cầu phê duyệt khóa học (Submit for Review)
     */
    public function submitForReview(Course $course)
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403);
        }

        // Kiểm tra điều kiện tối thiểu: Khóa học phải có ít nhất 1 chương và 1 bài học
        $lessonsCount = Lesson::whereHas('chapter', function ($q) use ($course) {
            $q->where('course_id', $course->id);
        })->count();

        if ($lessonsCount === 0) {
            return back()->with('error', 'Khóa học chưa có bài học nào. Bạn cần thêm ít nhất 1 bài học trước khi gửi phê duyệt!');
        }

        $course->update([
            'status' => 'pending',
            'rejection_reason' => null,
        ]);

        return back()->with('success', 'Khóa học đã được gửi tới Ban quản trị kiểm duyệt thành công!');
    }

    /**
     * Xóa khóa học (nếu ở trạng thái nháp)
     */
    public function destroy(Course $course)
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403);
        }

        if ($course->status === 'published' && $course->enrollments()->count() > 0) {
            return back()->with('error', 'Không thể xóa khóa học đã có học viên ghi danh.');
        }

        $course->delete();
        return redirect()->route('instructor.courses.index')->with('success', 'Đã xóa khóa học thành công.');
    }
}
