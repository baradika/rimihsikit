@extends('template')

@section('content')
<div class="container">
    <h3 class="mb-3">Kunjungan Saya</h3>

    <form method="POST" action="{{ route('kunjungan.store') }}" class="mb-4">
        @csrf
        <div class="mb-2">
            <label class="form-label">Keluhan</label>
            <textarea name="keluhan" class="form-control" required></textarea>
        </div>
        <div class="mb-2">
            <label class="form-label">Tanggal Kunjungan</label>
            <input type="datetime-local" name="requested_date" class="form-control" required>
        </div>
        <button class="btn btn-primary">Ajukan</button>
    </form>

    <div class="card">
        <div class="card-body">
            <table class="table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keluhan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($kunjungans as $k)
                    <tr>
                        <td>{{ $k->requested_date }}</td>
                        <td>{{ $k->keluhan }}</td>
                        <td>{{ ucfirst($k->status) }}</td>
                        <td>
                            @if($k->status === 'requested')
                            <form method="POST" action="{{ route('kunjungan.cancel', $k) }}">
                                @csrf
                                <button class="btn btn-sm btn-danger">Batalkan</button>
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


