<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Carbon\Carbon;

class Pasien extends Model
{
    protected $table = 'pasiens';

    protected $fillable = [
        'NomorRekamMedis',
        'namaPasien',
        'tanggalLahir',
        'jenisKelamin',
        'alamatPasien',
        'kotaPasien',
        'usiaPasien',
        'penyakitPasien',
        'idDokter',
        'tanggalMasuk',
        'tanggalKeluar',
        'nomorKamar',
    ];

    protected $casts = [
        'tanggalLahir' => 'date',
        'tanggalMasuk' => 'date',
        'tanggalKeluar' => 'date',
    ];

    // Relationships
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'idDokter', 'idDokter');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class, 'nomorKamar', 'kodeRuangan');
    }

    // Accessors/Mutators
    protected function usiaPasien(): Attribute
    {
        return Attribute::make(
            set: function ($value, array $attributes) {
                // Always compute age from tanggalLahir when saving
                if (!empty($attributes['tanggalLahir'])) {
                    $birth = Carbon::parse($attributes['tanggalLahir']);
                    return $birth->age;
                }
                return $value;
            }
        );
    }
}
