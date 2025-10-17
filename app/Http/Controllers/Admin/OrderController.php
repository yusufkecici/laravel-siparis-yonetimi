<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        return view('admin.orders.index');
    }

    public function show(Order $order)
    {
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

        return view('admin.orders.show', compact('order', 'orderItems'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:Onay Bekliyor,İşlem Gerekiyor,Hazırlanıyor,Yola Çıktı,Teslim Edildi,İptal Edildi'
        ]);

        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Sipariş durumu başarıyla güncellendi.');
    }

    public function downloadPDF(Order $order)
    {
        // Özel talepler dahil tüm ürünleri al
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
