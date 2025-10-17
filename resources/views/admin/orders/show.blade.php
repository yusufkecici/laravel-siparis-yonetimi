@extends('layouts.admin')

@section('content')
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div class="flex items-center space-x-4">
            <h1 class="text-3xl font-bold text-gray-800">{{ __('Sipariş Detayı') }}</h1>
            <span class="bg-brand text-gray-800 text-lg font-bold px-3 py-1 rounded-full">#{{ $order->id }}</span>
        </div>
        <div class="flex items-center space-x-3 w-full md:w-auto">
            <a href="{{ route('admin.orders.pdf', $order) }}"
               class="flex-1 md:flex-none bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded text-center flex items-center justify-center space-x-2"
               target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd"
                          d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                          clip-rule="evenodd"/>
                </svg>
                <span>{{ __('PDF İndir') }}</span>
            </a>
            <a href="{{ route('admin.orders.index') }}"
               class="flex-1 md:flex-none bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded text-center">
                &larr; {{ __('Geri Dön') }}
            </a>
        </div>
    </div>

    {{-- Sipariş Özet Kartları --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-sm font-semibold text-gray-500 uppercase">Şube Adı</h3>
            <p class="text-lg font-bold text-gray-800 mt-1">{{ $order->branch->name }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-sm font-semibold text-gray-500 uppercase">Sipariş Tarihi</h3>
            <p class="text-lg text-gray-800 mt-1">{{ $order->created_at->format('d.m.Y H:i') }}</p>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-sm font-semibold text-gray-500 uppercase">Sipariş Durumu</h3>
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
            <span class="mt-2 inline-flex px-3 py-1 font-semibold leading-tight rounded-full text-sm {{ $statusClass }}">
                {{ $order->status }}
            </span>
        </div>
    </div>

    {{-- Sipariş İçeriği --}}
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="p-4 border-b bg-white">
            <h3 class="text-lg font-bold text-gray-800">Sipariş İçeriği</h3>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="min-w-full whitespace-nowrap">
                <thead>
                <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                    <th class="px-4 py-3 border-r">Ürün</th>
                    <th class="px-4 py-3 border-r text-center">Birim Fiyat</th>
                    <th class="px-4 py-3 border-r text-center">Adet</th>
                    <th class="px-4 py-3 text-right">Ara Toplam</th>
                </tr>
                </thead>
                <tbody class="bg-white divide-y">
                @foreach ($orderItems as $item)
                    <tr class="text-gray-700 @if($item->custom_product_name) bg-yellow-50 @endif">
                        <td class="px-4 py-3 border-r">
                            {{-- Ürün Adı --}}
                            <p class="font-semibold">{{ $item->display_name }}</p>

                            {{-- Etiket veya SKU --}}
                            @if($item->custom_product_name)
                                <span class="text-xs text-yellow-600 font-bold">{{ __('ÖZEL TALEP') }}</span>
                            @elseif($item->sku)
                                <p class="text-xs text-gray-500">SKU: {{ $item->sku }}</p>
                            @endif
                        </td>

                        {{-- Birim Fiyat --}}
                        <td class="px-4 py-3 text-sm border-r text-center">
                            {{ number_format($item->price, 2, ',', '.') }} ₺
                        </td>

                        {{-- Adet --}}
                        <td class="px-4 py-3 text-sm border-r text-center">
                            {{ $item->quantity }}
                        </td>

                        {{-- Ara Toplam --}}
                        <td class="px-4 py-3 text-sm text-right font-semibold">
                            {{ number_format($item->price * $item->quantity, 2, ',', '.') }} ₺
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        {{-- Genel Toplam --}}
        <div class="bg-gray-50 px-4 py-4 flex justify-end items-center border-t rounded-b-lg">
            <span class="text-sm font-semibold text-gray-600 uppercase mr-4">Genel Toplam:</span>
            <span class="font-bold text-xl text-gray-800">
                {{ number_format($order->total_amount, 2, ',', '.') }} ₺
            </span>
        </div>
    </div>
@endsection
