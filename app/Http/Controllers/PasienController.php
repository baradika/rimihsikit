<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PasienController extends Controller
{
    public function index()
    {
        $pasiens = Pasien::with(['dokter', 'ruangan'])->latest()->paginate(10);
        return view('pasien.index', compact('pasiens'));
    }

    public function create()
    {
        $spesialisList = Dokter::query()->select('spesialisasi')->distinct()->orderBy('spesialisasi')->pluck('spesialisasi');
        $ruanganList = Ruangan::query()->orderBy('namaRuangan')->get();
        $initialSpesialis = $spesialisList->first();
        $dokterList = $initialSpesialis ? Dokter::where('spesialisasi', $initialSpesialis)->orderBy('namaDokter')->get() : collect();
        return view('pasien.create', compact('spesialisList', 'ruanganList', 'dokterList', 'initialSpesialis'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'NomorRekamMedis' => 'required|string|unique:pasiens,NomorRekamMedis',
            'namaPasien' => 'required|string',
            'tanggalLahir' => 'required|date',
            'jenisKelamin' => 'required|in:L,P',
            'alamatPasien' => 'required|string',
            'kotaPasien' => 'required|string',
            'penyakitPasien' => 'required|string',
            'idDokter' => 'required|string',
            'tanggalMasuk' => 'required|date',
            'tanggalKeluar' => 'nullable|date|after_or_equal:tanggalMasuk',
            'nomorKamar' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated) {
            $today = Carbon::today();
            $keluar = !empty($validated['tanggalKeluar']) ? Carbon::parse($validated['tanggalKeluar']) : null;
            $shouldOccupy = is_null($keluar) || $keluar->greaterThanOrEqualTo($today);

            $roomCode = $validated['nomorKamar'] ?? null;

            if ($shouldOccupy) {
                if (!$roomCode) {
                    return back()->withErrors(['nomorKamar' => 'Nomor kamar wajib diisi selama pasien masih dirawat'])->withInput();
                }
                $ruangan = Ruangan::where('kodeRuangan', $roomCode)->lockForUpdate()->first();
                if (!$ruangan) {
                    return back()->withErrors(['nomorKamar' => 'Ruangan tidak ditemukan'])->withInput();
                }
                if ($ruangan->dayaTampung <= 0) {
                    return back()->withErrors(['nomorKamar' => 'Daya tampung kamar penuh'])->withInput();
                }
            }

            $usia = Carbon::parse($validated['tanggalLahir'])->age;

            $pasien = Pasien::create([
                'NomorRekamMedis' => $validated['NomorRekamMedis'],
                'namaPasien' => $validated['namaPasien'],
                'tanggalLahir' => $validated['tanggalLahir'],
                'jenisKelamin' => $validated['jenisKelamin'],
                'alamatPasien' => $validated['alamatPasien'],
                'kotaPasien' => $validated['kotaPasien'],
                'usiaPasien' => $usia,
                'penyakitPasien' => $validated['penyakitPasien'],
                'idDokter' => $validated['idDokter'],
                'tanggalMasuk' => $validated['tanggalMasuk'],
                'tanggalKeluar' => $validated['tanggalKeluar'] ?? null,
                'nomorKamar' => $shouldOccupy ? $roomCode : null,
            ]);

            if ($shouldOccupy) {
                // $ruangan is defined above in this branch
                $ruangan->decrement('dayaTampung');
            }

            return redirect()->route('pasiens.index')->with('success', 'Pasien berhasil ditambahkan');
        });
    }

    public function show(Pasien $pasien)
    {
        $pasien->load(['dokter', 'ruangan']);
        return view('pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        $spesialisList = Dokter::query()->select('spesialisasi')->distinct()->orderBy('spesialisasi')->pluck('spesialisasi');
        $ruanganList = Ruangan::query()->orderBy('namaRuangan')->get();
        $currentSpesialis = Dokter::where('idDokter', $pasien->idDokter)->value('spesialisasi');
        $dokterList = $currentSpesialis ? Dokter::where('spesialisasi', $currentSpesialis)->orderBy('namaDokter')->get() : collect();
        return view('pasien.edit', compact('pasien', 'spesialisList', 'ruanganList', 'dokterList', 'currentSpesialis'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $validated = $request->validate([
            'NomorRekamMedis' => 'required|string|unique:pasiens,NomorRekamMedis,' . $pasien->id,
            'namaPasien' => 'required|string',
            'tanggalLahir' => 'required|date',
            'jenisKelamin' => 'required|in:L,P',
            'alamatPasien' => 'required|string',
            'kotaPasien' => 'required|string',
            'penyakitPasien' => 'required|string',
            'idDokter' => 'required|string',
            'tanggalMasuk' => 'required|date',
            'tanggalKeluar' => 'nullable|date|after_or_equal:tanggalMasuk',
            'nomorKamar' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($validated, $pasien) {
            $today = Carbon::today();
            $keluarNew = !empty($validated['tanggalKeluar']) ? Carbon::parse($validated['tanggalKeluar']) : null;
            $shouldOccupyNew = is_null($keluarNew) || $keluarNew->greaterThanOrEqualTo($today);

            $oldRoomCode = $pasien->nomorKamar; // null if previously not occupying
            $newRoomCode = $validated['nomorKamar'] ?? null;
            $willUseRoomCode = $shouldOccupyNew ? $newRoomCode : null;

            // Validate when should occupy
            if ($shouldOccupyNew) {
                if (!$newRoomCode) {
                    return back()->withErrors(['nomorKamar' => 'Nomor kamar wajib diisi selama pasien masih dirawat'])->withInput();
                }
            }

            // Capacity adjustments
            if ($shouldOccupyNew) {
                if ($oldRoomCode !== $newRoomCode) {
                    // Decrement new room
                    $newRuangan = Ruangan::where('kodeRuangan', $newRoomCode)->lockForUpdate()->first();
                    if (!$newRuangan) {
                        return back()->withErrors(['nomorKamar' => 'Ruangan baru tidak ditemukan'])->withInput();
                    }
                    if ($newRuangan->dayaTampung <= 0) {
                        return back()->withErrors(['nomorKamar' => 'Daya tampung kamar baru penuh'])->withInput();
                    }
                    $newRuangan->decrement('dayaTampung');

                    // Increment old room if previously occupied
                    if ($oldRoomCode) {
                        $oldRuangan = Ruangan::where('kodeRuangan', $oldRoomCode)->lockForUpdate()->first();
                        if ($oldRuangan) {
                            $oldRuangan->increment('dayaTampung');
                        }
                    }
                }
                // else: same room and still occupied -> no capacity change
            } else {
                // New state: not occupying; if previously had a room, free it
                if ($oldRoomCode) {
                    $oldRuangan = Ruangan::where('kodeRuangan', $oldRoomCode)->lockForUpdate()->first();
                    if ($oldRuangan) {
                        $oldRuangan->increment('dayaTampung');
                    }
                }
            }

            $usia = Carbon::parse($validated['tanggalLahir'])->age;

            $pasien->update([
                'NomorRekamMedis' => $validated['NomorRekamMedis'],
                'namaPasien' => $validated['namaPasien'],
                'tanggalLahir' => $validated['tanggalLahir'],
                'jenisKelamin' => $validated['jenisKelamin'],
                'alamatPasien' => $validated['alamatPasien'],
                'kotaPasien' => $validated['kotaPasien'],
                'usiaPasien' => $usia,
                'penyakitPasien' => $validated['penyakitPasien'],
                'idDokter' => $validated['idDokter'],
                'tanggalMasuk' => $validated['tanggalMasuk'],
                'tanggalKeluar' => $validated['tanggalKeluar'] ?? null,
                'nomorKamar' => $willUseRoomCode,
            ]);

            return redirect()->route('pasiens.index')->with('success', 'Pasien berhasil diperbarui');
        });
    }

    public function destroy(Pasien $pasien)
    {
        return DB::transaction(function () use ($pasien) {
            $roomCode = $pasien->nomorKamar;
            $pasien->delete();
            if ($roomCode) {
                $ruangan = Ruangan::where('kodeRuangan', $roomCode)->lockForUpdate()->first();
                if ($ruangan) {
                    $ruangan->increment('dayaTampung');
                }
            }
            return redirect()->route('pasiens.index')->with('success', 'Pasien berhasil dihapus');
        });
    }

    public function doctorsBySpesialisasi(string $spesialisasi)
    {
        $doctors = Dokter::where('spesialisasi', $spesialisasi)
            ->orderBy('namaDokter')
            ->get(['idDokter', 'namaDokter']);
        return response()->json($doctors);
    }
}


