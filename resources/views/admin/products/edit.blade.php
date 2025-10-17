@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-800">{{ __('Ürünü Düzenle') }}</h1>

    <div class="bg-white p-6 md:p-8 rounded-lg shadow-md">
        @if ($errors->any())
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6" role="alert">
                <p class="font-bold">{{ __('Hata!') }}</p>
                <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('admin.products.update', $product) }}" method="POST">
            @csrf
            @method('PATCH')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Ürün Adı') }}</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                </div>
                <div>
                    <label for="sku" class="block text-sm font-medium text-gray-700">{{ __('Ürün Kodu (SKU)') }}</label>
                    <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                </div>
                <div>
                    <label for="category_id" class="block text-sm font-medium text-gray-700">{{ __('Kategori') }}</label>
                    <select name="category_id" id="category_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                        <option value="" disabled>{{ __('Kategori Seçiniz') }}</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700">{{ __('Stok Sayısı') }}</label>
                    <input type="number" name="stock" id="stock" value="{{ old('stock', $product->stock) }}" required min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                </div>
                
                <div>
                    <label for="items_per_box" class="block text-sm font-medium text-gray-700">Kolideki Adet</label>
                    <input type="number" name="items_per_box" id="items_per_box" value="{{ old('items_per_box', $product->items_per_box) }}" required min="1" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                </div>

                <div>
                    <label for="unit_price" class="block text-sm font-medium text-gray-700">{{ __('Birim Fiyatı (Geliş)') }} <span class="text-gray-500">({{ __('İsteğe Bağlı') }})</span></label>
                    <input type="number" name="unit_price" id="unit_price" value="{{ old('unit_price', $product->unit_price) }}" step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                </div>
                <div>
                    <label for="selling_price" class="block text-sm font-medium text-gray-700">{{ __('Satış Fiyatı') }}</label>
                    <input type="number" name="selling_price" id="selling_price" value="{{ old('selling_price', $product->selling_price) }}" required step="0.01" min="0" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-brand focus:ring-brand sm:text-sm">
                </div>
            </div>
            <div class="mt-8 flex justify-end">
                <a href="{{ route('admin.products.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-bold py-2 px-4 rounded mr-3">{{ __('İptal') }}</a>
                <button type="submit" class="bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded">{{ __('Güncelle') }}</button>
            </div>
        </form>
    </div>
@endsection