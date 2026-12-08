<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KAI Ticket Booking</title>
    <!-- CDN Tailwind agar warna, grid, dan utility class selalu aktif -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-800 min-h-screen">

    <!-- Header / Navbar KAI style -->
    <header class="bg-gradient-to-r from-blue-900 via-blue-800 to-sky-700 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-3">
                <span class="text-2xl font-extrabold tracking-wider text-white">KAI ACCESS</span>
                <span class="text-xs font-semibold bg-amber-400 text-slate-900 px-2.5 py-1 rounded-md shadow-sm">
                    Checkout
                </span>
            </div>
            <a href="/" class="text-sm font-medium bg-white/15 hover:bg-white/25 text-white px-3.5 py-1.5 rounded-lg transition">
                &larr; Kembali ke Beranda
            </a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8">
        <div class="bg-gradient-to-r from-blue-700 to-indigo-700 text-white rounded-2xl p-6 mb-6 shadow-md flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Konfirmasi &amp; Pembayaran Tiket</h1>
                <p class="text-blue-100 text-sm mt-1">Lengkapi data penumpang dan pilih metode pembayaran sebelum tiket diterbitkan.</p>
            </div>
            <span class="text-4xl hidden sm:block">🚄</span>
        </div>

        <form id="checkout-form" action="#" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            @csrf

            <!-- Kolom Kiri: Form Data Penumpang & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Detail Perjalanan -->
                <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-blue-600">
                    <h2 class="text-lg font-bold text-blue-900 mb-4 border-b border-slate-100 pb-2">Detail Perjalanan</h2>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Kereta Api</p>
                            <p class="font-bold text-lg text-slate-800">Argo Wilis (Eksekutif)</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-500">Kode Booking</p>
                            <p class="font-mono font-bold text-blue-600 bg-blue-50 px-3 py-1 rounded-lg mt-0.5">KAI-98234</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm bg-blue-50/60 border border-blue-100 p-4 rounded-xl">
                        <div>
                            <span class="block text-xs font-semibold uppercase text-emerald-700">Berangkat</span>
                            <span class="font-bold text-slate-800">Gambir (GMR)</span>
                            <span class="block text-xs text-slate-500 mt-0.5">08:00 WIB</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold uppercase text-blue-700">Tiba</span>
                            <span class="font-bold text-slate-800">Bandung (BD)</span>
                            <span class="block text-xs text-slate-500 mt-0.5">10:50 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Data Penumpang -->
                <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-indigo-600">
                    <h2 class="text-lg font-bold text-indigo-900 mb-4 border-b border-slate-100 pb-2">Data Penumpang</h2>
                    <div class="space-y-4">
                        <div>
                            <label for="passenger_name" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap (Sesuai KTP)</label>
                            <input id="passenger_name" name="passenger_name" type="text" value="" placeholder="Masukkan nama sesuai KTP" required
                                   class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none bg-slate-50/50">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nik" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Identitas (NIK/KTP)</label>
                                <input id="nik" name="nik" type="text" value="" placeholder="Contoh: 3271041234560001" required
                                       class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none bg-slate-50/50">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Telepon</label>
                                <input id="phone" name="phone" type="text" value="" placeholder="Contoh: 081234567890" required
                                       class="w-full px-4 py-2.5 border border-slate-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 focus:outline-none bg-slate-50/50">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="bg-white p-6 rounded-2xl shadow-md border-l-4 border-sky-600">
                    <h2 class="text-lg font-bold text-sky-900 mb-4 border-b border-slate-100 pb-2">Pilih Metode Pembayaran</h2>
                    <div class="space-y-3">
                        <label class="flex items-center justify-between p-3.5 border-2 border-blue-600 bg-blue-50/60 rounded-xl cursor-pointer transition">
                            <div class="flex items-center">
                                <input type="radio" name="payment" value="Virtual Account BCA / Mandiri / BNI" class="text-blue-600 focus:ring-blue-500" checked>
                                <span class="ml-3 font-semibold text-slate-800">Virtual Account BCA / Mandiri / BNI</span>
                            </div>
                            <span class="text-xs font-bold bg-blue-100 text-blue-700 px-2.5 py-0.5 rounded">Otomatis</span>
                        </label>
                        <label class="flex items-center justify-between p-3.5 border border-slate-200 hover:border-blue-400 hover:bg-slate-50 rounded-xl cursor-pointer transition">
                            <div class="flex items-center">
                                <input type="radio" name="payment" value="E-Wallet (QRIS / GoPay / OVO)" class="text-blue-600 focus:ring-blue-500">
                                <span class="ml-3 font-semibold text-slate-800">E-Wallet (QRIS / GoPay / OVO)</span>
                            </div>
                            <span class="text-xs font-bold bg-emerald-100 text-emerald-700 px-2.5 py-0.5 rounded">Instan</span>
                        </label>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Ringkasan Harga -->
            <div class="relative z-20">
                <div class="bg-white p-6 rounded-2xl shadow-md border-t-4 border-blue-600">
                    <h2 class="text-lg font-bold text-blue-900 mb-4 border-b border-slate-100 pb-2">Rincian Harga</h2>
                    <div class="space-y-2.5 text-sm text-slate-600 mb-4">
                        <div class="flex justify-between">
                            <span>Tiket Kereta (1 Dewasa)</span>
                            <span class="font-semibold text-slate-800">Rp 250.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Biaya Layanan &amp; Administrasi</span>
                            <span class="font-semibold text-slate-800">Rp 5.000</span>
                        </div>
                        <hr class="my-2 border-slate-200">
                        <div class="flex justify-between text-base font-bold text-slate-900">
                            <span>Total Pembayaran</span>
                            <span class="text-blue-600 text-lg">Rp 255.000</span>
                        </div>
                    </div>

                    <button id="pay-now-btn" type="button"
                            class="relative z-30 cursor-pointer w-full bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 active:scale-[0.99] text-white font-bold py-3 px-4 rounded-xl transition duration-150 shadow-md">
                        Bayar Sekarang
                    </button>
                    <p id="payment-status" class="hidden mt-3 text-xs font-semibold text-center text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-lg py-2 px-3"></p>
                    <p class="text-xs text-center text-slate-400 mt-3">Transaksi aman dan terenkripsi sistem KAI</p>
                </div>
            </div>

        </form>
    </main>

    <script>
        document.getElementById('pay-now-btn').addEventListener('click', function () {
            const name = document.getElementById('passenger_name').value.trim();
            const methodEl = document.querySelector('input[name="payment"]:checked');
            const method = methodEl ? methodEl.value : 'Virtual Account';
            const statusBox = document.getElementById('payment-status');

            statusBox.textContent = 'Pembayaran atas nama ' + (name || 'Penumpang') + ' via ' + method + ' berhasil disimulasikan!';
            statusBox.classList.remove('hidden');
            alert('Pembayaran berhasil disimulasikan!\nPenumpang: ' + (name || 'Penumpang') + '\nMetode: ' + method);
        });
    </script>

</body>
</html>