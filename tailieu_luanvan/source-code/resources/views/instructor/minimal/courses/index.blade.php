@extends('layouts.instructor')

@section('title', 'Quản lý Khóa học')
@section('page_title', 'Quản lý Khóa học')

@section('content')
@php
    $counts = $counts ?? ['all' => $courses->total(), 'published' => 0, 'pending' => 0, 'draft' => 0, 'rejected' => 0];
    $status = $status ?? 'all';
    $search = $search ?? '';
@endphp
<div class="max-w-7xl mx-auto space-y-5">

    <!-- PAGE HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Quản lý Khóa học</h1>
            <p class="text-xs text-slate-500 mt-0.5">Tạo mới, biên soạn giáo trình, xem thử phòng học và theo dõi trạng thái kiểm duyệt.</p>
        </div>
        <a href="{{ route('instructor.courses.create') }}"
           class="px-4 py-2.5 bg-primary-600 hover:bg-primary-500 text-white rounded-lg text-xs font-bold shadow-xs transition inline-flex items-center gap-1.5 self-start sm:self-auto">
            <i class="fa-solid fa-plus"></i>
            <span>Tạo khóa học mới</span>
        </a>
    </div>

    <!-- STATUS FILTER TABS -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3 text-xs">
        @php
            $tabs = [
                'all' => ['label' => 'Tất cả', 'count' => $counts['all'], 'active' => 'bg-primary-600 text-white'],
                'published' => ['label' => 'Đang bán', 'count' => $counts['published'], 'active' => 'bg-emerald-600 text-white'],
                'pending' => ['label' => 'Chờ duyệt', 'count' => $counts['pending'], 'active' => 'bg-amber-600 text-white'],
                'draft' => ['label' => 'Bản nháp', 'count' => $counts['draft'], 'active' => 'bg-slate-700 text-white'],
                'rejected' => ['label' => 'Bị từ chối', 'count' => $counts['rejected'], 'active' => 'bg-rose-600 text-white'],
            ];
        @endphp
        @foreach ($tabs as $key => $tab)
            <a href="{{ route('instructor.courses.index', array_filter(['status' => $key, 'search' => $search])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg font-semibold transition {{ $status === $key ? $tab['active'] . ' shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $status === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-700' }}">{{ $tab['count'] }}</span>
            </a>
        @endforeach
    </div>

    <!-- SEARCH BAR -->
    <form method="GET" action="{{ route('instructor.courses.index') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-xs flex items-center gap-2.5 text-xs">
        <input type="hidden" name="status" value="{{ $status }}">
        <div class="relative flex-1">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ $search }}" placeholder="Tìm kiếm tên khóa học của bạn..."
                   class="w-full pl-9 pr-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold">Tìm</button>
        @if ($search)
            <a href="{{ route('instructor.courses.index', ['status' => $status]) }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50">Xóa</a>
        @endif
    </form>

    <!-- COURSES TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($courses->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-regular fa-folder-open text-3xl text-slate-300"></i>
                <p class="font-semibold text-slate-600">Không có khóa học nào trong mục này.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs text-slate-600">
                    <thead class="bg-slate-50 text-[11px] uppercase font-bold text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="py-3.5 px-5">Khóa học</th>
                            <th class="py-3.5 px-4 text-center">Nội dung</th>
                            <th class="py-3.5 px-4 text-right">Học phí</th>
                            <th class="py-3.5 px-4 text-center">Học viên</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($courses as $course)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-4 px-5 max-w-md">
                                    <div class="flex items-start gap-3">
                                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}"
                                             alt="{{ $course->title }}"
                                             class="w-16 h-10 rounded-lg object-cover border border-slate-200 flex-shrink-0 mt-0.5">
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.courses.curriculum', $course->id) }}" class="font-bold text-slate-900 hover:text-primary-600 line-clamp-1">
                                                {{ $course->title }}
                                            </a>
                                            <p class="text-[11px] text-slate-400 mt-0.5">{{ $course->category->name ?? 'Chưa phân loại' }}</p>
                                            @if ($course->status === 'rejected' && $course->rejection_reason)
                                                <div class="mt-1.5 p-2 rounded-lg bg-rose-50 border border-rose-200 text-[11px] text-rose-700 leading-snug">
                                                    <strong>Lý do từ chối:</strong> {{ $course->rejection_reason }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 text-center text-slate-500 whitespace-nowrap">
                                    {{ $course->chapters_count ?? 0 }} chương &bull; {{ $course->lessons_count ?? 0 }} bài
                                </td>

                                <td class="py-4 px-4 text-right whitespace-nowrap">
                                    @if ($course->price == 0)
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[11px]">Miễn phí</span>
                                    @else
                                        <p class="font-bold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</p>
                                        @if ($course->original_price > $course->price)
                                            <p class="text-[10px] text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</p>
                                        @endif
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-center">
                                    <a href="{{ route('instructor.students', ['course_id' => $course->id]) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-primary-700 font-bold transition">
                                        <i class="fa-solid fa-users text-[10px]"></i>
                                        <span>{{ $course->enrollments->count() }}</span>
                                    </a>
                                </td>

                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    @if ($course->status === 'published')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đang bán</span>
                                    @elseif ($course->status === 'pending')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">Chờ duyệt</span>
                                    @elseif ($course->status === 'rejected')
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Bị từ chối</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Bản nháp</span>
                                    @endif
                                </td>

                                <td class="py-4 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if ($course->status === 'published')
                                            <a href="{{ route('courses.show', $course->slug) }}" target="_blank" title="Xem trang khóa học ngoài sàn"
                                               class="p-2 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition">
                                                <i class="fa-solid fa-arrow-up-right-from-square"></i>
                                            </a>
                                        @endif

                                        <a href="{{ route('instructor.courses.preview', $course->id) }}" target="_blank" title="Xem thử như Học viên"
                                           class="p-2 rounded-lg text-indigo-600 hover:bg-indigo-50 transition">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('instructor.courses.curriculum', $course->id) }}"
                                           class="px-3 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold transition inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-bars-staggered"></i>
                                            <span>Giáo trình</span>
                                        </a>

                                        <a href="{{ route('instructor.courses.edit', $course->id) }}" title="Sửa thông tin & giá"
                                           class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        @if (in_array($course->status, ['draft', 'rejected']))
                                            <form action="{{ route('instructor.courses.destroy', $course->id) }}" method="POST" class="inline-block"
                                                  onsubmit="return confirm('Xác nhận xóa khóa học {{ $course->title }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Xóa khóa học" class="p-2 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($courses->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">{{ $courses->links() }}</div>
            @endif
        @endif
    </div>
</div>
@endsection
