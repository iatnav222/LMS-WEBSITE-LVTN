@extends('layouts.instructor')

@section('title', 'Quản Lý Khóa Học')
@section('page_title', 'Danh sách Khóa học')

@section('content')
<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 tracking-tight">Quản lý Khóa học của bạn</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">
                Tạo mới, chỉnh sửa thông tin, xây dựng giáo trình đa phương tiện và gửi duyệt lên hệ thống.
            </p>
        </div>
        <a href="{{ route('instructor.courses.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-md shadow-primary-600/30 transition">
            <i class="fa-solid fa-plus"></i>
            <span>Tạo khóa học mới</span>
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        @if ($courses->isEmpty())
            <div class="p-12 text-center">
                <div class="w-16 h-16 rounded-2xl bg-indigo-50 text-indigo-500 flex items-center justify-center text-2xl mx-auto mb-4">
                    <i class="fa-solid fa-folder-open"></i>
                </div>
                <h3 class="text-base font-bold text-slate-900">Chưa có khóa học nào</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-sm mx-auto">Hãy bắt đầu tạo khóa học đầu tiên để chia sẻ kiến thức và gia tăng thu nhập.</p>
                <a href="{{ route('instructor.courses.create') }}" class="mt-4 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 text-white text-xs font-bold">
                    <i class="fa-solid fa-plus"></i>
                    <span>Tạo khóa học ngay</span>
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-slate-600">
                    <thead class="bg-slate-50/80 text-xs uppercase font-bold text-slate-400 border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-6">Khóa học</th>
                            <th class="py-3.5 px-4">Giá niêm yết</th>
                            <th class="py-3.5 px-4 text-center">Học viên</th>
                            <th class="py-3.5 px-4 text-center">Trạng thái</th>
                            <th class="py-3.5 px-6 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($courses as $course)
                            <tr class="hover:bg-slate-50/60 transition group">
                                <td class="py-4 px-6">
                                    <div class="flex items-center gap-3.5">
                                        <img src="{{ $course->thumbnail ?? 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&q=80&w=200' }}" 
                                             alt="Thumbnail" 
                                             class="w-16 h-11 rounded-lg object-cover border border-slate-200 shadow-xs flex-shrink-0">
                                        <div class="min-w-0">
                                            <a href="{{ route('instructor.courses.edit', $course->id) }}" class="font-bold text-slate-900 group-hover:text-primary-600 transition block truncate max-w-md">
                                                {{ $course->title }}
                                            </a>
                                            <div class="flex items-center gap-2 mt-1">
                                                <span class="text-[11px] px-2 py-0.5 rounded-md bg-slate-100 text-slate-600 font-medium">
                                                    {{ $course->category->name ?? 'Chưa phân loại' }}
                                                </span>
                                                <span class="text-[11px] text-slate-400 capitalize">
                                                    Cấp độ: {{ $course->level }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <td class="py-4 px-4 font-semibold text-slate-900">
                                    @if ($course->price == 0)
                                        <span class="px-2 py-0.5 rounded-md bg-emerald-50 text-emerald-700 text-xs font-bold">Miễn phí</span>
                                    @else
                                        <span>{{ number_format($course->price, 0, ',', '.') }} đ</span>
                                        @if ($course->original_price > $course->price)
                                            <span class="block text-[11px] text-slate-400 line-through">{{ number_format($course->original_price, 0, ',', '.') }} đ</span>
                                        @endif
                                    @endif
                                </td>

                                <td class="py-4 px-4 text-center">
                                    <a href="{{ route('instructor.students', ['course_id' => $course->id]) }}" 
                                       title="Xem danh sách học viên"
                                       class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-primary-700 font-bold text-xs transition">
                                        <i class="fa-solid fa-users text-[11px]"></i>
                                        <span>{{ $course->enrollments->count() }}</span>
                                    </a>
                                </td>

                                <td class="py-4 px-4 text-center">
                                    @if ($course->status === 'published')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Đang bán
                                        </span>
                                    @elseif ($course->status === 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Chờ duyệt
                                        </span>
                                    @elseif ($course->status === 'draft')
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Bản nháp
                                        </span>
                                    @elseif ($course->status === 'rejected')
                                        <div class="relative group/tooltip inline-block">
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200 cursor-pointer">
                                                <i class="fa-solid fa-circle-exclamation text-rose-500"></i>
                                                Bị từ chối
                                            </span>
                                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 hidden group-hover/tooltip:block w-64 p-3 bg-slate-900 text-white text-xs rounded-xl shadow-xl z-50 text-left">
                                                <p class="font-bold text-rose-400 mb-1">Lý do từ chối:</p>
                                                <p class="text-slate-300">{{ $course->rejection_reason ?? 'Chưa đạt tiêu chuẩn.' }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </td>

                                <td class="py-4 px-6 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('instructor.courses.preview', $course->id) }}" 
                                           target="_blank"
                                           title="Xem thử giao diện học viên (Preview)"
                                           class="p-2 rounded-lg text-indigo-600 hover:text-indigo-800 hover:bg-indigo-50 transition">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>

                                        <a href="{{ route('instructor.courses.curriculum', $course->id) }}" 
                                           class="px-3 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold text-xs transition inline-flex items-center gap-1.5">
                                            <i class="fa-solid fa-bars-staggered"></i>
                                            <span>Giáo trình</span>
                                        </a>

                                        <a href="{{ route('instructor.courses.edit', $course->id) }}" 
                                           title="Sửa thông tin & giá"
                                           class="p-2 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        @if ($course->status === 'draft')
                                            <form action="{{ route('instructor.courses.destroy', $course->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc muốn xóa khóa học này?')" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Xóa khóa học" class="p-2 rounded-lg text-rose-400 hover:text-rose-600 hover:bg-rose-50 transition">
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

            <div class="p-4 border-t border-slate-100">
                {{ $courses->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
