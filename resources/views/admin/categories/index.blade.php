@extends('layouts.admin')

@section('content')
    @if (session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6" role="alert">
            <p class="font-bold">{{ __('Başarılı') }}</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">{{ __('Kategoriler') }}</h1>
        {{-- DÜZELTİLDİ: Rota adı 'categories' olarak güncellendi --}}
        <a href="{{ route('admin.categories.create') }}" class="bg-brand hover:bg-yellow-400 text-gray-800 font-bold py-2 px-4 rounded">
            {{ __('Yeni Kategori Ekle') }}
        </a>
    </div>

    <div class="w-full overflow-hidden rounded-lg shadow-md">
        <div class="w-full overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-xs font-semibold tracking-wide text-left text-gray-500 uppercase border-b bg-gray-50">
                        <th class="px-4 py-3 border-r">{{ __('Kategori Adı') }}</th>
                        <th class="px-4 py-3 text-right">{{ __('İşlemler') }}</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y">
                    @forelse ($categories as $category)
                    <tr class="text-gray-700">
                        <td class="px-4 py-3 border-r">
                            <p class="font-semibold">{{ $category->name }}</p>
                        </td>
                        <td class="px-4 py-3 text-sm text-right">
                            <div class="inline-flex items-center space-x-4">
                                {{-- DÜZELTİLDİ: Rota adı 'categories' olarak güncellendi --}}
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-gray-500 hover:text-brand" title="{{ __('Düzenle') }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" /><path fill-rule="evenodd" d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" clip-rule="evenodd" /></svg>
                                </a>
                                {{-- DÜZELTİLDİ: Rota adı 'categories' olarak güncellendi --}}
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('{{ __('Bu kategoriyi silmek istediğinizden emin misiniz?') }}');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-gray-500 hover:text-red-600" title="{{ __('Sil') }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z" clip-rule="evenodd" /></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="2" class="px-4 py-3 text-center text-gray-500">{{ __('Sistemde henüz kategori bulunmamaktadır.') }}</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">
        {{ $categories->links() }}
    </div>
@endsection