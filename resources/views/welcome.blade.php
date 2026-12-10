<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - Pemesanan Tiket Kereta Api</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Navbar / Menu Atas -->
    <nav class="bg-blue-600 text-white p-4 shadow-md sticky top-0 z-40">
        <div class="container mx-auto flex justify-between items-center">
            <!-- Logo Kereta -->
            <a href="{{ url('/') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/kereta.png') }}" alt="Logo Kereta" class="block h-9 w-auto object-contain">
                <span class="font-bold text-xl text-white">TiketKereta</span>
            </a>

            <div class="space-x-4 flex items-center">
                <a href="{{ url('/') }}" class="hover:underline font-medium">Beranda</a>
                
                @auth
                    <a href="{{ route('bookings.index') }}" class="hover:underline">Riwayat Pemesanan</a>
                    <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-3 py-1 rounded text-sm text-white transition">Keluar</button>
                    </form>
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="bg-blue-700 hover:bg-blue-800 px-3 py-1 rounded transition">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-white text-blue-600 font-semibold hover:bg-gray-100 px-3 py-1 rounded transition">Daftar</a>
                @endguest
            </div>
        </div>
    </nav>

    <div class="container mx-auto p-6">
        <!-- Hero Section & Filter Pencarian Lanjutan -->
        <div class="bg-white rounded-xl shadow-md p-8 mb-6">
            <div class="text-center mb-6">
                <h2 class="text-3xl font-bold text-blue-600 mb-2">Selamat Datang di Layanan Pemesanan Tiket Kereta</h2>
                <p class="text-gray-600">Cari rute perjalanan, pilih kelas, kursi, dan pesan makanan favorit Anda dengan mudah.</p>
                <p class="text-sm text-amber-600 font-medium mt-2">⚠️ Catatan: Isi nama stasiun asal dan tujuan sesuai dengan yang tertera pada daftar jadwal di bawah. Contoh: <strong>Gambir (Jakarta)</strong> atau <strong>Bandung</strong>.</p>
            </div>
            
            <!-- Form Pencarian & Filter -->
            <form action="{{ url('/') }}" method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">
                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Stasiun Asal</label>
                    <input 
                        type="text" 
                        name="origin" 
                        placeholder="Contoh: Gambir" 
                        value="{{ request('origin') }}" 
                        class="border border-gray-300 p-2.5 rounded-lg w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Stasiun Tujuan</label>
                    <input 
                        type="text" 
                        name="destination" 
                        placeholder="Contoh: Bandung" 
                        value="{{ request('destination') }}" 
                        class="border border-gray-300 p-2.5 rounded-lg w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    >
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Kelas Kereta</label>
                    <select name="train_class" class="border border-gray-300 p-2.5 rounded-lg w-full bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Semua Kelas</option>
                        <option value="Eksekutif" {{ request('train_class') == 'Eksekutif' ? 'selected' : '' }}>Eksekutif (2-2)</option>
                        <option value="Bisnis" {{ request('train_class') == 'Bisnis' ? 'selected' : '' }}>Bisnis (2-2)</option>
                        <option value="Ekonomi" {{ request('train_class') == 'Ekonomi' ? 'selected' : '' }}>Ekonomi (3-2)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-600 uppercase mb-1">Waktu Berangkat</label>
                    <select name="time_filter" class="border border-gray-300 p-2.5 rounded-lg w-full bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">Semua Waktu</option>
                        <option value="pagi" {{ request('time_filter') == 'pagi' ? 'selected' : '' }}>Pagi (00:00 - 11:59)</option>
                        <option value="siang" {{ request('time_filter') == 'siang' ? 'selected' : '' }}>Siang - Sore (12:00 - 17:59)</option>
                        <option value="malam" {{ request('time_filter') == 'malam' ? 'selected' : '' }}>Malam (18:00 - 23:59)</option>
                    </select>
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 font-semibold flex-1 transition shadow">
                        Cari Jadwal
                    </button>
                    @if(request('origin') || request('destination') || request('train_class') || request('time_filter'))
                        <a href="{{ url('/') }}" class="bg-gray-500 text-white px-3 py-2.5 rounded-lg hover:bg-gray-600 font-semibold text-center transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Informasi & Filter Cepat Kelas Kereta (Bisa Diklik) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
            <a href="{{ url('/?train_class=Eksekutif') }}" class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-blue-600 hover:shadow-md hover:bg-blue-50 transition block">
                <span class="text-xs font-bold text-blue-600 uppercase">Kelas Eksekutif (Klik untuk Filter)</span>
                <h4 class="font-bold text-gray-800">Sub-Kelas: A, H, I, J</h4>
                <p class="text-xs text-gray-500 mt-1">Konfigurasi kursi 2-2 dapat diputar, footrest, AC sentral & stop kontak.</p>
            </a>

            <a href="{{ url('/?train_class=Bisnis') }}" class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-indigo-600 hover:shadow-md hover:bg-indigo-50 transition block">
                <span class="text-xs font-bold text-indigo-600 uppercase">Kelas Bisnis (Klik untuk Filter)</span>
                <h4 class="font-bold text-gray-800">Sub-Kelas: B, K, Y</h4>
                <p class="text-xs text-gray-500 mt-1">Konfigurasi kursi 2-2 nyaman, sandaran dapat diatur, ruang kaki lega.</p>
            </a>

            <a href="{{ url('/?train_class=Ekonomi') }}" class="bg-white p-4 rounded-lg shadow-sm border-l-4 border-emerald-600 hover:shadow-md hover:bg-emerald-50 transition block">
                <span class="text-xs font-bold text-emerald-600 uppercase">Kelas Ekonomi (Klik untuk Filter)</span>
                <h4 class="font-bold text-gray-800">Sub-Kelas: C, P, Q, S</h4>
                <p class="text-xs text-gray-500 mt-1">Konfigurasi kursi 3-2 hemat & terjangkau, AC penuh di seluruh gerbong.</p>
            </a>
        </div>

        <!-- Daftar Jadwal Kereta Tersedia -->
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-gray-800">Jadwal Kereta Tersedia</h3>
            <span class="text-sm text-gray-500">Menampilkan tarif dasar per penumpang dewasa</span>
        </div>

        <div class="grid gap-4">
            @isset($schedules)
                @forelse($schedules as $schedule)
                    @php
                        $kelas = $schedule->train_class ?? 'Eksekutif';
                        $subKelas = $schedule->sub_class ?? 'A';
                    @endphp
                    <div class="bg-white p-5 rounded-xl shadow-md hover:shadow-lg transition border border-gray-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                        <!-- Info Kereta & Rute -->
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="font-bold text-lg text-blue-800">
                                    {{ $schedule->train->name ?? 'Kereta' }} ({{ $schedule->train->code ?? '-' }})
                                </h4>
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                    {{ $kelas }} • Sub-Kelas {{ $subKelas }}
                                </span>
                            </div>

                            <p class="text-gray-700 font-medium">
                                {{ $schedule->origin ?? $schedule->departure_station }} 
                                <span class="text-blue-500 mx-1">➔</span> 
                                {{ $schedule->destination ?? $schedule->arrival_station }}
                            </p>

                            <div class="flex flex-wrap gap-4 text-sm text-gray-500 pt-1">
                                <span>🕒 Berangkat: <strong class="text-gray-700">{{ $schedule->departure_time }}</strong></span>
                                <span>🏁 Tiba: <strong class="text-gray-700">{{ $schedule->arrival_time }}</strong></span>
                                <span>💺 Kursi Tersedia</span>
                            </div>
                        </div>

                        <!-- Harga & Tombol Pemesanan -->
                        <div class="w-full md:w-auto text-left md:text-right border-t md:border-t-0 pt-3 md:pt-0 flex md:block justify-between items-center">
                            <div>
                                <span class="text-xs text-gray-400 block">Tarif Dewasa / org</span>
                                <span class="text-green-600 font-bold text-xl">
                                    Rp {{ number_format($schedule->price, 0, ',', '.') }}
                                </span>
                            </div>

                            <div class="mt-0 md:mt-2">
                                @auth
                                    <button 
                                        type="button"
                                        onclick="openBookingModal(
                                            {{ $schedule->id }}, 
                                            '{{ addslashes($schedule->train->name ?? 'Kereta') }}', 
                                            '{{ $kelas }} (Sub-Kelas {{ $subKelas }})',
                                            {{ $schedule->price }}
                                        )"
                                        class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700 font-semibold text-sm shadow transition"
                                    >
                                        Pilih & Pesan
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="inline-block bg-gray-100 text-blue-600 hover:bg-blue-50 px-4 py-2 rounded-lg text-sm font-semibold border border-blue-200">
                                        Login untuk Memesan
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-xl shadow text-center text-gray-500">
                        <p class="text-lg font-medium">Maaf, jadwal kereta untuk rute yang Anda cari tidak ditemukan.</p>
                        <p class="text-sm mt-1">Coba ubah kata kunci stasiun asal, stasiun tujuan, atau reset filter pencarian.</p>
                    </div>
                @endforelse
            @endisset
        </div>
    </div>

    <!-- MODAL PEMESANAN LENGKAP -->
    @auth
    <div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50 p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full overflow-hidden my-8">
            <!-- Header Modal -->
            <div class="bg-blue-600 text-white px-6 py-4 flex justify-between items-center">
                <div>
                    <h3 class="font-bold text-lg" id="modalTrainName">Pemesanan Tiket Kereta</h3>
                    <p class="text-blue-100 text-xs" id="modalTrainClass">Kelas Eksekutif</p>
                </div>
                <button type="button" onclick="closeBookingModal()" class="text-white hover:text-gray-200 text-2xl font-bold">&times;</button>
            </div>

            <!-- Form Pemesanan -->
            <form action="{{ route('book.store') }}" method="POST" class="p-6 space-y-5">
                @csrf
                <input type="hidden" name="schedule_id" id="modalScheduleId">

                <!-- 1. Kategori Penumpang -->
                <div>
                    <h4 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-2">1. Kategori Penumpang</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="border rounded-lg p-3 bg-gray-50">
                            <label class="block text-sm font-semibold text-gray-700">Dewasa (&gt; 3 Tahun)</label>
                            <span class="text-xs text-gray-500 block mb-2">Mendapat kursi sendiri</span>
                            <input type="number" name="seat_booked" id="adultCount" value="1" min="1" max="5" onchange="calculateTotal()" class="border border-gray-300 rounded p-2 w-full text-center font-bold">
                        </div>
                        <div class="border rounded-lg p-3 bg-gray-50">
                            <label class="block text-sm font-semibold text-gray-700">Bayi (&lt; 3 Tahun)</label>
                            <span class="text-xs text-gray-500 block mb-2">Tanpa kursi / dipangku (Gratis)</span>
                            <input type="number" name="infant_count" id="infantCount" value="0" min="0" max="2" onchange="calculateTotal()" class="border border-gray-300 rounded p-2 w-full text-center font-bold">
                        </div>
                    </div>
                </div>

                <!-- 2. Pemilihan Gerbong & Posisi Kursi -->
                <div>
                    <h4 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-2">2. Pilih Gerbong & Posisi Kursi</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Pilih Gerbong</label>
                            <select name="carriage" class="border border-gray-300 rounded-lg p-2.5 w-full bg-white text-sm">
                                <option value="Gerbong 1">Gerbong 1 (Dekat Restorasi)</option>
                                <option value="Gerbong 2">Gerbong 2 (Tengah)</option>
                                <option value="Gerbong 3">Gerbong 3 (Tenang)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Pilih Posisi Kursi</label>
                            <select name="seat_position" class="border border-gray-300 rounded-lg p-2.5 w-full bg-white text-sm">
                                <option value="1A - Jendela (Kiri)">1A - Jendela (Sisi Kiri)</option>
                                <option value="1B - Lorong (Kiri)">1B - Lorong (Sisi Kiri)</option>
                                <option value="1C - Lorong (Kanan)">1C - Lorong (Sisi Kanan)</option>
                                <option value="1D - Jendela (Kanan)">1D - Jendela (Sisi Kanan)</option>
                                <option value="2A - Jendela (Kiri)">2A - Jendela (Sisi Kiri)</option>
                                <option value="2D - Jendela (Kanan)">2D - Jendela (Sisi Kanan)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 3. Tambahan Makanan & Minuman di Kereta (RailFood) -->
                <div>
                    <h4 class="font-bold text-gray-800 text-sm uppercase tracking-wide mb-2">3. Pre-Order Makanan & Minuman (RailFood)</h4>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                        <label class="flex items-center justify-between border rounded-lg p-2.5 cursor-pointer hover:bg-blue-50">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="foods[]" value="Nasi Goreng Parahyangan" data-price="35000" onchange="calculateTotal()" class="food-checkbox rounded text-blue-600">
                                <span>🍛 Nasi Goreng Parahyangan</span>
                            </div>
                            <span class="font-semibold text-gray-700">Rp 35.000</span>
                        </label>

                        <label class="flex items-center justify-between border rounded-lg p-2.5 cursor-pointer hover:bg-blue-50">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="foods[]" value="Nasi Rames Nusantara" data-price="30000" onchange="calculateTotal()" class="food-checkbox rounded text-blue-600">
                                <span>🍱 Nasi Rames Nusantara</span>
                            </div>
                            <span class="font-semibold text-gray-700">Rp 30.000</span>
                        </label>

                        <label class="flex items-center justify-between border rounded-lg p-2.5 cursor-pointer hover:bg-blue-50">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="foods[]" value="Mie Goreng Selera KAI" data-price="25000" onchange="calculateTotal()" class="food-checkbox rounded text-blue-600">
                                <span>🍜 Mie Goreng Selera KAI</span>
                            </div>
                            <span class="font-semibold text-gray-700">Rp 25.000</span>
                        </label>

                        <label class="flex items-center justify-between border rounded-lg p-2.5 cursor-pointer hover:bg-blue-50">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" name="foods[]" value="Kopi Tubruk / Teh Hangat" data-price="12000" onchange="calculateTotal()" class="food-checkbox rounded text-blue-600">
                                <span>☕ Kopi Tubruk / Teh Hangat</span>
                            </div>
                            <span class="font-semibold text-gray-700">Rp 12.000</span>
                        </label>
                    </div>
                </div>

                <!-- 4. Rincian Tarif Transparan -->
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 space-y-1.5 text-sm">
                    <h4 class="font-bold text-blue-900 mb-2">Rincian Tarif Transparan</h4>
                    <div class="flex justify-between text-gray-700">
                        <span>Tiket Dewasa (<span id="summaryAdultCount">1</span>x)</span>
                        <span id="summaryAdultPrice">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Tiket Bayi (<span id="summaryInfantCount">0</span>x - Tanpa Kursi)</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Makanan & Minuman (RailFood)</span>
                        <span id="summaryFoodPrice">Rp 0</span>
                    </div>
                    <div class="flex justify-between text-gray-700">
                        <span>Biaya Layanan & Administrasi</span>
                        <span>Rp 7.500</span>
                    </div>
                    <div class="border-t border-blue-200 pt-2 mt-2 flex justify-between font-bold text-base text-blue-900">
                        <span>Total Pembayaran</span>
                        <span id="summaryTotalPrice">Rp 0</span>
                    </div>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeBookingModal()" class="px-4 py-2 rounded-lg border border-gray-300 text-gray-600 hover:bg-gray-100 font-semibold text-sm">
                        Batal
                    </button>
                    <button type="submit" class="px-6 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold text-sm shadow">
                        Konfirmasi & Pesan Tiket
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let currentBasePrice = 0;
        const serviceFee = 7500;

        function formatRupiah(angka) {
            return 'Rp ' + angka.toLocaleString('id-ID');
        }

        function openBookingModal(scheduleId, trainName, trainClass, basePrice) {
            currentBasePrice = basePrice;
            document.getElementById('modalScheduleId').value = scheduleId;
            document.getElementById('modalTrainName').innerText = trainName;
            document.getElementById('modalTrainClass').innerText = trainClass;

            // Reset input
            document.getElementById('adultCount').value = 1;
            document.getElementById('infantCount').value = 0;
            document.querySelectorAll('.food-checkbox').forEach(cb => cb.checked = false);

            calculateTotal();

            const modal = document.getElementById('bookingModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBookingModal() {
            const modal = document.getElementById('bookingModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        function calculateTotal() {
            const adultCount = parseInt(document.getElementById('adultCount').value) || 1;
            const infantCount = parseInt(document.getElementById('infantCount').value) || 0;

            const adultTotal = adultCount * currentBasePrice;

            let foodTotal = 0;
            document.querySelectorAll('.food-checkbox:checked').forEach(cb => {
                foodTotal += parseInt(cb.getAttribute('data-price')) || 0;
            });

            const grandTotal = adultTotal + foodTotal + serviceFee;

            document.getElementById('summaryAdultCount').innerText = adultCount;
            document.getElementById('summaryInfantCount').innerText = infantCount;
            document.getElementById('summaryAdultPrice').innerText = formatRupiah(adultTotal);
            document.getElementById('summaryFoodPrice').innerText = formatRupiah(foodTotal);
            document.getElementById('summaryTotalPrice').innerText = formatRupiah(grandTotal);
        }
    </script>
    @endauth

</body>
</html>