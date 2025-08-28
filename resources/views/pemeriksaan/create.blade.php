@extends('template')

@section('content')
<div class="container">
    <h3 class="mb-3">Input Pemeriksaan</h3>
    <form method="POST" action="{{ route('pemeriksaan.store') }}">
        @csrf
        <div class="mb-2">
            <label class="form-label">Pasien</label>
            <select name="pasien_id" class="form-control" required>
                <option value="" disabled selected>Pilih Pasien</option>
                @foreach($pasiens as $p)
                    <option value="{{ $p->id }}">{{ $p->namaPasien }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">Dokter</label>
            <select name="dokter_ref" class="form-control" required>
                <option value="" disabled selected>Pilih Dokter</option>
                @foreach($dokters as $d)
                    <option value="{{ $d->idDokter }}">{{ $d->idDokter }} - {{ $d->namaDokter }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">Perlu Dirawat?</label>
            <select name="perlu_dirawat" class="form-control">
                <option value="0">Tidak</option>
                <option value="1">Ya</option>
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">Ruangan</label>
            <select name="ruangan_kode" class="form-control">
                <option value="">Pilih Ruangan (opsional)</option>
                @foreach($ruangans as $r)
                    <option value="{{ $r->kodeRuangan }}">{{ $r->kodeRuangan }} - {{ $r->namaRuangan }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-2">
            <label class="form-label">Diagnosis</label>
            <input type="text" name="diagnosis" class="form-control" required>
        </div>
        <div class="mb-2">
            <label class="form-label">Obat</label>
            <textarea name="obat" class="form-control"></textarea>
        </div>
        <div class="mb-2">
            <label class="form-label">Dosis</label>
            <input type="text" name="dosis" class="form-control">
        </div>
        <div class="mb-2">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control">
        </div>
        <div class="mb-2">
            <label class="form-label">Tanggal Keluar</label>
            <input type="date" name="tanggal_keluar" class="form-control">
        </div>
        <div class="mb-2">
            <label class="form-label">Status Pemulihan</label>
            <select name="status_pemulihan" class="form-control">
                <option value="belum_sembuh">Belum Sembuh</option>
                <option value="sembuh">Sembuh</option>
            </select>
        </div>
        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection


