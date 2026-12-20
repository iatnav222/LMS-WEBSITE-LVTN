@extends('layouts.instructor')

@section('title', 'Tạo Khóa Học')
@section('page_title', 'Tạo Khóa học mới')

@section('content')
<div class="max-w-4xl mx-auto space-y-5">

    <!-- STEPPER (Clean & Simple) -->
    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-xs">
        <div class="flex items-center justify-between text-xs font-semibold text-slate-500">
            <span class="text-primary-600 font-bold flex items-center gap-1.5">
                <span class="w-5 h-5 rounded-full bg-primary-600 text-white text-[11px] flex items-center justify-center">1</span>
                Thông tin & Giá
            </span>
            <span class="text-slate-300">&rarr;</span>
            <span class="flex items-center gap-1.5 text-slate-400">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 text-[11px] flex items-center justify-center">2</span>
                Soạn giáo trình
            </span>
            <span class="text-slate-300">&rarr;</span>
            <span class="flex items-center gap-1.5 text-slate-400">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 text-[11px] flex items-center justify-center">3</span>
                Đề thi Quiz
            </span>
            <span class="text-slate-300">&rarr;</span>
            <span class="flex items-center gap-1.5 text-slate-400">
                <span class="w-5 h-5 rounded-full bg-slate-200 text-slate-600 text-[11px] flex items-center justify-center">4</span>
                Gửi phê duyệt
            </span>
        </div>
    </div>

    <!-- FORM -->
    <form action="{{ route('instructor.courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4" x-data="{
        title: '',
        slug: '',
        thumbnail: '',
        previewUrl: '',
        imageMode: 'upload',
        sampleImages: [
            { name: 'Web Dev', url: 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&q=80&w=600' },
            { name: 'Mobile App', url: 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&q=80&w=600' },
            { name: 'AI & Data', url: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=600' },
            { name: 'CSDL Cloud', url: 'https://images.unsplash.com/photo-1605379399642-870262d3d051?auto=format&fit=crop&q=80&w=600' }
        ],
        chooseSample(url) {
            this.thumbnail = url;
            this.previewUrl = url;
            let fileInput = document.getElementById('thumbnail_file');
            if (fileInput) fileInput.value = '';
        },
        previewFile(event) {
            let file = event.target.files[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
                this.thumbnail = '';
            }
        },
        generateSlug() {
            this.slug = this.title
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-');
        }
    }">
        @csrf

        <!-- 1. THÔNG TIN CƠ BẢN -->
        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-xs space-y-4">
            <h2 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-2.5">
                1. Thông tin chung
            </h2>

            <div>
                <label for="title" class="block text-xs font-semibold text-slate-700 mb-1">
                    Tiêu đề khóa học <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" id="title" required
                       x-model="title" @input="generateSlug()"
                       placeholder="VD: Lập trình Web với Laravel 11 từ Cơ bản đến Nâng cao"
                       class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900 focus:outline-none focus:ring-1 focus:ring-primary-500">
            </div>

            <div>
                <label for="slug" class="block text-xs font-semibold text-slate-700 mb-1">
                    Đường dẫn tĩnh (Slug SEO)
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
                        <option value="">-- Chọn danh mục --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="level" class="block text-xs font-semibold text-slate-700 mb-1">
                        Cấp độ <span class="text-rose-500">*</span>
                    </label>
                    <select name="level" id="level" required
                            class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                        <option value="all">Mọi cấp độ</option>
                        <option value="beginner">Người mới bắt đầu</option>
                        <option value="intermediate" selected>Trung cấp</option>
                        <option value="advanced">Nâng cao</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="summary" class="block text-xs font-semibold text-slate-700 mb-1">Tóm tắt ngắn (Dưới 500 ký tự)</label>
                <textarea name="summary" id="summary" rows="2" maxlength="500" placeholder="Mô tả súc tích nội dung..."
                          class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900"></textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-semibold text-slate-700 mb-1">Mô tả chi tiết</label>
                <textarea name="description" id="description" rows="4" placeholder="Nội dung chi tiết, mục tiêu khóa học..."
                          class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg p-2.5 text-slate-900 font-mono"></textarea>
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
                    <input type="number" name="original_price" id="original_price" value="800000" min="0" step="10000" required
                           class="w-full text-xs font-bold bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                </div>

                <div>
                    <label for="price" class="block text-xs font-semibold text-slate-700 mb-1">
                        Giá bán thực tế (0 = Miễn phí) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" name="price" id="price" value="399000" min="0" step="10000" required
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
                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-semibold text-slate-700">Ảnh bìa Thumbnail (16:9)</label>
                        <div class="flex bg-slate-100 p-0.5 rounded-md text-[10px] font-semibold">
                            <button type="button" @click="imageMode = 'upload'" :class="imageMode === 'upload' ? 'bg-white text-primary-700 shadow-xs' : 'text-slate-500'" class="px-2 py-0.5 rounded transition">Từ máy</button>
                            <button type="button" @click="imageMode = 'presets'" :class="imageMode === 'presets' ? 'bg-white text-primary-700 shadow-xs' : 'text-slate-500'" class="px-2 py-0.5 rounded transition">Ảnh mẫu</button>
                            <button type="button" @click="imageMode = 'url'" :class="imageMode === 'url' ? 'bg-white text-primary-700 shadow-xs' : 'text-slate-500'" class="px-2 py-0.5 rounded transition">Link URL</button>
                        </div>
                    </div>

                    <!-- Mode 1: Tải ảnh từ máy -->
                    <div x-show="imageMode === 'upload'">
                        <label for="thumbnail_file" class="cursor-pointer border border-dashed border-slate-300 hover:border-primary-400 bg-slate-50 hover:bg-primary-50/20 rounded-lg p-3 flex flex-col items-center justify-center text-center transition">
                            <i class="fa-solid fa-cloud-arrow-up text-xl text-slate-400 mb-1"></i>
                            <span class="text-xs font-semibold text-slate-700">Bấm để tải ảnh từ máy tính</span>
                            <span class="text-[10px] text-slate-400">JPG, PNG, WEBP (Tối đa 3MB)</span>
                            <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/*" class="hidden" @change="previewFile($event)">
                        </label>
                    </div>

                    <!-- Mode 2: Ảnh mẫu -->
                    <div x-show="imageMode === 'presets'" class="space-y-1" x-cloak>
                        <div class="grid grid-cols-2 gap-1.5">
                            <template x-for="item in sampleImages" :key="item.name">
                                <button type="button" @click="chooseSample(item.url)" 
                                        :class="previewUrl === item.url ? 'ring-2 ring-primary-600' : 'border-slate-200'"
                                        class="p-1 rounded-lg border bg-white flex items-center gap-1.5 text-left text-[11px] font-medium text-slate-700">
                                    <img :src="item.url" :alt="item.name" class="w-8 h-6 rounded object-cover">
                                    <span class="truncate" x-text="item.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Mode 3: URL -->
                    <div x-show="imageMode === 'url'" x-cloak>
                        <input type="url" name="thumbnail" id="thumbnail" x-model="thumbnail" @input="previewUrl = thumbnail"
                               placeholder="https://..."
                               class="w-full text-xs bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-slate-900">
                    </div>

                    <!-- Preview -->
                    <div class="mt-2 aspect-video bg-slate-900 rounded-lg border border-slate-800 flex items-center justify-center overflow-hidden">
                        <template x-if="previewUrl">
                            <img :src="previewUrl" alt="Preview" class="w-full h-full object-cover">
                        </template>
                        <template x-if="!previewUrl">
                            <span class="text-[11px] text-slate-500">Xem trước ảnh bìa tại đây</span>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="promo_video_url" class="block text-xs font-semibold text-slate-700 mb-1">Link Video giới thiệu Trailer</label>
                    <input type="url" name="promo_video_url" id="promo_video_url" placeholder="https://youtube.com/..."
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
                Lưu & Tiếp tục sang Giáo trình &rarr;
            </button>
        </div>
    </form>

</div>
@endsection
