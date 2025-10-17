<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;

class RecentOrders extends Component
{
    // Bu özellik, hangi siparişin durumunun güncellendiğini
    // geçici olarak tutarak arayüzde bir "Kaydedildi" mesajı göstermemizi sağlar.
    public $updatedOrderId;

    /**
     * Bir siparişin durumunu anında günceller.
     */
    public function updateStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->status = $status;
            $order->save();

            // Hangi siparişin güncellendiğini kaydet.
            $this->updatedOrderId = $orderId;
        }
    }

    public function render()
    {
        $recentOrders = Order::with('branch')->latest()->take(5)->get();
        
        return view('livewire.admin.recent-orders', [
            'recentOrders' => $recentOrders
        ]);
    }
}