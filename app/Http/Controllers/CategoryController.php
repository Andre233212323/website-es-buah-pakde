<?php

namespace App\Http\Controllers;  // ← WAJIB sama persis

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller  // ← Nama class harus sama dengan filename
{
    public function index()
    {
        $categories = Category::latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100|unique:categories,name',
            'icon' => 'nullable|string|max:50',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        if (empty($validated['icon'])) $validated['icon'] = 'bi-tag';

        Category::create($validated);
        return back()->with('success', ' Kategori "'.$validated['name'].'" berhasil ditambahkan!');
    }

    public function destroy(Category $category)
    {
        if ($category->products()->count() > 0) {
            return back()->with('error', '❌ Kategori masih memiliki produk.');
        }
        $category->delete();
        return back()->with('success', '🗑️ Kategori berhasil dihapus.');
    }
}