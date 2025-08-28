<?php

namespace App\Http\Controllers;

use App\Models\Pemeriksaan;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class PemeriksaanController extends Controller
{
    public function create()
    {
        $this->authorize('dokter');
        $pasiens = Pasien::orderBy('namaPasien')->get(['id','namaPasien']);
        $dokters = Dokter::orderBy('namaDokter')->get(['idDokter','namaDokter']);
        $ruangans = Ruangan::orderBy('namaRuangan')->get(['kodeRuangan','namaRuangan']);
        return view('pemeriksaan.create', compact('pasiens','dokters','ruangans'));
    }
    public function store(Request $request)
    {
        $this->authorize('dokter');
        $data = $request->validate([
            'pasien_id' => 'required|exists:pasiens,id',
            'dokter_ref' => 'required|string',
            'perlu_dirawat' => 'required|boolean',
            'ruangan_kode' => 'nullable|string',
            'diagnosis' => 'required|string',
            'obat' => 'nullable|string',
            'dosis' => 'nullable|string',
            'tanggal_masuk' => 'nullable|date',
            'tanggal_keluar' => 'nullable|date',
            'status_pemulihan' => 'required|in:belum_sembuh,sembuh',
        ]);
        $p = Pemeriksaan::create($data);
        return back()->with('success', 'Pemeriksaan disimpan');
    }
}


