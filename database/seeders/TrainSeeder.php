<?php

namespace Database\Seeders;

use App\Models\Train;
use App\Models\Schedule;
use Illuminate\Database\Seeder;

class TrainSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Kereta
        $train1 = Train::create([
            'name' => 'Argo Wilis',
            'code' => 'AW01',
            'capacity' => 200
        ]);

        $train2 = Train::create([
            'name' => 'Gajayana',
            'code' => 'GJ02',
            'capacity' => 150
        ]);

        // 2. Buat Jadwal untuk Kereta tersebut
        Schedule::create([
            'train_id' => $train1->id,
            'departure_station' => 'Gambir',
            'arrival_station' => 'Bandung',
            'departure_time' => '2026-11-10 08:00:00',
            'arrival_time' => '2026-11-10 11:00:00',
            'price' => 150000
        ]);

        Schedule::create([
            'train_id' => $train2->id,
            'departure_station' => 'Gambir',
            'arrival_station' => 'Malang',
            'departure_time' => '2026-11-11 14:00:00',
            'arrival_time' => '2026-11-12 05:00:00',
            'price' => 450000
        ]);

        $dataKereta = [
            [
                'name' => 'Argo Parahyangan',
                'code' => 'AP01',
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Bandung',
                'harga' => 150000,
                'jam_berangkat' => '07:30:00',
                'durasi_jam' => 3,
            ],
            [
                'name' => 'Argo Wilis',
                'code' => 'AW02',
                'asal' => 'Bandung',
                'tujuan' => 'Surabaya Gubeng',
                'harga' => 450000,
                'jam_berangkat' => '08:15:00',
                'durasi_jam' => 10,
            ],
            [
                'name' => 'Gajayana',
                'code' => 'GJ03',
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Malang',
                'harga' => 520000,
                'jam_berangkat' => '18:40:00',
                'durasi_jam' => 12,
            ],
            [
                'name' => 'Taksaka',
                'code' => 'TK04',
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Yogyakarta',
                'harga' => 380000,
                'jam_berangkat' => '09:20:00',
                'durasi_jam' => 6,
            ],
            [
                'name' => 'Argo Lawu',
                'code' => 'AL05',
                'asal' => 'Solo Balapan',
                'tujuan' => 'Gambir (Jakarta)',
                'harga' => 410000,
                'jam_berangkat' => '08:30:00',
                'durasi_jam' => 7,
            ],
            [
                'name' => 'Argo Bromo Anggrek',
                'code' => 'ABA06',
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Surabaya Pasar Turi',
                'harga' => 490000,
                'jam_berangkat' => '20:30:00',
                'durasi_jam' => 8,
            ],
            [
                'name' => 'Bima',
                'code' => 'BM07',
                'asal' => 'Surabaya Gubeng',
                'tujuan' => 'Madiun',
                'harga' => 180000,
                'jam_berangkat' => '17:00:00',
                'durasi_jam' => 2,
            ],
            [
                'name' => 'Matarmaja',
                'code' => 'MT08',
                'asal' => 'Pasar Senen (Jakarta)',
                'tujuan' => 'Malang',
                'harga' => 240000,
                'jam_berangkat' => '10:30:00',
                'durasi_jam' => 15,
            ],
            [
                'name' => 'Lodaya',
                'code' => 'LD09',
                'asal' => 'Bandung',
                'tujuan' => 'Solo Balapan',
                'harga' => 290000,
                'jam_berangkat' => '06:55:00',
                'durasi_jam' => 8,
            ],
            [
                'name' => 'Ciremai',
                'code' => 'CR10',
                'asal' => 'Bandung',
                'tujuan' => 'Semarang Tawang',
                'harga' => 260000,
                'jam_berangkat' => '08:00:00',
                'durasi_jam' => 7,
            ],
            [
                'name' => 'Serayu',
                'code' => 'SR11',
                'asal' => 'Pasar Senen (Jakarta)',
                'tujuan' => 'Purwokerto',
                'harga' => 110000,
                'jam_berangkat' => '09:30:00',
                'durasi_jam' => 8,
            ],
            [
                'name' => 'Argo Cheribon',
                'code' => 'AC12',
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Cirebon',
                'harga' => 165000,
                'jam_berangkat' => '11:10:00',
                'durasi_jam' => 3,
            ],
        ];

        // Tanggal keberangkatan dibuat untuk besok agar jadwal selalu relevan
        $tanggalBesok = Carbon::tomorrow()->format('Y-m-d');

        foreach ($dataKereta as $item) {
            // 1. Simpan atau ambil data kereta
            $train = Train::firstOrCreate(
                ['code' => $item['code']],
                ['name' => $item['name']]
            );

            // 2. Hitung waktu berangkat dan tiba
            $waktuBerangkat = Carbon::parse($tanggalBesok . ' ' . $item['jam_berangkat']);
            $waktuTiba = (clone $waktuBerangkat)->addHours($item['durasi_jam']);

            // 3. Simpan jadwal rute
            Schedule::create([
                'train_id' => $train->id,
                'departure_station' => $item['asal'],
                'arrival_station' => $item['tujuan'],
                'departure_time' => $waktuBerangkat,
                'arrival_time' => $waktuTiba,
                'price' => $item['harga'],
            ]);
        }
    }
}