@extends('layouts.instructor')

@section('title', 'Ngân Hàng Đề Thi Quiz')
@section('page_title', 'Ngân hàng Đề thi Trắc nghiệm (Quiz)')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Ngân hàng Đề thi & Trắc nghiệm</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Quản lý các bài kiểm tra tự động chấm điểm, cấu hình thời gian thi và tỷ lệ % điểm đạt yêu cầu.
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if ($quizzes->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-clipboard-question"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900">Chưa có bài thi trắc nghiệm nào</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">
                    Để tạo bài thi trắc nghiệm, hãy vào phần <strong>Soạn giáo trình</strong> của một khóa học và thêm bài giảng định dạng <strong>Bài thi Quiz</strong>.
                </p>
                <a href="{{ route('instructor.courses.index') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 text-white text-xs font-bold">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Đến Quản lý Khóa học</span>
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-xs uppercase font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-6">Bài kiểm tra</th>
                            <th class="py-3.5 px-4">Khóa học</th>
                            <th class="py-3.5 px-4 text-center">Điểm đạt</th>
                            <th class="py-3.5 px-4 text-center">Thời gian</th>
                            <th class="py-3.5 px-4 text-center">Số câu hỏi</th>
                            <th class="py-3.5 px-6 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($quizzes as $quiz)
                            <tr class="hover:bg-slate-50/60 transition group">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                                            <i class="fa-solid fa-list-check"></i>
                                        </div>
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.quizzes.builder', $quiz->id) }}" class="font-bold text-slate-900 group-hover:text-primary-600 transition block truncate max-w-md text-xs">
                                                {{ $quiz->lesson->title ?? 'Bài kiểm tra không tên' }}
                                            </a>
                                            <span class="text-[11px] text-slate-400">
                                                {{ $quiz->lesson->chapter->title ?? '' }}
                                            </span>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-xs font-medium text-slate-800">
                                    {{ $quiz->lesson->chapter->course->title ?? '-' }}
                                </td>

                                <td class="py-4 px-4 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        {{ $quiz->pass_percentage }}%
                                    </span>
                                </td>

                                <td class="py-4 px-4 text-center text-xs font-semibold text-slate-700">
                                    @if ($quiz->time_limit_minutes)
                                        <span>{{ $quiz->time_limit_minutes }} phút</span>
                                    @else
                                        <span class="text-slate-400">Không giới hạn</span>
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-center">
                                    <span class="inline-flex items-center gap-1 font-bold text-xs text-purple-700 bg-purple-50 px-2.5 py-1 rounded-lg">
                                        <i class="fa-regular fa-circle-question"></i>
                                        <span>{{ $quiz->questions->count() }} câu</span>
                                    </span>
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <a href="{{ route('instructor.quizzes.builder', $quiz->id) }}" 
                                       class="px-4 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 text-white font-bold text-xs transition inline-flex items-center gap-1.5 shadow-xs">
                                        <i class="fa-solid fa-pen-ruler text-[11px]"></i>
                                        <span>Soạn đề & Câu hỏi</span>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $quizzes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
