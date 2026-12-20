@extends('layouts.instructor')

@section('title', 'Soạn Giáo Trình: ' . $course->title)
@section('page_title', 'Soạn Giáo trình')

@push('styles')
<style>
    .studio-rt-editor:empty:before {
        content: attr(data-placeholder);
        color: #94a3b8;
        pointer-events: none;
    }
    .studio-rt-editor ul { list-style-type: disc; padding-left: 1.4rem; margin: 0.35rem 0; }
    .studio-rt-editor ol { list-style-type: decimal; padding-left: 1.4rem; margin: 0.35rem 0; }
    .studio-rt-editor blockquote { border-left: 3px solid #6366f1; padding-left: 0.75rem; color: #475569; font-style: italic; margin: 0.4rem 0; }
    .studio-rt-editor a { color: #4f46e5; text-decoration: underline; }
    .studio-rt-editor code { background: #e2e8f0; color: #0f172a; padding: 0.1rem 0.35rem; border-radius: 0.25rem; font-family: ui-monospace, SFMono-Regular, Menlo, monospace; font-size: 0.85em; }
    .studio-rt-editor p { margin: 0.25rem 0; }
</style>
@endpush

@section('content')
@php
    $isLocked = $course->status === 'pending';
    $studioConfig = [
        'courseId' => $course->id,
        'courseTitle' => $course->title,
        'courseStatus' => $course->status,
        'isLocked' => $isLocked,
        'csrf' => csrf_token(),
        'previewBaseUrl' => route('instructor.courses.preview', $course->id),
        'routes' => [
            'chapterStore' => route('instructor.chapters.store', $course->id),
            'chapterBase' => url('/instructor/chapters'),
            'lessonBase' => url('/instructor/lessons'),
            'uploadAsset' => route('instructor.lessons.upload-asset'),
            'quizBuilderBase' => url('/instructor/quizzes'),
        ],
        'chapters' => $studioChapters,
    ];
@endphp

<div class="space-y-4" x-data="eduMasterStudio(@js($studioConfig))">

    <!-- PENDING LOCK / REJECTION BANNERS -->
    @if ($isLocked)
        <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs flex items-center gap-3">
            <i class="fa-solid fa-lock text-amber-600 text-sm"></i>
            <div>
                <strong>Chế độ chỉ đọc:</strong> Khóa học đang chờ Ban quản trị phê duyệt. Bạn chỉ có thể xem nội dung và không thể chỉnh sửa trong thời gian này.
            </div>
        </div>
    @elseif ($course->status === 'rejected' && $course->rejection_reason)
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs flex items-start gap-3">
            <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm mt-0.5"></i>
            <div>
                <strong>Khóa học bị từ chối kiểm duyệt:</strong> {{ $course->rejection_reason }}
                <p class="text-rose-700 mt-0.5">Hãy chỉnh sửa lại nội dung giáo trình bên dưới và bấm <strong>Gửi duyệt</strong> lại.</p>
            </div>
        </div>
    @endif

    <!-- TOP COURSE STUDIO TOOLBAR -->
    <div class="bg-white rounded-2xl border border-slate-200 px-5 py-4 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div class="min-w-0">
            <div class="flex items-center gap-2 text-xs text-slate-400 mb-0.5">
                <a href="{{ route('instructor.courses.index') }}" class="text-primary-600 font-semibold hover:underline">
                    &larr; Danh sách khóa học
                </a>
                <span>&bull;</span>
                <a href="{{ route('instructor.courses.edit', $course->id) }}" class="text-slate-500 hover:text-primary-600 hover:underline">
                    Thông tin &amp; Định giá
                </a>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-base sm:text-lg font-extrabold text-slate-900 truncate">{{ $course->title }}</h1>
                @if ($course->status === 'published')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Đang xuất bản</span>
                @elseif ($course->status === 'pending')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200">Đang chờ duyệt</span>
                @elseif ($course->status === 'rejected')
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">Bị từ chối</span>
                @else
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-600 border border-slate-200">Bản nháp</span>
                @endif
            </div>
            <p class="text-xs text-slate-500 mt-0.5">
                <span x-text="chapters.length"></span> chương &bull; <span x-text="allLessons().length"></span> bài học
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2 text-xs flex-shrink-0">
            <!-- Save Status Indicator -->
            <template x-if="!isLocked && currentLesson">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg border text-[11px] font-semibold"
                      :class="saveError ? 'bg-rose-50 border-rose-200 text-rose-700' : (saving ? 'bg-indigo-50 border-indigo-200 text-indigo-700' : (dirty ? 'bg-amber-50 border-amber-200 text-amber-700' : 'bg-emerald-50 border-emerald-200 text-emerald-700'))">
                    <i class="fa-solid" :class="saveError ? 'fa-triangle-exclamation' : (saving ? 'fa-spinner fa-spin' : (dirty ? 'fa-circle-dot' : 'fa-cloud-check'))"></i>
                    <span x-text="saveError ? saveError : (saving ? 'Đang lưu...' : (dirty ? 'Chưa lưu thay đổi' : ('Đã lưu lúc ' + lastSavedAt)))"></span>
                </span>
            </template>

            <!-- Explicit Save Button -->
            <template x-if="!isLocked && currentLesson">
                <button type="button" @click="saveCurrentLesson(true)" :disabled="saving"
                        class="px-3.5 py-2 rounded-xl bg-primary-600 hover:bg-primary-500 disabled:opacity-50 text-white font-bold shadow-xs transition flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>Lưu bài học</span>
                </button>
            </template>

            <!-- Preview as Student (Mở đúng Phòng học Dark Mode của EduMaster) -->
            <a :href="previewUrl()" target="_blank"
               class="px-3.5 py-2 rounded-xl border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold transition flex items-center gap-1.5">
                <i class="fa-solid fa-eye"></i>
                <span>Xem thử như Học viên</span>
            </a>

            <!-- Submit for Review -->
            @if (!$isLocked)
                <form action="{{ route('instructor.courses.submit-for-review', $course->id) }}" method="POST"
                      onsubmit="return confirm('Bạn có chắc chắn muốn gửi khóa học này tới Ban quản trị kiểm duyệt?')">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold shadow-xs transition flex items-center gap-1.5">
                        <i class="fa-solid fa-paper-plane text-[11px]"></i>
                        <span>Gửi duyệt</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- ========================================================== -->
    <!-- MAIN 2-COLUMN EDUMASTER STUDIO WORKSPACE -->
    <!-- ========================================================== -->
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-5 items-start">

        <!-- LEFT COLUMN (4/12): CẤU TRÚC GIÁO TRÌNH -->
        <aside class="xl:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden xl:sticky xl:top-2">
            <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="text-xs font-extrabold uppercase tracking-wider text-slate-800">Cấu trúc Giáo trình</h2>
                    <p class="text-[11px] text-slate-400 mt-0.5">Chọn bài để soạn nội dung ở khung bên phải</p>
                </div>
                <button type="button" x-show="!isLocked" @click="addChapter()" :disabled="busyAction"
                        class="px-3 py-1.5 rounded-lg bg-primary-600 hover:bg-primary-500 disabled:opacity-50 text-white text-[11px] font-bold shadow-xs transition">
                    + Chương
                </button>
            </div>

            <!-- Chapters & Lessons List -->
            <div class="p-3 space-y-3 text-xs max-h-[72vh] overflow-y-auto">
                <template x-if="chapters.length === 0">
                    <div class="py-10 text-center text-slate-400 space-y-2">
                        <i class="fa-solid fa-folder-open text-2xl text-slate-300"></i>
                        <p>Khóa học chưa có chương học nào.</p>
                        <button type="button" x-show="!isLocked" @click="addChapter()"
                                class="px-3.5 py-1.5 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold">
                            + Tạo chương đầu tiên
                        </button>
                    </div>
                </template>

                <template x-for="(chapter, cIdx) in chapters" :key="chapter.id">
                    <div class="rounded-xl border border-slate-200 overflow-hidden bg-white">
                        <!-- Chapter Header -->
                        <div class="px-3 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between gap-1.5 group">
                            <button type="button" @click="chapter.collapsed = !chapter.collapsed" class="text-slate-400 hover:text-slate-700 w-4 flex-shrink-0">
                                <i class="fa-solid fa-chevron-down text-[10px] transition" :class="chapter.collapsed ? '-rotate-90' : ''"></i>
                            </button>
                            <input type="text" x-model="chapter.title" :disabled="isLocked"
                                   @change="updateChapterTitle(chapter)"
                                   class="flex-1 min-w-0 bg-transparent font-bold text-slate-800 text-xs focus:bg-white focus:outline-none focus:ring-1 focus:ring-primary-400 rounded px-1.5 py-0.5 truncate disabled:opacity-80">
                            <button type="button" x-show="!isLocked" @click="deleteChapter(chapter, cIdx)" title="Xóa chương"
                                    class="opacity-0 group-hover:opacity-100 text-slate-300 hover:text-rose-500 p-1 transition flex-shrink-0">
                                <i class="fa-regular fa-trash-can text-[11px]"></i>
                            </button>
                        </div>

                        <!-- Lessons inside Chapter -->
                        <div x-show="!chapter.collapsed" class="p-1.5 space-y-1">
                            <template x-if="chapter.lessons.length === 0">
                                <p class="text-[11px] text-slate-400 italic text-center py-2">Chưa có bài học trong chương này.</p>
                            </template>

                            <template x-for="lesson in chapter.lessons" :key="lesson.id">
                                <button type="button" @click="selectLesson(chapter.id, lesson.id)"
                                        :class="selectedLessonId === lesson.id ? 'bg-primary-50 border-primary-300 text-primary-800 font-bold shadow-2xs' : 'border-transparent text-slate-600 hover:bg-slate-50'"
                                        class="w-full px-2.5 py-2 rounded-lg border flex items-center justify-between gap-2 text-left transition">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-md flex items-center justify-center text-[10px] flex-shrink-0"
                                              :class="lesson.kind === 'exam' ? 'bg-purple-100 text-purple-700' : 'bg-indigo-100 text-indigo-700'">
                                            <i class="fa-solid" :class="lesson.kind === 'exam' ? 'fa-clipboard-question' : 'fa-book-open'"></i>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="truncate text-xs leading-tight" x-text="lesson.title"></p>
                                            <p class="text-[10px] text-slate-400 mt-0.5 flex items-center flex-wrap gap-1 font-normal">
                                                <span x-text="lesson.kind === 'exam' ? ('Đề thi • ' + (lesson.exam?.questions?.length || 0) + ' câu') : ((lesson.blocks?.length || 0) + ' khối')"></span>
                                                <span x-show="(lesson.resources || []).length > 0" class="text-amber-600 font-semibold">
                                                    &bull; <i class="fa-solid fa-paperclip text-[9px]"></i> <span x-text="(lesson.resources || []).length"></span>
                                                </span>
                                                <span x-show="lesson.freePreview" class="text-emerald-600 font-bold">&bull; Học thử</span>
                                            </p>
                                        </div>
                                    </div>
                                </button>
                            </template>

                            <!-- Quick Add 2 Clear Types: Bài giảng OR Đề thi Quiz -->
                            <div x-show="!isLocked" class="grid grid-cols-2 gap-1.5 pt-1.5 mt-1 border-t border-slate-100">
                                <button type="button" @click="addLesson(chapter, 'article')" :disabled="busyAction"
                                        class="py-1.5 px-2 rounded-lg bg-slate-50 hover:bg-primary-50 text-slate-600 hover:text-primary-700 text-[11px] font-semibold transition text-center">
                                    + Bài giảng
                                </button>
                                <button type="button" @click="addLesson(chapter, 'quiz')" :disabled="busyAction"
                                        class="py-1.5 px-2 rounded-lg bg-slate-50 hover:bg-purple-50 text-slate-600 hover:text-purple-700 text-[11px] font-semibold transition text-center">
                                    + Đề thi Quiz
                                </button>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </aside>

        <!-- RIGHT COLUMN (8/12): KHÔNG GIAN SOẠN THẢO TẬP TRUNG -->
        <section class="xl:col-span-8 space-y-4 pb-16">
            <template x-if="!currentLesson">
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3 shadow-xs">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-500 mx-auto flex items-center justify-center text-2xl">
                        <i class="fa-solid fa-layer-group"></i>
                    </div>
                    <h3 class="text-sm font-bold text-slate-800">Chưa có bài học nào được chọn</h3>
                    <p class="text-xs text-slate-500 max-w-md mx-auto">
                        Hãy chọn một bài học ở cột <strong>Cấu trúc Giáo trình</strong> bên trái, hoặc bấm <strong>+ Bài giảng</strong> / <strong>+ Đề thi Quiz</strong> để bắt đầu soạn nội dung.
                    </p>
                </div>
            </template>

            <template x-if="currentLesson">
                <div class="space-y-4">
                    <!-- CARD 1: CẤU HÌNH BÀI HỌC GỌN GÀNG NGAY ĐẦU TRANG -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-3.5">
                            <div class="flex items-center gap-2 text-xs">
                                <span class="px-2.5 py-1 rounded-lg font-bold"
                                      :class="currentLesson.kind === 'exam' ? 'bg-purple-50 text-purple-700 border border-purple-200' : 'bg-indigo-50 text-indigo-700 border border-indigo-200'">
                                    <i class="fa-solid mr-1" :class="currentLesson.kind === 'exam' ? 'fa-clipboard-question' : 'fa-layer-group'"></i>
                                    <span x-text="currentLesson.kind === 'exam' ? 'Đề thi Trắc nghiệm Chính thức (Chấm điểm & Cấp chứng chỉ)' : 'Bài giảng Đa phương tiện (Ghép khối nội dung + Tài liệu)'"></span>
                                </span>
                            </div>

                            <div class="flex items-center gap-3">
                                <template x-if="currentLesson.kind === 'exam' && currentLesson.quizId">
                                    <a :href="routes.quizBuilderBase + '/' + currentLesson.quizId + '/builder'"
                                       class="text-xs font-semibold text-purple-600 hover:underline">
                                        <i class="fa-solid fa-up-right-from-square mr-1 text-[10px]"></i>Mở trang Ngân hàng Quiz
                                    </a>
                                </template>
                                <button type="button" x-show="!isLocked" @click="deleteCurrentLesson()"
                                        class="text-xs font-semibold text-rose-500 hover:text-rose-700 hover:underline">
                                    <i class="fa-regular fa-trash-can mr-1"></i>Xóa bài này
                                </button>
                            </div>
                        </div>

                        <!-- Inline Lesson Settings Row -->
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end text-xs">
                            <div class="md:col-span-6">
                                <label class="block font-bold text-slate-700 mb-1">Tiêu đề bài học <span class="text-rose-500">*</span></label>
                                <input type="text" x-model="currentLesson.title" :disabled="isLocked" @input="markDirty()"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 text-sm font-bold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 disabled:opacity-70">
                            </div>

                            <div class="md:col-span-3">
                                <label class="block font-bold text-slate-700 mb-1">Thời lượng (phút)</label>
                                <input type="number" x-model.number="currentLesson.duration" :disabled="isLocked" @input="markDirty()" min="1" max="600"
                                       class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500 disabled:opacity-70">
                            </div>

                            <div class="md:col-span-3">
                                <label class="flex items-center justify-between p-2.5 rounded-xl border transition"
                                       :class="[currentLesson.freePreview ? 'bg-emerald-50 border-emerald-300 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600', isLocked ? 'opacity-70 cursor-not-allowed' : 'cursor-pointer']">
                                    <span class="font-bold">Học thử Free</span>
                                    <input type="checkbox" x-model="currentLesson.freePreview" :disabled="isLocked" @change="markDirty()" class="w-4 h-4 text-emerald-600 rounded">
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- ================================================== -->
                    <!-- CHẾ ĐỘ A: SOẠN BÀI GIẢNG ĐA KHỐI + TÀI LIỆU -->
                    <!-- ================================================== -->
                    <template x-if="currentLesson.kind === 'content'">
                        <div class="space-y-4">
                            <!-- Blocks List -->
                            <template x-for="(block, bIdx) in currentLesson.blocks" :key="block.id">
                                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                                    <!-- Block Card Header -->
                                    <div class="px-4 py-2.5 bg-slate-50 border-b border-slate-100 flex items-center justify-between text-xs">
                                        <div class="flex items-center gap-2 font-bold text-slate-700">
                                            <span class="w-6 h-6 rounded-lg flex items-center justify-center text-[11px]" :class="blockBadgeColor(block.type)">
                                                <i class="fa-solid" :class="blockIcon(block.type)"></i>
                                            </span>
                                            <span x-text="'Khối ' + (bIdx + 1) + ': ' + blockLabel(block.type)"></span>
                                        </div>
                                        <div x-show="!isLocked" class="flex items-center gap-1 text-slate-400">
                                            <button type="button" @click="moveBlock(bIdx, -1)" :disabled="bIdx === 0" title="Đưa lên"
                                                    class="p-1.5 rounded-lg hover:bg-slate-200 hover:text-slate-800 disabled:opacity-30"><i class="fa-solid fa-arrow-up text-[11px]"></i></button>
                                            <button type="button" @click="moveBlock(bIdx, 1)" :disabled="bIdx === currentLesson.blocks.length - 1" title="Đưa xuống"
                                                    class="p-1.5 rounded-lg hover:bg-slate-200 hover:text-slate-800 disabled:opacity-30"><i class="fa-solid fa-arrow-down text-[11px]"></i></button>
                                            <button type="button" @click="deleteBlock(bIdx)" title="Xóa khối"
                                                    class="p-1.5 rounded-lg hover:bg-rose-50 hover:text-rose-600"><i class="fa-regular fa-trash-can text-[11px]"></i></button>
                                        </div>
                                    </div>

                                    <!-- Block Body -->
                                    <div class="p-4 sm:p-5 text-xs space-y-3">
                                        <!-- 1. VIDEO BLOCK -->
                                        <template x-if="block.type === 'video'">
                                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                                                <div class="md:col-span-6 space-y-3">
                                                    <div>
                                                        <label class="block font-semibold text-slate-600 mb-1">Link Video Embed (YouTube / Vimeo / MP4)</label>
                                                        <input type="url" x-model="block.url" :disabled="isLocked" @input="markDirty()" placeholder="https://www.youtube.com/watch?v=..."
                                                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-900">
                                                    </div>
                                                    <div>
                                                        <label class="block font-semibold text-slate-600 mb-1">Tiêu đề / Mô tả video</label>
                                                        <input type="text" x-model="block.caption" :disabled="isLocked" @input="markDirty()" placeholder="VD: Video hướng dẫn thực hành"
                                                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200">
                                                    </div>
                                                </div>
                                                <div class="md:col-span-6 aspect-video rounded-xl bg-slate-900 overflow-hidden flex items-center justify-center">
                                                    <template x-if="getVideoEmbed(block.url).type === 'iframe'">
                                                        <iframe :src="getVideoEmbed(block.url).src" class="w-full h-full border-0" allowfullscreen></iframe>
                                                    </template>
                                                    <template x-if="getVideoEmbed(block.url).type === 'mp4'">
                                                        <video :src="getVideoEmbed(block.url).src" controls class="w-full h-full"></video>
                                                    </template>
                                                    <template x-if="getVideoEmbed(block.url).type === 'none'">
                                                        <span class="text-slate-400 text-xs"><i class="fa-solid fa-play mr-1"></i>Xem trước Video tại đây</span>
                                                    </template>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- 2. HEADING BLOCK -->
                                        <template x-if="block.type === 'heading'">
                                            <input type="text" x-model="block.text" :disabled="isLocked" @input="markDirty()" placeholder="Nhập tiêu đề mục lớn..."
                                                   class="w-full text-base font-extrabold text-slate-900 px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                        </template>

                                        <!-- 3. RICH-TEXT BLOCK (WYSIWYG ĐA ĐỊNH DẠNG) -->
                                        <template x-if="block.type === 'text'">
                                            <div class="rounded-xl border border-slate-200 overflow-hidden bg-white focus-within:ring-2 focus-within:ring-primary-500">
                                                <!-- Rich-Text Formatting Toolbar -->
                                                <div x-show="!isLocked" class="px-2.5 py-1.5 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center gap-1 text-slate-600">
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'bold')" title="In đậm (Ctrl+B)"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 font-extrabold transition flex items-center justify-center">B</button>
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'italic')" title="In nghiêng (Ctrl+I)"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 italic font-serif font-bold transition flex items-center justify-center">I</button>
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'underline')" title="Gạch chân (Ctrl+U)"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 underline font-bold transition flex items-center justify-center">U</button>
                                                    <span class="w-px h-4 bg-slate-300 mx-0.5"></span>
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'insertUnorderedList')" title="Danh sách dấu chấm"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 transition flex items-center justify-center"><i class="fa-solid fa-list-ul text-[11px]"></i></button>
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'insertOrderedList')" title="Danh sách đánh số"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 transition flex items-center justify-center"><i class="fa-solid fa-list-ol text-[11px]"></i></button>
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'formatBlock', 'BLOCKQUOTE')" title="Trích dẫn"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 transition flex items-center justify-center"><i class="fa-solid fa-quote-left text-[11px]"></i></button>
                                                    <span class="w-px h-4 bg-slate-300 mx-0.5"></span>
                                                    <button type="button" @mousedown.prevent="wrapRtInlineCode($event, block)" title="Mã inline (code)"
                                                            class="px-2 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 font-mono text-[11px] font-bold transition flex items-center justify-center">&lt;/&gt;</button>
                                                    <button type="button" @mousedown.prevent="insertRtLink($event, block)" title="Chèn liên kết URL"
                                                            class="w-7 h-7 rounded-md hover:bg-slate-200 hover:text-slate-900 transition flex items-center justify-center"><i class="fa-solid fa-link text-[11px]"></i></button>
                                                    <button type="button" @mousedown.prevent="execRtCommand($event, block, 'removeFormat')" title="Xóa định dạng"
                                                            class="w-7 h-7 rounded-md hover:bg-rose-50 hover:text-rose-600 transition flex items-center justify-center ml-auto"><i class="fa-solid fa-eraser text-[11px]"></i></button>
                                                </div>

                                                <!-- Contenteditable Rich-Text Area -->
                                                <div :contenteditable="!isLocked"
                                                     data-rt-editor="true"
                                                     data-placeholder="Viết nội dung lý thuyết, phân tích bài học (hỗ trợ bôi đậm, in nghiêng, danh sách, chèn link, code inline)..."
                                                     x-init="$el.innerHTML = normalizeRichText(block.text)"
                                                     @input="block.text = $el.innerHTML; markDirty()"
                                                     class="studio-rt-editor min-h-[110px] p-3.5 text-sm text-slate-700 leading-relaxed focus:outline-none bg-white"
                                                     :class="isLocked ? 'bg-slate-50 opacity-80' : ''"></div>
                                            </div>
                                        </template>

                                        <!-- 4. IMAGE BLOCK (REAL SERVER UPLOAD + URL) -->
                                        <template x-if="block.type === 'image'">
                                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start">
                                                <div class="md:col-span-6 space-y-2.5">
                                                    <div>
                                                        <label class="block font-semibold text-slate-600 mb-1">Dán URL ảnh hoặc tải ảnh từ máy</label>
                                                        <input type="url" x-model="block.url" :disabled="isLocked" @input="markDirty()" placeholder="https://..."
                                                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200">
                                                    </div>
                                                    <div x-show="!isLocked">
                                                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-primary-50 hover:bg-primary-100 text-primary-700 font-bold cursor-pointer transition">
                                                            <i class="fa-solid" :class="uploading ? 'fa-spinner fa-spin' : 'fa-upload'"></i>
                                                            <span>Tải ảnh lên máy chủ (≤ 5MB)</span>
                                                            <input type="file" accept="image/*" @change="uploadBlockImage($event, block)" class="hidden">
                                                        </label>
                                                    </div>
                                                    <input type="text" x-model="block.caption" :disabled="isLocked" @input="markDirty()" placeholder="Chú thích hình ảnh..."
                                                           class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200">
                                                </div>
                                                <div class="md:col-span-6 aspect-video rounded-xl bg-slate-100 border border-slate-200 overflow-hidden flex items-center justify-center">
                                                    <template x-if="block.url"><img :src="block.url" class="w-full h-full object-cover"></template>
                                                    <template x-if="!block.url"><span class="text-slate-400">Chưa có hình ảnh</span></template>
                                                </div>
                                            </div>
                                        </template>

                                        <!-- 5. CALLOUT / MẸO BLOCK -->
                                        <template x-if="block.type === 'callout'">
                                            <div class="space-y-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="font-semibold text-slate-500">Kiểu hộp:</span>
                                                    <button type="button" :disabled="isLocked" @click="block.style='tip'; markDirty()" :class="block.style==='tip' ? 'bg-primary-600 text-white' : 'bg-slate-100 text-slate-600'" class="px-2.5 py-1 rounded-md font-bold">💡 Mẹo</button>
                                                    <button type="button" :disabled="isLocked" @click="block.style='warning'; markDirty()" :class="block.style==='warning' ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-600'" class="px-2.5 py-1 rounded-md font-bold">⚠️ Lưu ý</button>
                                                    <button type="button" :disabled="isLocked" @click="block.style='success'; markDirty()" :class="block.style==='success' ? 'bg-emerald-600 text-white' : 'bg-slate-100 text-slate-600'" class="px-2.5 py-1 rounded-md font-bold">✅ Tóm tắt</button>
                                                </div>
                                                <textarea x-model="block.text" :disabled="isLocked" @input="markDirty()" rows="2"
                                                          :class="block.style==='warning' ? 'bg-amber-50 border-amber-200 text-amber-900' : (block.style==='success' ? 'bg-emerald-50 border-emerald-200 text-emerald-900' : 'bg-primary-50 border-primary-200 text-primary-900')"
                                                          class="w-full p-3 rounded-xl border text-xs sm:text-sm font-medium focus:outline-none"></textarea>
                                            </div>
                                        </template>

                                        <!-- 6. CODE BLOCK -->
                                        <template x-if="block.type === 'code'">
                                            <div class="space-y-2">
                                                <select x-model="block.language" :disabled="isLocked" @change="markDirty()" class="px-2.5 py-1 rounded-lg bg-slate-100 border border-slate-200 font-mono text-[11px] font-bold">
                                                    <option value="php">PHP / Laravel</option>
                                                    <option value="javascript">JavaScript</option>
                                                    <option value="sql">MySQL / SQL</option>
                                                    <option value="html">HTML / Blade</option>
                                                    <option value="python">Python</option>
                                                    <option value="bash">Terminal / Bash</option>
                                                </select>
                                                <textarea x-model="block.code" :disabled="isLocked" @input="markDirty()" rows="5" spellcheck="false"
                                                          class="w-full p-3.5 rounded-xl bg-slate-900 text-emerald-300 font-mono text-xs focus:outline-none"></textarea>
                                            </div>
                                        </template>

                                        <!-- 7. ACCORDION BLOCK -->
                                        <template x-if="block.type === 'accordion'">
                                            <div class="space-y-2">
                                                <template x-for="(it, idx) in block.items" :key="idx">
                                                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-200 space-y-1.5">
                                                        <div class="flex items-center justify-between gap-2">
                                                            <input type="text" x-model="it.title" :disabled="isLocked" @input="markDirty()" class="flex-1 font-bold text-slate-900 bg-transparent focus:outline-none">
                                                            <button type="button" x-show="!isLocked && block.items.length > 1" @click="block.items.splice(idx, 1); markDirty()" class="text-slate-400 hover:text-rose-500"><i class="fa-solid fa-xmark"></i></button>
                                                        </div>
                                                        <textarea x-model="it.body" :disabled="isLocked" @input="markDirty()" rows="2" class="w-full text-slate-600 bg-transparent focus:outline-none resize-none"></textarea>
                                                    </div>
                                                </template>
                                                <button type="button" x-show="!isLocked" @click="block.items.push({ title: 'Mục mới', body: 'Nội dung...' }); markDirty()" class="font-bold text-primary-600 hover:underline">+ Thêm mục xổ xuống</button>
                                            </div>
                                        </template>

                                        <!-- 8. QUICK CHECK BLOCK (ÔN TẬP NHANH TRONG BÀI) -->
                                        <template x-if="block.type === 'quick_check'">
                                            <div class="space-y-3">
                                                <div class="p-2.5 rounded-lg bg-sky-50 border border-sky-200 text-sky-800 text-[11px]">
                                                    <i class="fa-solid fa-circle-info mr-1"></i>
                                                    <strong>Ôn tập nhanh (Không tính điểm chứng chỉ):</strong> Học viên chọn đáp án để xem giải thích ngay trong bài giảng. Để tạo bài thi tính điểm có đếm giờ, chọn <em>"+ Đề thi Quiz"</em> ở cột trái.
                                                </div>
                                                <input type="text" x-model="block.question" :disabled="isLocked" @input="markDirty()" placeholder="Nhập câu hỏi ôn tập nhanh..."
                                                       class="w-full font-bold text-sm px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-900">
                                                <div class="space-y-1.5">
                                                    <template x-for="(opt, oIdx) in block.options" :key="oIdx">
                                                        <div class="flex items-center gap-2 p-2 rounded-lg border" :class="block.correctIndex === oIdx ? 'bg-emerald-50 border-emerald-300' : 'bg-white border-slate-200'">
                                                            <input type="radio" :name="'qc_' + block.id" :disabled="isLocked" :checked="block.correctIndex === oIdx" @change="block.correctIndex = oIdx; markDirty()">
                                                            <input type="text" x-model="block.options[oIdx]" :disabled="isLocked" @input="markDirty()" class="flex-1 bg-transparent focus:outline-none">
                                                            <span x-show="block.correctIndex === oIdx" class="text-[10px] font-bold text-emerald-700">Đáp án đúng</span>
                                                            <button type="button" x-show="!isLocked && block.options.length > 2" @click="block.options.splice(oIdx, 1); if(block.correctIndex >= block.options.length) block.correctIndex = 0; markDirty()" class="text-slate-400 hover:text-rose-500 px-1"><i class="fa-solid fa-xmark"></i></button>
                                                        </div>
                                                    </template>
                                                </div>
                                                <button type="button" x-show="!isLocked && block.options.length < 5" @click="block.options.push('Phương án mới'); markDirty()" class="text-[11px] font-bold text-sky-600 hover:underline">+ Thêm phương án</button>
                                                <input type="text" x-model="block.explanation" :disabled="isLocked" @input="markDirty()" placeholder="Giải thích ngắn khi học viên kiểm tra đáp án..."
                                                       class="w-full px-3 py-2 rounded-lg bg-amber-50 border border-amber-200 text-amber-900">
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>

                            <!-- THANH CÔNG CỤ THÊM KHỐI NỘI DUNG -->
                            <div x-show="!isLocked" class="bg-white rounded-2xl border-2 border-dashed border-slate-300 p-4 space-y-2.5">
                                <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 text-center">
                                    + Thêm khối nội dung vào bài giảng này
                                </p>
                                <div class="flex flex-wrap items-center justify-center gap-2 text-xs">
                                    <button type="button" @click="addBlock('video')" class="px-3 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold transition"><i class="fa-solid fa-play mr-1.5"></i>Video</button>
                                    <button type="button" @click="addBlock('heading')" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition"><i class="fa-solid fa-heading mr-1.5"></i>Tiêu đề</button>
                                    <button type="button" @click="addBlock('text')" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition"><i class="fa-solid fa-align-left mr-1.5"></i>Văn bản</button>
                                    <button type="button" @click="addBlock('image')" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition"><i class="fa-regular fa-image mr-1.5"></i>Hình ảnh</button>
                                    <button type="button" @click="addBlock('callout')" class="px-3 py-2 rounded-xl bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold transition"><i class="fa-solid fa-lightbulb mr-1.5"></i>Ghi chú / Mẹo</button>
                                    <button type="button" @click="addBlock('code')" class="px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-emerald-300 font-bold transition"><i class="fa-solid fa-code mr-1.5"></i>Mã nguồn</button>
                                    <button type="button" @click="addBlock('accordion')" class="px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold transition"><i class="fa-solid fa-bars-staggered mr-1.5"></i>Accordion</button>
                                    <button type="button" @click="addBlock('quick_check')" class="px-3 py-2 rounded-xl bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 font-bold transition"><i class="fa-solid fa-circle-question mr-1.5"></i>Ôn tập nhanh</button>
                                </div>
                            </div>

                            <!-- CARD TÀI LIỆU ĐÍNH KÈM BÀI HỌC (UPLOAD THẬT + LINK NGOÀI) -->
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                                <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center text-xs">
                                            <i class="fa-solid fa-paperclip"></i>
                                        </span>
                                        <div>
                                            <h3 class="text-xs font-extrabold text-slate-800">
                                                Tài liệu đính kèm bài học
                                                <span class="ml-1 px-1.5 py-0.5 rounded-md bg-slate-200 text-slate-700 text-[10px]" x-text="(currentLesson.resources || []).length"></span>
                                            </h3>
                                            <p class="text-[11px] text-slate-400">Slide PDF, Source code (.zip), file bài tập (.docx/.xlsx) hoặc link tham khảo (GitHub, Drive)</p>
                                        </div>
                                    </div>

                                    <div x-show="!isLocked" class="flex items-center gap-2 text-xs">
                                        <label class="px-3 py-1.5 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold cursor-pointer transition shadow-xs">
                                            <i class="fa-solid mr-1" :class="uploading ? 'fa-spinner fa-spin' : 'fa-cloud-arrow-up'"></i>
                                            <span x-text="uploading ? 'Đang tải...' : 'Tải file từ máy'"></span>
                                            <input type="file" multiple accept=".pdf,.zip,.rar,.ppt,.pptx,.doc,.docx,.xls,.xlsx,.txt,.sql,.csv,.png,.jpg,.jpeg"
                                                   @change="uploadResourceFiles($event)" class="hidden">
                                        </label>
                                        <button type="button" @click="showLinkForm = !showLinkForm"
                                                class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 hover:bg-slate-100 text-slate-700 font-bold transition">
                                            <i class="fa-solid fa-link mr-1 text-primary-600"></i>+ Thêm link ngoài
                                        </button>
                                    </div>
                                </div>

                                <!-- Form thêm link ngoài -->
                                <div x-show="showLinkForm && !isLocked" x-transition class="px-5 py-3.5 bg-primary-50/50 border-b border-primary-100 grid grid-cols-1 sm:grid-cols-12 gap-2.5 items-end text-xs">
                                    <div class="sm:col-span-5">
                                        <label class="block font-bold text-slate-700 mb-1">Tên tài liệu / liên kết</label>
                                        <input type="text" x-model="newLinkTitle" placeholder="VD: Source Code mẫu trên GitHub"
                                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    </div>
                                    <div class="sm:col-span-5">
                                        <label class="block font-bold text-slate-700 mb-1">Đường dẫn (URL)</label>
                                        <input type="url" x-model="newLinkUrl" placeholder="https://github.com/..."
                                               class="w-full px-3 py-2 rounded-lg bg-white border border-slate-200 focus:outline-none focus:ring-2 focus:ring-primary-500">
                                    </div>
                                    <div class="sm:col-span-2 flex gap-1.5">
                                        <button type="button" @click="addExternalResource()" class="flex-1 py-2 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold">Thêm</button>
                                        <button type="button" @click="showLinkForm = false" class="px-2.5 py-2 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-slate-800"><i class="fa-solid fa-xmark"></i></button>
                                    </div>
                                </div>

                                <!-- Danh sách tài liệu -->
                                <div class="p-4 space-y-2 text-xs">
                                    <template x-if="(currentLesson.resources || []).length === 0">
                                        <p class="text-center text-slate-400 py-4 text-xs">Chưa có tài liệu nào đính kèm cho bài giảng này.</p>
                                    </template>

                                    <template x-for="(res, rIdx) in (currentLesson.resources || [])" :key="res.id">
                                        <div class="flex items-center justify-between gap-3 p-3 rounded-xl bg-slate-50 border border-slate-200 hover:border-slate-300 transition">
                                            <div class="flex items-center gap-3 min-w-0 flex-1">
                                                <span class="w-9 h-9 rounded-lg flex items-center justify-center text-xs font-extrabold flex-shrink-0"
                                                      :class="resourceBadge(res.ext).cls">
                                                    <i class="fa-solid" :class="resourceBadge(res.ext).icon"></i>
                                                </span>
                                                <div class="min-w-0 flex-1">
                                                    <input type="text" x-model="res.title" :disabled="isLocked" @input="markDirty()"
                                                           class="w-full font-bold text-slate-800 bg-transparent focus:bg-white focus:outline-none focus:ring-1 focus:ring-primary-400 rounded px-1 -ml-1 truncate">
                                                    <p class="text-[11px] text-slate-400 truncate mt-0.5">
                                                        <span class="uppercase font-bold" x-text="res.ext"></span>
                                                        <span x-show="res.size"> &bull; <span x-text="res.size"></span></span>
                                                        <span x-show="res.kind === 'link'"> &bull; <span x-text="res.url"></span></span>
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="flex items-center gap-1 flex-shrink-0">
                                                <a :href="res.url" target="_blank" title="Mở / Tải thử"
                                                   class="p-2 rounded-lg text-slate-400 hover:bg-primary-50 hover:text-primary-600 transition">
                                                    <i class="fa-solid" :class="res.kind === 'link' ? 'fa-arrow-up-right-from-square' : 'fa-download'"></i>
                                                </a>
                                                <button type="button" x-show="!isLocked" @click="deleteResource(rIdx)" title="Gỡ tài liệu"
                                                        class="p-2 rounded-lg text-slate-400 hover:bg-rose-50 hover:text-rose-600 transition">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- ================================================== -->
                    <!-- CHẾ ĐỘ B: SOẠN ĐỀ THI QUIZ CHÍNH THỨC (4 BẢNG CSDL) -->
                    <!-- ================================================== -->
                    <template x-if="currentLesson.kind === 'exam'">
                        <div class="space-y-4">
                            <div class="bg-white rounded-2xl border border-purple-200 p-5 shadow-xs space-y-4 text-xs">
                                <div class="border-b border-slate-100 pb-3">
                                    <h3 class="text-sm font-bold text-purple-900">Quy chế Đề thi Chính thức (Tính điểm &amp; Xét cấp Chứng chỉ)</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">Dữ liệu đồng bộ trực tiếp với Ngân hàng Đề thi Quiz và hệ thống chấm điểm tự động của Học viên.</p>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Tỷ lệ % điểm đạt yêu cầu</label>
                                        <input type="number" x-model.number="currentLesson.exam.passPercentage" :disabled="isLocked" @input="markDirty()" min="10" max="100"
                                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 font-bold text-emerald-700">
                                    </div>
                                    <div>
                                        <label class="block font-bold text-slate-700 mb-1">Thời gian làm bài đếm ngược (phút)</label>
                                        <input type="number" x-model.number="currentLesson.exam.timeLimit" :disabled="isLocked" @input="markDirty()" min="1" max="180"
                                               class="w-full px-3.5 py-2 rounded-xl bg-slate-50 border border-slate-200 font-bold text-slate-900">
                                    </div>
                                </div>
                            </div>

                            <template x-for="(q, qIdx) in currentLesson.exam.questions" :key="q.id">
                                <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-xs space-y-3 text-xs">
                                    <div class="flex items-center justify-between">
                                        <span class="px-2.5 py-1 rounded-lg bg-purple-100 text-purple-800 font-bold" x-text="'Câu hỏi ' + (qIdx + 1)"></span>
                                        <button type="button" x-show="!isLocked && currentLesson.exam.questions.length > 1"
                                                @click="currentLesson.exam.questions.splice(qIdx, 1); markDirty()"
                                                class="text-rose-500 hover:underline font-semibold">Xóa câu</button>
                                    </div>
                                    <input type="text" x-model="q.question" :disabled="isLocked" @input="markDirty()" placeholder="Nhập nội dung câu hỏi..."
                                           class="w-full px-3.5 py-2.5 rounded-xl bg-slate-50 border border-slate-200 font-bold text-sm text-slate-900">
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                        <template x-for="(opt, oIdx) in q.options" :key="oIdx">
                                            <div class="flex items-center gap-2 p-2.5 rounded-xl border" :class="q.correctIndex === oIdx ? 'bg-emerald-50 border-emerald-300' : 'bg-white border-slate-200'">
                                                <input type="radio" :name="'exam_q_' + q.id" :disabled="isLocked" :checked="q.correctIndex === oIdx" @change="q.correctIndex = oIdx; markDirty()">
                                                <input type="text" x-model="q.options[oIdx]" :disabled="isLocked" @input="markDirty()" class="flex-1 bg-transparent focus:outline-none">
                                            </div>
                                        </template>
                                    </div>
                                    <input type="text" x-model="q.explanation" :disabled="isLocked" @input="markDirty()" placeholder="Lời giải thích sau khi học viên nộp bài..."
                                           class="w-full px-3 py-2 rounded-lg bg-amber-50/70 border border-amber-200 text-amber-900">
                                </div>
                            </template>

                            <button type="button" x-show="!isLocked" @click="addExamQuestion()"
                                    class="w-full py-3 rounded-xl border-2 border-dashed border-purple-300 hover:bg-purple-50 text-purple-700 text-xs font-bold transition">
                                + Thêm câu hỏi vào Đề thi chính thức
                            </button>
                        </div>
                    </template>
                </div>
            </template>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
function eduMasterStudio(cfg) {
    return {
        courseId: cfg.courseId,
        isLocked: cfg.isLocked,
        csrf: cfg.csrf,
        previewBaseUrl: cfg.previewBaseUrl,
        routes: cfg.routes,
        chapters: cfg.chapters || [],
        selectedChapterId: null,
        selectedLessonId: null,
        saving: false,
        dirty: false,
        saveError: '',
        lastSavedAt: 'vừa đồng bộ',
        busyAction: false,
        uploading: false,
        saveTimer: null,
        showLinkForm: false,
        newLinkTitle: '',
        newLinkUrl: '',

        init() {
            const firstCh = this.chapters.find(c => c.lessons.length > 0) || this.chapters[0];
            if (firstCh) {
                this.selectedChapterId = firstCh.id;
                this.selectedLessonId = firstCh.lessons[0]?.id || null;
            }
            this.lastSavedAt = this.nowTime();
        },
        get currentLesson() {
            for (const ch of this.chapters) {
                const found = ch.lessons.find(l => l.id === this.selectedLessonId);
                if (found) return found;
            }
            return null;
        },
        allLessons() {
            return this.chapters.flatMap(c => c.lessons);
        },
        previewUrl() {
            return this.selectedLessonId
                ? (this.previewBaseUrl + '?lesson=' + this.selectedLessonId)
                : this.previewBaseUrl;
        },
        nowTime() {
            const d = new Date();
            return String(d.getHours()).padStart(2, '0') + ':' + String(d.getMinutes()).padStart(2, '0');
        },
        async selectLesson(chId, lId) {
            if (this.dirty && this.currentLesson && !this.isLocked) {
                await this.saveCurrentLesson(false);
            }
            this.selectedChapterId = chId;
            this.selectedLessonId = lId;
            this.showLinkForm = false;
        },
        markDirty() {
            if (this.isLocked) return;
            this.dirty = true;
            this.saveError = '';
            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => {
                this.saveCurrentLesson(false);
            }, 900);
        },
        async saveCurrentLesson(immediate = false) {
            if (this.isLocked || !this.currentLesson) return;
            if (immediate) clearTimeout(this.saveTimer);

            const lesson = this.currentLesson;
            if (!lesson.title || !lesson.title.trim()) {
                this.saveError = 'Tiêu đề bài học không được để trống';
                return;
            }

            this.saving = true;
            this.saveError = '';
            try {
                const res = await fetch(`${this.routes.lessonBase}/${lesson.id}/studio`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': this.csrf,
                    },
                    body: JSON.stringify({
                        title: lesson.title.trim(),
                        duration: Math.max(1, parseInt(lesson.duration || 10, 10)),
                        freePreview: !!lesson.freePreview,
                        kind: lesson.kind,
                        blocks: lesson.blocks || [],
                        resources: lesson.resources || [],
                        exam: lesson.exam || null,
                    }),
                });
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.message || 'Không thể lưu bài học');
                }
                if (data.lesson?.quizId) {
                    lesson.quizId = data.lesson.quizId;
                }
                this.dirty = false;
                this.lastSavedAt = this.nowTime();
            } catch (err) {
                this.saveError = err.message || 'Lỗi kết nối khi lưu';
            } finally {
                this.saving = false;
            }
        },
        async addChapter() {
            if (this.isLocked || this.busyAction) return;
            this.busyAction = true;
            try {
                const title = 'Chương ' + (this.chapters.length + 1) + ': Chương học mới';
                const res = await fetch(this.routes.chapterStore, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                    body: JSON.stringify({ title }),
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Lỗi tạo chương');
                this.chapters.push(data.chapter);
            } catch (e) {
                alert(e.message || 'Không thể thêm chương mới');
            } finally {
                this.busyAction = false;
            }
        },
        async updateChapterTitle(chapter) {
            if (this.isLocked || !chapter.title.trim()) return;
            try {
                await fetch(`${this.routes.chapterBase}/${chapter.id}`, {
                    method: 'PUT',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                    body: JSON.stringify({ title: chapter.title.trim() }),
                });
            } catch (e) {}
        },
        async deleteChapter(chapter, idx) {
            if (this.isLocked) return;
            if (!confirm(`Xóa "${chapter.title}" và toàn bộ bài học bên trong?`)) return;
            try {
                const res = await fetch(`${this.routes.chapterBase}/${chapter.id}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                });
                if (!res.ok) throw new Error('Không thể xóa chương');
                this.chapters.splice(idx, 1);
                this.selectedLessonId = this.allLessons()[0]?.id || null;
            } catch (e) {
                alert(e.message);
            }
        },
        async addLesson(chapter, type) {
            if (this.isLocked || this.busyAction) return;
            if (this.dirty && this.currentLesson) await this.saveCurrentLesson(true);
            this.busyAction = true;
            try {
                const title = type === 'quiz'
                    ? 'Đề thi Trắc nghiệm ' + (chapter.lessons.length + 1)
                    : 'Bài giảng ' + (chapter.lessons.length + 1);
                const res = await fetch(`${this.routes.chapterBase}/${chapter.id}/lessons`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                    body: JSON.stringify({ title, type }),
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Không thể tạo bài học');
                chapter.collapsed = false;
                chapter.lessons.push(data.lesson);
                this.selectedChapterId = chapter.id;
                this.selectedLessonId = data.lesson.id;
                this.dirty = false;
            } catch (e) {
                alert(e.message || 'Không thể thêm bài học');
            } finally {
                this.busyAction = false;
            }
        },
        async deleteCurrentLesson() {
            if (this.isLocked || !this.currentLesson) return;
            if (!confirm(`Xóa bài học "${this.currentLesson.title}"?`)) return;
            const targetId = this.currentLesson.id;
            try {
                const res = await fetch(`${this.routes.lessonBase}/${targetId}`, {
                    method: 'DELETE',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                });
                if (!res.ok) throw new Error('Không thể xóa bài học');
                for (const ch of this.chapters) {
                    ch.lessons = ch.lessons.filter(l => l.id !== targetId);
                }
                this.dirty = false;
                this.selectedLessonId = this.allLessons()[0]?.id || null;
            } catch (e) {
                alert(e.message);
            }
        },
        addBlock(type) {
            if (this.isLocked || !this.currentLesson) return;
            const id = 'b_' + Date.now() + '_' + Math.random().toString(36).slice(2, 5);
            const defaults = {
                video: { id, type: 'video', url: '', caption: 'Video bài giảng' },
                heading: { id, type: 'heading', text: '' },
                text: { id, type: 'text', text: '' },
                image: { id, type: 'image', url: '', caption: '' },
                callout: { id, type: 'callout', style: 'tip', text: 'Mẹo thực chiến: ...' },
                code: { id, type: 'code', language: 'php', code: "// Mã nguồn minh họa\n" },
                accordion: { id, type: 'accordion', items: [{ title: 'Mục 1', body: 'Nội dung chi tiết...' }] },
                quick_check: { id, type: 'quick_check', question: '', options: ['Phương án A', 'Phương án B', 'Phương án C'], correctIndex: 0, explanation: '' },
            };
            this.currentLesson.blocks.push(defaults[type]);
            this.markDirty();
        },
        moveBlock(idx, delta) {
            const arr = this.currentLesson.blocks;
            const target = idx + delta;
            if (target < 0 || target >= arr.length) return;
            const [item] = arr.splice(idx, 1);
            arr.splice(target, 0, item);
            this.markDirty();
        },
        deleteBlock(idx) {
            this.currentLesson.blocks.splice(idx, 1);
            this.markDirty();
        },
        async uploadBlockImage(e, block) {
            const file = e.target.files[0];
            if (!file) return;
            this.uploading = true;
            try {
                const fd = new FormData();
                fd.append('file', file);
                fd.append('category', 'image');
                const res = await fetch(this.routes.uploadAsset, {
                    method: 'POST',
                    headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                    body: fd,
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Tải ảnh thất bại');
                block.url = data.url;
                this.markDirty();
            } catch (err) {
                alert(err.message || 'Lỗi tải ảnh lên máy chủ');
            } finally {
                e.target.value = '';
                this.uploading = false;
            }
        },
        async uploadResourceFiles(e) {
            const files = Array.from(e.target.files || []);
            if (!files.length || !this.currentLesson) return;
            if (!this.currentLesson.resources) this.currentLesson.resources = [];
            this.uploading = true;
            try {
                for (const file of files) {
                    const fd = new FormData();
                    fd.append('file', file);
                    fd.append('category', 'resource');
                    const res = await fetch(this.routes.uploadAsset, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': this.csrf },
                        body: fd,
                    });
                    const data = await res.json();
                    if (!res.ok) throw new Error(data.message || ('Tải file thất bại: ' + file.name));
                    this.currentLesson.resources.push({
                        id: 'r_' + Date.now() + '_' + Math.random().toString(36).slice(2, 5),
                        kind: 'file',
                        title: data.title,
                        ext: data.ext,
                        size: data.size,
                        url: data.url,
                    });
                }
                this.markDirty();
            } catch (err) {
                alert(err.message || 'Lỗi tải tài liệu lên máy chủ');
            } finally {
                e.target.value = '';
                this.uploading = false;
            }
        },
        addExternalResource() {
            if (!this.currentLesson) return;
            const title = this.newLinkTitle.trim();
            const url = this.newLinkUrl.trim();
            if (!title || !url) return alert('Vui lòng nhập đầy đủ Tên tài liệu và Đường dẫn URL.');
            if (!this.currentLesson.resources) this.currentLesson.resources = [];
            this.currentLesson.resources.push({
                id: 'r_' + Date.now(),
                kind: 'link',
                title,
                ext: 'link',
                size: '',
                url,
            });
            this.newLinkTitle = '';
            this.newLinkUrl = '';
            this.showLinkForm = false;
            this.markDirty();
        },
        deleteResource(idx) {
            this.currentLesson.resources.splice(idx, 1);
            this.markDirty();
        },
        addExamQuestion() {
            this.currentLesson.exam.questions.push({
                id: 'q_' + Date.now() + '_' + Math.random().toString(36).slice(2, 5),
                question: '',
                options: ['Đáp án A', 'Đáp án B', 'Đáp án C', 'Đáp án D'],
                correctIndex: 0,
                explanation: '',
            });
            this.markDirty();
        },
        blockLabel(t) {
            return {
                video: 'Video Bài giảng', heading: 'Tiêu đề mục', text: 'Văn bản đa định dạng (Rich-Text)',
                image: 'Hình ảnh minh họa', callout: 'Hộp Ghi chú / Mẹo', code: 'Khối Mã nguồn',
                accordion: 'Danh sách xổ xuống (Accordion)', quick_check: 'Câu hỏi Ôn tập nhanh',
            }[t] || t;
        },
        normalizeRichText(val) {
            if (!val) return '';
            const str = String(val);
            if (/<[a-z][\s\S]*>/i.test(str)) return str;
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\n/g, '<br>');
        },
        findRtEditor(event) {
            const wrapper = event.currentTarget.closest('.rounded-xl');
            return wrapper ? wrapper.querySelector('[data-rt-editor="true"]') : null;
        },
        execRtCommand(event, block, command, value = null) {
            if (this.isLocked) return;
            const editor = this.findRtEditor(event);
            if (!editor) return;
            editor.focus();
            document.execCommand(command, false, value);
            block.text = editor.innerHTML;
            this.markDirty();
        },
        insertRtLink(event, block) {
            if (this.isLocked) return;
            const editor = this.findRtEditor(event);
            if (!editor) return;
            const url = prompt('Nhập đường dẫn liên kết (https://...):', 'https://');
            if (!url || !/^https?:\/\//i.test(url.trim())) return;
            editor.focus();
            const sel = window.getSelection();
            if (sel && sel.isCollapsed) {
                document.execCommand('insertHTML', false, `<a href="${url.trim()}" target="_blank" rel="noopener noreferrer">${url.trim()}</a>`);
            } else {
                document.execCommand('createLink', false, url.trim());
            }
            block.text = editor.innerHTML;
            this.markDirty();
        },
        wrapRtInlineCode(event, block) {
            if (this.isLocked) return;
            const editor = this.findRtEditor(event);
            if (!editor) return;
            editor.focus();
            const sel = window.getSelection();
            const selectedText = sel ? sel.toString() : '';
            const safe = (selectedText || 'code').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            document.execCommand('insertHTML', false, `<code>${safe}</code>`);
            block.text = editor.innerHTML;
            this.markDirty();
        },
        blockIcon(t) {
            return {
                video: 'fa-play', heading: 'fa-heading', text: 'fa-align-left',
                image: 'fa-image', callout: 'fa-lightbulb', code: 'fa-code',
                accordion: 'fa-bars-staggered', quick_check: 'fa-circle-question',
            }[t] || 'fa-cube';
        },
        blockBadgeColor(t) {
            return {
                video: 'bg-indigo-100 text-indigo-700', callout: 'bg-amber-100 text-amber-700',
                code: 'bg-slate-800 text-emerald-400', quick_check: 'bg-sky-100 text-sky-700',
            }[t] || 'bg-slate-200 text-slate-700';
        },
        resourceBadge(ext) {
            const e = (ext || '').toLowerCase();
            if (e === 'pdf') return { icon: 'fa-file-pdf', cls: 'bg-rose-100 text-rose-600' };
            if (['zip', 'rar'].includes(e)) return { icon: 'fa-file-zipper', cls: 'bg-amber-100 text-amber-700' };
            if (['doc', 'docx'].includes(e)) return { icon: 'fa-file-word', cls: 'bg-blue-100 text-blue-600' };
            if (['ppt', 'pptx'].includes(e)) return { icon: 'fa-file-powerpoint', cls: 'bg-orange-100 text-orange-600' };
            if (['xls', 'xlsx', 'csv'].includes(e)) return { icon: 'fa-file-excel', cls: 'bg-emerald-100 text-emerald-600' };
            if (e === 'link') return { icon: 'fa-link', cls: 'bg-indigo-100 text-indigo-600' };
            return { icon: 'fa-file-lines', cls: 'bg-slate-200 text-slate-600' };
        },
        getVideoEmbed(url) {
            if (!url) return { type: 'none', src: '' };
            if (/\.(mp4|webm|ogg)(\?.*)?$/i.test(url)) return { type: 'mp4', src: url };
            const yt = url.match(/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i);
            if (yt) return { type: 'iframe', src: 'https://www.youtube.com/embed/' + yt[1] + '?rel=0' };
            const vm = url.match(/vimeo\.com\/(?:.*\/)?(\d+)/);
            if (vm) return { type: 'iframe', src: 'https://player.vimeo.com/video/' + vm[1] };
            return { type: 'none', src: '' };
        },
    };
}
</script>
@endpush
