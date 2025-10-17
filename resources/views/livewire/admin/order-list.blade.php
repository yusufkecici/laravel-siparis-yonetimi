<div>
    <!-- Filtreleme Alanı -->
    <div class="bg-white p-4 rounded-lg shadow-md mb-6">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="branch_id" class="block text-sm font-medium text-gray-700">{{ __('Şubeye Göre Filtrele') }}</label>
                <select wire:model.live="selectedBranch" id="branch_id" class="mt-1 block w-full border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand py-2 px-3">
                    <option value="">{{ __('Tüm Şubeler') }}</option>
                    @foreach ($branches as $branch)
                        <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="category_id" class="block text-sm font-medium text-gray-700">{{ __('Kategoriye Göre Filtrele') }}</label>
                <select wire:model.live="selectedCategory" id="category_id" class="mt-1 block w-full border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand py-2 px-3">
                    <option value="">{{ __('Tüm Kategoriler') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="product_id" class="block text-sm font-medium text-gray-700">{{ __('Ürüne Göre Filtrele') }}</label>
                <select wire:model.live="selectedProduct" id="product_id" class="mt-1 block w-full border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand py-2 px-3">
                    <option value="">{{ __('Tüm Ürünler') }}</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}">{{ $product->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="min-w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3 border-r">Sipariş No</th>
                        <th class="px-4 py-3 border-r">Şube Adı</th>
                        <th class="px-4 py-3 border-r">Tarih</th>
                        <th class="px-4 py-3 border-r text-center">Toplam Tutar</th>
                        <th class="px-4 py-3 border-r text-center">Durum</th>
                        <th class="px-4 py-3">İşlemler</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse ($orders as $order)
                    <tr class="text-gray-700">
                        <td class="px-4 py-3 border-r"><a href="{{ route('admin.orders.show', $order) }}" class="inline-block bg-gray-200 hover:bg-brand hover:text-gray-800 text-gray-700 font-semibold py-1 px-3 rounded-full text-xs transition-colors duration-200">#{{ $order->id }}</a></td>
                        <td class="px-4 py-3 text-sm border-r">{{ $order->branch->name ?? __('Bilinmeyen Şube') }}</td>
                        <td class="px-4 py-3 text-sm border-r">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm border-r text-center font-semibold">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                        <td class="px-4 py-3 text-xs border-r text-center">
                            @php
                                $statusClass = match($order->status) {
                                    'Onay Bekliyor' => 'bg-yellow-100 text-yellow-800',
                                    'İşlem Gerekiyor' => 'bg-purple-100 text-purple-800',
                                    'Hazırlanıyor' => 'bg-blue-100 text-blue-800',
                                    'Yola Çıktı' => 'bg-indigo-100 text-indigo-800',
                                    'Teslim Edildi' => 'bg-green-100 text-green-800',
                                    'İptal Edildi' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $statusClass }}">{{ $order->status }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs min-w-48">
                            <select wire:change="updateStatus({{ $order->id }}, $event.target.value)" class="w-full border rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-brand py-1 px-2 text-sm">
                                <option value="İşlem Gerekiyor" @selected($order->status == 'İşlem Gerekiyor')>İşlem Gerekiyor</option>
                                <option value="Onay Bekliyor" @selected($order->status == 'Onay Bekliyor')>Onay Bekliyor</option>
                                <option value="Hazırlanıyor" @selected($order->status == 'Hazırlanıyor')>Hazırlanıyor</option>
                                <option value="Yola Çıktı" @selected($order->status == 'Yola Çıktı')>Yola Çıktı</option>
                                <option value="Teslim Edildi" @selected($order->status == 'Teslim Edildi')>Teslim Edildi</option>
                                <option value="İptal Edildi" @selected($order->status == 'İptal Edildi')>İptal Edildi</option>
                            </select>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-3 text-center text-gray-500">Bu filtrelere uygun sipariş bulunamadı.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
</div>