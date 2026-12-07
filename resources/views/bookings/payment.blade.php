<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-700 to-blue-500 -m-6 p-6 text-white shadow-md">
            <h2 class="font-bold text-2xl leading-tight">Selesaikan Pembayaran</h2>
            <p class="text-blue-100 text-sm mt-1">Pilih metode pembayaran dan selesaikan sebelum batas waktu berakhir.</p>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            
            <!-- FORM PEMBAYARAN DIBUNGKUS DI SINI -->
            <form action="{{ route('bookings.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @csrf

                <!-- Pilihan Metode Pembayaran (Kiri) -->
                <div class="md:col-span-2 space-y-6">
                    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">Pilih Metode Pembayaran</h3>
                        
                        <div class="space-y-4">
                            <!-- Kategori Bank VA -->
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">Virtual Account Bank</span>
                                <div class="space-y-2">
                                    <label class="flex items-center justify-between border p-3.5 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="payment_method" value="va_bca" checked class="text-blue-600">
                                            <span class="font-semibold text-gray-800 text-sm">Virtual Account BCA</span>
                                        </div>
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded font-bold">Otomatis</span>
                                    </label>

                                    <label class="flex items-center justify-between border p-3.5 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="payment_method" value="va_mandiri" class="text-blue-600">
                                            <span class="font-semibold text-gray-800 text-sm">Virtual Account Mandiri</span>
                                        </div>
                                        <span class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded font-bold">Otomatis</span>
                                    </label>
                                </div>
                            </div>

                            <!-- Kategori E-Wallet & QRIS -->
                            <div>
                                <span class="text-xs font-bold text-gray-400 uppercase tracking-wider block mb-2">E-Wallet & QRIS</span>
                                <div class="space-y-2">
                                    <label class="flex items-center justify-between border p-3.5 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="payment_method" value="qris" class="text-blue-600">
                                            <span class="font-semibold text-gray-800 text-sm">QRIS (GoPay, OVO, DANA, ShopeePay)</span>
                                        </div>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded font-bold">Instan</span>
                                    </label>

                                    <label class="flex items-center justify-between border p-3.5 rounded-lg cursor-pointer hover:border-blue-500 transition">
                                        <div class="flex items-center gap-3">
                                            <input type="radio" name="payment_method" value="dana" class="text-blue-600">
                                            <span class="font-semibold text-gray-800 text-sm">Aplikasi DANA / OVO</span>
                                        </div>
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded font-bold">E-Wallet</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
                        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-bold text-lg shadow transition text-center">
                            Bayar Sekarang
                        </button>
                    </div>
                </div>

                <!-- Ringkasan & Timer (Kanan) -->
                <div class="space-y-6">
                    <div class="bg-blue-50 p-6 rounded-xl shadow-md border border-blue-200">
                        <h4 class="font-bold text-blue-900 mb-2">Batas Waktu Pembayaran</h4>
                        <div id="countdown" class="text-2xl font-extrabold text-red-600 mb-4">59:45</div>
                        
                        <h4 class="font-bold text-blue-900 border-t border-blue-200 pt-3 mb-2">Ringkasan Tagihan</h4>
                        <div class="flex justify-between text-sm text-gray-700 py-1">
                            <span>Tiket Kereta (1 Dewasa)</span>
                            <span>Rp 350.000</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-700 py-1">
                            <span>RailFood (Nasi Goreng)</span>
                            <span>Rp 35.000</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-700 py-1 border-b pb-2">
                            <span>Biaya Layanan</span>
                            <span>Rp 7.500</span>
                        </div>
                        <div class="flex justify-between font-bold text-blue-900 text-base pt-2">
                            <span>Total Bayar</span>
                            <span>Rp 392.500</span>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>

    <!-- Script Countdown Timer -->
    <script>
        let timeRemaining = 59 * 60 + 45; // 59 menit 45 detik
        const countdownElement = document.getElementById('countdown');

        const timer = setInterval(() => {
            let minutes = Math.floor(timeRemaining / 60);
            let seconds = timeRemaining % 60;

            minutes = minutes < 10 ? '0' + minutes : minutes;
            seconds = seconds < 10 ? '0' + seconds : seconds;

            countdownElement.innerText = minutes + ':' + seconds;

            if (timeRemaining <= 0) {
                clearInterval(timer);
                countdownElement.innerText = "Waktu Habis!";
            } else {
                timeRemaining--;
            }
        }, 1000);
    </script>
</x-app-layout>