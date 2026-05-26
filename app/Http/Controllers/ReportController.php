<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', now()->endOfMonth()->toDateString());

        $orders = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                       ->where('status', 'completed')
                       ->get();

        $totalRevenue = $orders->sum('total_amount');
        $totalOrders  = $orders->count();
        $avgOrder     = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;

        $bestSeller = OrderItem::selectRaw('product_id, SUM(quantity) as total_qty')
                               ->whereIn('order_id', $orders->pluck('id'))
                               ->groupBy('product_id')
                               ->orderByDesc('total_qty')
                               ->first();
        $bestProductName = $bestSeller ? Product::find($bestSeller->product_id)?->name : '-';

        $dailySales = Order::whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
                           ->where('status', 'completed')
                           ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
                           ->groupBy('date')
                           ->orderBy('date')
                           ->pluck('total', 'date');

        return view('admin.reports.index', compact(
            'totalRevenue', 'totalOrders', 'avgOrder', 
            'bestProductName', 'dailySales', 'startDate', 'endDate'
        ));
    }
}