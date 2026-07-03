<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatPerhitungan extends Model
{
    protected $fillable = [
        'jumlah_loop',
        'matriks_r',
        'vektor_v',
        'hasil_gauss',
        'hasil_seidel',
    ];

    // Otomatis convert kolom JSON di database jadi array PHP saat diakses, dan sebaliknya saat disimpan
    protected $casts = [
        'matriks_r' => 'array',
        'vektor_v' => 'array',
        'hasil_gauss' => 'array',
        'hasil_seidel' => 'array',
    ];
}