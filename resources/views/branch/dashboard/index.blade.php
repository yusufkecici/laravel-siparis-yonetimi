@extends('layouts.branch')

@section('header-title')
    <h1 class="text-2xl font-semibold text-gray-800">
        {{ Auth::user()->branch->name ?? __('Şube') }} Paneli
    </h1>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-xl transition-shadow duration-300 flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800 mb-2">{{ __('Hızlı İşlemler') }}</h2>
                <p class="text-gray-500 mb-4">{{ __('En sık kullandığınız işlemlere buradan ulaşın.') }}</p>
            </div>
            {{-- DÜZELTİLDİ: Buton artık doğru adrese gidiyor --}}
            <a href="{{ route('sube.orders.create') }}" class="block bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-3 px-4 rounded text-center transition-colors duration-300">
                {{ __('Yeni Sipariş Ver') }}
            </a>
        </div>

        <div class="bg-white p-6 rounded-lg shadow-md lg:col-span-2">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-xl font-bold text-gray-800">{{ __('Son Siparişleriniz') }}</h2>
                <a href="{{ route('sube.orders.index') }}" class="text-sm text-blue-600 hover:underline">{{ __('Tümünü Gör') }}</a>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full whitespace-nowrap">
                    <tbody class="divide-y">
                        @forelse ($recentOrders as $order)
                        <tr class="text-gray-700 hover:bg-gray-50">
                            <td class="py-3 px-2">
                                <a href="{{ route('sube.orders.show', $order) }}" class="inline-block bg-gray-200 hover:bg-brand hover:text-gray-800 text-gray-700 font-semibold py-1 px-3 rounded-full text-xs transition-colors duration-200">#{{ $order->id }}</a>
                            </td>
                            <td class="py-3 px-2 text-sm">{{ $order->created_at->format('d.m.Y') }}</td>
                            <td class="py-3 px-2 text-right font-semibold">{{ number_format($order->total_amount, 2, ',', '.') }} ₺</td>
                            <td class="py-3 px-2 text-right">
                                @php $statusClass = match($order->status) { 'Onay Bekliyor'=>'bg-yellow-100 text-yellow-800', 'Hazırlanıyor'=>'bg-blue-100 text-blue-800', 'Yola Çıktı'=>'bg-indigo-100 text-indigo-800', 'Teslim Edildi'=>'bg-green-100 text-green-800', 'İptal Edildi'=>'bg-red-100 text-red-800', default=>'bg-gray-100 text-gray-800' }; @endphp
                                <span class="px-2 py-1 font-semibold leading-tight rounded-full text-xs {{ $statusClass }}">{{ $order->status }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr class="text-center text-gray-500 py-8">
                            <td colspan="4" class="py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" /></svg>
                                <p class="mt-4 font-semibold">{{ __('Henüz hiç sipariş vermediniz.') }}</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection