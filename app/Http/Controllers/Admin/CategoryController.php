<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    // =====================================================
    // DAFTAR KATEGORI — dengan paginasi & pencarian
    // =====================================================
    public function index(Request $request)
    {
        $query = Category::withCount('products');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $categories = $query->oldest()->paginate(10)->withQueryString();
        return view('admin.categories.index', compact('categories'));
    }

    // =====================================================
    // FORM TAMBAH KATEGORI
    // =====================================================
    public function create()
    {
        return view('admin.categories.create');
    }

    // =====================================================
    // SIMPAN KATEGORI BARU
    // =====================================================
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$validated['name']}' berhasil dibuat.");
    }

    // =====================================================
    // FORM EDIT KATEGORI
    // =====================================================
    public function edit(int $id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    // =====================================================
    // UPDATE KATEGORI
    // =====================================================
    public function update(Request $request, int $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:100', 'unique:categories,name,' . $id],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori '{$category->name}' berhasil diperbarui.");
    }

    // =====================================================
    // HAPUS KATEGORI (Proteksi jika masih ada produk)
    // =====================================================
    public function destroy(int $id)
    {
        $category = Category::findOrFail($id);

        if ($category->products()->count() > 0) {
            return redirect()->back()
                ->with('error', "Kategori '{$category->name}' tidak bisa dihapus karena masih memiliki produk.");
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Kategori berhasil dihapus.");
    }
}
