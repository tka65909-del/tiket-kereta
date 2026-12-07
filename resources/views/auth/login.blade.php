<x-guest-layout>
    <!-- Background Kereta Full Screen dengan Efek Blur Tipis & Overlay -->
    <div class="fixed inset-0 z-[-1] overflow-hidden">
        <img src="{{ asset('images/train-bg.jpg') }}" alt="Background Kereta" class="w-full h-full object-cover filter brightness-90">
        <div class="absolute inset-0 bg-black/30 backdrop-blur-[2px]"></div>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4 text-white" :status="session('status')" />

    <!-- Container Card Login -->
    <div class="w-full max-w-md px-6 py-8 bg-white/95 backdrop-md shadow-2xl overflow-hidden sm:rounded-2xl border border-white/20">
        
        <!-- Logo & Judul Aplikasi -->
        <div class="flex flex-col items-center mb-6">
            <img src="{{ asset('images/kereta.png') }}" alt="Logo Kereta" class="w-16 h-16 object-contain mb-2">
            <h2 class="text-xl font-bold text-gray-800 tracking-wide">KeretaKu - Akses Penumpang</h2>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Email')" class="text-gray-700 font-medium" />
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path></svg>
                    </span>
                    <x-text-input id="email" class="block w-full pl-10 pr-4 py-2.5 border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-xl shadow-sm" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="nama@email.com" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" :value="__('Kata Sandi')" class="text-gray-700 font-medium" />
                <div class="relative mt-1">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    </span>
                    <x-text-input id="password" class="block w-full pl-10 pr-4 py-2.5 border-gray-300 focus:border-orange-500 focus:ring-orange-500 rounded-xl shadow-sm"
                                    type="password"
                                    name="password"
                                    required autocomplete="current-password" 
                                    placeholder="••••••••" />
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me -->
            <div class="block mt-4">
                <label for="remember_me" class="inline-flex items-center">
                    <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-orange-600 shadow-sm focus:ring-orange-500" name="remember">
                    <span class="ms-2 text-sm text-gray-600">{{ __('Ingat Saya') }}</span>
                </label>
            </div>

            <!-- Tombol Aksi (Daftar & Masuk) -->
            <div class="flex items-center justify-between mt-6 gap-3">
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="w-1/2 text-center py-2.5 px-4 border border-orange-500 text-orange-600 hover:bg-orange-50 text-sm font-semibold rounded-xl transition duration-200 shadow-sm">
                        {{ __('Daftar Akun') }}
                    </a>
                @endif

                <button type="submit" class="w-1/2 text-center py-2.5 px-4 bg-gradient-to-r from-orange-500 to-amber-600 hover:from-orange-600 hover:to-amber-700 text-white text-sm font-semibold rounded-xl shadow-md transition duration-200">
                    {{ __('Masuk') }}
                </button>
            </div>
        </form>

        <!-- Footer Kecil -->
        <div class="mt-8 text-center text-xs text-gray-500 space-y-1">
            <div class="flex justify-center space-x-4">
                <a href="#" class="hover:underline">Syarat & Ketentuan</a>
                <span>•</span>
                <a href="#" class="hover:underline">Kebijakan Privasi</a>
            </div>
            <p>&copy; 2026 KeretaKu Indonesia</p>
        </div>
    </div>
</x-guest-layout>