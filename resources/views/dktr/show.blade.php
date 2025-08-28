@extends('template')

@section('content')
<div class="row mt-5 mb-5">
    <div class="col-lg-12 margin-tb">
        <div class="float-left">
            <h2>Show Dokter</h2>
        </div>
        <div class="float-right">
            <a class="btn btn-secondary" href="{{ route('dokters.index') }}">Back</a>
        </div>
    </div>
</div>

<div class="row">
    <!-- ID Dokter -->
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>ID Dokter:</strong>
            {{ $dokter->idDokter }}
        </div>
    </div>

    <!-- Nama Dokter -->
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Nama Dokter:</strong>
            {{ $dokter->namaDokter }}
        </div>
    </div>

    <!-- Tanggal Lahir -->
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Tanggal Lahir:</strong>
            {{ $dokter->tanggalLahir }}
        </div>
    </div>

    <!-- Spesialisasi -->
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Spesialisasi:</strong>
            {{ $dokter->spesialisasi }}
        </div>
    </div>

    <!-- Lokasi Praktik -->
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Lokasi Praktik:</strong>
            {{ $dokter->lokasiPraktik }}
        </div>
    </div>

    <!-- Jam Praktik -->
    <div class="col-xs-12 col-sm-12 col-md-12">
        <div class="form-group">
            <strong>Jam Praktik:</strong>
            {{ $dokter->jamPraktik }}
        </div>
    </div>
</div>
@endsection