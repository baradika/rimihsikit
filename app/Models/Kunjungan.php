<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    protected $table = 'kunjungans';

    protected $fillable = [
        'user_id',
        'pasien_id',
        'keluhan',
        'requested_date',
        'assigned_dokter_ref',
        'status',
        'responded_at',
        'cancelled_at',
        'closed_at',
    ];

    protected $casts = [
        'requested_date' => 'datetime',
        'responded_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'closed_at' => 'datetime',
    ];
}


