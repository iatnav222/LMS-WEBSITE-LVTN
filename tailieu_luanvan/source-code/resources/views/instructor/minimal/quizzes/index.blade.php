@extends('layouts.instructor')

@section('title', 'Ngân Hàng Quiz')
@section('page_title', 'Ngân hàng Đề thi Quiz')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Ngân hàng Đề thi Trắc nghiệm</h1>
            <p class="text-xs text-slate-500 mt-0.5">Danh sách các bài kiểm tra trắc nghiệm chấm điểm tự động trong các khóa học.</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($quizzes->isEmpty())
            <div class="p-8 text-center text-xs text-slate-400">
                <p>Chưa có bài thi trắc nghiệm nào. Bạn có thể tạo bài thi trong phần <strong>Soạn giáo trình</strong> của khóa học.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-semibold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-5">Tên bài thi</th>
                            <th class="py-3 px-4">Khóa học</th>
                            <th class="py-3 px-4 text-center">Điểm đạt</th>
                            <th class="py-3 px-4 text-center">Thời gian</th>
                            <th class="py-3 px-4 text-center">Số câu</th>
                            <th class="py-3 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($quizzes as $quiz)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5 font-semibold text-slate-900">
                                    <a href="{{ route('instructor.quizzes.builder', $quiz->id) }}" class="hover:text-primary-600">
                                        {{ $quiz->lesson->title ?? 'Bài kiểm tra' }}
                                    </a>
                                </td>

                                <td class="py-3.5 px-4 text-slate-700 truncate max-w-xs">
                                    {{ $quiz->lesson->chapter->course->title ?? '-' }}
                                </td>

                                <td class="py-3.5 px-4 text-center">
                                    <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $quiz->pass_percentage }}%
                                    </span>
                                </td>

                                <td class="py-3.5 px-4 text-center text-slate-600">
                                    {{ $quiz->time_limit_minutes ? $quiz->time_limit_minutes . ' phút' : 'Tự do' }}
                                </td>

                                <td class="py-3.5 px-4 text-center font-bold text-slate-800">
                                    {{ $quiz->questions->count() }}
                                </td>

                                <td class="py-3.5 px-5 text-right">
                                    <a href="{{ route('instructor.quizzes.builder', $quiz->id) }}" 
                                       class="px-2.5 py-1 rounded bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-xs transition">
                                        Soạn đề &rarr;
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-t border-slate-100">
                {{ $quizzes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
