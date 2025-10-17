@extends('layouts.branch')

@section('header-title')
    <h1 class="text-2xl font-semibold text-gray-800">{{ __('Yeni Sipariş Oluştur') }}</h1>
@endsection

@section('content')
    {{-- Akıllı sipariş oluşturma bileşenimizi sahneye çağırıyoruz --}}
    @livewire('branch.create-order')
@endsection