<x-app-layout>
    <x-slot name="header">
        <div class="bg-gradient-to-r from-blue-700 to-blue-500 -m-6 p-6 text-white shadow-md">
            <h2 class="font-bold text-2xl leading-tight">Pengisian Data Penumpang</h2>
            <p class="text-blue-100 text-sm mt-1">Pastikan nama dan nomor identitas sesuai dengan kartu pengenal resmi.</p>
        </div>
    </x-slot>

    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <form action="{{ route('booking.process') }}" method="POST" class="bg-white p-8 rounded-xl shadow-md space-y-6">
                @csrf
                <input type="hidden" name="schedule_id" value="{{ $schedule->id ?? 1 }}">

                <h3 class="text-lg font-bold text-gray-800 border-b pb-2">Informasi Pemesan (Akun)</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Pemesan</label>
                        <input type="text" value="{{ Auth::user()->name ?? '' }}" readonly class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-gray-100 text-gray-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Email Kontak</label>
                        <input type="email" value="{{ Auth::user()->email ?? '' }}" readonly class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-gray-100 text-gray-600">
                    </div>
                </div>

                <h3 class="text-lg font-bold text-gray-800 border-b pb-2 pt-4">Data Penumpang 1 (Dewasa)</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Nama Lengkap (Sesuai KTP)</label>
                        <input type="text" name="passenger_name[]" required placeholder="Contoh: Budi Santoso" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tipe Identitas</label>
                        <select name="id_type[]" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-white">
                            <option value="KTP">KTP</option>
                            <option value="Paspor">Paspor</option>
                            <option value="SIM">SIM</option>
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Nomor Identitas (NIK / Paspor)</label>
                        <input type="text" name="id_number[]" required placeholder="3204xxxxxxxxxxxx" class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kursi Dipilih</label>
                        <input type="text" value="Gerbong 1 - 1A (Jendela)" readonly class="mt-1 block w-full border border-gray-300 rounded-lg p-2.5 bg-gray-100 text-gray-600 font-semibold">
                    </div>
                </div>

                <div class="flex justify-end pt-4">
                    <button type="submit" class="bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 shadow transition">
                        Lanjut ke Pembayaran &rarr;
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>