<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-white">Instruksi Pembayaran</h2>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <div class="bg-white p-8 rounded-xl shadow-md space-y-6 text-center">
                <div class="inline-block bg-yellow-100 text-yellow-800 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wide">
                    Menunggu Pembayaran
                </div>

                <h3 class="text-xl font-bold text-gray-800">Selesaikan Pembayaran Melalui</h3>
                <p class="text-blue-600 font-extrabold uppercase text-lg">
                    {{ str_replace('_', ' ', $booking->payment_method) }}
                </p>

                <!-- Kotak Nomor Virtual Account / Kode Bayar -->
                <div class="bg-blue-50 p-6 rounded-xl border border-blue-200">
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nomor Virtual Account / Kode Bayar:</p>
                    <h2 class="text-3xl font-black text-blue-900 tracking-wider my-3 select-all">
                        {{ $booking->payment_code }}
                    </h2>
                    <p class="text-sm text-gray-600">Total Tagihan: <strong class="text-green-600">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</strong></p>
                </div>

                <div class="text-sm text-gray-500 text-left bg-gray-50 p-4 rounded-lg space-y-2">
                    <p class="font-bold text-gray-700">Cara Pembayaran:</p>
                    <ol class="list-decimal list-inside space-y-1">
                        <li>Buka aplikasi Mobile Banking atau E-Wallet pilihan Anda.</li>
                        <li>Pilih menu Transfer atau Pembayaran Virtual Account.</li>
                        <li>Masukkan nomor Virtual Account di atas.</li>
                        <li>Periksa detail nama merchant dan pastikan nominal sudah sesuai, lalu selesaikan transaksi.</li>
                    </ol>
                </div>

                <!-- Bagian Simulasi Nyata untuk Pengujian di Lokal -->
                <div class="border-t pt-6 space-y-3">
                    <p class="text-xs text-gray-400">Simulasi Lingkungan Pengembangan (Development Mode):</p>
                    <form action="{{ route('bookings.simulate.success', $booking->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-3 rounded-lg shadow transition">
                            Simulasikan Pembayaran Berhasil (Bayar)
                        </button>
                    </form>
                </div>

                <div class="pt-2">
                    <a href="{{ route('bookings.index') }}" class="text-sm text-blue-600 hover:underline">
                        &larr; Kembali ke Riwayat Pesanan
                    </a>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>