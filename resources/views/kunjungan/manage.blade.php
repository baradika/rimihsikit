@extends('template')

@section('content')
<div class="container">
    <h3 class="mb-3">Manajemen Kunjungan</h3>
    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Waktu Request</th>
                        <th>User</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Dokter</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kunjungans as $k)
                    <tr>
                        <td>{{ $k->requested_date }}</td>
                        <td>{{ $k->user_id }}</td>
                        <td>{{ $k->keluhan }}</td>
                        <td>{{ ucfirst($k->status) }}</td>
                        <td>{{ $k->assigned_dokter_ref ?? '-' }}</td>
                        <td class="d-flex gap-2">
                            @if($k->status === 'requested')
                            <form method="POST" action="{{ route('kunjungan.assign', $k) }}" class="d-flex gap-2">
                                @csrf
                                <select name="assigned_dokter_ref" class="form-select form-select-sm" required>
                                    <option value="" disabled selected>Pilih Dokter</option>
                                    @foreach($dokters as $d)
                                        <option value="{{ $d->idDokter }}">{{ $d->idDokter }} - {{ $d->namaDokter }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-primary">Assign</button>
                            </form>
                            @endif
                            @if(in_array($k->status, ['assigned','cancelled']))
                            <form method="POST" action="{{ route('kunjungan.close', $k) }}">
                                @csrf
                                <button class="btn btn-sm btn-success">Tutup</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $kunjungans->links() }}
        </div>
    </div>
</div>
@endsection


