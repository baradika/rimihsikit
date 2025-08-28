@extends('template')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-edit me-2"></i>Edit Ruangan
                    </h4>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('ruangan.update', $ruangan->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="kodeRuangan" class="form-label">
                                        <i class="fas fa-hashtag me-1"></i>Kode Ruangan
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('kodeRuangan') is-invalid @enderror" 
                                           id="kodeRuangan" 
                                           name="kodeRuangan" 
                                           value="{{ old('kodeRuangan', $ruangan->kodeRuangan) }}" 
                                           placeholder="Contoh: R001, R002" 
                                           required>
                                    @error('kodeRuangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Kode ruangan harus unik</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="namaRuangan" class="form-label">
                                        <i class="fas fa-bed me-1"></i>Nama Ruangan
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('namaRuangan') is-invalid @enderror" 
                                           id="namaRuangan" 
                                           name="namaRuangan" 
                                           value="{{ old('namaRuangan', $ruangan->namaRuangan) }}" 
                                           placeholder="Contoh: Ruang VIP, Ruang Umum" 
                                           required>
                                    @error('namaRuangan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="dayaTampung" class="form-label">
                                        <i class="fas fa-users me-1"></i>Daya Tampung
                                    </label>
                                    <input type="number" 
                                           class="form-control @error('dayaTampung') is-invalid @enderror" 
                                           id="dayaTampung" 
                                           name="dayaTampung" 
                                           value="{{ old('dayaTampung', $ruangan->dayaTampung) }}" 
                                           placeholder="Jumlah maksimal pasien" 
                                           min="1" 
                                           required>
                                    @error('dayaTampung')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Jumlah maksimal pasien yang dapat ditampung</small>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="lokasi" class="form-label">
                                        <i class="fas fa-map-marker-alt me-1"></i>Lokasi
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('lokasi') is-invalid @enderror" 
                                           id="lokasi" 
                                           name="lokasi" 
                                           value="{{ old('lokasi', $ruangan->lokasi) }}" 
                                           placeholder="Contoh: Lantai 1, Gedung A" 
                                           required>
                                    @error('lokasi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Ruangan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
