<x-app-layout>
    <!-- Header dengan Gradasi Warna Biru KAI -->
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-700 to-blue-500 -m-6 p-6 text-white shadow-md flex justify-between items-center">
            <div>
                <h2 class="font-bold text-2xl leading-tight">
                    {{ __('Detail & Kelola Pemesanan Tiket') }}
                </h2>
                <p class="text-blue-100 text-sm mt-1">Informasi lengkap detail perjalanan kereta api Anda.</p>
            </div>
            <div>
                <a href="{{ route('bookings.index') }}" class="bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition duration-150 text-sm">
                    &larr; Kembali ke Riwayat
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Konten Utama -->
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Card Utama -->
            <div class="bg-white p-8 rounded-xl shadow-md border-l-4 border-blue-600 space-y-6">
                
                <div class="flex justify-between items-center border-b pb-4">
                    <div>
                        <span class="bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full uppercase">
                            Kode Booking: TRK-{{ $booking->id }}842
                        </span>
                        <h3 class="text-2xl font-bold text-blue-900 mt-2">
                            {{ $booking->schedule->train->name ?? 'Kereta' }} 
                            <span class="text-gray-500 font-normal text-lg">({{ $booking->schedule->train->code ?? '-' }})</span>
                        </h3>
                    </div>
                    <div>
                        <span class="px-3 py-1.5 text-xs rounded-full font-bold uppercase tracking-wider 
                            {{ $booking->status == 'cancelled' ? 'bg-red-100 text-red-800 border border-red-300' : 'bg-green-100 text-green-800 border border-green-300' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </div>
                </div>

                <!-- Informasi Detail Perjalanan -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 bg-blue-50 p-6 rounded-xl">
                    <div class="space-y-3">
                        <p class="text-sm text-gray-600">Rute Perjalanan:</p>
                        <p class="text-lg font-bold text-gray-800">
                            🚉 {{ $booking->schedule->departure_station }} &nbsp;&rarr;&nbsp; {{ $booking->schedule->arrival_station }}
                        </p>
                        <p class="text-sm text-gray-600">Jadwal Keberangkatan:</p>
                        <p class="text-base font-semibold text-gray-800">🕒 {{ $booking->schedule->departure_time }}</p>
                    </div>

                    <div class="space-y-3">
                        <p class="text-sm text-gray-600">Informasi Kursi & Penumpang:</p>
                        <p class="text-base font-semibold text-gray-800">💺 {{ $booking->carriage ?? 'Gerbong 1' }} - Kursi {{ $booking->seat_number ?? '1A' }}</p>
                        <p class="text-base font-semibold text-gray-800">👤 {{ $booking->seat_booked }} Penumpang Dewasa</p>
                    </div>
                </div>

                <!-- Total Pembayaran -->
                <div class="flex justify-between items-center pt-2 border-t">
                    <span class="text-gray-600 font-medium">Total Pembayaran:</span>
                    <span class="text-green-600 font-bold text-2xl">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </span>
                </div>

                <!-- Tombol Navigasi Bawah -->
                <div class="pt-4 flex gap-3">
                    <a href="{{ route('bookings.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2.5 rounded-lg text-sm font-semibold shadow transition">
                        &larr; Kembali ke Riwayat
                    </a>
                    <a href="{{ route('bookings.download', $booking->id) }}" class="bg-blue-600 text-white text-center px-4 py-2 rounded-lg font-semibold text-sm hover:bg-blue-700 shadow transition">
    📥 Unduh PDF
</a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>