@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800">{{ __('Yeni Şube Ekle') }}</h1>
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md">
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p class="font-bold">{{ __('Hata!') }}</p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.branches.store') }}" method="POST" x-data="{ showPassword: false }">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Şube Adı') }}</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <div>
                    <label for="contact_person" class="block text-sm font-medium text-gray-700">{{ __('Yetkili Kişi Adı') }}</label>
                    <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700">{{ __('Adres') }}</label>
                    <textarea name="address" id="address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">{{ old('address') }}</textarea>
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">{{ __('Telefon') }}</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Yetkili E-posta (Giriş için kullanılacak)') }}</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                
                {{-- Şifre Alanı --}}
                <div class="relative">
                    <label for="password" class="block text-sm font-medium text-gray-700">{{ __('Şifre') }}</label>
                    <input :type="showPassword ? 'text' : 'password'" name="password" id="password" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand pr-10">
                    <div @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 top-6 flex items-center pr-3 cursor-pointer">
                        <svg x-show="!showPassword" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        <svg x-show="showPassword" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 .946-3.11 3.563-5.52 6.81-6.286M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.75 4.75l14.5 14.5" /></svg>
                    </div>
                </div>
                
                {{-- Şifre Tekrar Alanı - DÜZELTİLDİ --}}
                <div class="relative">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">{{ __('Şifre Tekrar') }}</label>
                    <input :type="showPassword ? 'text' : 'password'" name="password_confirmation" id="password_confirmation" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand pr-10">
                    {{-- Eksik olan göz ikonu buraya da eklendi --}}
                    <div @click="showPassword = !showPassword" class="absolute inset-y-0 right-0 top-6 flex items-center pr-3 cursor-pointer">
                        <svg x-show="!showPassword" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        <svg x-show="showPassword" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display: none;"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7 .946-3.11 3.563-5.52 6.81-6.286M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.75 4.75l14.5 14.5" /></svg>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <p class="text-xs text-gray-500">{{ __('Şifre en az 8 karakter olmalıdır.') }}</p>
                </div>
            </div>
            <div class="mt-8 flex justify-end">
                <a href="{{ route('admin.branches.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-3">{{ __('İptal') }}</a>
                <button type="submit" class="bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded">{{ __('Kaydet') }}</button>
            </div>
        </form>
    </div>
@endsection