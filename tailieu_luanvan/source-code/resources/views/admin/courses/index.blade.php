@extends('layouts.admin')

@section('title', 'Kiểm duyệt Khóa học')
@section('page_title', 'Kiểm duyệt & Xuất bản Khóa học')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">

    <!-- HEADER -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Kiểm duyệt & Quản lý Khóa học</h1>
            <p class="text-xs text-slate-500 mt-0.5">Thẩm định nội dung bài giảng, video và đề thi trước khi cho phép xuất bản công khai.</p>
        </div>
    </div>

    <!-- STATUS TABS -->
    <div class="flex flex-wrap items-center gap-2 border-b border-slate-200 pb-3 text-xs">
        @php
            $tabs = [
                'pending' => ['label' => 'Chờ duyệt', 'count' => $counts['pending'], 'activeClass' => 'bg-amber-600 text-white', 'badgeClass' => 'bg-amber-100 text-amber-800'],
                'published' => ['label' => 'Đang xuất bản', 'count' => $counts['published'], 'activeClass' => 'bg-emerald-600 text-white', 'badgeClass' => 'bg-emerald-100 text-emerald-800'],
                'rejected' => ['label' => 'Bị từ chối', 'count' => $counts['rejected'], 'activeClass' => 'bg-rose-600 text-white', 'badgeClass' => 'bg-rose-100 text-rose-800'],
                'draft' => ['label' => 'Bản nháp', 'count' => $counts['draft'], 'activeClass' => 'bg-slate-700 text-white', 'badgeClass' => 'bg-slate-200 text-slate-700'],
                'all' => ['label' => 'Tất cả', 'count' => $counts['all'], 'activeClass' => 'bg-primary-600 text-white', 'badgeClass' => 'bg-slate-200 text-slate-700'],
            ];
        @endphp

        @foreach ($tabs as $key => $tab)
            <a href="{{ route('admin.courses.index', array_filter(['status' => $key, 'search' => $search, 'category_id' => $categoryId])) }}"
               class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg font-semibold transition {{ $status === $key ? $tab['activeClass'] . ' shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                <span>{{ $tab['label'] }}</span>
                <span class="px-1.5 py-0.5 rounded-full text-[10px] font-bold {{ $status === $key ? 'bg-white/20 text-white' : $tab['badgeClass'] }}">
                    {{ $tab['count'] }}
                </span>
            </a>
        @endforeach
    </div>

    <!-- FILTER BAR -->
    <form method="GET" action="{{ route('admin.courses.index') }}" class="bg-white rounded-xl border border-slate-200 p-3.5 shadow-xs flex flex-col sm:flex-row items-center gap-3 text-xs">
        <input type="hidden" name="status" value="{{ $status }}">

        <div class="relative flex-1 w-full">
            <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400"></i>
            <input type="text" name="search" value="{{ $search }}"
                   placeholder="Tìm theo tên khóa học hoặc tên giảng viên..."
                   class="w-full pl-9 pr-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
        </div>

        <select name="category_id" class="w-full sm:w-56 py-2 px-3 rounded-lg bg-slate-50 border border-slate-200 text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
            <option value="">-- Tất cả danh mục --</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                    {{ $cat->parent_id ? '↳ ' : '' }}{{ $cat->name }}
                </option>
            @endforeach
        </select>

        <div class="flex items-center gap-2 w-full sm:w-auto">
            <button type="submit" class="flex-1 sm:flex-none px-4 py-2 rounded-lg bg-slate-900 hover:bg-slate-800 text-white font-semibold transition">
                Lọc
            </button>
            @if ($search || $categoryId)
                <a href="{{ route('admin.courses.index', ['status' => $status]) }}" class="px-3 py-2 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-medium">
                    Đặt lại
                </a>
            @endif
        </div>
    </form>

    <!-- COURSES TABLE -->
    <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
        @if ($courses->isEmpty())
            <div class="p-12 text-center text-xs text-slate-400 space-y-2">
                <i class="fa-regular fa-folder-open text-3xl text-slate-300"></i>
                <p class="font-semibold text-slate-600">Không có khóa học nào phù hợp với bộ lọc hiện tại.</p>
                <a href="{{ route('admin.courses.index', ['status' => 'all']) }}" class="inline-block text-primary-600 font-semibold hover:underline">
                    Xem tất cả khóa học &rarr;
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                        <tr>
                            <th class="py-3.5 px-5">Khóa học</th>
                            <th class="py-3.5 px-4">Giảng viên</th>
                            <th class="py-3.5 px-4 text-center">Nội dung</th>
                            <th class="py-3.5 px-4 text-right">Học phí</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-5 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($courses as $course)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-5">
                                    <div class="flex items-center gap-3 max-w-md">
                                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}"
                                             alt="{{ $course->title }}"
                                             class="w-16 h-10 rounded-lg object-cover border border-slate-200 flex-shrink-0">
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.courses.show', $course->id) }}" class="font-bold text-slate-900 hover:text-primary-600 line-clamp-1">
                                                {{ $course->title }}
                                            </a>
                                            <div class="flex items-center gap-2 text-[11px] text-slate-400 mt-0.5">
                                                <span>{{ $course->category->name ?? 'Chưa phân loại' }}</span>
                                                <span>&bull;</span>
                                                <span class="capitalize">{{ $course->level }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <img src="{{ $course->instructor->avatar ?? 'https://ui-avatars.com/api/?name=' . urlencode($course->instructor->name ?? 'GV') }}"
                                             class="w-7 h-7 rounded-full object-cover flex-shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-semibold text-slate-800 truncate">{{ $course->instructor->name ?? 'N/A' }}</p>
                                            <p class="text-[10px] text-slate-400 truncate">{{ $course->instructor->email ?? '' }}</p>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-3.5 px-4 text-center text-slate-600 font-medium">
                                    {{ $course->chapters_count }} chương &bull; {{ $course->lessons_count }} bài
                                </td>

                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    @if ($course->price == 0)
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[11px]">Miễn phí</span>
                                    @else
                                        <p class="font-bold text-slate-900">{{ number_format($course->price, 0, ',', '.') }} đ</p>
                                        @if ($course->original_price > $course->price)
                                            <p class="text-[10px] text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</p>
                                        @endif
                                    @endif
                                </td>

                                <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                    @if ($course->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Đang xuất bản
                                        </span>
                                    @elseif ($course->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 text-amber-800 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span> Chờ duyệt
                                        </span>
                                    @elseif ($course->status === 'rejected')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                            <i class="fa-solid fa-circle-xmark text-[10px]"></i> Bị từ chối
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            Bản nháp
                                        </span>
                                    @endif
                                </td>

                                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.courses.preview', $course->id) }}"
                                           target="_blank"
                                           title="Xem thử phòng học & Video"
                                           class="p-2 rounded-lg text-slate-500 hover:text-indigo-700 hover:bg-indigo-50 transition">
                                            <i class="fa-solid fa-play"></i>
                                        </a>
                                        <a href="{{ route('admin.courses.show', $course->id) }}"
                                           class="px-3 py-1.5 rounded-lg font-semibold transition inline-flex items-center gap-1.5 {{ $course->status === 'pending' ? 'bg-primary-600 hover:bg-primary-500 text-white shadow-xs' : 'bg-slate-100 hover:bg-slate-200 text-slate-700' }}">
                                            <i class="fa-solid fa-magnifying-glass"></i>
                                            <span>{{ $course->status === 'pending' ? 'Kiểm duyệt' : 'Chi tiết' }}</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($courses->hasPages())
                <div class="px-5 py-3 border-t border-slate-100">
                    {{ $courses->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
