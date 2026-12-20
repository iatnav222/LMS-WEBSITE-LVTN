@extends('layouts.instructor')

@section('title', 'Tạo Khóa Học Mới')
@section('page_title', 'Tạo khóa học mới (Bước 1/4)')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- STEPPER NAVIGATION (4 BƯỚC) -->
    <div class="bg-white rounded-2xl border border-slate-100 p-4 sm:p-6 shadow-sm">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3 text-xs">
            <div class="flex items-center gap-3 p-3 rounded-xl bg-primary-50 border border-primary-200">
                <span class="w-7 h-7 rounded-lg bg-primary-600 text-white font-bold flex items-center justify-center flex-shrink-0">1</span>
                <div>
                    <span class="font-bold text-primary-900 block leading-tight">Thông tin & Giá</span>
                    <span class="text-[10px] text-primary-600 font-semibold">Đang thực hiện</span>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-400">
                <span class="w-7 h-7 rounded-lg bg-slate-200 text-slate-600 font-bold flex items-center justify-center flex-shrink-0">2</span>
                <div>
                    <span class="font-semibold text-slate-700 block leading-tight">Soạn giáo trình</span>
                    <span class="text-[10px] text-slate-400">Chương & bài học</span>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-400">
                <span class="w-7 h-7 rounded-lg bg-slate-200 text-slate-600 font-bold flex items-center justify-center flex-shrink-0">3</span>
                <div>
                    <span class="font-semibold text-slate-700 block leading-tight">Đề thi Quiz</span>
                    <span class="text-[10px] text-slate-400">Trắc nghiệm</span>
                </div>
            </div>

            <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100 text-slate-400">
                <span class="w-7 h-7 rounded-lg bg-slate-200 text-slate-600 font-bold flex items-center justify-center flex-shrink-0">4</span>
                <div>
                    <span class="font-semibold text-slate-700 block leading-tight">Gửi phê duyệt</span>
                    <span class="text-[10px] text-slate-400">Kiểm duyệt LMS</span>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN FORM -->
    <form action="{{ route('instructor.courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" x-data="{
        title: '',
        slug: '',
        summary: '',
        thumbnail: '',
        previewUrl: '',
        imageMode: 'upload',
        sampleImages: [
            { name: 'Lập trình Web', url: 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&q=80&w=600' },
            { name: 'Di động Mobile', url: 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?auto=format&fit=crop&q=80&w=600' },
            { name: 'Trí tuệ AI & Data', url: 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?auto=format&fit=crop&q=80&w=600' },
            { name: 'CSDL & Cloud', url: 'https://images.unsplash.com/photo-1605379399642-870262d3d051?auto=format&fit=crop&q=80&w=600' }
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
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-circle-info text-primary-600"></i>
                    <span>1. Thông tin giới thiệu khóa học</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Tiêu đề, đường dẫn SEO và mô tả chi tiết nội dung chương trình học.</p>
            </div>

            <div>
                <label for="title" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Tiêu đề khóa học <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="title" id="title" required
                       x-model="title" @input="generateSlug()"
                       placeholder="VD: Xây dựng Hệ thống E-Commerce Chuyên nghiệp với Laravel 11"
                       class="w-full text-sm font-medium bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
            </div>

            <div>
                <label for="slug" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Đường dẫn tĩnh (Slug SEO) <span class="text-rose-500">*</span>
                </label>
                <div class="flex items-center">
                    <span class="inline-flex items-center px-3.5 py-2.5 rounded-l-xl border border-r-0 border-slate-200 bg-slate-100 text-slate-400 text-xs font-medium">
                        edumaster.vn/khoa-hoc/
                    </span>
                    <input type="text" name="slug" id="slug" required
                           x-model="slug"
                           placeholder="xay-dung-he-thong-ecommerce-laravel-11"
                           class="w-full text-sm font-medium bg-slate-50 border border-slate-200 rounded-r-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Danh mục đào tạo <span class="text-rose-500">*</span>
                    </label>
                    <select name="category_id" id="category_id" required
                            class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="">-- Chọn danh mục phù hợp --</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="level" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Cấp độ đối tượng <span class="text-rose-500">*</span>
                    </label>
                    <select name="level" id="level" required
                            class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <option value="all">Mọi cấp độ (All levels)</option>
                        <option value="beginner">Người mới bắt đầu (Beginner)</option>
                        <option value="intermediate" selected>Trung cấp (Intermediate)</option>
                        <option value="advanced">Nâng cao (Advanced)</option>
                    </select>
                </div>
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="summary" class="block text-xs font-bold uppercase tracking-wider text-slate-600">
                        Tóm tắt ngắn (Hiển thị thẻ xem trước)
                    </label>
                    <span class="text-[11px] text-slate-400" x-text="summary.length + '/500 ký tự'"></span>
                </div>
                <textarea name="summary" id="summary" rows="3" maxlength="500"
                          x-model="summary"
                          placeholder="Mô tả súc tích lợi ích và kỹ năng người học đạt được..."
                          class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500"></textarea>
            </div>

            <div>
                <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                    Mô tả chi tiết khóa học
                </label>
                <textarea name="description" id="description" rows="6"
                          placeholder="Nêu rõ yêu cầu tiên quyết, mục tiêu đào tạo..."
                          class="w-full text-sm bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 font-mono"></textarea>
            </div>
        </div>

        <!-- 2. ĐỊNH GIÁ & DOANH THU -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-tags text-emerald-600"></i>
                    <span>2. Cấu hình giá bán & Khuyến mãi</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Thiết lập học phí khóa học. Nếu nhập 0 đ, khóa học sẽ hiển thị Miễn phí.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="original_price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Giá gốc niêm yết (VNĐ) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="original_price" id="original_price" value="800000" min="0" step="10000" required
                               class="w-full text-sm font-bold bg-slate-50 border border-slate-200 rounded-xl pl-4 pr-12 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-slate-400">VNĐ</span>
                    </div>
                </div>

                <div>
                    <label for="price" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Giá bán thực tế (Khuyến mãi) <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="price" id="price" value="399000" min="0" step="10000" required
                               class="w-full text-sm font-bold bg-emerald-50/50 border border-emerald-300 rounded-xl pl-4 pr-12 py-2.5 text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500">
                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-bold text-emerald-600">VNĐ</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-1">Giảng viên nhận 70% doanh thu thực nhận: <span class="text-emerald-700 font-bold">~279.300 đ / lượt mua</span></p>
                </div>
            </div>
        </div>

        <!-- 3. ĐA PHƯƠNG TIỆN QUẢNG BÁ -->
        <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h2 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <i class="fa-solid fa-photo-film text-purple-600"></i>
                    <span>3. Đa phương tiện & Video quảng bá</span>
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Ảnh bìa chất lượng cao 16:9 và video trailer giới thiệu thu hút người học.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 items-start">
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700">
                            Ảnh bìa Thumbnail (Tỉ lệ 16:9)
                        </label>
                        <!-- Mode Tabs -->
                        <div class="flex bg-slate-100 p-0.5 rounded-lg text-[11px] font-semibold">
                            <button type="button" @click="imageMode = 'upload'" :class="imageMode === 'upload' ? 'bg-white text-primary-700 shadow-xs' : 'text-slate-500 hover:text-slate-700'" class="px-2 py-1 rounded-md transition">
                                <i class="fa-solid fa-upload mr-1"></i>Từ máy
                            </button>
                            <button type="button" @click="imageMode = 'presets'" :class="imageMode === 'presets' ? 'bg-white text-primary-700 shadow-xs' : 'text-slate-500 hover:text-slate-700'" class="px-2 py-1 rounded-md transition">
                                <i class="fa-solid fa-images mr-1"></i>Ảnh mẫu
                            </button>
                            <button type="button" @click="imageMode = 'url'" :class="imageMode === 'url' ? 'bg-white text-primary-700 shadow-xs' : 'text-slate-500 hover:text-slate-700'" class="px-2 py-1 rounded-md transition">
                                <i class="fa-solid fa-link mr-1"></i>Link URL
                            </button>
                        </div>
                    </div>

                    <!-- Mode 1: Tải ảnh từ máy tính (Upload) -->
                    <div x-show="imageMode === 'upload'" class="space-y-2">
                        <label for="thumbnail_file" class="cursor-pointer border-2 border-dashed border-slate-300 hover:border-primary-400 bg-slate-50 hover:bg-primary-50/30 rounded-xl p-4 flex flex-col items-center justify-center text-center transition group">
                            <i class="fa-solid fa-cloud-arrow-up text-2xl text-slate-400 group-hover:text-primary-600 mb-1 transition"></i>
                            <span class="text-xs font-bold text-slate-700 group-hover:text-primary-700">Bấm để chọn ảnh từ máy tính</span>
                            <span class="text-[10px] text-slate-400 mt-0.5">Hỗ trợ JPG, PNG, WEBP (Tối đa 3MB)</span>
                            <input type="file" name="thumbnail_file" id="thumbnail_file" accept="image/*" class="hidden" @change="previewFile($event)">
                        </label>
                    </div>

                    <!-- Mode 2: Chọn ảnh mẫu có sẵn (1-Click Presets) -->
                    <div x-show="imageMode === 'presets'" class="space-y-2" x-cloak>
                        <p class="text-[11px] text-slate-500">Bấm chọn 1 ảnh bìa mẫu phù hợp với chủ đề khóa học:</p>
                        <div class="grid grid-cols-2 gap-2">
                            <template x-for="item in sampleImages" :key="item.name">
                                <button type="button" @click="chooseSample(item.url)" 
                                        :class="previewUrl === item.url ? 'ring-2 ring-primary-600 border-transparent' : 'border-slate-200 hover:border-slate-300'"
                                        class="p-1 rounded-xl border bg-white flex items-center gap-2 text-left transition group">
                                    <img :src="item.url" :alt="item.name" class="w-10 h-7 rounded-lg object-cover">
                                    <span class="text-[11px] font-bold text-slate-700 group-hover:text-primary-600 truncate" x-text="item.name"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Mode 3: Dán link URL từ internet -->
                    <div x-show="imageMode === 'url'" class="space-y-2" x-cloak>
                        <input type="url" name="thumbnail" id="thumbnail" x-model="thumbnail" @input="previewUrl = thumbnail"
                               placeholder="https://images.unsplash.com/..."
                               class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                        <p class="text-[10px] text-slate-400">
                            <i class="fa-solid fa-lightbulb text-amber-500 mr-1"></i>
                            <strong>Mẹo lấy link:</strong> Vào Unsplash.com hoặc Google Images &rarr; Chuột phải vào ảnh &rarr; Chọn <em>"Sao chép địa chỉ hình ảnh" (Copy image address)</em> rồi dán vào đây.
                        </p>
                    </div>

                    <!-- KHUNG XEM TRƯỚC ẢNH BÌA (Preview 16:9) -->
                    <div class="aspect-video bg-slate-900 rounded-xl border border-slate-800 flex items-center justify-center overflow-hidden relative shadow-inner">
                        <template x-if="previewUrl">
                            <div class="w-full h-full relative group">
                                <img :src="previewUrl" alt="Preview" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 flex items-center justify-center transition text-white text-xs font-bold">
                                    Ảnh bìa hiển thị thực tế (16:9)
                                </div>
                            </div>
                        </template>
                        <template x-if="!previewUrl">
                            <div class="text-center text-slate-500 p-4">
                                <i class="fa-regular fa-image text-3xl mb-1 text-slate-600"></i>
                                <span class="block text-xs font-medium">Khung xem trước ảnh bìa</span>
                                <span class="text-[10px] text-slate-600 block mt-0.5">Tải ảnh hoặc chọn ảnh mẫu phía trên để xem</span>
                            </div>
                        </template>
                    </div>
                </div>

                <div>
                    <label for="promo_video_url" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        Link Video giới thiệu Trailer
                    </label>
                    <input type="url" name="promo_video_url" id="promo_video_url"
                           placeholder="https://www.youtube.com/watch?v=..."
                           class="w-full text-xs bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    <p class="text-[11px] text-slate-400 mt-2">Dán link YouTube (hoặc video giới thiệu) để hiển thị ở trang giới thiệu khóa học.</p>
                </div>
            </div>
        </div>

        <!-- BOTTOM ACTION BUTTONS -->
        <div class="flex items-center justify-between pt-4">
            <a href="{{ route('instructor.courses.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold hover:bg-slate-100 transition">
                &larr; Hủy & Về danh sách
            </a>
            <button type="submit" class="px-6 py-3 rounded-xl bg-primary-600 hover:bg-primary-500 text-white text-xs font-bold shadow-lg shadow-primary-600/30 transition flex items-center gap-2">
                <span>Lưu thông tin & Tiếp tục sang Giáo trình</span>
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </form>

</div>
@endsection
