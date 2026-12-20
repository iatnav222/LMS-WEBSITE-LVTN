@extends('layouts.instructor')

@section('title', 'Soạn Đề Thi: ' . ($quiz->lesson->title ?? 'Quiz'))
@section('page_title', 'Cấu hình Đề thi & Ngân hàng Câu hỏi Quiz (SCR-INS-04)')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{
    correctOption: 0,
    answers: ['', '', '', '']
}">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1 text-xs">
                <a href="{{ route('instructor.quizzes.index') }}" class="font-semibold text-primary-600 hover:underline">
                    &larr; Ngân hàng Quiz
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('instructor.courses.curriculum', $quiz->lesson->chapter->course_id) }}" class="text-slate-500 hover:underline">
                    {{ $quiz->lesson->chapter->course->title ?? '' }}
                </a>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight flex items-center gap-2.5">
                <i class="fa-solid fa-list-check text-purple-600"></i>
                <span>{{ $quiz->lesson->title ?? 'Bài kiểm tra trắc nghiệm' }}</span>
            </h1>
        </div>

        <a href="{{ route('instructor.courses.curriculum', $quiz->lesson->chapter->course_id) }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-bold hover:bg-slate-50 transition flex items-center gap-1.5 shadow-xs self-start sm:self-auto">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Về Giáo trình</span>
        </a>
    </div>

    <!-- 1. CẤU HÌNH QUY CHẾ THI -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <div class="border-b border-slate-100 pb-3 mb-4">
            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-sliders text-primary-600"></i>
                <span>1. Cấu hình quy chế & Tiêu chuẩn đạt</span>
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Quy định tỉ lệ phần trăm câu trả lời đúng để vượt qua bài kiểm tra và thời hạn làm bài.</p>
        </div>

        <form action="{{ route('instructor.quizzes.update', $quiz->id) }}" method="POST" class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-end">
            @csrf
            @method('PUT')

            <div class="sm:col-span-5">
                <label for="pass_percentage" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Tỷ lệ điểm đạt yêu cầu (%) <span class="text-rose-500">*</span>
                </label>
                <div class="relative">
                    <input type="number" name="pass_percentage" id="pass_percentage" value="{{ $quiz->pass_percentage }}" min="1" max="100" required
                           class="w-full text-sm font-bold bg-slate-50 border border-slate-200 rounded-xl pl-4 pr-10 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">%</span>
                </div>
            </div>

            <div class="sm:col-span-4">
                <label for="time_limit_minutes" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Thời gian làm bài (Phút)
                </label>
                <div class="relative">
                    <input type="number" name="time_limit_minutes" id="time_limit_minutes" value="{{ $quiz->time_limit_minutes }}" min="1"
                           placeholder="Trống = Tự do"
                           class="w-full text-sm font-medium bg-slate-50 border border-slate-200 rounded-xl pl-4 pr-12 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-slate-400">Phút</span>
                </div>
            </div>

            <div class="sm:col-span-3">
                <button type="submit" class="w-full px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold transition shadow-sm">
                    Lưu quy chế thi
                </button>
            </div>
        </form>
    </div>

    <!-- 2. DANH SÁCH CÂU HỎI -->
    <div class="space-y-4">
        <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider flex items-center gap-2">
            <i class="fa-solid fa-database text-purple-600"></i>
            <span>2. Ngân hàng câu hỏi trắc nghiệm ({{ $quiz->questions->count() }} câu)</span>
        </h2>

        @if ($quiz->questions->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center text-xs text-slate-400">
                <i class="fa-regular fa-circle-question text-3xl mb-2 text-slate-300"></i>
                <p>Bài kiểm tra chưa có câu hỏi nào. Hãy điền form bên dưới để thêm câu hỏi đầu tiên!</p>
            </div>
        @else
            @foreach ($quiz->questions as $qIndex => $question)
                <div class="bg-white rounded-2xl border border-slate-200/80 p-5 sm:p-6 shadow-sm space-y-3.5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="w-7 h-7 rounded-lg bg-purple-50 text-purple-700 font-bold text-xs flex items-center justify-center flex-shrink-0 mt-0.5">
                                {{ $qIndex + 1 }}
                            </span>
                            <h3 class="font-bold text-sm text-slate-900 leading-snug">{{ $question->question_text }}</h3>
                        </div>
                        <form action="{{ route('instructor.quizzes.questions.destroy', $question->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa câu hỏi này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Xóa câu hỏi" class="p-1.5 text-slate-400 hover:text-rose-600 rounded-lg hover:bg-rose-50 transition">
                                <i class="fa-regular fa-trash-can text-sm"></i>
                            </button>
                        </form>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pl-10 text-xs">
                        @foreach ($question->answers as $aIndex => $answer)
                            @php $letter = chr(65 + $aIndex); @endphp
                            <div class="p-3 rounded-xl border flex items-center justify-between gap-2 {{ $answer->is_correct ? 'bg-emerald-50/70 border-emerald-300 text-emerald-900 font-semibold' : 'bg-slate-50 border-slate-200 text-slate-700' }}">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-5 h-5 rounded-full flex items-center justify-center text-[10px] font-bold {{ $answer->is_correct ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $letter }}
                                    </span>
                                    <span class="truncate">{{ $answer->answer_text }}</span>
                                </div>
                                @if ($answer->is_correct)
                                    <span class="text-[10px] font-bold text-emerald-700 flex items-center gap-1">
                                        <i class="fa-solid fa-check"></i> Đáp án đúng
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>

                    @if ($question->explanation)
                        <div class="ml-10 p-3 rounded-xl bg-indigo-50/60 border border-indigo-100 text-[11px] text-indigo-900">
                            <span class="font-bold"><i class="fa-regular fa-lightbulb"></i> Giải thích đáp án:</span> {{ $question->explanation }}
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </div>

    <!-- 3. FORM THÊM CÂU HỎI -->
    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-5">
        <div class="border-b border-slate-100 pb-3">
            <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                <i class="fa-solid fa-circle-plus text-primary-600"></i>
                <span>3. Thêm câu hỏi trắc nghiệm mới</span>
            </h2>
            <p class="text-xs text-slate-500 mt-0.5">Nhập nội dung câu hỏi, 4 đáp án và tích chọn radio vào phương án chính xác nhất.</p>
        </div>

        <form action="{{ route('instructor.quizzes.questions.store', $quiz->id) }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="question_text" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Nội dung câu hỏi <span class="text-rose-500">*</span>
                </label>
                <textarea name="question_text" id="question_text" rows="2" required
                          placeholder="VD: Trong Laravel Eloquent, phương thức nào dùng để nạp quan hệ Eager Loading giải quyết N+1 query?"
                          class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500"></textarea>
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                    Các phương án trả lời (Tích chọn 1 đáp án đúng) <span class="text-rose-500">*</span>
                </label>
                <div class="space-y-2.5">
                    @foreach (['A', 'B', 'C', 'D'] as $idx => $label)
                        <div class="flex items-center gap-3 p-2.5 rounded-xl border border-slate-200 bg-slate-50/70 hover:bg-slate-50 transition">
                            <label class="flex items-center gap-2 cursor-pointer flex-shrink-0">
                                <input type="radio" name="correct_index" value="{{ $idx }}" {{ $idx === 0 ? 'checked' : '' }}
                                       class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                                <span class="w-6 h-6 rounded-lg bg-slate-200 text-slate-700 font-bold text-xs flex items-center justify-center">
                                    {{ $label }}
                                </span>
                            </label>
                            
                            <input type="text" name="answers[]" required
                                   placeholder="Nhập nội dung phương án {{ $label }}..."
                                   class="flex-1 text-xs bg-white border border-slate-200 rounded-lg px-3 py-2 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label for="explanation" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Lời giải thích đáp án
                </label>
                <input type="text" name="explanation" id="explanation"
                       placeholder="VD: Phương thức with() giúp nạp trước các quan hệ liên quan chỉ với 2 truy vấn SQL..."
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-3.5 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-md shadow-primary-600/30 transition flex items-center gap-2">
                    <i class="fa-solid fa-plus"></i>
                    <span>Lưu câu hỏi vào đề thi</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
