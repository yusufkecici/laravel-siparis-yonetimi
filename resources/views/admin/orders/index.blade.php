@extends('layouts.admin')

@section('content')
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p class="font-bold">{{ __('Başarılı') }}</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <h1 class="text-3xl font-bold mb-6 text-gray-800">{{ __('Gelen Siparişler') }}</h1>
    
    {{-- Akıllı sipariş listesi bileşenimizi sahneye çağırıyoruz --}}
    @livewire('admin.order-list')

@endsection