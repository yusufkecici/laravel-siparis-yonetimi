<div class="bg-white rounded-lg shadow-md">
    <div class="p-4 border-b flex justify-between items-center">
        <h3 class="text-xl font-bold text-gray-800">{{ __('Son Siparişler') }}</h3>
        <a href="{{ route('admin.orders.index') }}" class="text-sm text-blue-600 hover:underline">{{ __('Tümünü Gör') }}</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full whitespace-nowrap">
            <thead class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                <tr>
                    <th class="px-4 py-3 border-r">Sipariş No</th>
                    <th class="px-4 py-3 border-r">Şube</th>
                    <th class="px-4 py-3 border-r text-right">Tutar</th>
                    <th class="px-4 py-3 border-r text-center">Durum</th>
                    {{-- GÜNCELLENDİ: Başlığa da minimum genişlik verildi --}}
                    <th class="px-4 py-3 min-w-56">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse ($recentOrders as $order)
                <tr class="text-gray-700 hover:bg-gray-50">
                    <td class="py-3 px-4 border-r">
                        <a href="{{ route('admin.orders.show', $order) }}" class="inline-block bg-gray-200 hover:bg-brand hover:text-gray-800 text-gray-700 font-semibold py-1 px-3 rounded-full text-xs transition-colors duration-200">#{{ $order->id }}</a>
                    </td>
                    <td class="py-3 px-4 border-r">{{ $order->branch->name ?? '-' }}</td>
                    <td class="py-3 px-4 text-right border-r font-semibold">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                    <td class="py-3 px-4 text-center border-r">
                        @php $statusClass = match($order->status) { 'Onay Bekliyor'=>'bg-yellow-100 text-yellow-800', 'Hazırlanıyor'=>'bg-blue-100 text-blue-800', 'Yola Çıktı'=>'bg-indigo-100 text-indigo-800', 'Teslim Edildi'=>'bg-green-100 text-green-800', 'İptal Edildi'=>'bg-red-100 text-red-800', default=>'bg-gray-100 text-gray-800' }; @endphp
                        <span class="px-2 py-1 font-semibold leading-tight rounded-full text-xs {{ $statusClass }}">{{ $order->status }}</span>
                    </td>
                    {{-- GÜNCELLENDİ: min-w-48 yerine min-w-56 kullanıldı --}}
                    <td class="py-3 px-4 min-w-30">
                        <div class="flex items-center space-x-2">
                             <select wire:change="updateStatus({{ $order->id }}, $event.target.value)" class="w-full border rounded-lg shadow-sm focus:outline-none focus:ring-1 focus:ring-brand py-1 px-2 text-xs">
                                <option value="Onay Bekliyor" @selected($order->status == 'Onay Bekliyor')>Onay Bekliyor</option>
                                <option value="Hazırlanıyor" @selected($order->status == 'Hazırlanıyor')>Hazırlanıyor</option>
                                <option value="Yola Çıktı" @selected($order->status == 'Yola Çıktı')>Yola Çıktı</option>
                                <option value="Teslim Edildi" @selected($order->status == 'Teslim Edildi')>Teslim Edildi</option>
                                <option value="İptal Edildi" @selected($order->status == 'İptal Edildi')>İptal Edildi</option>
                            </select>
                            @if($updatedOrderId === $order->id)
                                <span class="text-green-500" title="Kaydedildi!">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="py-8 text-center text-gray-500">Henüz hiç sipariş alınmadı.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>