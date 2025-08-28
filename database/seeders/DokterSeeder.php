<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Dokter;

class DokterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Dokter::create([
            'idDokter' => 'DR001',
            'namaDokter' => 'Dr. Ahmad Hidayat',
            'tanggalLahir' => '1985-03-15',
            'spesialisasi' => 'Poli Umum',
            'lokasiPraktik' => 'Lantai 1, Ruang 101',
            'jamPraktik' => '08:00 - 16:00'
        ]);

        Dokter::create([
            'idDokter' => 'DR002',
            'namaDokter' => 'Dr. Siti Nurhaliza',
            'tanggalLahir' => '1990-07-22',
            'spesialisasi' => 'Poli Anak',
            'lokasiPraktik' => 'Lantai 2, Ruang 201',
            'jamPraktik' => '09:00 - 17:00'
        ]);

        Dokter::create([
            'idDokter' => 'DR003',
            'namaDokter' => 'Dr. Bambang Sutejo',
            'tanggalLahir' => '1988-11-10',
            'spesialisasi' => 'Poli Gigi',
            'lokasiPraktik' => 'Lantai 1, Ruang 105',
            'jamPraktik' => '10:00 - 18:00'
        ]);
    }
}
