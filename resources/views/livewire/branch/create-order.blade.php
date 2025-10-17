<div>
    @if (session()->has('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p>{{ session('success') }}</p>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
            <p>{{ session('error') }}</p>
        </div>
    @endif
    @if (session()->has('message'))
        <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-6" role="alert"
             x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)" x-transition>
            <p>{{ session('message') }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            {{-- Ürün Tablosu --}}
            <div>
                <div class="bg-white p-4 rounded-lg shadow-md mb-6">
                    <select wire:model.live="selectedCategory" class="w-full border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand py-2 px-4">
                        <option value="">{{ __('Tüm Kategoriler') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full overflow-hidden rounded-lg shadow-md">
                    <div class="w-full overflow-x-auto" style="max-height: 70vh;">
                        <table class="min-w-full whitespace-nowrap">
                            <thead>
                                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50 sticky top-0 z-10">
                                    <th class="px-4 py-3 border-r">{{ __('Ürün') }}</th>
                                    <th class="px-4 py-3 border-r text-center">{{ __('Mevcut Stok') }}</th>
                                    <th class="px-4 py-3 border-r text-center">{{ __('Kolideki Adet') }}</th>
                                    <th class="px-4 py-3 border-r text-center">{{ __('Satış Fiyatı') }}</th>
                                    <th class="px-4 py-3 sticky right-0 bg-gray-50 border-l">{{ __('Sipariş') }}</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                @forelse ($products as $product)
                                <tr class="text-gray-700">
                                    <td class="px-4 py-3 border-r"><p class="font-semibold">{{ $product->name }}</p><p class="text-xs text-gray-500">{{ $product->category->name ?? '' }}</p></td>
                                    <td class="px-4 py-3 text-sm border-r text-center">{{ $product->stock }}</td>
                                    <td class="px-4 py-3 text-sm border-r text-center">{{ $product->items_per_box }}</td>
                                    <td class="px-4 py-3 text-sm border-r text-center">{{ number_format($product->selling_price, 2, ',', '.') }} ₺</td>
                                    <td class="px-4 py-3 text-sm sticky right-0 bg-white border-l">
                                        <div class="flex items-center space-x-2">
                                            <input type="number" min="1" wire:model="quantities.{{ $product->id }}" class="w-16 text-center border-gray-300 rounded-md shadow-sm">
                                            <select wire:model="orderTypes.{{ $product->id }}" class="border-gray-300 rounded-md shadow-sm">
                                                <option value="adet">{{ __('Adet') }}</option>
                                                @if($product->items_per_box > 1)<option value="koli">{{ __('Koli') }}</option>@endif
                                            </select>
                                            <button wire:click="addToCart({{ $product->id }})" class="p-2 bg-brand hover:bg-yellow-400 text-gray-800 rounded"><svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M3 1a1 1 0 000 2h1.22l.305 1.222a.997.997 0 00.01.042l1.358 5.43-.893.892C3.74 11.846 4.632 14 6.414 14H15a1 1 0 000-2H6.414l1-1H14a1 1 0 00.894-.553l3-6A1 1 0 0017 3H6.28l-.31-1.243A1 1 0 005 1H3zM16 16.5a1.5 1.5 0 11-3 0 1.5 1.5 0 013 0zM6.5 18a1.5 1.5 0 100-3 1.5 1.5 0 000 3z" /></svg></button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="px-4 py-3 text-center text-gray-500">{{ __('Bu kategoride ürün bulunamadı.') }}</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="mt-6">{{ $products->links() }}</div>
            </div>

            {{-- YENİ: Listede Olmayan Ürün Talebi Formu --}}
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-bold text-gray-800 mb-4">{{ __('Listede Olmayan Ürün Talebi') }}</h3>
                <div class="space-y-4">
                    <div>
                        <label for="customProductName" class="block text-sm font-medium text-gray-700">{{ __('Talep Edilen Ürün Adı') }}</label>
                        <input type="text" wire:model="customProductName" id="customProductName" placeholder="Örn: Kırmızı Pilot Kalem 0.7mm" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('customProductName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label for="customProductQuantity" class="block text-sm font-medium text-gray-700">{{ __('Adet') }}</label>
                        <input type="number" wire:model="customProductQuantity" id="customProductQuantity" min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                        @error('customProductQuantity') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="text-right">
                        <button wire:click="addCustomRequestToCart" class="bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded">{{ __('Talebi Sepete Ekle') }}</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow-md sticky top-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">{{ __('Sipariş Sepeti') }}</h2>
                
                @if (empty($cart))
                    <div class="text-center text-gray-500 py-8"><svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" /></svg><p class="mt-4 font-semibold">{{ __('Sepetiniz boş.') }}</p><p class="text-sm text-gray-400">{{ __('Eklediğiniz ürünler burada görünecektir.') }}</p></div>
                @else
                    <div class="divide-y max-h-96 overflow-y-auto pr-2">
                        @foreach($cart as $cartId => $item)
                            <div class="py-3 flex justify-between items-start @if($item['is_custom']) bg-yellow-50 -mx-2 px-2 rounded @endif">
                                <div class="flex-grow">
                                    <p class="font-semibold text-gray-800">{{ $item['name'] }}</p>
                                    @if($item['is_custom'])
                                        <p class="text-xs text-yellow-600 font-bold">{{ __('ÖZEL TALEP - Ürün Kontrol Ediliyor') }}</p>
                                    @else
                                        <p class="text-sm text-gray-500">{{ $item['quantity'] }} x {{ number_format($item['price'], 2, ',', '.') }} ₺</p>
                                    @endif
                                </div>
                                <div class="flex items-center flex-shrink-0 ml-4">
                                    @if(!$item['is_custom'])
                                        <p class="font-semibold text-gray-800 mr-4">{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }} ₺</p>
                                    @endif
                                    <button wire:click="removeFromCart('{{ $cartId }}')" class="text-gray-400 hover:text-red-600" title="Kaldır"><svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path></svg></button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 border-t pt-4">
                        <div class="flex justify-between items-center font-bold text-xl text-gray-800">
                            <span>{{ __('Toplam') }}:</span>
                            <span>{{ number_format($this->total, 2, ',', '.') }} ₺</span>
                        </div>
                        <button wire:click="saveOrder" class="mt-6 w-full bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-3 rounded transition-colors duration-300">{{ __('Siparişi Tamamla') }}</button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>