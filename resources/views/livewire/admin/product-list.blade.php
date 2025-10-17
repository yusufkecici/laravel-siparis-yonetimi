<div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
        <div class="md:col-span-2">
            <div class="relative">
                <input 
                    type="text" 
                    wire:model.live.debounce.500ms="search" 
                    placeholder="Ürün adı veya kodu ile ara (en az 3 harf)..."
                    class="w-full pl-10 pr-4 py-2 border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand"
                >
                <div class="absolute top-0 left-0 inline-flex items-center p-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-gray-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </div>
            </div>
        </div>
        <div>
            <select wire:model.live="selectedCategory" class="w-full border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand py-2 px-4">
                <option value="">Tüm Kategoriler</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3 border-r whitespace-nowrap">{{ __('Ürün Adı') }}</th>
                        <th class="px-4 py-3 border-r whitespace-nowrap">{{ __('Kategori') }}</th>
                        <th class="px-4 py-3 border-r whitespace-nowrap">{{ __('Stok') }}</th>
                        <th class="px-4 py-3 border-r whitespace-nowrap">{{ __('Satış Fiyatı') }}</th>
                        <th class="px-4 py-3 text-right whitespace-nowrap">{{ __('İşlemler') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse ($products as $product)
                    <tr class="text-gray-700">
                        <td class="px-4 py-3 border-r"><p class="font-semibold max-w-xs truncate" title="{{ $product->name }}">{{ $product->name }}</p></td>
                        
                        {{-- DÜZELTİLDİ: Sütun daralmasını engelleyen 'whitespace-nowrap' eklendi --}}
                        <td class="px-4 py-3 text-sm border-r whitespace-nowrap">{{ $product->category->name ?? __('Kategorisiz') }}</td>
                        
                        <td class="px-4 py-3 text-sm border-r whitespace-nowrap">{{ $product->stock }}</td>
                        <td class="px-4 py-3 text-sm border-r whitespace-nowrap">{{ number_format($product->selling_price, 2, ',', '.') }} ₺</td>
                        <td class="px-4 py-3 text-sm text-right whitespace-nowrap">
                            <div class="inline-flex items-center space-x-4">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-gray-500 hover:text-brand" title="{{ __('Düzenle') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('{{ __('Are you sure you want to delete this product? This action cannot be undone.') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-500 hover:text-red-600" title="{{ __('Sil') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-3 text-center text-gray-500">{{ __('No products found in the system yet.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $products->links() }}
    </div>
</div>