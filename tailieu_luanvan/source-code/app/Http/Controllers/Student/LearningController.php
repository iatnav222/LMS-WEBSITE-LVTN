<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\CourseReview;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonNote;
use App\Models\LessonProgress;
use App\Models\Quiz;
use App\Models\QuizSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LearningController extends Controller
{
    /**
     * SCR-STU-06: Bảng điều khiển Học tập (Khóa học của tôi)
     */
    public function myLearning(Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để xem khóa học của bạn.');
        }

        $user = auth()->user();
        $tab = $request->query('tab', 'all');

        $enrollments = Enrollment::with([
            'course.instructor',
            'course.category',
            'course.lessons',
        ])
        ->where('user_id', $user->id)
        ->latest('enrolled_at')
        ->get();

        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->toArray();

        $certificatesMap = Certificate::where('user_id', $user->id)
            ->get()
            ->keyBy('course_id');

        $items = $enrollments->map(function ($enr) use ($completedLessonIds, $certificatesMap) {
            $course = $enr->course;
            $lessonIds = $course ? $course->lessons->pluck('id')->toArray() : [];
            $total = count($lessonIds);
            $done = $total > 0 ? count(array_intersect($lessonIds, $completedLessonIds)) : 0;
            $percent = $total > 0 ? (int) round(($done / $total) * 100) : 0;

            return (object) [
                'enrollment' => $enr,
                'course' => $course,
                'total_lessons' => $total,
                'completed_lessons' => $done,
                'percent' => $percent,
                'is_completed' => $percent >= 100 || $enr->completed_at !== null,
                'certificate' => $course ? ($certificatesMap[$course->id] ?? null) : null,
            ];
        })->filter(fn ($i) => $i->course !== null)->values();

        $totalEnrolled = $items->count();
        $completedCount = $items->where('is_completed', true)->count();
        $inProgressCount = $totalEnrolled - $completedCount;

        if ($tab === 'in_progress') {
            $filteredItems = $items->where('is_completed', false)->values();
        } elseif ($tab === 'completed') {
            $filteredItems = $items->where('is_completed', true)->values();
        } else {
            $filteredItems = $items;
        }

        return view('student.my_learning', compact(
            'filteredItems',
            'tab',
            'totalEnrolled',
            'completedCount',
            'inProgressCount'
        ));
    }

    /**
     * SCR-STU-07 & SCR-STU-08: Phòng học Trực tuyến (Core Learning Player + Quiz)
     */
    public function watch(Course $course, Request $request)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để vào phòng học.');
        }

        $user = auth()->user();
        $enrollment = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();

        if (!$enrollment && !$user->isAdmin() && $course->instructor_id !== $user->id) {
            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'Bạn cần ghi danh khóa học này trước khi vào phòng học.');
        }

        $course->load([
            'instructor.instructorProfile',
            'category',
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

        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $allLessons->pluck('id'))
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->toArray();

        $lessonId = $request->query('lesson');
        if ($lessonId) {
            $currentLesson = $allLessons->firstWhere('id', (int) $lessonId) ?? $allLessons->first();
        } else {
            // Mặc định mở bài đầu tiên chưa hoàn thành, hoặc bài đầu tiên nếu đã xong hết
            $currentLesson = $allLessons->first(fn ($l) => !in_array($l->id, $completedLessonIds)) ?? $allLessons->first();
        }

        $currentIndex = $currentLesson
            ? $allLessons->search(fn ($l) => $l->id === $currentLesson->id)
            : false;

        $prevLesson = ($currentIndex !== false && $currentIndex > 0) ? $allLessons->get($currentIndex - 1) : null;
        $nextLesson = ($currentIndex !== false && $currentIndex < $allLessons->count() - 1) ? $allLessons->get($currentIndex + 1) : null;

        $totalLessons = $allLessons->count();
        $completedCount = count($completedLessonIds);
        $progressPercent = $totalLessons > 0 ? (int) round(($completedCount / $totalLessons) * 100) : 0;

        $notes = $currentLesson
            ? LessonNote::where('user_id', $user->id)->where('lesson_id', $currentLesson->id)->latest()->get()
            : collect();

        $userReview = CourseReview::where('user_id', $user->id)->where('course_id', $course->id)->first();
        $certificate = Certificate::where('user_id', $user->id)->where('course_id', $course->id)->first();

        $quizSubmissions = ($currentLesson && $currentLesson->type === 'quiz' && $currentLesson->quiz)
            ? QuizSubmission::where('user_id', $user->id)->where('quiz_id', $currentLesson->quiz->id)->latest()->take(5)->get()
            : collect();

        return view('student.learn', compact(
            'course',
            'currentLesson',
            'allLessons',
            'prevLesson',
            'nextLesson',
            'completedLessonIds',
            'totalLessons',
            'completedCount',
            'progressPercent',
            'notes',
            'userReview',
            'certificate',
            'quizSubmissions'
        ));
    }

    /**
     * Đánh dấu hoàn thành / chưa hoàn thành bài học -> Tự động cấp Chứng chỉ khi đạt 100%
     */
    public function toggleComplete(Course $course, Lesson $lesson)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $progress = LessonProgress::firstOrNew([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);

        $progress->is_completed = !$progress->is_completed;
        $progress->save();

        $cert = $this->checkAndIssueCertificate($user, $course);

        if ($cert && $progress->is_completed) {
            return back()->with('success', "Chúc mừng! Bạn đã hoàn thành 100% khóa học và được cấp Chứng chỉ mã {$cert->certificate_code}!");
        }

        return back()->with('success', $progress->is_completed ? 'Đã đánh dấu hoàn thành bài học!' : 'Đã hủy trạng thái hoàn thành bài học.');
    }

    /**
     * Lưu ghi chú cá nhân cho bài học (lesson_notes) — hỗ trợ cả AJAX JSON (không reload video) và Form chuẩn
     */
    public function storeNote(Request $request, Course $course, Lesson $lesson)
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Vui lòng đăng nhập.'], 401);
            }
            return redirect()->route('login');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:1000',
            'timestamp_second' => 'nullable|integer|min:0|max:86400',
            'timestamp_minute' => 'nullable|integer|min:0|max:999',
            'timestamp_second_part' => 'nullable|integer|min:0|max:59',
        ], [
            'content.required' => 'Vui lòng nhập nội dung ghi chú.',
        ]);

        if (isset($validated['timestamp_second'])) {
            $seconds = (int) $validated['timestamp_second'];
        } else {
            $seconds = ((int) ($validated['timestamp_minute'] ?? 0)) * 60 + ((int) ($validated['timestamp_second_part'] ?? 0));
        }

        $note = LessonNote::create([
            'user_id' => auth()->id(),
            'lesson_id' => $lesson->id,
            'timestamp_second' => $seconds,
            'content' => $validated['content'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'note' => [
                    'id' => $note->id,
                    'timestamp_second' => (int) $note->timestamp_second,
                    'formatted_time' => $note->timestamp_second >= 3600
                        ? gmdate('H:i:s', $note->timestamp_second)
                        : gmdate('i:s', $note->timestamp_second),
                    'content' => $note->content,
                    'delete_url' => route('student.notes.destroy', $note->id),
                ],
            ], 201);
        }

        return back()->with('success', 'Đã lưu ghi chú bài học.');
    }

    /**
     * Xóa ghi chú cá nhân
     */
    public function destroyNote(Request $request, LessonNote $note)
    {
        if (!auth()->check() || $note->user_id !== auth()->id()) {
            abort(403);
        }

        $note->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Đã xóa ghi chú.');
    }

    /**
     * Gửi hoặc cập nhật Đánh giá sao khóa học (course_reviews)
     */
    public function storeReview(Request $request, Course $course)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        if (!Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->exists() && !$user->isAdmin()) {
            return back()->with('error', 'Chỉ học viên đã ghi danh mới có thể đánh giá khóa học.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        CourseReview::updateOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'] ?? null,
            ]
        );

        return back()->with('success', 'Cảm ơn bạn đã gửi đánh giá khóa học!');
    }

    /**
     * SCR-STU-08: Nộp bài & Chấm điểm Trắc nghiệm Tự động (Quiz Assessment)
     */
    public function submitQuiz(Request $request, Course $course, Quiz $quiz)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $quiz->load('questions.answers', 'lesson');

        $submittedAnswers = $request->input('answers', []);
        $totalQuestions = $quiz->questions->count();
        $correctCount = 0;
        $details = [];

        foreach ($quiz->questions as $question) {
            $chosenId = isset($submittedAnswers[$question->id]) ? (int) $submittedAnswers[$question->id] : null;
            $correctAnswer = $question->answers->firstWhere('is_correct', true);
            $isRight = $correctAnswer && $chosenId === $correctAnswer->id;

            if ($isRight) {
                $correctCount++;
            }

            $details[$question->id] = [
                'chosen_id' => $chosenId,
                'correct_id' => $correctAnswer?->id,
                'is_right' => $isRight,
            ];
        }

        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 100;
        $isPassed = $score >= (int) $quiz->pass_percentage;

        QuizSubmission::create([
            'user_id' => $user->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'is_passed' => $isPassed,
        ]);

        $cert = null;
        if ($isPassed && $quiz->lesson) {
            LessonProgress::updateOrCreate(
                ['user_id' => $user->id, 'lesson_id' => $quiz->lesson->id],
                ['is_completed' => true]
            );
            $cert = $this->checkAndIssueCertificate($user, $course);
        }

        $msg = $isPassed
            ? "Xuất sắc! Bạn đạt {$score}% ({$correctCount}/{$totalQuestions} câu đúng) và đã vượt qua bài kiểm tra."
            : "Bạn đạt {$score}% ({$correctCount}/{$totalQuestions} câu đúng). Cần đạt tối thiểu {$quiz->pass_percentage}% để qua bài.";

        if ($cert) {
            $msg .= " Chúc mừng bạn đã nhận Chứng chỉ mã {$cert->certificate_code}!";
        }

        return redirect()
            ->route('student.learn', [$course->id, 'lesson' => $quiz->lesson_id])
            ->with($isPassed ? 'success' : 'error', $msg)
            ->with('quiz_result', [
                'quiz_id' => $quiz->id,
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $totalQuestions,
                'is_passed' => $isPassed,
                'details' => $details,
            ]);
    }

    /**
     * Kiểm tra điều kiện hoàn thành 100% bài học -> Tự động cấp Chứng chỉ điện tử
     */
    protected function checkAndIssueCertificate(User $user, Course $course): ?Certificate
    {
        $lessonIds = $course->lessons()->pluck('lessons.id')->toArray();
        if (empty($lessonIds)) {
            return null;
        }

        $completedCount = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->count();

        if ($completedCount < count($lessonIds)) {
            return null;
        }

        Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->whereNull('completed_at')
            ->update(['completed_at' => now()]);

        $existing = Certificate::where('user_id', $user->id)->where('course_id', $course->id)->first();
        if ($existing) {
            return $existing;
        }

        return Certificate::create([
            'certificate_code' => 'CERT-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'user_id' => $user->id,
            'course_id' => $course->id,
            'pdf_path' => null,
            'issued_at' => now(),
        ]);
    }
}
