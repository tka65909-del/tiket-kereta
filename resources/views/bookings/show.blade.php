<x-app-layout>
    <!-- CDN Tailwind agar warna, gradasi, dan utility class selalu aktif -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Header dengan Gradasi Warna Biru KAI -->
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-700 via-blue-600 to-sky-500 -m-6 p-6 text-white shadow-md flex flex-col md:flex-row justify-between items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl leading-tight text-white">
                    {{ __('Detail Pemesanan & E-Ticket') }}
                </h2>
                <p class="text-blue-100 text-sm mt-1">
                    Informasi lengkap jadwal perjalanan, kursi, dan status pesanan tiket Anda.
                </p>
            </div>
            <div>
                <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-2 bg-white text-blue-700 font-semibold px-4 py-2 rounded-lg shadow hover:bg-blue-50 transition duration-150 text-sm">
                    <span>&larr;</span>
                    <span>Kembali ke Riwayat</span>
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Konten Utama -->
    <div class="py-10 bg-slate-100 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Kartu Detail Tiket -->
            <div class="bg-white rounded-2xl shadow-md border-l-4 border-blue-600 overflow-hidden">
                <div class="h-2 bg-gradient-to-r from-blue-600 via-sky-500 to-amber-400"></div>

                <div class="p-6 sm:p-8 space-y-6">
                    <!-- Kode Booking & Status -->
                    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4">
                        <span class="inline-block bg-blue-100 text-blue-800 text-xs font-extrabold px-3.5 py-1.5 rounded-full uppercase tracking-wider">
                            KODE BOOKING: {{ $booking->booking_code ?? ('TRK-' . ($booking->id ?? '9842')) }}
                        </span>

                        @php
                            $status = strtolower($booking->status ?? 'cancelled');
                        @endphp
                        <span class="px-3 py-1 text-xs font-bold rounded-full uppercase tracking-wide
                            {{ $status === 'cancelled' ? 'bg-rose-100 text-rose-700 border border-rose-200' : ($status === 'paid' ? 'bg-emerald-100 text-emerald-700 border border-emerald-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                            {{ strtoupper($status) }}
                        </span>
                    </div>

                    <!-- Nama Kereta & Kode Kereta -->
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900">
                            <span class="text-blue-700">{{ $booking->schedule->train->name ?? 'Argo Wilis' }}</span>
                            <span class="text-lg sm:text-xl font-semibold text-slate-500">
                                ({{ $booking->schedule->train->code ?? 'AW01' }})
                            </span>
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Kelas: <strong class="text-slate-700">{{ $booking->schedule->train_class ?? 'Eksekutif' }}</strong>
                        </p>
                    </div>

                    <!-- Rincian Rute, Jadwal, dan Kursi -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-1">
                        <div class="bg-blue-50/70 border border-blue-100 rounded-xl p-4 space-y-3">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Rute Perjalanan:</p>
                                <p class="text-base font-bold text-slate-800 mt-0.5 flex items-center gap-2">
                                    <span>🚆</span>
                                    <span>{{ $booking->schedule->departure_station ?? 'Gambir' }}</span>
                                    <span class="text-blue-600">&rarr;</span>
                                    <span>{{ $booking->schedule->arrival_station ?? 'Bandung' }}</span>
                                </p>
                            </div>

                            <div>
                                <p class="text-xs font-semibold text-slate-500">Jadwal Keberangkatan:</p>
                                <p class="text-sm sm:text-base font-bold text-slate-800 mt-0.5 flex items-center gap-2">
                                    <span>🕒</span>
                                    <span>{{ $booking->schedule->departure_time ?? '2026-12-01 07:47:10' }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="bg-slate-50 border border-slate-200/80 rounded-xl p-4 space-y-3">
                            <div>
                                <p class="text-xs font-semibold text-slate-500">Informasi Kursi &amp; Penumpang:</p>
                                <p class="text-sm sm:text-base font-bold text-slate-800 mt-1 flex items-center gap-2">
                                    <span>💺</span>
                                    <span>{{ $booking->carriage ?? 'Gerbong 1' }} - {{ $booking->seat_number ?? 'Kursi 1A' }}</span>
                                </p>
                                <p class="text-sm sm:text-base font-bold text-slate-800 mt-1.5 flex items-center gap-2">
                                    <span>👤</span>
                                    <span>{{ $booking->seat_booked ?? 1 }} Penumpang Dewasa</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi Sesuai Status -->
                    <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                        <a href="{{ route('bookings.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 font-semibold text-sm transition">
                            Kembali ke Daftar
                        </a>

                        <div class="flex flex-wrap items-center gap-3">
                            @if($status === 'pending')
                                <a href="{{ route('bookings.checkout', $booking->id) }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-700 hover:from-blue-700 hover:to-indigo-800 text-white font-bold text-sm shadow transition">
                                    💳 Bayar Sekarang
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>