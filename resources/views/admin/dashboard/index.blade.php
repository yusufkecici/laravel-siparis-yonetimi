@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800">{{ __('Genel Bakış') }}</h1>

    {{-- Üst İstatistik Kartları --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Toplam Sipariş</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['totalOrders'] }}</p>
            </div>
            <div class="bg-brand bg-opacity-20 text-brand rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Toplam Ciro</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['totalRevenue'], 0, ',', '.') }} ₺</p>
            </div>
            <div class="bg-green-500 bg-opacity-20 text-green-600 rounded-full p-3 flex items-center justify-center w-14 h-14">
                <span class="font-bold text-2xl">₺</span>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Ürün Çeşidi</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['totalProducts'] }}</p>
            </div>
            <div class="bg-blue-500 bg-opacity-20 text-blue-600 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
            </div>
        </div>
        <div class="bg-white p-6 rounded-lg shadow-md flex items-center justify-between">
            <div>
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Toplam Şube</h3>
                <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['totalBranches'] }}</p>
            </div>
            <div class="bg-indigo-500 bg-opacity-20 text-indigo-600 rounded-full p-3">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- GÜNCELLENDİ: Eski statik tablo yerine, yeni akıllı Livewire bileşeni çağrıldı --}}
        <div class="lg:col-span-2">
            @livewire('admin.recent-orders')
        </div>

        {{-- En Çok Satan Ürünler & Şubeler (Bu kısım değişmedi) --}}
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-md">
                <div class="p-4 border-b"><h3 class="text-xl font-bold text-gray-800">En Çok Satan Ürünler</h3></div>
                <ul class="divide-y">
                    @forelse ($topProducts as $product)
                        <li class="p-3 flex justify-between items-center text-sm">
                            <span class="truncate pr-4">{{ $product->name }}</span>
                            <span class="font-bold bg-gray-200 text-gray-700 px-2 py-1 rounded-full flex-shrink-0">{{ $product->total_sold }} adet</span>
                        </li>
                    @empty
                        <li class="p-4 text-center text-gray-500">Yeterli veri yok.</li>
                    @endforelse
                </ul>
            </div>
            <div class="bg-white rounded-lg shadow-md">
                <div class="p-4 border-b"><h3 class="text-xl font-bold text-gray-800">En Aktif Şubeler</h3></div>
                <ul class="divide-y">
                     @forelse ($topBranches as $branch)
                        <li class="p-3 flex justify-between items-center text-sm">
                            <span class="truncate pr-4">{{ $branch->name }}</span>
                            <span class="font-bold bg-gray-200 text-gray-700 px-2 py-1 rounded-full flex-shrink-0">{{ $branch->orders_count }} sipariş</span>
                        </li>
                    @empty
                        <li class="p-4 text-center text-gray-500">Yeterli veri yok.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
@endsection