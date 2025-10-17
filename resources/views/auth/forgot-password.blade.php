<x-guest-layout>
    <div class="min-h-screen flex flex-col md:flex-row">

        <div class="hidden md:flex md:w-1/2 flex-col items-start justify-center p-12 lg:p-24" style="background-color: #f5d30f;">
            
            <h1 class="text-7xl font-bold text-gray-900 mb-12 drop-shadow-md">
                {{ __('Şifreni Sıfırla') }}
            </h1>

            <img src="{{ asset('images/sifremi-unuttum-gorsel.svg') }}" alt="{{ __('Forgot Password Illustration') }}" class="mx-auto w-full max-w-md">

        </div>

        <div class="w-full md:w-1/2 flex flex-col flex-grow items-center justify-center p-6 bg-white relative">
            
            <div class="w-full max-w-md">
                <div class="text-center mb-8">
                    <img src="{{ asset('images/logo.svg') }}" alt="{{ __('Company Logo') }}" class="mx-auto h-20">
                </div>

                <div class="mb-4 text-sm text-gray-600 text-center">
                    {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div>
                        <x-input-label for="email" :value="__('E-posta Adresi')" />
                        <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end mt-4">
                        <x-primary-button>
                            {{ __('ŞİFRE SIFIRLAMA BAĞLANTISI GÖNDER') }}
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