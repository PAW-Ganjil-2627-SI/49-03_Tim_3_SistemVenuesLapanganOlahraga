<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesanan extends Model
{
    protected $table = 'pesanan';

    protected $fillable = [
        'user_id', 'id_lapangan', 'tanggal', 'jam_mulai',
        'jam_selesai', 'total_harga', 'status',
    ];

    public function lapangan(){
        return $this->belongsTo(Lapangan::class, 'id_lapangan', 'id_lapangan');
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}