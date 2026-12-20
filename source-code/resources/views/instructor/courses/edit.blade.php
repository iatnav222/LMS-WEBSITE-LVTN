@extends('layouts.instructor')

@section('title', 'Sửa Khóa Học: ' . $course->title)
@section('page_title', 'Chỉnh sửa Khóa học')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('instructor.courses.index') }}" class="text-xs text-primary-600 hover:underline">&larr; Danh sách khóa học</a>
            <h1 class="text-lg font-bold text-slate-900 mt-1">{{ $course->title }}</h1>
        </div>
        <a href="{{ route('instructor.courses.curriculum', $course->id) }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
            Xem giáo trình
        </a>
    </div>

    <!-- FORM -->
    <form action="{{ route('instructor.courses.update', $course->id) }}" method="POST" class="space-y-4" x-data="{
        title: '{{ addslashes($course->title) }}',
        slug: '{{ addslashes($course->slug) }}',
        thumbnail: '{{ addslashes($course->thumbnail ?? '') }}'
    }">
        @csrf
        @method('PUT')

        <!-- 1. THÔNG TIN CƠ BẢN -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">
                1. Thông tin chung
            </h2>

            <div>
                <label for="title" class="block text-xs font-semibold text-slate-700 mb-1">
                    Tiêu đề khóa học <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" id="title" required x-model="title"
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900 focus:outline-none focus:ring-1 focus:ring-primary-500">
            </div>

            <div>
                <label for="slug" class="block text-xs font-semibold text-slate-700 mb-1">
                    Đường dẫn tĩnh (Slug SEO) <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="slug" id="slug" required x-model="slug"
                       class="w-full text-xs font-mono bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-700">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1">
                        Danh mục <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $course->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="level" class="block text-xs font-semibold text-slate-700 mb-1">
                        Cấp độ <span class="text-rose-500">*</span>
                    </label>
                    <select name="level" id="level" required
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                        <option value="all" {{ $course->level === 'all' ? 'selected' : '' }}>Mọi cấp độ</option>
                        <option value="beginner" {{ $course->level === 'beginner' ? 'selected' : '' }}>Người mới bắt đầu</option>
                        <option value="intermediate" {{ $course->level === 'intermediate' ? 'selected' : '' }}>Trung cấp</option>
                        <option value="advanced" {{ $course->level === 'advanced' ? 'selected' : '' }}>Nâng cao</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="summary" class="block text-xs font-semibold text-slate-700 mb-1">Tóm tắt ngắn (Dưới 500 ký tự)</label>
                <textarea name="summary" id="summary" rows="2" maxlength="500"
                          class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900">{{ $course->summary }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Mô tả chi tiết</label>
                <textarea name="description" id="description" rows="4"
                          class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900 font-mono">{{ $course->description }}</textarea>
            </div>
        </div>

        <!-- 2. ĐỊNH GIÁ -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">
                2. Học phí (VNĐ)
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="original_price" class="block text-xs font-semibold text-slate-700 mb-1">
                        Giá gốc niêm yết <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="original_price" id="original_price" value="{{ (int)$course->original_price }}" min="0" step="10000" required
                           class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                </div>

                <div>
                    <label for="price" class="block text-xs font-semibold text-slate-700 mb-1">
                        Giá bán thực tế (0 = Miễn phí) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="price" id="price" value="{{ (int)$course->price }}" min="0" step="10000" required
                           class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                </div>
            </div>
        </div>

        <!-- 3. HÌNH ẢNH & VIDEO -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">
                3. Đa phương tiện
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
                <div>
                    <label for="thumbnail" class="block text-xs font-semibold text-slate-700 mb-1">URL Ảnh bìa (16:9)</label>
                    <input type="url" name="thumbnail" id="thumbnail" x-model="thumbnail"
                           class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                    <div class="mt-2 aspect-video bg-slate-100 rounded-lg border border-slate-200 flex items-center justify-center overflow-hidden">
                        <template x-if="thumbnail">
                            <img :src="thumbnail" alt="Preview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!thumbnail">
                            <span class="text-[11px] text-slate-400">Xem trước ảnh</span>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="promo_video_url" class="block text-xs font-semibold text-slate-700 mb-1">Link Video giới thiệu Trailer</label>
                    <input type="url" name="promo_video_url" id="promo_video_url" value="{{ $course->promo_video_url }}"
                           class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                </div>
            </div>
        </div>

        <!-- ACTIONS -->
        <div class="flex items-center justify-between pt-2">
            <a href="{{ route('instructor.courses.index') }}" class="px-4 py-2 border border-slate-200 text-slate-600 rounded-lg text-xs font-semibold hover:bg-slate-50">
                Hủy bỏ
            </a>
            <button type="submit" class="px-5 py-2 bg-primary-600 hover:bg-primary-500 text-white rounded-lg text-xs font-semibold shadow-xs">
                Cập nhật thông tin
            </button>
        </div>
    </form>

</div>
@endsection
