<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    // ==========================================
    // CUSTOMER METHODS
    // ==========================================

    /**
     * Customer melihat riwayat pesanan mereka sendiri
     * Route: GET /customer/orders (customer.orders.index)
     */
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        
        return view('customer.orders.index', compact('orders'));
    }

    /**
     * Customer/Admin melihat detail pesanan
     * Route: GET /customer/orders/{order} atau /admin/orders/{order}
     */
    public function show(Order $order)
    {
        // Cek akses: pemilik pesanan atau admin
        if ($order->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }
        
        $order->load('items.product', 'user');
        
        // Return view berbeda berdasarkan role
        $view = Auth::user()->role === 'admin' ? 'admin.orders.show' : 'customer.orders.show';
        return view($view, compact('order'));
    }

    /**
     * Proses checkout & simpan pesanan
     * Route: POST /customer/checkout/store
     */
    public function store(Request $request)
    {
        Log::info('Checkout Attempt', ['user' => Auth::id()]);

        try {
            $validated = $request->validate([
                'cart_data'        => 'required|string',
                'shipping_address' => 'required|string|max:500',
                'phone'            => 'required|string|max:20',
                'payment_method'   => 'required|in:cod,transfer,qris',
                'payment_proof'    => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
                'notes'            => 'nullable|string|max:255',
            ]);

            $cart = json_decode($validated['cart_data'], true);
            if (empty($cart) || !is_array($cart)) {
                return back()->with('error', 'Keranjang belanja kosong.');
            }

            $totalAmount = 0;
            $itemsToInsert = [];

            foreach ($cart as $item) {
                $product = Product::find($item['id']);
                if (!$product || !$product->is_available) {
                    return back()->with('error', 'Produk "'.$item['name'].'" tidak tersedia.');
                }
                $totalAmount += $product->price * $item['qty'];
                $itemsToInsert[] = [
                    'product_id' => $product->id,
                    'quantity'   => $item['qty'],
                    'price'      => $product->price,
                ];
            }

            $proofPath = null;
            if ($request->hasFile('payment_proof') && in_array($validated['payment_method'], ['transfer', 'qris'])) {
                $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
            }

            DB::beginTransaction();

            $order = Order::create([
                'user_id'          => Auth::id(),
                'order_number'     => 'EBP-' . date('YmdHis') . '-' . strtoupper(Str::random(5)),
                'total_amount'     => $totalAmount,
                'status'           => 'pending',
                'payment_status'   => 'unpaid',
                'payment_method'   => $validated['payment_method'],
                'payment_proof'    => $proofPath,
                'shipping_address' => $validated['shipping_address'],
                'phone'            => $validated['phone'],
                'notes'            => $validated['notes'],
            ]);

            foreach ($itemsToInsert as $itemData) {
                OrderItem::create([
                    'order_id'   => $order->id,
                    'product_id' => $itemData['product_id'],
                    'quantity'   => $itemData['quantity'],
                    'price'      => $itemData['price'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('customer.orders.show', $order->id)
                ->with('success', '🎉 Pesanan berhasil! No: ' . $order->order_number);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Failed: ' . $e->getMessage());
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    // ==========================================
    // ADMIN METHODS
    // ==========================================

    /**
     * Admin mengelola semua pesanan
     * Route: GET /admin/orders (admin.orders.index)
     */
    public function adminIndex(Request $request)
    {
        $query = Order::with(['user', 'items.product'])->latest();

        // Stats untuk cards
        $stats = [
            'total' => Order::count(),
            'pending' => Order::where('status', 'pending')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'completed' => Order::where('status', 'completed')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];

        // Filter pencarian
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('order_number', 'like', '%'.$request->search.'%')
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', '%'.$request->search.'%'));
            });
        }

        $orders = $query->paginate(12)->withQueryString();
        return view('admin.orders.index', compact('orders', 'stats'));
    }

    /**
     * Admin update status pesanan
     * Route: PATCH /admin/orders/{order}/status
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);

        $order->update($validated);
        return back()->with('success', '✅ Status pesanan berhasil diperbarui.');
    }
}