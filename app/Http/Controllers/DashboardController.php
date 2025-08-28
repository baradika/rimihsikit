<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Dokter;
use App\Models\Pasien;
use App\Models\Ruangan;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Show the dashboard.
     */
    public function index()
    {
        $user = Auth::user();
        $totalDokters = Dokter::count();
        $totalPasiens = Pasien::count();

        // Dataset: pie of pasien by kamar (occupied by ruangan kode)
        $byKamar = Pasien::selectRaw('COALESCE(nomorKamar, "Tidak Ada") as kamar, COUNT(*) as total')
            ->groupBy('kamar')->pluck('total', 'kamar');

        // Dataset: bar chart penyakit pasien
        $byPenyakit = Pasien::selectRaw('penyakitPasien as penyakit, COUNT(*) as total')
            ->groupBy('penyakit')->orderByDesc('total')->limit(10)->pluck('total', 'penyakit');

        // Dataset: line chart by jenis kelamin
        $byGender = Pasien::selectRaw('jenisKelamin, COUNT(*) as total')
            ->groupBy('jenisKelamin')->pluck('total', 'jenisKelamin');

        return view('dashboard.index', [
            'user' => $user,
            'totalDokters' => $totalDokters,
            'totalPasiens' => $totalPasiens,
            'pieKamarLabels' => $byKamar->keys(),
            'pieKamarData' => $byKamar->values(),
            'barPenyakitLabels' => $byPenyakit->keys(),
            'barPenyakitData' => $byPenyakit->values(),
            'lineGenderLabels' => $byGender->keys(),
            'lineGenderData' => $byGender->values(),
        ]);
    }
}
