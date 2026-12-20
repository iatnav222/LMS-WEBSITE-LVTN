<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Course;
use App\Models\Chapter;

class ChapterController extends Controller
{
    protected function getInstructor(): User
    {
        return auth()->user() ?? User::where('role', 'instructor')->firstOrFail();
    }

    protected function authorizeCourse(Course $course): void
    {
        $instructor = $this->getInstructor();
        if ($course->instructor_id !== $instructor->id) {
            abort(403, 'Bạn không có quyền chỉnh sửa giáo trình khóa học này.');
        }
        if ($course->status === 'pending') {
            abort(403, 'Khóa học đang chờ duyệt nên không thể chỉnh sửa.');
        }
    }

    public function store(Request $request, Course $course)
    {
        $this->authorizeCourse($course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $maxOrder = $course->chapters()->max('order') ?? 0;

        $chapter = $course->chapters()->create([
            'title' => $validated['title'],
            'order' => $maxOrder + 1,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'chapter' => [
                    'id' => $chapter->id,
                    'title' => $chapter->title,
                    'order' => $chapter->order,
                    'collapsed' => false,
                    'lessons' => [],
                ],
            ], 201);
        }

        return back()->with('success', 'Đã thêm chương học mới thành công!');
    }

    public function update(Request $request, Chapter $chapter)
    {
        $this->authorizeCourse($chapter->course);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $chapter->update(['title' => $validated['title']]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'chapter' => [
                    'id' => $chapter->id,
                    'title' => $chapter->title,
                ],
            ]);
        }

        return back()->with('success', 'Đã cập nhật tiêu đề chương học!');
    }

    public function destroy(Request $request, Chapter $chapter)
    {
        $this->authorizeCourse($chapter->course);

        $chapter->delete();

        if ($request->expectsJson()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Đã xóa chương học thành công!');
    }
}
