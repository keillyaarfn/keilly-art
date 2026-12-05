<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Support\Slug;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    // READ + SEARCH: GET /admin/categories?q=kata
    public function index(Request $request): View
    {
        $categories = Category::withCount('artworks')
            ->when($request->q, fn ($query, $kata) => $query->where('name', 'like', "%{$kata}%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    // Form tambah: GET /admin/categories/create
    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category()]);
    }

    // CREATE: POST /admin/categories
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        $data['slug'] = Slug::unique(Category::class, $data['name']);
        Category::create($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Form ubah: GET /admin/categories/{category}/edit
    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    // UPDATE: PUT /admin/categories/{category}
    public function update(Request $request, Category $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($category->id)],
            'description' => ['nullable', 'string'],
        ]);

        if ($data['name'] !== $category->name) {
            $data['slug'] = Slug::unique(Category::class, $data['name'], $category->id);
        }

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    // DELETE: DELETE /admin/categories/{category}
    public function destroy(Category $category): RedirectResponse
    {
        // Foreign key restrictOnDelete akan menolak penghapusan; kita cek dulu agar pesannya ramah
        if ($category->artworks()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih dipakai oleh karya.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
