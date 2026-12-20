<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Course;
use App\Models\Chapter;
use App\Models\Lesson;
use App\Models\LessonVideo;
use App\Models\LessonArticle;
use App\Models\Quiz;

class LessonController extends Controller
{
    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    protected function authorizeCourse(Course $course): void
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403, 'Bạn không có quyền chỉnh sửa bài học này.');
        }
        if ($course->status === 'pending') {
            abort(403, 'Khóa học đang chờ duyệt nên không thể chỉnh sửa.');
        }
    }

    public function store(Request $request, Chapter $chapter)
    {
        $this->authorizeCourse($chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:video,article,quiz',
            'is_free_preview' => 'nullable|boolean',
            'video_url' => 'nullable|string|max:500',
            'duration_seconds' => 'nullable|integer|min:0',
            'content' => 'nullable|string',
        ]);

        $maxOrder = $chapter->lessons()->max('order') ?? 0;

        $lesson = $chapter->lessons()->create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'order' => $maxOrder + 1,
            'is_free_preview' => $request->boolean('is_free_preview'),
        ]);

        if ($lesson->type === 'video') {
            $videoUrl = $validated['video_url'] ?? '';
            LessonVideo::create([
                'lesson_id' => $lesson->id,
                'video_url' => $videoUrl ?: 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/BigBuckBunny.mp4',
                'duration_seconds' => $validated['duration_seconds'] ?? 600,
            ]);
            LessonArticle::create([
                'lesson_id' => $lesson->id,
                'content' => json_encode([
                    'studio_version' => 1,
                    'duration_minutes' => max(1, (int) round(($validated['duration_seconds'] ?? 600) / 60)),
                    'blocks' => [
                        ['id' => 'b_' . $lesson->id . '_1', 'type' => 'video', 'url' => $videoUrl, 'caption' => $lesson->title],
                        ['id' => 'b_' . $lesson->id . '_2', 'type' => 'text', 'text' => ''],
                    ],
                    'resources' => [],
                ], JSON_UNESCAPED_UNICODE),
            ]);
        } elseif ($lesson->type === 'article') {
            $studioContent = $validated['content'] ?? json_encode([
                'studio_version' => 1,
                'duration_minutes' => 10,
                'blocks' => [
                    ['id' => 'b_' . $lesson->id . '_1', 'type' => 'text', 'text' => ''],
                ],
                'resources' => [],
            ], JSON_UNESCAPED_UNICODE);

            LessonArticle::create([
                'lesson_id' => $lesson->id,
                'content' => $studioContent,
            ]);
        } elseif ($lesson->type === 'quiz') {
            $quiz = Quiz::create([
                'lesson_id' => $lesson->id,
                'pass_percentage' => 80,
                'time_limit_minutes' => 15,
            ]);

            if ($request->expectsJson()) {
                $q = $quiz->questions()->create([
                    'question_text' => 'Nhập nội dung câu hỏi 1...',
                    'explanation' => '',
                ]);
                foreach (['Đáp án A', 'Đáp án B', 'Đáp án C', 'Đáp án D'] as $i => $opt) {
                    $q->answers()->create([
                        'answer_text' => $opt,
                        'is_correct' => $i === 0,
                    ]);
                }
            }
        }

        if ($request->expectsJson()) {
            $lesson->load(['video', 'article', 'quiz.questions.answers']);
            return response()->json([
                'success' => true,
                'lesson' => self::formatLessonForStudio($lesson),
            ], 201);
        }

        return back()->with('success', 'Đã thêm bài học mới thành công!');
    }

    public function update(Request $request, Lesson $lesson)
    {
        $this->authorizeCourse($lesson->chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'is_free_preview' => 'nullable|boolean',
            'video_url' => 'nullable|string|max:500',
            'duration_seconds' => 'nullable|integer|min:0',
            'content' => 'nullable|string',
        ]);

        $lesson->update([
            'title' => $validated['title'],
            'is_free_preview' => $request->has('is_free_preview') ? $request->boolean('is_free_preview') : $lesson->is_free_preview,
        ]);

        if ($lesson->type === 'video' && $lesson->video) {
            $lesson->video->update([
                'video_url' => $validated['video_url'] ?? $lesson->video->video_url,
                'duration_seconds' => $validated['duration_seconds'] ?? $lesson->video->duration_seconds,
            ]);
        } elseif ($lesson->type === 'article' && $lesson->article) {
            $lesson->article->update([
                'content' => $validated['content'] ?? $lesson->article->content,
            ]);
        }

        return back()->with('success', 'Đã cập nhật nội dung bài học thành công!');
    }

    /**
     * Lưu toàn bộ nội dung bài học từ EduMaster Lesson Studio (Bài giảng đa khối + Tài liệu OR Đề thi Quiz chính thức).
     */
    public function saveStudio(Request $request, Lesson $lesson)
    {
        $this->authorizeCourse($lesson->chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'duration' => 'nullable|integer|min:1|max:600',
            'freePreview' => 'nullable|boolean',
            'kind' => 'required|in:content,exam',
            'blocks' => 'nullable|array',
            'resources' => 'nullable|array',
            'exam' => 'nullable|array',
            'exam.passPercentage' => 'nullable|integer|min:1|max:100',
            'exam.timeLimit' => 'nullable|integer|min:1|max:300',
            'exam.questions' => 'nullable|array',
        ]);

        $durationMinutes = max(1, (int) ($validated['duration'] ?? 10));

        DB::transaction(function () use ($lesson, $validated, $durationMinutes) {
            if ($validated['kind'] === 'exam' || $lesson->type === 'quiz') {
                $lesson->update([
                    'title' => $validated['title'],
                    'type' => 'quiz',
                    'is_free_preview' => (bool) ($validated['freePreview'] ?? false),
                ]);

                $examData = $validated['exam'] ?? [];
                $quiz = $lesson->quiz()->updateOrCreate(
                    ['lesson_id' => $lesson->id],
                    [
                        'pass_percentage' => max(1, min(100, (int) ($examData['passPercentage'] ?? 80))),
                        'time_limit_minutes' => max(1, (int) ($examData['timeLimit'] ?? $durationMinutes)),
                    ]
                );

                // Đồng bộ lại ngân hàng câu hỏi & đáp án vào 2 bảng quiz_questions + quiz_answers
                $quiz->questions()->delete();
                foreach (($examData['questions'] ?? []) as $qData) {
                    $qText = trim((string) ($qData['question'] ?? ''));
                    if ($qText === '') {
                        continue;
                    }
                    $question = $quiz->questions()->create([
                        'question_text' => $qText,
                        'explanation' => trim((string) ($qData['explanation'] ?? '')) ?: null,
                    ]);

                    $options = is_array($qData['options'] ?? null) ? $qData['options'] : [];
                    $correctIdx = (int) ($qData['correctIndex'] ?? 0);

                    foreach ($options as $oIdx => $optText) {
                        $cleanOpt = trim((string) $optText);
                        if ($cleanOpt === '') {
                            continue;
                        }
                        $question->answers()->create([
                            'answer_text' => $cleanOpt,
                            'is_correct' => ($oIdx === $correctIdx),
                        ]);
                    }
                }
            } else {
                $blocks = array_values($validated['blocks'] ?? []);
                foreach ($blocks as &$blk) {
                    if (($blk['type'] ?? '') === 'text' && isset($blk['text'])) {
                        $blk['text'] = Lesson::sanitizeRichText((string) $blk['text']);
                    }
                }
                unset($blk);
                $resources = array_values($validated['resources'] ?? []);

                // Tìm khối Video đầu tiên có URL để đồng bộ bảng lesson_videos (giữ chuẩn tính thời lượng khóa học)
                $firstVideoUrl = null;
                foreach ($blocks as $blk) {
                    if (($blk['type'] ?? '') === 'video' && !empty(trim((string) ($blk['url'] ?? '')))) {
                        $firstVideoUrl = trim((string) $blk['url']);
                        break;
                    }
                }

                $lessonType = $firstVideoUrl ? 'video' : 'article';

                $lesson->update([
                    'title' => $validated['title'],
                    'type' => $lessonType,
                    'is_free_preview' => (bool) ($validated['freePreview'] ?? false),
                ]);

                // Lưu cấu trúc JSON đa khối + tài liệu đính kèm vào lesson_articles.content (không cần thêm bảng CSDL)
                LessonArticle::updateOrCreate(
                    ['lesson_id' => $lesson->id],
                    [
                        'content' => json_encode([
                            'studio_version' => 1,
                            'duration_minutes' => $durationMinutes,
                            'blocks' => $blocks,
                            'resources' => $resources,
                        ], JSON_UNESCAPED_UNICODE),
                    ]
                );

                // Đồng bộ bảng lesson_videos
                if ($firstVideoUrl) {
                    LessonVideo::updateOrCreate(
                        ['lesson_id' => $lesson->id],
                        [
                            'video_url' => mb_substr($firstVideoUrl, 0, 255),
                            'duration_seconds' => $durationMinutes * 60,
                        ]
                    );
                } else {
                    LessonVideo::where('lesson_id', $lesson->id)->delete();
                }
            }
        });

        $lesson->refresh()->load(['video', 'article', 'quiz.questions.answers']);

        return response()->json([
            'success' => true,
            'message' => 'Đã lưu bài học thành công!',
            'lesson' => self::formatLessonForStudio($lesson),
        ]);
    }

    /**
     * Upload ảnh minh họa hoặc tài liệu đính kèm bài học thật lên storage/app/public.
     */
    public function uploadAsset(Request $request)
    {
        $this->getInstructor();

        $category = $request->input('category', 'resource');

        if ($category === 'image') {
            $request->validate([
                'file' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            ], [
                'file.image' => 'Vui lòng chọn đúng định dạng hình ảnh (JPG, PNG, WEBP, GIF).',
                'file.max' => 'Ảnh minh họa không được vượt quá 5MB.',
            ]);

            $file = $request->file('file');
            $path = $file->store('lesson-images', 'public');

            return response()->json([
                'success' => true,
                'url' => '/storage/' . $path,
                'title' => $file->getClientOriginalName(),
                'ext' => strtolower($file->getClientOriginalExtension() ?: 'png'),
                'size' => self::formatBytes($file->getSize()),
            ]);
        }

        $request->validate([
            'file' => 'required|file|mimes:pdf,zip,rar,ppt,pptx,doc,docx,xls,xlsx,txt,sql,csv,png,jpg,jpeg|max:20480',
        ], [
            'file.mimes' => 'Định dạng tài liệu không được hỗ trợ (chỉ hỗ trợ PDF, ZIP, RAR, Office, TXT, SQL, CSV, Ảnh).',
            'file.max' => 'Dung lượng file tài liệu tối đa là 20MB.',
        ]);

        $file = $request->file('file');
        $path = $file->store('lesson-resources', 'public');

        return response()->json([
            'success' => true,
            'url' => '/storage/' . $path,
            'title' => $file->getClientOriginalName(),
            'ext' => strtolower($file->getClientOriginalExtension() ?: 'file'),
            'size' => self::formatBytes($file->getSize()),
        ]);
    }

    public function togglePreview(Lesson $lesson)
    {
        $this->authorizeCourse($lesson->chapter->course);

        $lesson->update([
            'is_free_preview' => !$lesson->is_free_preview,
        ]);

        return back()->with('success', 'Đã thay đổi trạng thái học thử miễn phí!');
    }

    public function destroy(Request $request, Lesson $lesson)
    {
        $this->authorizeCourse($lesson->chapter->course);

        $lesson->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Đã xóa bài học thành công!');
    }

    /**
     * Chuẩn hóa dữ liệu Lesson gửi xuống trình soạn thảo Alpine.js EduMaster Studio.
     */
    public static function formatLessonForStudio(Lesson $lesson): array
    {
        if ($lesson->type === 'quiz') {
            $quiz = $lesson->quiz;
            $questions = [];
            if ($quiz) {
                foreach ($quiz->questions as $q) {
                    $options = [];
                    $correctIndex = 0;
                    foreach ($q->answers->values() as $idx => $ans) {
                        $options[] = $ans->answer_text;
                        if ($ans->is_correct) {
                            $correctIndex = $idx;
                        }
                    }
                    while (count($options) < 2) {
                        $options[] = '';
                    }
                    $questions[] = [
                        'id' => 'q_' . $q->id,
                        'question' => $q->question_text,
                        'options' => $options,
                        'correctIndex' => $correctIndex,
                        'explanation' => (string) ($q->explanation ?? ''),
                    ];
                }
            }

            if (empty($questions)) {
                $questions[] = [
                    'id' => 'q_new_' . $lesson->id,
                    'question' => '',
                    'options' => ['Đáp án A', 'Đáp án B', 'Đáp án C', 'Đáp án D'],
                    'correctIndex' => 0,
                    'explanation' => '',
                ];
            }

            return [
                'id' => $lesson->id,
                'kind' => 'exam',
                'type' => 'quiz',
                'title' => $lesson->title,
                'duration' => (int) ($quiz?->time_limit_minutes ?? 15),
                'freePreview' => (bool) $lesson->is_free_preview,
                'blocks' => [],
                'resources' => [],
                'quizId' => $quiz?->id,
                'exam' => [
                    'passPercentage' => (int) ($quiz?->pass_percentage ?? 80),
                    'timeLimit' => (int) ($quiz?->time_limit_minutes ?? 15),
                    'questions' => $questions,
                ],
            ];
        }

        $payload = $lesson->getStudioPayload();

        return [
            'id' => $lesson->id,
            'kind' => 'content',
            'type' => $lesson->type,
            'title' => $lesson->title,
            'duration' => (int) $payload['duration_minutes'],
            'freePreview' => (bool) $lesson->is_free_preview,
            'blocks' => $payload['blocks'],
            'resources' => $payload['resources'],
            'quizId' => null,
            'exam' => null,
        ];
    }

    protected static function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB'];
        $power = min((int) floor(log($bytes, 1024)), count($units) - 1);
        return round($bytes / (1024 ** $power), 1) . ' ' . $units[$power];
    }
}
