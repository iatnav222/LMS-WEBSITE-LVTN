@extends('layouts.instructor')

@section('title', 'Tiến Độ Học Viên')
@section('page_title', 'Tiến độ Học viên')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Theo dõi Tiến độ Học viên</h1>
            <p class="text-xs text-slate-500 mt-0.5">Giám sát số lượng bài học đã hoàn thành và tỉ lệ tiến độ của từng học viên theo khóa học.</p>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs space-y-3">
        <form method="GET" action="{{ route('instructor.students') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Filter by Course -->
            <div class="sm:col-span-5">
                <select name="course_id" onchange="this.form.submit()" 
                        class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary-500">
                    <option value="">-- Tất cả khóa học ({{ $instructorCourses->count() }}) --</option>
                    @foreach ($instructorCourses as $c)
                        <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search -->
            <div class="sm:col-span-5">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Tìm học viên theo tên hoặc email..."
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-800 focus:outline-none focus:ring-1 focus:ring-primary-500">
            </div>

            <!-- Button -->
            <div class="sm:col-span-2 flex items-center gap-1.5">
                <button type="submit" class="flex-1 px-3 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-xs font-semibold transition">
                    Tìm kiếm
                </button>
                @if (request()->hasAny(['course_id', 'search', 'status']))
                    <a href="{{ route('instructor.students') }}" class="p-2 text-slate-400 hover:text-slate-600 rounded-lg bg-slate-100" title="Bỏ lọc">
                        <i class="fa-solid fa-rotate-left text-xs"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Status Filter Tabs -->
        <div class="flex items-center gap-2 pt-2 border-t border-slate-100 text-xs">
            <span class="text-slate-400 text-[11px] font-medium mr-1">Trạng thái:</span>
            
            <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ !request('status') ? 'bg-primary-50 text-primary-700 font-bold border border-primary-200' : 'text-slate-500 hover:bg-slate-100' }}">
                Tất cả
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'in_progress']) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ request('status') === 'in_progress' ? 'bg-blue-50 text-blue-700 font-bold border border-blue-200' : 'text-slate-500 hover:bg-slate-100' }}">
                Đang học
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}" 
               class="px-2.5 py-1 rounded text-xs transition {{ request('status') === 'completed' ? 'bg-emerald-50 text-emerald-700 font-bold border border-emerald-200' : 'text-slate-500 hover:bg-slate-100' }}">
                Đã hoàn thành (100%)
            </a>
        </div>
    </div>

    <!-- STUDENT TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($enrollments->isEmpty())
            <div class="p-8 text-center text-xs text-slate-400">
                <p>Không tìm thấy học viên nào phù hợp.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-semibold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3 px-5">Học viên</th>
                            <th class="py-3 px-4">Khóa học</th>
                            <th class="py-3 px-4">Ngày ghi danh</th>
                            <th class="py-3 px-4 min-w-[180px]">Tiến độ học tập</th>
                            <th class="py-3 px-4 text-center">Trạng thái</th>
                            <th class="py-3 px-5 text-right">Ngày hoàn thành</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($enrollments as $enr)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-2.5">
                                        <img src="{{ $enr->user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=128' }}" 
                                             alt="Avatar" class="w-7 h-7 rounded-full object-cover border border-slate-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 truncate">{{ $enr->user->name }}</p>
                                            <p class="text-[11px] text-slate-400 truncate">{{ $enr->user->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 font-medium text-slate-800 truncate max-w-xs">
                                    {{ $enr->course->title }}
                                </td>

                                <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                    {{ $enr->enrolled_at ? $enr->enrolled_at->format('d/m/Y') : '-' }}
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="space-y-1">
                                        <div class="flex items-center justify-between text-[11px]">
                                            <span class="font-bold {{ $enr->progress_percentage == 100 ? 'text-emerald-700' : 'text-slate-800' }}">
                                                {{ $enr->progress_percentage }}%
                                            </span>
                                            <span class="text-slate-400 text-[10px]">
                                                {{ $enr->completed_lessons }}/{{ $enr->total_lessons }} bài
                                            </span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
                                            <div class="h-1.5 rounded-full {{ $enr->progress_percentage == 100 ? 'bg-emerald-500' : 'bg-primary-600' }}" 
                                                 style="width: {{ $enr->progress_percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($enr->progress_percentage == 100)
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            Đã tốt nghiệp
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-0.5 rounded text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                            Đang học
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right text-slate-600 whitespace-nowrap">
                                    {{ $enr->completed_at ? $enr->completed_at->format('d/m/Y') : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-t border-slate-100">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
