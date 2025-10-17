<x-guest-layout>
    <div class="min-h-screen flex flex-col md:flex-row">

        <div class="hidden md:flex md:w-1/2 flex-col items-start justify-center p-12 lg:p-24" style="background-color: #f5d30f;">
            
            <h1 class="text-7xl font-bold text-gray-900 mb-12 drop-shadow-md">
                {{ __('Giriş Yap') }}
            </h1>

            <img src="{{ asset('images/login-gorsel.svg') }}" alt="{{ __('Login Illustration') }}" class="mx-auto w-full max-w-md">
            
        </div>

        <div class="w-full md:w-1/2 flex flex-col flex-grow items-center justify-center p-6 bg-white relative">
            
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <img src="{{ asset('images/logo.svg') }}" alt="{{ __('Company Logo') }}" class="mx-auto h-20">
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('E-posta Adresi')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="mt-4 relative">
                        <x-input-label for="password" :value="__('Şifre')" />
                        <x-text-input id="password" class="block mt-1 w-full"
                                      type="password"
                                      name="password"
                                      required autocomplete="current-password" />
                        
                        <div class="absolute inset-y-0 right-0 top-6 flex items-center pr-3 cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                                      
                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    </div>

                    <div class="block mt-4">
                        <label for="remember_me" class="inline-flex items-center">
                            <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                            <span class="ms-2 text-sm text-gray-600">{{ __('Beni Hatırla') }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-between mt-8">
                        @if (Route::has('password.request'))
                            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('password.request') }}">
                                {{ __('Şifrenizi mi unuttunuz?') }}
                            </a>
                        @endif

                        <x-primary-button class="ms-3">
                            {{ __('GİRİŞ YAP') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>

            <div class="w-full px-6 pb-6 mt-10">
                <div class="h-px w-full bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
                <p class="text-sm text-gray-500 my-4 text-center">&copy; 2026 WPTA Yazılım ve Tasarım Ajansı</p>
                <div class="h-px w-full bg-gradient-to-r from-transparent via-gray-200 to-transparent"></div>
            </div>

        </div>
    </div>
</x-guest-layout>