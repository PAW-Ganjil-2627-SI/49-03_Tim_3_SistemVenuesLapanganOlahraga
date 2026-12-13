<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LapanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            ['id_lapangan' => 'LB01', 'nama_lapangan' => 'Lapangan Badminton', 'jenis_lantai' => 'Karet',  'ukuran' => '10m x 10m', 'status_fisik' => 'Baik',        'tarif' => 65000],
            ['id_lapangan' => 'LF02', 'nama_lapangan' => 'Lapangan Futsal',    'jenis_lantai' => 'Rumput', 'ukuran' => '20m x 15m', 'status_fisik' => 'Baik',        'tarif' => 25000],
            ['id_lapangan' => 'LT01', 'nama_lapangan' => 'Lapangan Tenis',     'jenis_lantai' => 'Rumput', 'ukuran' => '20m x 20m', 'status_fisik' => 'Maintenance', 'tarif' => 80000],
            ['id_lapangan' => 'LT02', 'nama_lapangan' => 'Lapangan Tenis',     'jenis_lantai' => 'Vinyl',  'ukuran' => '10m x 10m', 'status_fisik' => 'Rusak',       'tarif' => 20000],
        ];

        foreach ($data as $row) {
            DB::table('lapangan')->updateOrInsert(
                ['id_lapangan' => $row['id_lapangan']],
                $row
            );
        }
    }
}
