<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - KAI Ticket Booking</title>
    <!-- Memanggil Vite untuk Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">

    <!-- Header / Navbar KAI style -->
    <header class="bg-blue-900 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-2xl font-bold tracking-wider">KAI ACCESS</span>
                <span class="text-xs bg-blue-700 px-2 py-1 rounded">Checkout</span>
            </div>
            <a href="/" class="text-sm hover:underline text-blue-200">← Kembali ke Beranda</a>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6 text-slate-900">Konfirmasi & Pembayaran Tiket</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Kolom Kiri: Form Data Penumpang & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Detail Perjalanan -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h2 class="text-lg font-semibold text-blue-900 mb-4 border-b pb-2">Detail Perjalanan</h2>
                    <div class="flex justify-between items-center mb-4">
                        <div>
                            <p class="text-sm text-slate-500">Kereta Api</p>
                            <p class="font-bold text-lg text-slate-800">Argo Wilis (Eksekutif)</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm text-slate-500">Kode Booking</p>
                            <p class="font-mono font-bold text-blue-600">KAI-98234</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm bg-slate-50 p-4 rounded-lg">
                        <div>
                            <span class="block text-slate-500">Berangkat</span>
                            <span class="font-semibold">Gambir (GMR)</span>
                            <span class="block text-xs text-slate-400">08:00 WIB</span>
                        </div>
                        <div>
                            <span class="block text-slate-500">Tiba</span>
                            <span class="font-semibold">Bandung (BD)</span>
                            <span class="block text-xs text-slate-400">10:50 WIB</span>
                        </div>
                    </div>
                </div>

                <!-- Data Penumpang -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h2 class="text-lg font-semibold text-blue-900 mb-4 border-b pb-2">Data Penumpang</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap (Sesuai KTP)</label>
                            <input type="text" value="Budi Santoso" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Identitas (NIK/KTP)</label>
                                <input type="text" value="3271041234560001" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 mb-1">Nomor Telepon</label>
                                <input type="text" value="081234567890" class="w-full px-4 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metode Pembayaran -->
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                    <h2 class="text-lg font-semibold text-blue-900 mb-4 border-b pb-2">Pilih Metode Pembayaran</h2>
                    <div class="space-y-3">
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="payment" class="text-blue-600 focus:ring-blue-500" checked>
                            <span class="ml-3 font-medium">Virtual Account BCA / Mandiri / BNI</span>
                        </label>
                        <label class="flex items-center p-3 border rounded-lg cursor-pointer hover:bg-slate-50">
                            <input type="radio" name="payment" class="text-blue-600 focus:ring-blue-500">
                            <span class="ml-3 font-medium">E-Wallet (QRIS / GoPay / OVO)</span>
                        </label>
                    </div>
                </div>

            </div>

            <!-- Kolom Kanan: Ringkasan Harga -->
            <div>
                <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200 sticky top-6">
                    <h2 class="text-lg font-semibold text-blue-900 mb-4 border-b pb-2">Rincian Harga</h2>
                    <div class="space-y-2 text-sm text-slate-600 mb-4">
                        <div class="flex justify-between">
                            <span>Tiket Kereta (1 Dewasa)</span>
                            <span class="font-medium text-slate-800">Rp 250.000</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Biaya Layanan & Administrasi</span>
                            <span class="font-medium text-slate-800">Rp 5.000</span>
                        </div>
                        <hr class="my-2">
                        <div class="flex justify-between text-base font-bold text-slate-900">
                            <span>Total Pembayaran</span>
                            <span class="text-blue-600">Rp 255.000</span>
                        </div>
                    </div>

                    <button onclick="alert('Pembayaran berhasil disimulasikan!')" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition duration-200 shadow-md">
                        Bayar Sekarang
                    </button>
                    <p class="text-xs text-center text-slate-400 mt-3">Transaksi aman dan terenkripsi sistem KAI</p>
                </div>
            </div>

        </div>
    </main>

</body>
</html>