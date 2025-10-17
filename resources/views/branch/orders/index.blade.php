@extends('layouts.branch')

@section('header-title')
    <h1 class="text-2xl font-semibold text-gray-800">{{ __('Siparişlerim') }}</h1>
@endsection

@section('content')
    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="min-w-full whitespace-nowrap">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3 border-r">Sipariş No</th>
                        <th class="px-4 py-3 border-r">Tarih</th>
                        <th class="px-4 py-3 border-r text-center">Toplam Tutar</th>
                        <th class="px-4 py-3 text-center">Durum</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse ($orders as $order)
                    <tr class="text-gray-700">
                        {{-- GÜNCELLENDİ: Sipariş No artık tıklanabilir bir link --}}
                        <td class="px-4 py-3 border-r">
    <a href="{{ route('sube.orders.show', $order) }}" class="inline-block bg-gray-200 hover:bg-brand hover:text-gray-800 text-gray-700 font-semibold py-1 px-3 rounded-full text-xs transition-colors duration-200">
        #{{ $order->id }}
    </a>
</td>
                        <td class="px-4 py-3 text-sm border-r">{{ $order->created_at->format('d.m.Y H:i') }}</td>
                        <td class="px-4 py-3 text-sm border-r text-center font-semibold">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                        <td class="px-4 py-3 text-xs text-center">
                            @php
                                $statusClass = match($order->status) {
                                    'Onay Bekliyor' => 'bg-yellow-100 text-yellow-800',
                                    'Hazırlanıyor' => 'bg-blue-100 text-blue-800',
                                    'Yola Çıktı' => 'bg-indigo-100 text-indigo-800',
                                    'Teslim Edildi' => 'bg-green-100 text-green-800',
                                    'İptal Edildi' => 'bg-red-100 text-red-800',
                                    default => 'bg-gray-100 text-gray-800',
                                };
                            @endphp
                            <span class="px-2 py-1 font-semibold leading-tight rounded-full {{ $statusClass }}">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-3 text-center text-gray-500">{{ __('Henüz hiç sipariş vermediniz.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection