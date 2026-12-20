@extends('layouts.admin')

@section('title', 'Quản lý Danh mục Đào tạo')
@section('page_title', 'Quản lý Cây Danh mục Đào tạo')

@section('content')
<div class="max-w-7xl mx-auto space-y-5" x-data="{
    isEditing: false,
    editId: null,
    name: '',
    slug: '',
    parent_id: '',
    icon: 'globe',
    order: 0,
    icons: ['globe', 'smartphone', 'database', 'cpu', 'code', 'laptop-code', 'palette', 'chart-line', 'shield-halved', 'briefcase', 'book', 'folder'],
    generateSlug() {
        if (!this.isEditing) {
            this.slug = this.name
                .toLowerCase()
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/[^a-z0-9\s-]/g, '')
                .trim()
                .replace(/\s+/g, '-');
        }
    },
    startEdit(cat) {
        this.isEditing = true;
        this.editId = cat.id;
        this.name = cat.name;
        this.slug = cat.slug;
        this.parent_id = cat.parent_id ? String(cat.parent_id) : '';
        this.icon = cat.icon || 'folder';
        this.order = cat.order || 0;
    },
    resetForm() {
        this.isEditing = false;
        this.editId = null;
        this.name = '';
        this.slug = '';
        this.parent_id = '';
        this.icon = 'globe';
        this.order = 0;
    }
}">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-slate-900 tracking-tight">Cây Danh mục Đào tạo</h1>
            <p class="text-xs text-slate-500 mt-0.5">Quản lý phân cấp danh mục Cha – Con hiển thị trên thanh tìm kiếm và bộ lọc khóa học ({{ $totalCategories }} danh mục).</p>
        </div>
    </div>

    <!-- 2-COLUMN LAYOUT (7/5) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">

        <!-- LEFT: CATEGORY TREE TABLE (7/12) -->
        <div class="lg:col-span-7 bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="text-sm font-bold text-slate-900">Danh sách phân cấp danh mục</h2>
                <span class="text-[11px] text-slate-400">Click biểu tượng bút để chỉnh sửa</span>
            </div>

            @if ($rootCategories->isEmpty())
                <div class="p-10 text-center text-xs text-slate-400">Chưa có danh mục nào. Hãy tạo danh mục đầu tiên bên phải.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 border-b border-slate-200 text-[11px] uppercase tracking-wider text-slate-500 font-bold">
                            <tr>
                                <th class="py-3 px-5">Tên danh mục & Slug</th>
                                <th class="py-3 px-3 text-center">Thứ tự</th>
                                <th class="py-3 px-3 text-center">Khóa học</th>
                                <th class="py-3 px-5 text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($rootCategories as $cat)
                                <!-- Parent Row -->
                                <tr class="hover:bg-slate-50/70 transition bg-white">
                                    <td class="py-3 px-5">
                                        <div class="flex items-center gap-2.5">
                                            <span class="w-7 h-7 rounded-lg bg-primary-50 text-primary-600 flex items-center justify-center text-xs flex-shrink-0">
                                                <i class="fa-solid fa-{{ $cat->icon ?? 'folder' }}"></i>
                                            </span>
                                            <div>
                                                <p class="font-bold text-slate-900">{{ $cat->name }}</p>
                                                <p class="text-[10px] font-mono text-slate-400">/{{ $cat->slug }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3 px-3 text-center font-semibold text-slate-600">{{ $cat->order }}</td>
                                    <td class="py-3 px-3 text-center">
                                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-bold text-[11px]">{{ $cat->courses_count }}</span>
                                    </td>
                                    <td class="py-3 px-5 text-right whitespace-nowrap">
                                        <button type="button"
                                                @click="startEdit({ id: {{ $cat->id }}, name: @js($cat->name), slug: @js($cat->slug), parent_id: null, icon: @js($cat->icon), order: {{ $cat->order }} })"
                                                title="Chỉnh sửa"
                                                class="p-1.5 rounded-lg text-slate-500 hover:text-primary-600 hover:bg-primary-50 transition">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </button>
                                        <form action="{{ route('admin.categories.destroy', $cat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Xóa" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Children Rows -->
                                @foreach ($cat->children as $child)
                                    <tr class="hover:bg-slate-50/70 transition bg-slate-50/30">
                                        <td class="py-2.5 px-5 pl-12">
                                            <div class="flex items-center gap-2">
                                                <span class="text-slate-300 font-mono">↳</span>
                                                <i class="fa-solid fa-{{ $child->icon ?? 'tag' }} text-slate-400 text-[11px]"></i>
                                                <div>
                                                    <p class="font-semibold text-slate-700">{{ $child->name }}</p>
                                                    <p class="text-[10px] font-mono text-slate-400">/{{ $child->slug }}</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-2.5 px-3 text-center text-slate-500">{{ $child->order }}</td>
                                        <td class="py-2.5 px-3 text-center">
                                            <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold text-[11px]">{{ $child->courses_count }}</span>
                                        </td>
                                        <td class="py-2.5 px-5 text-right whitespace-nowrap">
                                            <button type="button"
                                                    @click="startEdit({ id: {{ $child->id }}, name: @js($child->name), slug: @js($child->slug), parent_id: {{ $child->parent_id }}, icon: @js($child->icon), order: {{ $child->order }} })"
                                                    title="Chỉnh sửa"
                                                    class="p-1.5 rounded-lg text-slate-500 hover:text-primary-600 hover:bg-primary-50 transition">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </button>
                                            <form action="{{ route('admin.categories.destroy', $child->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Xóa danh mục con này?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Xóa" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- RIGHT: CREATE / EDIT FORM (5/12) -->
        <div class="lg:col-span-5 bg-white rounded-xl border border-slate-200 p-5 shadow-xs sticky top-20">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                <h2 class="text-sm font-bold text-slate-900" x-text="isEditing ? 'Chỉnh sửa danh mục #' + editId : 'Thêm danh mục mới'">Thêm danh mục mới</h2>
                <button type="button" x-show="isEditing" @click="resetForm()" x-cloak class="text-xs font-semibold text-primary-600 hover:underline">
                    + Tạo mới
                </button>
            </div>

            <form :action="isEditing ? '{{ url('/admin/categories') }}/' + editId : '{{ route('admin.categories.store') }}'" method="POST" class="space-y-4 text-xs">
                @csrf
                <template x-if="isEditing">
                    <input type="hidden" name="_method" value="PUT">
                </template>

                <div>
                    <label for="cat_name" class="block font-semibold text-slate-700 mb-1">Tên danh mục <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" id="cat_name" x-model="name" @input="generateSlug()" required
                           placeholder="VD: Thiết kế UI/UX, Laravel, Flutter..."
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-900 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div>
                    <label for="cat_slug" class="block font-semibold text-slate-700 mb-1">Đường dẫn SEO (Slug)</label>
                    <input type="text" name="slug" id="cat_slug" x-model="slug"
                           placeholder="thiet-ke-ui-ux"
                           class="w-full px-3.5 py-2 rounded-lg bg-slate-50 border border-slate-200 font-mono text-slate-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="cat_parent" class="block font-semibold text-slate-700 mb-1">Danh mục cha</label>
                        <select name="parent_id" id="cat_parent" x-model="parent_id"
                                class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                            <option value="">-- Danh mục gốc (Cấp 1) --</option>
                            @foreach ($parentOptions as $parent)
                                <option value="{{ $parent->id }}" :disabled="isEditing && editId == {{ $parent->id }}">{{ $parent->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="cat_order" class="block font-semibold text-slate-700 mb-1">Thứ tự hiển thị</label>
                        <input type="number" name="order" id="cat_order" x-model="order" min="0"
                               class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary-500">
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1.5">Biểu tượng (FontAwesome Icon)</label>
                    <input type="hidden" name="icon" x-model="icon">
                    <div class="grid grid-cols-6 gap-2">
                        <template x-for="ic in icons" :key="ic">
                            <button type="button" @click="icon = ic"
                                    :class="icon === ic ? 'bg-primary-600 text-white border-primary-600 shadow-xs' : 'bg-slate-50 text-slate-600 border-slate-200 hover:bg-slate-100'"
                                    class="h-9 rounded-lg border flex items-center justify-center transition" :title="ic">
                                <i class="fa-solid" :class="'fa-' + ic"></i>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="submit" class="flex-1 py-2.5 px-4 rounded-lg bg-primary-600 hover:bg-primary-500 text-white font-bold shadow-xs transition">
                        <i class="fa-solid fa-floppy-disk mr-1"></i>
                        <span x-text="isEditing ? 'Lưu thay đổi' : 'Thêm danh mục'">Thêm danh mục</span>
                    </button>
                    <button type="button" x-show="isEditing" @click="resetForm()" x-cloak
                            class="px-4 py-2.5 rounded-lg border border-slate-200 text-slate-600 font-semibold hover:bg-slate-50">
                        Hủy
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
