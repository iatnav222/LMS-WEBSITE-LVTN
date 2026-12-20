<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class QuizController extends Controller
{
    use HasThemedViews;

    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    /**
     * Danh sách tất cả các bài Quiz của giảng viên
     */
    public function index()
    {
        $instructor = $this->getInstructor();
        $courseIds = Course::where('instructor_id', $instructor->id)->pluck('id')->toArray();

        $quizzes = Quiz::with(['lesson.chapter.course', 'questions.answers', 'submissions'])
            ->whereHas('lesson.chapter', function ($q) use ($courseIds) {
                $q->whereIn('course_id', $courseIds);
            })
            ->latest()
            ->paginate(10);

        return $this->themeView('quizzes.index', compact('quizzes'));
    }

    /**
     * SCR-INS-04: Trình soạn thảo đề thi Quiz & Ngân hàng câu hỏi
     */
    public function builder(Quiz $quiz)
    {
        $quiz->load(['lesson.chapter.course', 'questions.answers']);

        return $this->themeView('quizzes.builder', compact('quiz'));
    }

    /**
     * Cập nhật quy chế thi (Điểm đạt, thời gian làm bài)
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'pass_percentage' => 'required|integer|min:1|max:100',
            'time_limit_minutes' => 'nullable|integer|min:1',
        ]);

        $quiz->update($validated);

        return back()->with('success', 'Đã cập nhật quy chế bài thi Quiz thành công!');
    }

    /**
     * Thêm câu hỏi mới vào đề thi Quiz
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'explanation' => 'nullable|string',
            'answers' => 'required|array|min:2',
            'answers.*' => 'required|string',
            'correct_index' => 'required|integer|min:0',
        ]);

        $question = $quiz->questions()->create([
            'question_text' => $validated['question_text'],
            'explanation' => $validated['explanation'] ?? null,
        ]);

        foreach ($validated['answers'] as $index => $answerText) {
            $question->answers()->create([
                'answer_text' => $answerText,
                'is_correct' => ((int)$validated['correct_index'] === (int)$index),
            ]);
        }

        return back()->with('success', 'Đã thêm câu hỏi trắc nghiệm mới thành công!');
    }

    /**
     * Xóa câu hỏi khỏi đề thi
     */
    public function destroyQuestion(QuizQuestion $question)
    {
        $question->delete();
        return back()->with('success', 'Đã xóa câu hỏi trắc nghiệm thành công!');
    }
}
