<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Models\Category;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Es Buah Pakde
|--------------------------------------------------------------------------
*/

// 1. PUBLIC ROUTES
Route::get('/', function () { return view('welcome'); })->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// 2. DASHBOARD
Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') {
        return view('dashboard.admin');
    }
    return view('dashboard.customer');
})->middleware('auth')->name('dashboard');

// 3. CUSTOMER ROUTES
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/menu', [ProductController::class, 'index'])->name('menu');
    Route::get('/checkout', function() { return view('customer.checkout'); })->name('checkout');
    Route::post('/checkout/store', [OrderController::class, 'store'])->name('checkout.store');
    
    // PASTIKAN INI ADA
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// 4. ADMIN ROUTES
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function() { return view('dashboard.admin'); })->name('dashboard');
    
    Route::get('/products', [ProductController::class, 'adminIndex'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/categories', function () {
        $categories = Category::withCount('products')->latest()->paginate(10);
        return view('admin.categories.index', compact('categories'));
    })->name('categories.index');

    Route::post('/categories', function (\Illuminate\Http\Request $request) {
        $validated = $request->validate(['name' => 'required|string|max:100|unique:categories,name', 'icon' => 'nullable|string|max:50']);
        $validated['slug'] = \Illuminate\Support\Str::slug($validated['name']);
        if (empty($validated['icon'])) $validated['icon'] = 'bi-tag';
        Category::create($validated);
        return back()->with('success', '✅ Kategori berhasil!');
    })->name('categories.store');

    Route::delete('/categories/{category}', function (Category $category) {
        if ($category->products()->count() > 0) return back()->with('error', '❌ Masih ada produk.');
        $category->delete();
        return back()->with('success', '🗑️ Kategori dihapus.');
    })->name('categories.destroy');

    Route::get('/orders', [OrderController::class, 'adminIndex'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
});