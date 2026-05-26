<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // ==========================================
    // CUSTOMER METHODS
    // ==========================================

    /**
     * Tampilkan katalog produk untuk customer
     */
    public function index()
    {
        $products = Product::with('category')
            ->where('is_available', true)
            ->latest()
            ->paginate(12);
        
        $categories = Category::all();
        
        return view('customer.menu', compact('products', 'categories'));
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================

    /**
     * Tampilkan daftar produk untuk admin (MANAJEMEN PRODUK)
     */
    public function adminIndex(Request $request)
    {
        $query = Product::with('category')->latest();

        // Filter pencarian
        if ($request->filled('search')) {
            $query->where('name', 'like', '%'.$request->search.'%');
        }

        // Filter kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter status
        if ($request->filled('status') && $request->status !== '') {
            $query->where('is_available', $request->status);
        }

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::all();

        return view('admin.products.index', compact('products', 'categories'));
    }

    /**
     * Tampilkan form tambah produk
     */
    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    /**
     * Simpan produk baru ke database
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'price'         => 'required|numeric|min:0',
            'description'   => 'nullable|string|max:1000',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_available'  => 'nullable|boolean',
            'is_best_seller'=> 'nullable|boolean',
        ]);

        // Handle upload gambar
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle checkbox boolean
        $validated['is_available'] = $request->has('is_available');
        $validated['is_best_seller'] = $request->has('is_best_seller');
        $validated['slug'] = Str::slug($validated['name']);

        Product::create($validated);

        return redirect()->route('admin.products.index')
            ->with('success', '✅ Produk berhasil ditambahkan!');
    }

    /**
     * Tampilkan form edit produk
     */
    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    /**
     * Update produk di database
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'          => 'required|string|max:255',
            'category_id'   => 'required|exists:categories,id',
            'price'         => 'required|numeric|min:0',
            'description'   => 'nullable|string|max:1000',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_available'  => 'nullable|boolean',
            'is_best_seller'=> 'nullable|boolean',
        ]);

        // Handle upload gambar baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        // Handle checkbox boolean
        $validated['is_available'] = $request->has('is_available');
        $validated['is_best_seller'] = $request->has('is_best_seller');
        $validated['slug'] = Str::slug($validated['name']);

        $product->update($validated);

        return redirect()->route('admin.products.index')
            ->with('success', '✅ Produk "' . $product->name . '" berhasil diupdate!');
    }

    /**
     * Hapus produk
     */
    public function destroy(Product $product)
    {
        try {
            // Cek apakah produk sudah pernah dipesan
            $hasTransactionHistory = DB::table('order_items')
                ->where('product_id', $product->id)
                ->exists();

            if ($hasTransactionHistory) {
                return back()->with('error', '🚫 Produk tidak dapat dihapus karena sudah tercatat dalam riwayat transaksi.');
            }

            // Hapus gambar dari storage
            if (!empty($product->image)) {
                if (Storage::disk('public')->exists($product->image)) {
                    Storage::disk('public')->delete($product->image);
                }
            }

            $product->delete();

            return redirect()->route('admin.products.index')
                ->with('success', '✅ Produk berhasil dihapus.');

        } catch (QueryException $e) {
            return back()->with('error', '⚠️ Gagal menghapus produk: Kendala integritas database.');
        }
    }
}