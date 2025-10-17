<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Yönetim Paneli') }}</title>
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-200">
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black opacity-50 transition-opacity lg:hidden"></div>
        <div :class="{'translate-x-0 ease-out': sidebarOpen, '-translate-x-full ease-in': !sidebarOpen}" class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-800 text-white p-4 flex flex-col transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex items-center justify-between">
                <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold">{{ __('Admin Paneli') }}</a>
                <button @click="sidebarOpen = false" class="lg:hidden"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg></button>
            </div>
            
            <nav class="flex-grow mt-10">
                <a href="{{ route('admin.dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Genel Bakış') }}</a>
                <a href="{{ route('admin.categories.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Kategoriler') }}</a>
                <a href="{{ route('admin.products.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.products.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Ürünler') }}</a>
                <a href="{{ route('admin.branches.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.branches.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Şubeler') }}</a>
                <a href="{{ route('admin.orders.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Siparişler') }}</a>
                <a href="{{ route('admin.reports.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('admin.reports.*') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Raporlar') }}</a>
            </nav>

            <div class="mt-auto">
                <div class="border-t border-gray-700 pt-4">
                    <div class="font-semibold text-white">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-400">{{ Auth::user()->email }}</div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full text-left block py-2 px-4 rounded text-sm text-gray-300 hover:bg-red-700 hover:text-white transition duration-200">{{ __('Çıkış Yap') }}</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="flex justify-between items-center p-4 bg-white border-b">
                <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden"><svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg></button>
                <div class="flex-1"></div>
                
                {{-- GÜNCELLENDİ: Statik çan yerine akıllı Livewire bileşeni çağrıldı --}}
                @livewire('admin.notification-bell')

            </header>
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>