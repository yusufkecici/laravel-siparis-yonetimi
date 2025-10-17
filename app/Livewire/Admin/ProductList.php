<?php

namespace App\Livewire\Admin;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;

class ProductList extends Component
{
    use WithPagination;

    // YENİ: Livewire'a bizim özel pagination temasını kullanmasını söylüyoruz.
    protected $paginationTheme = 'tailwind';

    public string $search = '';
    public string $selectedCategory = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingSelectedCategory()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::with('category');

        if (strlen($this->search) >= 3) {
            $query->where(function($subQuery) {
                $subQuery->where('name', 'like', '%' . $this->search . '%')
                         ->orWhere('sku', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }

        $products = $query->latest()->paginate(15);
        
        $categories = Category::orderBy('name')->get();
        
        return view('livewire.admin.product-list', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}