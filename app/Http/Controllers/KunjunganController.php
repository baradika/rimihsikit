<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KunjunganController extends Controller
{
    public function index()
    {
        $kunjungans = Kunjungan::where('user_id', Auth::id())->latest()->paginate(10);
        return view('kunjungan.index', compact('kunjungans'));
    }

    public function manage()
    {
        $this->authorize('operator');
        $kunjungans = Kunjungan::latest()->paginate(15);
        $dokters = \App\Models\Dokter::orderBy('namaDokter')->get(['idDokter','namaDokter']);
        return view('kunjungan.manage', compact('kunjungans','dokters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'keluhan' => 'required|string',
            'requested_date' => 'required|date',
        ]);
        $data['user_id'] = Auth::id();
        Kunjungan::create($data);
        return back()->with('success', 'Kunjungan berhasil diajukan');
    }

    public function cancel(Kunjungan $kunjungan)
    {
        $this->authorize('user');
        abort_if($kunjungan->user_id !== Auth::id(), 403);
        if ($kunjungan->status === 'requested') {
            $kunjungan->update(['status' => 'cancelled', 'cancelled_at' => now()]);
        }
        return back();
    }

    public function assign(Request $request, Kunjungan $kunjungan)
    {
        $this->authorize('operator');
        $validated = $request->validate(['assigned_dokter_ref' => 'required|string']);
        if ($kunjungan->status === 'requested') {
            $kunjungan->update([
                'assigned_dokter_ref' => $validated['assigned_dokter_ref'],
                'status' => 'assigned',
                'responded_at' => now(),
            ]);
        }
        return back();
    }

    public function close(Kunjungan $kunjungan)
    {
        $this->authorize('operator');
        if (in_array($kunjungan->status, ['assigned', 'cancelled'])) {
            $kunjungan->update(['status' => 'closed', 'closed_at' => now()]);
        }
        return back();
    }
}


