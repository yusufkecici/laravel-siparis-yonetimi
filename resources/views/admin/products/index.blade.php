@extends('layouts.admin')

@section('content')
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p class="font-bold">{{ __('Başarılı') }}</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h1 class="text-3xl font-bold text-gray-800">{{ __('Ürün Listesi') }}</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded w-full md:w-auto text-center">
            {{ __('Yeni Ürün Ekle') }}
        </a>
    </div>

    {{-- YENİ: Akıllı arama ve listeleme bileşenimizi sahneye çağırıyoruz --}}
    @livewire('admin.product-list')

@endsection