@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Şubeyi Düzenle</h1>
    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md">
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p class="font-bold">{{ __('Hata!') }}</p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.branches.update', $branch) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Şube Adı</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $branch->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <div>
                    <label for="contact_person" class="block text-sm font-medium text-gray-700">Yetkili Kişi Adı</label>
                    <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person', $branch->contact_person) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <div class="md:col-span-2">
                    <label for="address" class="block text-sm font-medium text-gray-700">Adres</label>
                    <textarea name="address" id="address" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">{{ old('address', $branch->address) }}</textarea>
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Telefon</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone', $branch->phone) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand">
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Yetkili E-posta (Değiştirilemez)</label>
                    <input type="email" name="email" id="email" value="{{ old('email', $branch->email) }}" disabled class="mt-1 block w-full rounded-md border-gray-300 shadow-sm bg-gray-100">
                </div>
            </div>
            <div class="mt-8 flex justify-end">
                <a href="{{ route('admin.branches.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-3">İptal</a>
                <button type="submit" class="bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded">Güncelle</button>
            </div>
        </form>
    </div>
@endsection