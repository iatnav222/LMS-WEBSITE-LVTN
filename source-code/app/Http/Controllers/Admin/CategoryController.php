<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    /**
     * SCR-ADM-03: Quản lý Cây Danh mục Đào tạo
     */
    public function index()
    {
        $rootCategories = Category::whereNull('parent_id')
            ->withCount('courses')
            ->with(['children' => function ($q) {
                $q->withCount('courses')->orderBy('order', 'asc');
            }])
            ->orderBy('order', 'asc')
            ->get();

        $parentOptions = Category::whereNull('parent_id')->orderBy('order', 'asc')->get();
        $totalCategories = Category::count();

        return view('admin.categories.index', compact('rootCategories', 'parentOptions', 'totalCategories'));
    }

    /**
     * Thêm danh mục mới
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:categories,slug',
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'slug.unique' => 'Đường dẫn Slug này đã tồn tại.',
        ]);

        $slug = !empty($validated['slug']) ? Str::slug($validated['slug']) : Str::slug($validated['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . rand(10, 99);
        }

        Category::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'parent_id' => !empty($validated['parent_id']) ? $validated['parent_id'] : null,
            'icon' => !empty($validated['icon']) ? $validated['icon'] : 'folder',
            'order' => $validated['order'] ?? 0,
        ]);

        return back()->with('success', 'Đã thêm danh mục đào tạo mới thành công.');
    }

    /**
     * Cập nhật danh mục
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:categories,slug,' . $category->id,
            'parent_id' => 'nullable|exists:categories,id',
            'icon' => 'nullable|string|max:100',
            'order' => 'nullable|integer|min:0',
        ], [
            'name.required' => 'Vui lòng nhập tên danh mục.',
            'slug.required' => 'Vui lòng nhập đường dẫn Slug.',
            'slug.unique' => 'Đường dẫn Slug này đã được sử dụng bởi danh mục khác.',
        ]);

        if (!empty($validated['parent_id']) && (int) $validated['parent_id'] === $category->id) {
            return back()->with('error', 'Danh mục không thể tự chọn chính mình làm danh mục cha.');
        }

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['slug']),
            'parent_id' => !empty($validated['parent_id']) ? $validated['parent_id'] : null,
            'icon' => !empty($validated['icon']) ? $validated['icon'] : 'folder',
            'order' => $validated['order'] ?? 0,
        ]);

        return back()->with('success', "Đã cập nhật danh mục \"{$category->name}\" thành công.");
    }

    /**
     * Xóa danh mục (Bảo vệ ràng buộc khóa ngoại ON DELETE RESTRICT)
     */
    public function destroy(Category $category)
    {
        if ($category->courses()->exists()) {
            return back()->with('error', "Không thể xóa danh mục \"{$category->name}\" vì đang có khóa học trực thuộc.");
        }

        if ($category->children()->exists()) {
            return back()->with('error', "Không thể xóa danh mục \"{$category->name}\" vì đang chứa danh mục con. Hãy xóa hoặc di chuyển danh mục con trước.");
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Đã xóa danh mục \"{$name}\" thành công.");
    }
}
