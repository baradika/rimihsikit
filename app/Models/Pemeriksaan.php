<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pemeriksaan extends Model
{
    protected $table = 'pemeriksaans';

    protected $fillable = [
        'pasien_id',
        'dokter_ref',
        'perlu_dirawat',
        'ruangan_kode',
        'diagnosis',
        'obat',
        'dosis',
        'tanggal_masuk',
        'tanggal_keluar',
        'status_pemulihan',
    ];

    protected $casts = [
        'perlu_dirawat' => 'boolean',
        'tanggal_masuk' => 'date',
        'tanggal_keluar' => 'date',
    ];
}


