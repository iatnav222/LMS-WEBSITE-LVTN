<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Chapter;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LessonStudioTest extends TestCase
{
    public function test_instructor_can_build_multi_block_lesson_with_resources_and_exam_in_studio(): void
    {
        $instructor = User::where('role', 'instructor')->firstOrFail();
        $student = User::where('role', 'student')->firstOrFail();
        $category = Category::firstOrFail();

        $course = Course::create([
            'instructor_id' => $instructor->id,
            'category_id' => $category->id,
            'title' => 'Khóa học Test EduMaster Studio',
            'slug' => 'khoa-hoc-test-studio-' . uniqid(),
            'summary' => 'Tóm tắt kiểm thử Studio',
            'level' => 'beginner',
            'original_price' => 500000,
            'price' => 299000,
            'status' => 'draft',
        ]);

        try {
            // 1. Truy cập màn hình Soạn Giáo trình Studio
            $this->actingAs($instructor)
                ->get(route('instructor.courses.curriculum', $course->id))
                ->assertOk()
                ->assertSee('Cấu trúc Giáo trình')
                ->assertSee('Xem thử như Học viên');

            // 2. Tạo Chương học qua JSON
            $chRes = $this->actingAs($instructor)
                ->postJson(route('instructor.chapters.store', $course->id), [
                    'title' => 'Chương 1: Kiến trúc Studio',
                ])
                ->assertCreated()
                ->assertJsonPath('success', true);

            $chapterId = $chRes->json('chapter.id');

            // 3. Tạo 1 Bài giảng đa khối & 1 Đề thi Quiz chính thức
            $contentRes = $this->actingAs($instructor)
                ->postJson(route('instructor.lessons.store', $chapterId), [
                    'title' => 'Bài 1: Tổng quan & Thực hành',
                    'type' => 'article',
                ])
                ->assertCreated();
            $contentLessonId = $contentRes->json('lesson.id');

            $examRes = $this->actingAs($instructor)
                ->postJson(route('instructor.lessons.store', $chapterId), [
                    'title' => 'Đề thi cuối chương 1',
                    'type' => 'quiz',
                ])
                ->assertCreated();
            $examLessonId = $examRes->json('lesson.id');

            // 4. Lưu Bài giảng đa khối (Video + Text + Callout + Code + Quick Check + Tài liệu đính kèm)
            $this->actingAs($instructor)
                ->putJson(route('instructor.lessons.studio-save', $contentLessonId), [
                    'title' => 'Bài 1: Laravel Studio Đầy Đủ',
                    'duration' => 18,
                    'freePreview' => true,
                    'kind' => 'content',
                    'blocks' => [
                        ['id' => 'b1', 'type' => 'video', 'url' => 'https://www.youtube.com/watch?v=MYyJ4PuL4pY', 'caption' => 'Video bài 1'],
                        ['id' => 'b2', 'type' => 'heading', 'text' => 'Phần 1: Kiến trúc'],
                        ['id' => 'b3', 'type' => 'text', 'text' => 'Nội dung lý thuyết chi tiết về Eloquent ORM.'],
                        ['id' => 'b4', 'type' => 'callout', 'style' => 'tip', 'text' => 'Mẹo: Luôn dùng eager loading with().'],
                        ['id' => 'b5', 'type' => 'code', 'language' => 'php', 'code' => 'Course::with("chapters")->get();'],
                        [
                            'id' => 'b6',
                            'type' => 'quick_check',
                            'question' => 'Câu hỏi ôn tập nhanh về Eloquent?',
                            'options' => ['Đáp án sai', 'Đáp án đúng'],
                            'correctIndex' => 1,
                            'explanation' => 'Giải thích nhanh cho học viên.',
                        ],
                    ],
                    'resources' => [
                        ['id' => 'r1', 'kind' => 'file', 'title' => 'Slide-Chuong-1.pdf', 'ext' => 'pdf', 'size' => '1.2 MB', 'url' => '/storage/lesson-resources/slide.pdf'],
                        ['id' => 'r2', 'kind' => 'link', 'title' => 'Laravel 12 Docs', 'ext' => 'link', 'size' => '', 'url' => 'https://laravel.com/docs/12.x'],
                    ],
                ])
                ->assertOk()
                ->assertJsonPath('success', true);

            $savedLesson = Lesson::with(['video', 'article'])->findOrFail($contentLessonId);
            $this->assertEquals('video', $savedLesson->type);
            $this->assertTrue($savedLesson->isStudioLesson());
            $this->assertEquals(18 * 60, $savedLesson->video->duration_seconds);
            $this->assertCount(6, $savedLesson->getStudioBlocks());
            $this->assertCount(2, $savedLesson->getResources());

            // 5. Lưu Đề thi Quiz chính thức đồng bộ 4 bảng quizzes*
            $this->actingAs($instructor)
                ->putJson(route('instructor.lessons.studio-save', $examLessonId), [
                    'title' => 'Bài kiểm tra cuối chương 1',
                    'duration' => 20,
                    'freePreview' => false,
                    'kind' => 'exam',
                    'exam' => [
                        'passPercentage' => 75,
                        'timeLimit' => 20,
                        'questions' => [
                            [
                                'id' => 'q1',
                                'question' => 'Laravel viết bằng ngôn ngữ nào?',
                                'options' => ['PHP', 'Java', 'Ruby', 'Go'],
                                'correctIndex' => 0,
                                'explanation' => 'Laravel là PHP Framework.',
                            ],
                        ],
                    ],
                ])
                ->assertOk()
                ->assertJsonPath('success', true);

            $savedExam = Lesson::with('quiz.questions.answers')->findOrFail($examLessonId);
            $this->assertEquals(75, $savedExam->quiz->pass_percentage);
            $this->assertEquals(20, $savedExam->quiz->time_limit_minutes);
            $this->assertCount(1, $savedExam->quiz->questions);
            $this->assertEquals('PHP', $savedExam->quiz->questions->first()->answers->firstWhere('is_correct', true)->answer_text);

            // 6. Kiểm tra Xem trước Phòng học nền tối của Giảng viên hiển thị đủ khối + Ôn tập nhanh + Tài liệu
            $this->actingAs($instructor)
                ->get(route('instructor.courses.preview', [$course->id, 'lesson' => $contentLessonId]))
                ->assertOk()
                ->assertSee('Phần 1: Kiến trúc')
                ->assertSee('Câu hỏi ôn tập nhanh về Eloquent?')
                ->assertSee('Slide-Chuong-1.pdf')
                ->assertSee('Laravel 12 Docs');

            // 7. Kiểm tra Phòng học nền tối của Học viên hiển thị đủ khối + Tài liệu
            Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $course->id,
                'enrolled_at' => now(),
            ]);

            $this->actingAs($student)
                ->get(route('student.learn', [$course->id, 'lesson' => $contentLessonId]))
                ->assertOk()
                ->assertSee('Phần 1: Kiến trúc')
                ->assertSee('Câu hỏi ôn tập nhanh về Eloquent?')
                ->assertSee('Slide-Chuong-1.pdf')
                ->assertSee('Tài liệu (2)');

            // 8. Kiểm tra khóa chỉnh sửa khi khóa học ở trạng thái pending
            $course->update(['status' => 'pending']);
            $this->actingAs($instructor)
                ->putJson(route('instructor.lessons.studio-save', $contentLessonId), [
                    'title' => 'Thử sửa khi pending',
                    'kind' => 'content',
                ])
                ->assertForbidden();
        } finally {
            $course->delete();
        }
    }

    public function test_instructor_can_upload_lesson_image_and_pdf_resource(): void
    {
        Storage::fake('public');
        $instructor = User::where('role', 'instructor')->firstOrFail();

        $pdf = UploadedFile::fake()->create('bai-giang.pdf', 120, 'application/pdf');
        $resPdf = $this->actingAs($instructor)
            ->postJson(route('instructor.lessons.upload-asset'), [
                'category' => 'resource',
                'file' => $pdf,
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('ext', 'pdf');

        $storedPath = str_replace('/storage/', '', $resPdf->json('url'));
        Storage::disk('public')->assertExists($storedPath);

        $img = UploadedFile::fake()->image('so-do-mvc.png', 640, 360);
        $resImg = $this->actingAs($instructor)
            ->postJson(route('instructor.lessons.upload-asset'), [
                'category' => 'image',
                'file' => $img,
            ])
            ->assertOk()
            ->assertJsonPath('success', true);

        $storedImgPath = str_replace('/storage/', '', $resImg->json('url'));
        Storage::disk('public')->assertExists($storedImgPath);
    }

    public function test_rich_text_sanitizer_preserves_formatting_and_strips_xss(): void
    {
        $dirty = '<p>Nội dung <strong>quan trọng</strong> với <em>in nghiêng</em> và <code>php artisan</code></p>'
            . '<ul><li>Mục 1</li><li><a href="javascript:alert(1)" onclick="evil()">Link xấu</a></li></ul>'
            . '<script>alert("xss")</script><img src=x onerror=alert(1)>';

        $clean = Lesson::sanitizeRichText($dirty);

        $this->assertStringContainsString('<strong>quan trọng</strong>', $clean);
        $this->assertStringContainsString('<em>in nghiêng</em>', $clean);
        $this->assertStringContainsString('<code>php artisan</code>', $clean);
        $this->assertStringContainsString('<ul><li>Mục 1</li>', $clean);
        $this->assertStringNotContainsString('<script>', $clean);
        $this->assertStringNotContainsString('alert("xss")', $clean);
        $this->assertStringNotContainsString('onclick=', $clean);
        $this->assertStringNotContainsString('onerror=', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }
}
