@extends('template')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h3 class="text-center mb-0">
                    <i class="fas fa-hospital me-2"></i>
                    Selamat Datang di Sistem Informasi Rumah Sakit
                </h3>
            </div>
            <div class="card-body text-center">
                <div class="row">
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <i class="fas fa-user-md fa-3x text-primary mb-3"></i>
                                <h5>Manajemen Dokter</h5>
                                <p class="text-muted">Kelola data dokter, spesialisasi, dan jadwal praktik</p>
                                <a href="{{ route('dokters.index') }}" class="btn btn-primary">
                                    <i class="fas fa-arrow-right me-1"></i>Lihat Dokter
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card mb-3">
                            <div class="card-body">
                                <i class="fas fa-plus-circle fa-3x text-success mb-3"></i>
                                <h5>Tambah Dokter Baru</h5>
                                <p class="text-muted">Daftarkan dokter baru ke dalam sistem</p>
                                <a href="{{ route('dokters.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-1"></i>Tambah Dokter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h4 class="text-muted">Fitur Utama</h4>
                    <div class="row text-start">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>CRUD Data Dokter</li>
                                <li><i class="fas fa-check text-success me-2"></i>Manajemen Spesialisasi</li>
                                <li><i class="fas fa-check text-success me-2"></i>Jadwal Praktik</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success me-2"></i>Lokasi Praktik</li>
                                <li><i class="fas fa-check text-success me-2"></i>Pencarian & Filter</li>
                                <li><i class="fas fa-check text-success me-2"></i>Export Data</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection