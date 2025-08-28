@extends('template')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pasiens.index') }}">Pasien</a></li>
            <li class="breadcrumb-item active" aria-current="page">Edit</li>
        </ol>
    </nav>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pasiens.update', $pasien) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card shadow">
            <div class="card-header">
                <h5 class="m-0">Form Edit Pasien</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nomor Rekam Medis</label>
                        <input type="text" name="NomorRekamMedis" value="{{ old('NomorRekamMedis', $pasien->NomorRekamMedis) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Nama Pasien</label>
                        <input type="text" name="namaPasien" value="{{ old('namaPasien', $pasien->namaPasien) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Lahir</label>
                        <input type="date" name="tanggalLahir" value="{{ old('tanggalLahir', $pasien->tanggalLahir?->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Jenis Kelamin</label>
                        <select name="jenisKelamin" class="form-select" required>
                            <option value="L" @selected(old('jenisKelamin', $pasien->jenisKelamin)==='L')>Laki-laki</option>
                            <option value="P" @selected(old('jenisKelamin', $pasien->jenisKelamin)==='P')>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Kota</label>
                        <input type="text" name="kotaPasien" value="{{ old('kotaPasien', $pasien->kotaPasien) }}" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Alamat</label>
                        <input type="text" name="alamatPasien" value="{{ old('alamatPasien', $pasien->alamatPasien) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Penyakit (spesialis)</label>
                        <select id="penyakitPasien" name="penyakitPasien" class="form-select" required>
                            @foreach($spesialisList as $sp)
                                <option value="{{ $sp }}" @selected(old('penyakitPasien', $currentSpesialis)===$sp)>{{ $sp }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Dokter</label>
                        <select id="idDokter" name="idDokter" class="form-select" required>
                            @foreach($dokterList as $dr)
                                <option value="{{ $dr->idDokter }}" @selected(old('idDokter', $pasien->idDokter)==$dr->idDokter)>{{ $dr->namaDokter }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Masuk</label>
                        <input type="date" name="tanggalMasuk" value="{{ old('tanggalMasuk', $pasien->tanggalMasuk?->format('Y-m-d')) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Tanggal Keluar</label>
                        <input type="date" name="tanggalKeluar" value="{{ old('tanggalKeluar', $pasien->tanggalKeluar?->format('Y-m-d')) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nomor Kamar</label>
                        <select name="nomorKamar" class="form-select" required>
                            @foreach($ruanganList as $rg)
                                @php
                                    $isCurrent = old('nomorKamar', $pasien->nomorKamar) == $rg->kodeRuangan;
                                    $isFull = $rg->dayaTampung <= 0;
                                @endphp
                                <option value="{{ $rg->kodeRuangan }}" @selected($isCurrent) @if($isFull && !$isCurrent) disabled @endif>
                                    {{ $rg->kodeRuangan }} - {{ $rg->namaRuangan }}
                                    @if($isFull)
                                        [PENUH]
                                    @else
                                        (Sisa: {{ $rg->dayaTampung }})
                                    @endif
                                    @if($isFull && $isCurrent)
                                        - Kamar saat ini
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text text-danger">Kamar bertanda [PENUH] tidak dapat dipilih, kecuali kamar saat ini.</div>
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('pasiens.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form>
</div>

<script>
document.getElementById('penyakitPasien').addEventListener('change', function() {
    const spes = this.value;
    const selectDokter = document.getElementById('idDokter');
    selectDokter.innerHTML = '';
    fetch(`{{ route('ajax.doctors.bySpesialisasi', ':sp') }}`.replace(':sp', encodeURIComponent(spes)))
        .then(r => r.json())
        .then(list => {
            list.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.idDokter;
                opt.textContent = d.namaDokter;
                selectDokter.appendChild(opt);
            });
        });
});
</script>
@endsection


