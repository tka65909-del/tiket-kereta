<x-app-layout>
    <!-- CDN Tailwind agar warna, gradasi, dan utility class selalu aktif -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Header dengan Gradasi Warna Biru KAI -->
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-700 to-blue-500 -m-6 p-6 text-white shadow-md flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl leading-tight text-white">
                    {{ __('Riwayat Pemesanan & E-Ticket') }}
                </h2>
                <p class="text-blue-100 text-sm mt-1">Daftar tiket perjalanan kereta api yang telah Anda pesan.</p>
            </div>
            <div>
                <a href="{{ url('/') }}" class="bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition duration-150 text-sm">
                    &larr; Cari Tiket Lain
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Konten Utama -->
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Notifikasi Sukses -->
            @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg shadow-sm" role="alert">
                    <p class="font-bold">Berhasil!</p>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded-lg shadow-sm" role="alert">
                    <p class="font-bold">Error!</p>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            <!-- Daftar Riwayat Card -->
            <div class="space-y-4">
                @forelse($bookings as $booking)
                    <div class="bg-white p-6 rounded-xl shadow-md border-l-4 border-blue-600 flex flex-col md:flex-row justify-between items-start md:items-center hover:shadow-lg transition gap-6">
                        
                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-3">
                                <span class="bg-blue-100 text-blue-800 font-bold text-xs px-3 py-1 rounded-full uppercase">
                                    Kode Booking: TRK-{{ $booking->id }}842
                                </span>
                                <span class="px-2.5 py-0.5 text-xs font-semibold rounded uppercase 
                                    {{ $booking->status == 'cancelled' ? 'bg-red-100 text-red-800' : ($booking->status == 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800') }}">
                                    @if($booking->status == 'paid')
                                        ✓ Lunas
                                    @elseif($booking->status == 'cancelled')
                                        ✗ Dibatalkan
                                    @else
                                        ⏳ Belum Bayar
                                    @endif
                                </span>
                            </div>

                            <h3 class="text-xl font-bold text-gray-800">
                                {{ $booking->schedule->train->name ?? 'Kereta' }} 
                                <span class="text-sm font-normal text-gray-500">({{ $booking->schedule->train_class ?? 'Eksekutif' }} • Sub-Kelas A)</span>
                            </h3>

                            <p class="text-gray-700 font-medium">
                                🚉 {{ $booking->schedule->departure_station }} &nbsp;&rarr;&nbsp; {{ $booking->schedule->arrival_station }}
                            </p>

                            <div class="text-xs text-gray-500 flex flex-wrap gap-4 pt-1">
                                <span>📅 Berangkat: <strong class="text-gray-700">{{ $booking->schedule->departure_time }}</strong></span>
                                <span>💺 Kursi: <strong class="text-gray-700">{{ $booking->carriage ?? 'Gerbong 1' }} - {{ $booking->seat_number ?? '1A' }}</strong></span>
                                <span>👤 Penumpang: <strong class="text-gray-700">{{ $booking->seat_booked }} Dewasa</strong></span>
                            </div>
                        </div>

                        <div class="w-full md:w-auto text-left md:text-right border-t md:border-t-0 pt-4 md:pt-0 flex md:block justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-400 block">Total Pembayaran</span>
                                <span class="text-green-600 font-bold text-xl block mb-3">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-2">
                                @if($booking->status == 'pending')
                                    <!-- Tombol Bayar Sekarang (Menuju ke halaman Checkout / Pilih Pembayaran) -->
                                    <a href="{{ route('bookings.checkout', $booking->id) }}" class="bg-blue-600 text-white text-center px-4 py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 shadow transition">
                                        💳 Bayar Sekarang
                                    </a>

                                    <!-- Tombol Batalkan -->
                                    <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white text-sm font-semibold rounded-lg shadow transition w-full sm:w-auto">
                                            Batalkan
                                        </button>
                                    </form>
                                @else
                                    <!-- Tombol Unduh PDF jika sudah lunas -->
                                    <a href="{{ route('bookings.download', $booking->id) }}" class="bg-blue-600 text-white text-center px-4 py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 shadow transition">
                                        📥 Unduh PDF
                                    </a>

                                    <!-- Tombol Kelola -->
                                    <a href="{{ route('bookings.show', $booking->id) }}" class="border border-gray-300 text-gray-700 hover:bg-gray-50 px-4 py-2 rounded-lg font-semibold text-sm transition text-center">
                                        Kelola
                                    </a>
                                @endif
                            </div>
                        </div>

                    </div>
                @empty
                    <div class="bg-white p-12 rounded-xl shadow-md text-center">
                        <div class="flex flex-col items-center justify-center space-y-3">
                            <span class="text-5xl">🚆</span>
                            <h3 class="text-lg font-bold text-gray-700">Belum ada riwayat pemesanan tiket</h3>
                            <p class="text-sm text-gray-500">Anda belum pernah memesan tiket kereta. Yuk, cari jadwal dan buat pesanan pertama Anda!</p>
                            <a href="{{ url('/') }}" class="mt-2 inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold text-sm px-6 py-2.5 rounded-lg shadow transition">
                                Cari Jadwal Kereta Sekarang
                            </a>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>