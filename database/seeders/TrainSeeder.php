<?php

namespace Database\Seeders;

use App\Models\Train;
use App\Models\Schedule;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class TrainSeeder extends Seeder
{
    public function run(): void
    {
        $dataKereta = [
            [
                'name' => 'Argo Parahyangan',
                'code' => 'AP01',
                'capacity' => 200,
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Bandung',
                'harga' => 150000,
                'jam_berangkat' => '07:30:00',
                'durasi_jam' => 3,
            ],
            [
                'name' => 'Argo Wilis',
                'code' => 'AW02',
                'capacity' => 180,
                'asal' => 'Bandung',
                'tujuan' => 'Surabaya Gubeng',
                'harga' => 450000,
                'jam_berangkat' => '08:15:00',
                'durasi_jam' => 10,
            ],
            [
                'name' => 'Gajayana',
                'code' => 'GJ03',
                'capacity' => 150,
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Malang',
                'harga' => 520000,
                'jam_berangkat' => '18:40:00',
                'durasi_jam' => 12,
            ],
            [
                'name' => 'Taksaka',
                'code' => 'TK04',
                'capacity' => 200,
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Yogyakarta',
                'harga' => 380000,
                'jam_berangkat' => '09:20:00',
                'durasi_jam' => 6,
            ],
            [
                'name' => 'Argo Lawu',
                'code' => 'AL05',
                'capacity' => 200,
                'asal' => 'Solo Balapan',
                'tujuan' => 'Gambir (Jakarta)',
                'harga' => 410000,
                'jam_berangkat' => '08:30:00',
                'durasi_jam' => 7,
            ],
            [
                'name' => 'Argo Bromo Anggrek',
                'code' => 'ABA06',
                'capacity' => 220,
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Surabaya Pasar Turi',
                'harga' => 490000,
                'jam_berangkat' => '20:30:00',
                'durasi_jam' => 8,
            ],
            [
                'name' => 'Bima',
                'code' => 'BM07',
                'capacity' => 160,
                'asal' => 'Surabaya Gubeng',
                'tujuan' => 'Madiun',
                'harga' => 180000,
                'jam_berangkat' => '17:00:00',
                'durasi_jam' => 2,
            ],
            [
                'name' => 'Matarmaja',
                'code' => 'MT08',
                'capacity' => 300,
                'asal' => 'Pasar Senen (Jakarta)',
                'tujuan' => 'Malang',
                'harga' => 240000,
                'jam_berangkat' => '10:30:00',
                'durasi_jam' => 15,
            ],
            [
                'name' => 'Lodaya',
                'code' => 'LD09',
                'capacity' => 180,
                'asal' => 'Bandung',
                'tujuan' => 'Solo Balapan',
                'harga' => 290000,
                'jam_berangkat' => '06:55:00',
                'durasi_jam' => 8,
            ],
            [
                'name' => 'Ciremai',
                'code' => 'CR10',
                'capacity' => 180,
                'asal' => 'Bandung',
                'tujuan' => 'Semarang Tawang',
                'harga' => 260000,
                'jam_berangkat' => '08:00:00',
                'durasi_jam' => 7,
            ],
            [
                'name' => 'Serayu',
                'code' => 'SR11',
                'capacity' => 350,
                'asal' => 'Pasar Senen (Jakarta)',
                'tujuan' => 'Purwokerto',
                'harga' => 110000,
                'jam_berangkat' => '09:30:00',
                'durasi_jam' => 8,
            ],
            [
                'name' => 'Argo Cheribon',
                'code' => 'AC12',
                'capacity' => 200,
                'asal' => 'Gambir (Jakarta)',
                'tujuan' => 'Cirebon',
                'harga' => 165000,
                'jam_berangkat' => '11:10:00',
                'durasi_jam' => 3,
            ],
        ];

        // Buat jadwal untuk 30 hari ke depan agar selalu ada jadwal tersedia
        for ($hari = 1; $hari <= 30; $hari++) {
            $tanggal = Carbon::now()->addDays($hari)->format('Y-m-d');

            foreach ($dataKereta as $item) {
                $train = Train::firstOrCreate(
                    ['code' => $item['code']],
                    ['name' => $item['name'], 'capacity' => $item['capacity']]
                );

                $waktuBerangkat = Carbon::parse($tanggal . ' ' . $item['jam_berangkat']);
                $waktuTiba = (clone $waktuBerangkat)->addHours($item['durasi_jam']);

                Schedule::firstOrCreate(
                    [
                        'train_id' => $train->id,
                        'departure_time' => $waktuBerangkat,
                    ],
                    [
                        'departure_station' => $item['asal'],
                        'arrival_station' => $item['tujuan'],
                        'arrival_time' => $waktuTiba,
                        'price' => $item['harga'],
                    ]
                );
            }
        }
    }
}
