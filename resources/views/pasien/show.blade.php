@extends('template')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('pasiens.index') }}">Pasien</a></li>
            <li class="breadcrumb-item active" aria-current="page">Detail</li>
        </ol>
    </nav>

    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="m-0">Detail Pasien</h5>
            <div>
                <a href="{{ route('pasiens.edit', $pasien) }}" class="btn btn-sm btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
                <a href="{{ route('pasiens.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <div class="text-muted">NRM</div>
                    <div><span class="badge bg-secondary">{{ $pasien->NomorRekamMedis }}</span></div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Nama</div>
                    <div>{{ $pasien->namaPasien }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Tanggal Lahir</div>
                    <div>{{ $pasien->tanggalLahir?->format('d-m-Y') }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Usia</div>
                    <div>{{ $pasien->usiaPasien }} tahun</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted">Jenis Kelamin</div>
                    <div>{{ $pasien->jenisKelamin }}</div>
                </div>
                <div class="col-md-9">
                    <div class="text-muted">Alamat</div>
                    <div>{{ $pasien->alamatPasien }}, {{ $pasien->kotaPasien }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Penyakit/Spesialis</div>
                    <div><span class="badge bg-info text-dark">{{ $pasien->penyakitPasien }}</span></div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Dokter</div>
                    <div>{{ optional($pasien->dokter)->namaDokter }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Nomor Kamar</div>
                    <div><span class="badge bg-light text-dark">{{ $pasien->nomorKamar }}</span></div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Tanggal Masuk</div>
                    <div>{{ $pasien->tanggalMasuk?->format('d-m-Y') }}</div>
                </div>
                <div class="col-md-4">
                    <div class="text-muted">Tanggal Keluar</div>
                    <div>{{ $pasien->tanggalKeluar?->format('d-m-Y') ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


