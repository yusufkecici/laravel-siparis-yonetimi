<?php

namespace App\Livewire\Admin;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;

class OrderList extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    public string $selectedBranch = '';
    public string $selectedCategory = ''; // YENİ
    public string $selectedProduct = ''; // YENİ

    public function updating($property)
    {
        // Filtrelerden herhangi biri değiştiğinde sayfayı sıfırla
        if (in_array($property, ['selectedBranch', 'selectedCategory', 'selectedProduct'])) {
            $this->resetPage();
        }
    }

    public function updateStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->status = $status;
            $order->save();
        }
    }

    public function render()
    {
        $query = Order::with('branch');

        // Şubeye göre filtreleme
        if ($this->selectedBranch) {
            $query->where('branch_id', $this->selectedBranch);
        }

        // YENİ: Kategoriye göre filtreleme
        if ($this->selectedCategory) {
            $query->whereHas('products', function ($subQuery) {
                $subQuery->where('category_id', $this->selectedCategory);
            });
        }

        // YENİ: Ürüne göre filtreleme
        if ($this->selectedProduct) {
            $query->whereHas('products', function ($subQuery) {
                $subQuery->where('product_id', $this->selectedProduct);
            });
        }

        $orders = $query->latest()->paginate(20);
        
        // Dropdown'ları doldurmak için verileri çek
        $branches = Branch::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        $products = Product::orderBy('name')->get();

        return view('livewire.admin.order-list', compact('orders', 'branches', 'categories', 'products'));
    }
}