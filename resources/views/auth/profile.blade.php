@extends('template')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Profile Header -->
            <div class="card mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                        @php
                            $photoPath = $user->photo ? storage_path('app/public/photos/' . $user->photo) : null;
                            $photoExists = $user->photo && file_exists($photoPath);
                            $photoUrl = $user->photo ? asset('storage/photos/' . $user->photo) : null;
                        @endphp
                        
                        <!-- Debug Info (remove in production) -->
                        @if($user->photo)
                        <div class="alert alert-info small mb-2">
                            <strong>Debug Info:</strong><br>
                            Photo filename: {{ $user->photo }}<br>
                            Storage path: {{ $photoPath }}<br>
                            File exists: {{ $photoExists ? 'Yes' : 'No' }}<br>
                            Photo URL: {{ $photoUrl }}<br>
                            Storage link exists: {{ file_exists(public_path('storage/photos/' . $user->photo)) ? 'Yes' : 'No' }}
                        </div>
                        @endif
                        
                        @if($user->photo && $photoExists)
                            <img src="{{ $photoUrl }}" 
                                 alt="Profile Photo" 
                                 class="rounded-circle" 
                                 width="120" height="120"
                                 style="object-fit: cover; border: 4px solid #667eea;">
                        @else
                            <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                 style="width: 120px; height: 120px;">
                                <i class="fas fa-user fa-3x text-white"></i>
                            </div>
                        @endif
                    </div>
                    <h3 class="mb-1">{{ $user->name }}</h3>
                    <p class="text-muted mb-2">{{ $user->email }}</p>
                    <span class="badge bg-primary">{{ ucfirst($user->role) }}</span>
                    <p class="text-muted mt-2 mb-0">Bergabung sejak {{ $user->created_at->format('d F Y') }}</p>
                </div>
            </div>

            <!-- Profile Form -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>Edit Profil
                    </h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">Nama Lengkap</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Foto Profil</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="file" class="form-control @error('photo') is-invalid @enderror" 
                                           id="photo" name="photo" accept="image/*">
                                    <div class="form-text">Format: JPG, PNG, GIF (Max: 2MB)</div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center">
                                        <span class="me-3">Preview:</span>
                                        <div id="photoPreview">
                                            @if($user->photo && $photoExists)
                                                <img src="{{ $photoUrl }}" 
                                                     alt="Current Photo" 
                                                     class="rounded" 
                                                     width="80" height="80"
                                                     style="object-fit: cover;">
                                            @else
                                                <div class="bg-light rounded d-flex align-items-center justify-content-center" 
                                                     style="width: 80px; height: 80px;">
                                                    <i class="fas fa-user text-muted"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Informasi Akun</label>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-control-plaintext">
                                        <strong>Role:</strong> {{ ucfirst($user->role) }}
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-control-plaintext">
                                        <strong>Status:</strong> 
                                        <span class="badge bg-success">Aktif</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Profil
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Change Password Section -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-key me-2"></i>Ganti Password
                    </h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Untuk mengganti password, gunakan fitur "Lupa Password" pada halaman login.</p>
                    <a href="{{ route('password.request') }}" class="btn btn-outline-primary">
                        <i class="fas fa-unlock me-2"></i>Reset Password
                    </a>
                </div>
            </div>

            <!-- Account Actions -->
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-cog me-2"></i>Aksi Akun
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <button type="button" class="btn btn-outline-info w-100 mb-2" onclick="exportData()">
                                <i class="fas fa-download me-2"></i>Export Data
                            </button>
                        </div>
                        <div class="col-md-6">
                            <button type="button" class="btn btn-outline-warning w-100 mb-2" onclick="showActivityLog()">
                                <i class="fas fa-history me-2"></i>Riwayat Aktivitas
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Photo preview functionality
document.getElementById('photo').addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const preview = document.getElementById('photoPreview');
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview" class="rounded" width="80" height="80" style="object-fit: cover;">`;
        }
        reader.readAsDataURL(file);
    }
});

function exportData() {
    alert('Fitur export data akan segera tersedia!');
}

function showActivityLog() {
    alert('Fitur riwayat aktivitas akan segera tersedia!');
}
</script>

<style>
.card {
    border: none;
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #dee2e6;
    font-weight: 600;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.btn {
    border-radius: 0.5rem;
    font-weight: 500;
}

.badge {
    font-size: 0.875rem;
    padding: 0.5rem 1rem;
}

.form-control-plaintext {
    padding: 0.375rem 0;
    color: #495057;
}
</style>
@endsection
