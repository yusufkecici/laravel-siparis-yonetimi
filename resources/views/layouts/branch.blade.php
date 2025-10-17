<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Şube Paneli') }}</title>
    @livewireStyles
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-gray-200">
        <div x-show="sidebarOpen" @click="sidebarOpen = false" class="fixed inset-0 z-20 bg-black opacity-50 transition-opacity lg:hidden"></div>

        <div :class="{'translate-x-0 ease-out': sidebarOpen, '-translate-x-full ease-in': !sidebarOpen}" class="fixed inset-y-0 left-0 z-30 w-64 bg-gray-800 text-white p-4 flex flex-col transform transition-transform duration-300 lg:translate-x-0 lg:static lg:inset-0">
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold">{{ __('Şube Paneli') }}</span>
                <button @click="sidebarOpen = false" class="lg:hidden">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            
            <nav class="flex-grow mt-10">
                <a href="{{ route('sube.dashboard') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('sube.dashboard') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Ana Sayfa') }}</a>
                <a href="{{ route('sube.orders.create') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('sube.orders.create') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Yeni Sipariş Ver') }}</a>
                <a href="{{ route('sube.orders.index') }}" class="block py-2.5 px-4 rounded transition duration-200 {{ request()->routeIs('sube.orders.index') ? 'bg-gray-700' : 'hover:bg-gray-700' }}">{{ __('Siparişlerim') }}</a>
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
                <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 6H20M4 12H20M4 18H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                </button>
                <div class="flex-1">
                    @yield('header-title')
                </div>
                <div class="relative">
                    <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341A6.002 6.002 0 006 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    </button>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-4 md:p-8">
                @yield('content')
            </main>
        </div>
    </div>
    @livewireScripts
</body>
</html>