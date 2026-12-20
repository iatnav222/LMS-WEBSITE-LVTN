@extends('layouts.instructor')

@section('title', 'Soạn Đề Thi: ' . ($quiz->lesson->title ?? 'Quiz'))
@section('page_title', 'Soạn Đề thi Quiz')

@section('content')
<div class="max-w-4xl mx-auto space-y-5" x-data="{
    correctOption: 0
}">

    <!-- TOP HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-xs text-slate-400">
                <a href="{{ route('instructor.quizzes.index') }}" class="text-primary-600 hover:underline">&larr; Ngân hàng Quiz</a>
                <span>/</span>
                <span>{{ $quiz->lesson->chapter->course->title ?? '' }}</span>
            </div>
            <h1 class="text-lg font-bold text-slate-900 mt-1">{{ $quiz->lesson->title ?? 'Bài thi trắc nghiệm' }}</h1>
        </div>

        <a href="{{ route('instructor.courses.curriculum', $quiz->lesson->chapter->course_id) }}" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
            Về Giáo trình
        </a>
    </div>

    <!-- 1. QUY CHẾ BÀI THI -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">1. Quy chế bài thi</h2>
        <form action="{{ route('instructor.quizzes.update', $quiz->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
            @csrf
            @method('PUT')

            <div class="sm:col-span-5">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Điểm đạt yêu cầu (%)</label>
                <div class="relative">
                    <input type="number" name="pass_percentage" value="{{ $quiz->pass_percentage }}" min="1" max="100" required
                           class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg pl-3 pr-8 py-2 text-slate-900">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-slate-400">%</span>
                </div>
            </div>

            <div class="sm:col-span-4">
                <label class="block text-xs font-semibold text-slate-700 mb-1">Thời gian làm bài (Phút)</label>
                <input type="number" name="time_limit_minutes" value="{{ $quiz->time_limit_minutes }}" min="1" placeholder="Trống = Tự do"
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
            </div>

            <div class="sm:col-span-3">
                <button type="submit" class="w-full px-3 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold">
                    Lưu quy chế
                </button>
            </div>
        </form>
    </div>

    <!-- 2. DANH SÁCH CÂU HỎI -->
    <div class="space-y-3">
        <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500">
            2. Ngân hàng câu hỏi ({{ $quiz->questions->count() }} câu)
        </h2>

        @if ($quiz->questions->isEmpty())
            <div class="bg-white rounded-xl border border-slate-200 p-6 text-center text-xs text-slate-400">
                Chưa có câu hỏi nào. Hãy điền thông tin bên dưới để thêm câu hỏi.
            </div>
        @else
            @foreach ($quiz->questions as $qIndex => $question)
                <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-2.5">
                            <span class="w-6 h-6 rounded bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center flex-shrink-0">
                                {{ $qIndex + 1 }}
                            </span>
                            <span class="font-bold text-xs text-slate-900">{{ $question->question_text }}</span>
                        </div>
                        <form action="{{ route('instructor.quizzes.questions.destroy', $question->id) }}" method="POST" onsubmit="return confirm('Xóa câu hỏi này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-300 hover:text-rose-600 p-1" title="Xóa câu hỏi">
                                <i class="fa-regular fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>

                    <!-- Answers -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 pl-8 text-xs">
                        @foreach ($question->answers as $aIndex => $answer)
                            @php $letter = chr(65 + $aIndex); @endphp
                            <div class="p-2 rounded-lg border flex items-center justify-between gap-2 {{ $answer->is_correct ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                                <div class="flex items-center gap-2 truncate">
                                    <span class="font-bold">{{ $letter }}.</span>
                                    <span class="truncate">{{ $answer->answer_text }}</span>
                                </div>
                                @if ($answer->is_correct)
                                    <i class="fa-solid fa-check text-emerald-600 text-xs"></i>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($question->explanation)
                        <div class="ml-8 text-[11px] text-slate-500 bg-slate-50 p-2 rounded-lg border border-slate-100">
                            <strong>Giải thích:</strong> {{ $question->explanation }}
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

    <!-- 3. FORM THÊM CÂU HỎI -->
    <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
        <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">
            3. Thêm câu hỏi trắc nghiệm
        </h2>

        <form action="{{ route('instructor.quizzes.questions.store', $quiz->id) }}" method="POST" class="space-y-3 text-xs">
            @csrf

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Nội dung câu hỏi <span class="text-rose-500">*</span></label>
                <textarea name="question_text" rows="2" required placeholder="Nhập câu hỏi kiểm tra kiến thức..."
                          class="w-full bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900 focus:outline-none focus:ring-1 focus:ring-primary-500"></textarea>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1.5">
                    Các phương án trả lời (Tích chọn 1 đáp án đúng) <span class="text-rose-500">*</span>
                </label>
                <div class="space-y-2">
                    @foreach (['A', 'B', 'C', 'D'] as $idx => $label)
                        <div class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-200 bg-slate-50">
                            <label class="flex items-center gap-1.5 cursor-pointer flex-shrink-0">
                                <input type="radio" name="correct_index" value="{{ $idx }}" {{ $idx === 0 ? 'checked' : '' }} class="w-3.5 h-3.5 text-primary-600">
                                <span class="font-bold text-slate-700 w-4">{{ $label }}.</span>
                            </label>
                            <input type="text" name="answers[]" required placeholder="Nội dung phương án {{ $label }}..."
                                   class="flex-1 bg-white border border-slate-200 rounded px-2.5 py-1.5 text-slate-900">
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="block font-semibold text-slate-700 mb-1">Lời giải thích đáp án</label>
                <input type="text" name="explanation" placeholder="Hiển thị lý do vì sao đáp án này đúng..."
                       class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-4 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-lg font-semibold shadow-xs">
                    + Thêm câu hỏi
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
