@extends('layouts.instructor')

@section('title', 'Báo Cáo Tiến Độ Học Viên')
@section('page_title', 'Quản lý Tiến độ Học viên (Student Progress)')

@section('content')
<div class="space-y-6">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Theo dõi Tiến độ Học tập của Học viên</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Theo dõi chi tiết mức độ hoàn thành bài giảng, tỉ lệ % và cấp chứng chỉ cho từng học viên theo thời gian thực.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('instructor.dashboard') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-slate-700 text-xs font-semibold hover:bg-slate-50 transition flex items-center gap-2">
                <i class="fa-solid fa-arrow-left"></i>
                <span>Về Dashboard</span>
            </a>
        </div>
    </div>

    <!-- FILTER & SEARCH BAR -->
    <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-5 shadow-sm space-y-4">
        <form method="GET" action="{{ route('instructor.students') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center">
            <!-- Filter by Course -->
            <div class="sm:col-span-4">
                <label for="course_id" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Khóa học</label>
                <select name="course_id" id="course_id" onchange="this.form.submit()" 
                        class="w-full text-xs font-medium bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <option value="">-- Tất cả khóa học ({{ $instructorCourses->count() }} khóa) --</option>
                    @foreach ($instructorCourses as $c)
                        <option value="{{ $c->id }}" {{ request('course_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->title }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Search by Name/Email -->
            <div class="sm:col-span-5">
                <label for="search" class="block text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-1">Tìm học viên</label>
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" id="search" value="{{ request('search') }}"
                           placeholder="Nhập tên hoặc email học viên..."
                           class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl pl-9 pr-3 py-2.5 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <!-- Submit Button & Reset -->
            <div class="sm:col-span-3 flex items-end gap-2 pt-5 sm:pt-0">
                <button type="submit" class="flex-1 px-4 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-xl text-xs font-bold transition shadow-sm">
                    Lọc dữ liệu
                </button>
                @if (request()->hasAny(['course_id', 'search', 'status']))
                    <a href="{{ route('instructor.students') }}" class="p-2.5 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs transition" title="Xóa bộ lọc">
                        <i class="fa-solid fa-rotate-left"></i>
                    </a>
                @endif
            </div>
        </form>

        <!-- Status Filter Tabs -->
        <div class="flex items-center gap-2 pt-2 border-t border-slate-100 text-xs">
            <span class="text-slate-400 font-semibold mr-2">Trạng thái:</span>
            
            <a href="{{ request()->fullUrlWithQuery(['status' => null]) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition {{ !request('status') ? 'bg-primary-50 text-primary-700 border border-primary-200 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                Tất cả
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'in_progress']) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition {{ request('status') === 'in_progress' ? 'bg-blue-50 text-blue-700 border border-blue-200 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                Đang học
            </a>

            <a href="{{ request()->fullUrlWithQuery(['status' => 'completed']) }}" 
               class="px-3 py-1.5 rounded-lg font-semibold transition {{ request('status') === 'completed' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200 font-bold' : 'text-slate-500 hover:bg-slate-100' }}">
                Đã hoàn thành (100%)
            </a>
        </div>
    </div>

    <!-- STUDENT PROGRESS TABLE -->
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if ($enrollments->isEmpty())
            <div class="p-12 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                    <i class="fa-solid fa-users-slash"></i>
                </div>
                <h3 class="text-sm font-bold text-slate-900">Không tìm thấy dữ liệu học viên</h3>
                <p class="text-xs text-slate-500 mt-1">Chưa có học viên nào ghi danh hoặc không khớp với tiêu chí tìm kiếm của bạn.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-xs uppercase font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-6">Học viên</th>
                            <th class="py-3.5 px-4">Khóa học</th>
                            <th class="py-3.5 px-4">Ngày ghi danh</th>
                            <th class="py-3.5 px-6 min-w-[200px]">Tiến độ học tập</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-6 text-right">Ngày hoàn thành</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($enrollments as $enr)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3">
                                        <img src="{{ $enr->user->avatar ?? 'https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?auto=format&fit=crop&q=80&w=128' }}" 
                                             alt="Avatar" class="w-9 h-9 rounded-full object-cover border border-slate-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-bold text-slate-900 text-xs truncate">{{ $enr->user->name }}</p>
                                            <p class="text-[11px] text-slate-400 truncate">{{ $enr->user->email }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4">
                                    <span class="font-medium text-xs text-slate-800 line-clamp-1 max-w-xs">
                                        {{ $enr->course->title }}
                                    </span>
                                </td>

                                <td class="py-4 px-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $enr->enrolled_at ? $enr->enrolled_at->format('d/m/Y H:i') : '-' }}
                                </td>

                                <td class="py-4 px-6">
                                    <div class="space-y-1.5">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-bold {{ $enr->progress_percentage == 100 ? 'text-emerald-700' : 'text-primary-700' }}">
                                                {{ $enr->progress_percentage }}%
                                            </span>
                                            <span class="text-[11px] text-slate-400">
                                                {{ $enr->completed_lessons }} / {{ $enr->total_lessons }} bài hoàn thành
                                            </span>
                                        </div>
                                        <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                            <div class="h-2 rounded-full transition-all duration-500 {{ $enr->progress_percentage == 100 ? 'bg-gradient-to-r from-emerald-500 to-teal-400' : 'bg-gradient-to-r from-primary-600 to-indigo-400' }}" 
                                                 style="width: {{ $enr->progress_percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-center">
                                    @if ($enr->progress_percentage == 100)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <i class="fa-solid fa-award text-emerald-600"></i>
                                            Đã tốt nghiệp
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700 border border-blue-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                                            Đang học
                                        </span>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right text-xs text-slate-600 whitespace-nowrap">
                                    @if ($enr->completed_at)
                                        <span class="font-semibold text-emerald-700 flex items-center justify-end gap-1.5">
                                            <i class="fa-regular fa-calendar-check"></i>
                                            {{ $enr->completed_at->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-slate-300 font-bold">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-100">
                {{ $enrollments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
