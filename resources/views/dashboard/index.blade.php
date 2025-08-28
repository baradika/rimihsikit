@extends('template')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-gradient-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2">Selamat Datang, {{ $user->name }}! 👋</h2>
                            <p class="mb-0 opacity-75">Selamat datang di Sistem Informasi Rumah Sakit. Kelola data dengan mudah dan efisien.</p>
                        </div>
                        <div class="col-md-4 text-end">
                            <div class="d-flex align-items-center justify-content-end">
                                </div>
                                <div class="avatar-lg">
                                    @php
                                        $photoPath = $user->photo ? storage_path('app/public/photos/' . $user->photo) : null;
                                        $photoExists = $user->photo && file_exists($photoPath);
                                        $photoUrl = $user->photo ? asset('storage/photos/' . $user->photo) : null;
                                    @endphp
                                    
                                    @if($user->photo && $photoExists)
                                        <img src="{{ $photoUrl }}" 
                                             alt="Profile Photo" 
                                             class="rounded-circle" 
                                             width="80" height="80"
                                             style="object-fit: cover; border: 3px solid rgba(255,255,255,0.3);">
                                    @else
                                        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width: 80px; height: 80px;">
                                            <i class="fas fa-user fa-2x text-white"></i>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        @if(in_array($user->role, ['admin','operator']))
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Dokter
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalDokters ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-md fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Total Pasien
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ $totalPasiens ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-users fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Spesialisasi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Dokter::distinct('spesialisasi')->count('spesialisasi') ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-stethoscope fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Ruangan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ \App\Models\Ruangan::count() ?? 0 }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-bed fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Status Sistem
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Online
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-server fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        @can('operator')
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('dokters.create') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Tambah Dokter</h5>
                                        <p class="card-text text-muted">Daftarkan dokter baru ke sistem</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('pasiens.create') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-user-injured fa-3x text-danger mb-3"></i>
                                        <h5 class="card-title">Tambah Pasien</h5>
                                        <p class="card-text text-muted">Daftarkan pasien baru ke sistem</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('dokters.index') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-list fa-3x text-success mb-3"></i>
                                        <h5 class="card-title">Lihat Dokter</h5>
                                        <p class="card-text text-muted">Kelola data dokter yang ada</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('pasiens.index') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-clipboard-list fa-3x text-danger mb-3"></i>
                                        <h5 class="card-title">Lihat Pasien</h5>
                                        <p class="card-text text-muted">Kelola data pasien yang ada</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('ruangan.create') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-bed fa-3x text-warning mb-3"></i>
                                        <h5 class="card-title">Tambah Ruangan</h5>
                                        <p class="card-text text-muted">Daftarkan ruangan baru ke sistem</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('ruangan.index') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-hospital fa-3x text-info mb-3"></i>
                                        <h5 class="card-title">Lihat Ruangan</h5>
                                        <p class="card-text text-muted">Kelola data ruangan yang ada</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endcan
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('profile') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-user-cog fa-3x text-info mb-3"></i>
                                        <h5 class="card-title">Profil Saya</h5>
                                        <p class="card-text text-muted">Update informasi profil</p>
                                    </div>
                                </div>
                            </a>
                        </div>

                        @if($user->role === 'user')
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('kunjungan.index') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                                        <h5 class="card-title">Kunjungan</h5>
                                        <p class="card-text text-muted">Ajukan dan kelola kunjungan</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endif

                        @can('operator')
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ route('kunjungan.manage') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-tasks fa-3x text-success mb-3"></i>
                                        <h5 class="card-title">Manage Kunjungan</h5>
                                        <p class="card-text text-muted">Assign dan tutup kunjungan</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endcan

                        @can('dokter')
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="{{ url('/pemeriksaan/create') }}" class="text-decoration-none">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-notes-medical fa-3x text-danger mb-3"></i>
                                        <h5 class="card-title">Input Pemeriksaan</h5>
                                        <p class="card-text text-muted">Catat hasil pemeriksaan</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                        @endcan
                        
                        <div class="col-lg-3 col-md-6 mb-3">
                            <a href="#" class="text-decoration-none" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <div class="card text-center h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fas fa-sign-out-alt fa-3x text-warning mb-3"></i>
                                        <h5 class="card-title">Logout</h5>
                                        <p class="card-text text-muted">Keluar dari sistem</p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Persentase Pasien Berdasarkan Kamar</h6>
                </div>
                <div class="card-body">
                    <canvas id="pieKamar"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Top Penyakit Pasien</h6>
                </div>
                <div class="card-body">
                    <canvas id="barPenyakit"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-12 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Distribusi Pasien Berdasarkan Jenis Kelamin</h6>
                </div>
                <div class="card-body">
                    <canvas id="lineGender"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Aktivitas Terbaru</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary">
                                <i class="fas fa-user-plus text-white"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">User baru terdaftar</h6>
                                <p class="timeline-text">User {{ $user->name }} telah berhasil terdaftar ke sistem</p>
                                <small class="text-muted">{{ $user->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                        
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success">
                                <i class="fas fa-sign-in-alt text-white"></i>
                            </div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">Login berhasil</h6>
                                <p class="timeline-text">Anda telah berhasil masuk ke sistem</p>
                                <small class="text-muted">Baru saja</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Logout Form -->
<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>

<style>
.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.border-left-primary {
    border-left: 0.25rem solid #4e73df !important;
}

.border-left-success {
    border-left: 0.25rem solid #1cc88a !important;
}

.border-left-info {
    border-left: 0.25rem solid #36b9cc !important;
}

.border-left-warning {
    border-left: 0.25rem solid #f6c23e !important;
}

.text-gray-300 {
    color: #dddfeb !important;
}

.text-gray-800 {
    color: #5a5c69 !important;
}

.timeline {
    position: relative;
    padding: 20px 0;
}

.timeline-item {
    position: relative;
    padding-left: 50px;
    margin-bottom: 30px;
}

.timeline-marker {
    position: absolute;
    left: 0;
    top: 0;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #667eea;
}

.timeline-title {
    margin: 0 0 5px 0;
    font-size: 14px;
    font-weight: 600;
}

.timeline-text {
    margin: 0 0 10px 0;
    font-size: 13px;
    color: #6c757d;
}

.avatar-lg img {
    border: 3px solid rgba(255,255,255,0.3);
}

.card {
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.shadow-sm {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
}
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const pieKamarCtx = document.getElementById('pieKamar');
    if (pieKamarCtx) {
        new Chart(pieKamarCtx, {
            type: 'pie',
            data: {
                labels: @json($pieKamarLabels ?? []),
                datasets: [{
                    data: @json($pieKamarData ?? []),
                    backgroundColor: ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796']
                }]
            }
        });
    }

    const barPenyakitCtx = document.getElementById('barPenyakit');
    if (barPenyakitCtx) {
        new Chart(barPenyakitCtx, {
            type: 'bar',
            data: {
                labels: @json($barPenyakitLabels ?? []),
                datasets: [{
                    label: 'Jumlah',
                    data: @json($barPenyakitData ?? []),
                    backgroundColor: '#36b9cc'
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    }

    const lineGenderCtx = document.getElementById('lineGender');
    if (lineGenderCtx) {
        new Chart(lineGenderCtx, {
            type: 'line',
            data: {
                labels: @json($lineGenderLabels ?? []),
                datasets: [{
                    label: 'Jumlah',
                    data: @json($lineGenderData ?? []),
                    borderColor: '#e74a3b',
                    backgroundColor: 'rgba(231,74,59,0.2)'
                }]
            },
            options: { scales: { y: { beginAtZero: true } } }
        });
    }
</script>
@endsection
