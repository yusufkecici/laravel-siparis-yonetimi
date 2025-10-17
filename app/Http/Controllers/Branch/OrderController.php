<?php

namespace App\Http\Controllers\Branch;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::where('branch_id', Auth::user()->branch_id)->latest()->paginate(15);
        return view('branch.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }

        // Özel talepler dahil tüm sipariş ürünlerini al
        $orderItems = DB::table('order_product')
            ->leftJoin('products', 'order_product.product_id', '=', 'products.id')
            ->where('order_product.order_id', $order->id)
            ->select(
                'order_product.id',
                'order_product.product_id',
                'order_product.custom_product_name',
                'order_product.quantity',
                'order_product.price',
                'products.name as product_name',
                'products.sku',
                DB::raw('COALESCE(order_product.custom_product_name, products.name) AS display_name')
            )
            ->get();

        $order->load('branch');

        return view('branch.orders.show', compact('order', 'orderItems'));
    }

    public function create()
    {
        return view('branch.orders.create');
    }

    public function downloadPDF(Order $order)
    {
        if ($order->branch_id !== Auth::user()->branch_id) {
            abort(403);
        }

        // Özel talepler dahil tüm sipariş ürünlerini al
        $orderItems = DB::table('order_product')
            ->leftJoin('products', 'order_product.product_id', '=', 'products.id')
            ->where('order_product.order_id', $order->id)
            ->select(
                'order_product.id',
                'order_product.product_id',
                'order_product.custom_product_name',
                'order_product.quantity',
                'order_product.price',
                'products.name as product_name',
                'products.sku',
                DB::raw('COALESCE(order_product.custom_product_name, products.name) AS display_name')
            )
            ->get();

        $order->load('branch');

        $pdf = Pdf::loadView('pdf.order-invoice', compact('order', 'orderItems'));
        return $pdf->download('siparis-' . $order->id . '.pdf');
    }
}
