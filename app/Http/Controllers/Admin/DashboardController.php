<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Admin ana panelini, özet verilerle birlikte gösterir.
     */
    public function index()
    {
        // 1. Temel İstatistikler için Kartlar
        $stats = [
            'totalOrders' => Order::count(),
            'totalProducts' => Product::count(),
            'totalBranches' => Branch::count(),
            'totalRevenue' => Order::where('status', 'Teslim Edildi')->sum('total_amount'),
        ];

        // 2. Son 5 Sipariş
        $recentOrders = Order::with('branch')->latest()->take(5)->get();

        // 3. En Çok Sipariş Veren 5 Şube
        $topBranches = Branch::withCount('orders')
            ->orderBy('orders_count', 'desc')
            ->take(5)
            ->get();

        // 4. En Çok Satan 5 Ürün
        $topProducts = Product::select('products.name', DB::raw('SUM(order_product.quantity) as total_sold'))
            ->join('order_product', 'products.id', '=', 'order_product.product_id')
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_sold', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentOrders', 'topBranches', 'topProducts'));
    }
}