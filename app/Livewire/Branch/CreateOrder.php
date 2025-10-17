<?php

namespace App\Livewire\Branch;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // YENİ: Doğrudan veritabanı işlemi için ekledik.
use Livewire\Component;
use Livewire\WithPagination;

class CreateOrder extends Component
{
    use WithPagination;
    protected $paginationTheme = 'tailwind';

    public $cart = [];
    public string $selectedCategory = '';
    public array $quantities = [];
    public array $orderTypes = [];

    public string $customProductName = '';
    public int $customProductQuantity = 1;

    public function mount()
    {
        $products = Product::orderBy('name')->get();
        foreach ($products as $product) {
            $this->quantities[$product->id] = 1;
            $this->orderTypes[$product->id] = 'adet';
        }
    }

    public function addToCart($productId)
    {
        $product = Product::find($productId);
        if (!$product) return;
        $quantity = $this->quantities[$productId] ?? 1;
        $orderType = $this->orderTypes[$productId] ?? 'adet';
        $totalQuantity = ($orderType === 'koli') ? ($quantity * $product->items_per_box) : $quantity;
        if ($totalQuantity < 1) return;
        $cartId = 'product_'.$product->id;
        if (isset($this->cart[$cartId])) {
            $this->cart[$cartId]['quantity'] += $totalQuantity;
        } else {
            $this->cart[$cartId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->selling_price,
                'quantity' => $totalQuantity,
                'is_custom' => false,
            ];
        }
        $this->quantities[$productId] = 1;
        $this->orderTypes[$productId] = 'adet';
        session()->flash('message', '"'.$product->name.'" sepete eklendi.');
    }

    public function addCustomRequestToCart()
    {
        $this->validate([
            'customProductName' => 'required|string|min:3',
            'customProductQuantity' => 'required|integer|min:1',
        ]);
        $cartId = 'custom_'.md5(strtolower($this->customProductName));
        if (isset($this->cart[$cartId])) {
            $this->cart[$cartId]['quantity'] += $this->customProductQuantity;
        } else {
            $this->cart[$cartId] = [
                'id' => null,
                'name' => $this->customProductName,
                'price' => 0,
                'quantity' => $this->customProductQuantity,
                'is_custom' => true,
            ];
        }
        session()->flash('message', '"'.$this->customProductName.'" talebi sepete eklendi.');
        $this->reset('customProductName', 'customProductQuantity');
        $this->customProductQuantity = 1;
    }

    public function removeFromCart($cartId)
    {
        unset($this->cart[$cartId]);
    }

    public function getTotalProperty()
    {
        return collect($this->cart)->sum(fn ($item) => $item['price'] * $item['quantity']);
    }
    
    public function saveOrder()
    {
        if (empty($this->cart)) {
            session()->flash('error', __('Sipariş oluşturmak için sepetinizde en az bir ürün olmalıdır.'));
            return;
        }

        $hasCustomRequest = collect($this->cart)->contains('is_custom', true);

        $order = Order::create([
            'branch_id' => Auth::user()->branch_id,
            'total_amount' => $this->total,
            'status' => $hasCustomRequest ? 'İşlem Gerekiyor' : 'Onay Bekliyor',
        ]);

        // GÜNCELLENDİ: Kaydetme mantığı tamamen yenilendi.
        foreach ($this->cart as $item) {
            // Eğer normal bir ürünse...
            if (!$item['is_custom']) {
                $product = Product::find($item['id']);
                if($product) {
                    $product->stock -= $item['quantity'];
                    $product->save();
                }
                // ... 'attach' metodu ile normal şekilde kaydet.
                $order->products()->attach($item['id'], [
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            } else {
                // Eğer ÖZEL TALEP ise...
                // ... 'attach' yerine, doğrudan 'order_product' tablosuna kayıt ekliyoruz.
                DB::table('order_product')->insert([
                    'order_id' => $order->id,
                    'product_id' => null, // ID'si olmadığı için null
                    'custom_product_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        $this->cart = [];
        $this->dispatch('order-created');
        session()->flash('success', __('Siparişiniz başarıyla oluşturuldu ve onaya gönderildi.'));
    }

    public function render()
    {
        $query = Product::with('category');
        if ($this->selectedCategory) {
            $query->where('category_id', $this->selectedCategory);
        }
        
        return view('livewire.branch.create-order', [
            'products' => $query->orderBy('name')->paginate(20),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }
}