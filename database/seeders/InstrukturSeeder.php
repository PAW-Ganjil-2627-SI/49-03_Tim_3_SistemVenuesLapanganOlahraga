<?php

namespace Database\Seeders;

use App\Models\Instruktur;
use Illuminate\Database\Seeder;

class InstrukturSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Fuad Dua', '1', 'Sepak Bola'],
            ['Dzaki Pra', '2', 'Renang'],
            ['Rahman Put', '3', 'Bulu Tangkis'],
            ['Dadan Sura', '4', 'Tenis'],
            ['Udin Hit', '5', 'Catur'],
        ] as [$nama, $nomorLisensi, $cabangOlahraga]) {
            Instruktur::firstOrCreate(
                ['nomor_lisensi' => $nomorLisensi],
                [
                    'nama' => $nama,
                    'cabang_olahraga' => $cabangOlahraga,
                ],
            );
        }
    }
}
