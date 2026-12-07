<x-app-layout>
    <!-- Header dengan Gradasi Warna Biru KAI -->
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-700 to-blue-500 -m-6 p-6 text-white shadow-md flex flex-col md:flex-row justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl leading-tight">
                    {{ __('Dashboard Pelanggan') }}
                </h2>
                <p class="text-blue-100 text-sm mt-1">Selamat datang kembali, {{ Auth::user()->name }}! Kelola perjalanan kereta Anda di sini.</p>
            </div>
            <div class="mt-4 md:mt-0">
                <a href="{{ url('/') }}" class="bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition duration-150">
                    🚄 Cari Tiket Kereta
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Konten Utama dengan Background Berwarna -->
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Kotak Sambutan Utama -->
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 overflow-hidden shadow-lg sm:rounded-xl text-white p-6 md:p-8 flex items-center justify-between">
                <div>
                    <span class="bg-blue-400 text-blue-950 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">Status: Aktif</span>
                    <h3 class="text-2xl font-bold mt-3">Halo, {{ Auth::user()->name }}!</h3>
                    <p class="text-blue-100 mt-1">Anda sudah masuk ke dalam sistem pemesanan tiket kereta api.</p>
                </div>
                <div class="hidden md:block text-5xl opacity-80">
                    🚆
                </div>
            </div>

            <!-- Grid Menu Pintasan Cepat -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kartu 1: Cari Jadwal -->
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-600 hover:shadow-lg transition">
                    <div class="flex items-center space-x-4">
                        <div class="bg-blue-100 text-blue-600 p-3 rounded-lg text-xl font-bold">🔍</div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-800">Pesan Tiket Baru</h4>
                            <p class="text-gray-500 text-sm">Cari rute, pilih kursi, dan pesan tiket perjalanan Anda.</p>
                        </div>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="{{ url('/') }}" class="text-blue-600 font-semibold text-sm hover:underline">Mulai Cari &rarr;</a>
                    </div>
                </div>

                <!-- Kartu 2: Riwayat Pemesanan -->
                <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-green-600 hover:shadow-lg transition">
                    <div class="flex items-center space-x-4">
                        <div class="bg-green-100 text-green-600 p-3 rounded-lg text-xl font-bold">🎫</div>
                        <div>
                            <h4 class="font-bold text-lg text-gray-800">Riwayat Pemesanan</h4>
                            <p class="text-gray-500 text-sm">Lihat daftar tiket yang sudah Anda pesan dan status pembayarannya.</p>
                        </div>
                    </div>
                    <div class="mt-4 text-right">
                        <a href="{{ route('bookings.index') }}" class="text-green-600 font-semibold text-sm hover:underline">Lihat Riwayat &rarr;</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>