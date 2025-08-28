@extends('template')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-bed me-2"></i>Detail Ruangan
                    </h4>
                    <div>
                        <a href="{{ route('ruangan.edit', $ruangan->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit
                        </a>
                        <a href="{{ route('ruangan.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-2"></i>Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-hashtag me-2"></i>Kode Ruangan
                                </label>
                                <div class="p-3 bg-light rounded">
                                    <span class="badge bg-primary fs-6">{{ $ruangan->kodeRuangan }}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-bed me-2"></i>Nama Ruangan
                                </label>
                                <div class="p-3 bg-light rounded">
                                    <h5 class="mb-0">{{ $ruangan->namaRuangan }}</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-users me-2"></i>Daya Tampung
                                </label>
                                <div class="p-3 bg-light rounded">
                                    <span class="badge bg-info fs-6">{{ $ruangan->dayaTampung }} orang</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-map-marker-alt me-2"></i>Lokasi
                                </label>
                                <div class="p-3 bg-light rounded">
                                    <h6 class="mb-0">{{ $ruangan->lokasi }}</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-4">
                                <label class="form-label fw-bold text-muted">
                                    <i class="fas fa-calendar me-2"></i>Informasi Tambahan
                                </label>
                                <div class="p-3 bg-light rounded">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">Dibuat pada:</small><br>
                                            <span>{{ $ruangan->created_at->format('d F Y H:i') }}</span>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">Terakhir diperbarui:</small><br>
                                            <span>{{ $ruangan->updated_at->format('d F Y H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex justify-content-between">
                        <form action="{{ route('ruangan.destroy', $ruangan->id) }}" 
                              method="POST" 
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Hapus Ruangan
                            </button>
                        </form>
                        
                        <div>
                            <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-list me-2"></i>Daftar Ruangan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
