<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';

    public $timestamps = false;

    protected $fillable = [
        'penyewa',
        'hp',
        'tanggal_sewa',
        'durasi',
        'raket',
        'cock_satuan',
        'cock_slop',
        'rompi',
        'bola',
        'total_biaya',
    ];

    public function rincian(): array
    {
        return [
            [
                'label'  => 'Raket Badminton',
                'jumlah' => (int) $this->raket,
                'harga'  => 15000 * (int) $this->durasi,
            ],
            [
                'label'  => 'Shuttlecock Satuan',
                'jumlah' => (int) $this->cock_satuan,
                'harga'  => 5000,
            ],
            [
                'label'  => 'Shuttlecock Slop',
                'jumlah' => (int) $this->cock_slop,
                'harga'  => 60000,
            ],
            [
                'label'  => 'Rompi Latihan',
                'jumlah' => (int) $this->rompi,
                'harga'  => 10000 * (int) $this->durasi,
            ],
            [
                'label'  => 'Bola / Perlengkapan Lain',
                'jumlah' => (int) $this->bola,
                'harga'  => 10000 * (int) $this->durasi,
            ],
        ];
    }
}