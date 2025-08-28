<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Ruangan;

class DokterController extends Controller
{
    /**
     * Constructor - no middleware needed here
     */
    public function __construct()
    {
        // No middleware calls in constructor
    }

    /**
     * Check if user is admin
     */
    private function checkAdminRole()
    {
        if (!Auth::check() || !in_array(Auth::user()->role, ['admin','operator'])) {
            abort(403, 'Unauthorized access. Operator or Admin role required.');
        }
    }

    /**
     * Menampilkan daftar dokter (pagination 5 per halaman).
     */
    public function index()
    {
        $this->checkAdminRole();
        $dokters = Dokter::latest()->paginate(5);
        return view('dktr.index', compact('dokters'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    /**
     * Form tambah data dokter.
     */
    public function create()
    {
        $this->checkAdminRole();
        $ruangan = Ruangan::orderBy('namaRuangan')->get(['id','namaRuangan']);
        return view('dktr.create', compact('ruangan'));
    }

    /**
     * Simpan data dokter ke database.
     */
    public function store(Request $request)
    {
        $this->checkAdminRole();
        $request->validate([
            'idDokter'       => 'required|unique:dokters,idDokter',
            'namaDokter'     => 'required|string|max:255',
            'tanggalLahir'   => 'required|date',
            'spesialisasi'   => 'required|string|max:255',
            'lokasiPraktik'  => 'required|string|exists:ruangan,namaRuangan',
            'jamPraktik'     => 'required|string|max:255',
        ]);

        Dokter::create($request->only([
            'idDokter',
            'namaDokter',
            'tanggalLahir',
            'spesialisasi',
            'lokasiPraktik',
            'jamPraktik'
        ]));

        return redirect()->route('dokters.index')
            ->with('success', 'Data Berhasil diinput.');
    }

    /**
     * Menampilkan detail dokter.
     */
    public function show(Dokter $dokter)
    {
        $this->checkAdminRole();
        return view('dktr.show', compact('dokter'));
    }

    /**
     * Form edit dokter.
     */
    public function edit(Dokter $dokter)
    {
        $this->checkAdminRole();
        $ruangan = Ruangan::orderBy('namaRuangan')->get(['id','namaRuangan']);
        return view('dktr.edit', compact('dokter','ruangan'));
    }

    /**
     * Update data dokter.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $this->checkAdminRole();
        $request->validate([
            'idDokter'       => 'required|unique:dokters,idDokter,' . $dokter->idDokter . ',idDokter',
            'namaDokter'     => 'required|string|max:255',
            'tanggalLahir'   => 'required|date',
            'spesialisasi'   => 'required|string|max:255',
            'lokasiPraktik'  => 'required|string|exists:ruangan,namaRuangan',
            'jamPraktik'     => 'required|string|max:255',
        ]);

        $dokter->update($request->only([
            'idDokter',
            'namaDokter',
            'tanggalLahir',
            'spesialisasi',
            'lokasiPraktik',
            'jamPraktik'
        ]));

        return redirect()->route('dokters.index')
            ->with('success', 'Data Berhasil diupdate.');
    }

    /**
     * Hapus data dokter.
     */
    public function destroy(Dokter $dokter)
    {
        $this->checkAdminRole();
        $dokter->delete();
        return redirect()->route('dokters.index')
            ->with('success', 'Data Berhasil dihapus.');
    }
}
