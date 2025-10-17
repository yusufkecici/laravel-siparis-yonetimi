<?php

namespace App\Livewire\Admin;

use App\Models\Order;
use Livewire\Component;
use Livewire\Attributes\On; // YENİ: Sinyal dinleyicisi için gerekli

class NotificationBell extends Component
{
    public $notificationCount = 0;

    // Bileşen ilk yüklendiğinde çalışır ve mevcut bildirim sayısını hesaplar.
    public function mount()
    {
        $this->updateCount();
    }

    // 'order-created' sinyali geldiğinde bu fonksiyonu çalıştır.
    #[On('order-created')]
    public function updateCount()
    {
        $this->notificationCount = Order::where('status', 'Onay Bekliyor')->count();
    }

    public function render()
    {
        return view('livewire.admin.notification-bell');
    }
}