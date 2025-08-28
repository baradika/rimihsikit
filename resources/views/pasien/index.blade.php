@extends('template')

@section('content')
<div class="container-fluid">
    <nav aria-label="breadcrumb" class="mb-3">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pasien</li>
        </ol>
    </nav>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="m-0">Data Pasien</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('pasiens.create') }}" class="btn btn-primary">
                    <i class="fas fa-user-injured me-1"></i> Tambah Pasien
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6 ms-auto">
                    <form method="GET" class="d-flex" action="{{ route('pasiens.index') }}">
                        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama/NRM/dokter/penyakit...">
                        <button class="btn btn-outline-secondary ms-2" type="submit"><i class="fas fa-search"></i></button>
                    </form>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>NRM</th>
                            <th>Nama</th>
                            <th>Usia</th>
                            <th>JK</th>
                            <th>Penyakit</th>
                            <th>Dokter</th>
                            <th>Kamar</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pasiens as $pasien)
                        <tr>
                            <td><span class="badge bg-secondary">{{ $pasien->NomorRekamMedis }}</span></td>
                            <td>{{ $pasien->namaPasien }}</td>
                            <td>{{ $pasien->usiaPasien }}</td>
                            <td>{{ $pasien->jenisKelamin }}</td>
                            <td><span class="badge bg-info text-dark">{{ $pasien->penyakitPasien }}</span></td>
                            <td>{{ optional($pasien->dokter)->namaDokter }}</td>
                            <td><span class="badge bg-light text-dark">{{ $pasien->nomorKamar }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('pasiens.show', $pasien) }}" class="btn btn-sm btn-outline-primary me-1">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pasiens.edit', $pasien) }}" class="btn btn-sm btn-outline-warning me-1">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('pasiens.destroy', $pasien) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus pasien ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4">Belum ada data pasien</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $pasiens->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection


