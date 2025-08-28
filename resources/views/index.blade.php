@extends('template')

@section('content')
    <div class="row mt-5 mb-5">
        <div class="col-lg-12 margin-tb">
            <div class="float-left">
                <h2>CRUD Data Dokter</h2>
            </div>
            <div class="float-right">
                <a class="btn btn-success" href="{{ route('dokters.create') }}"> Tambah Dokter</a>
                <a class="btn btn-primary" href="{{ route('dashboard') }}">Dashboard</a>
            </div>
        </div>
    </div>

    @if ($message = Session::get('success'))
        <div class="alert alert-success">
            <p>{{ $message }}</p>
        </div>
    @endif

    <table class="table table-bordered">
        <tr>
            <th width="20px" class="text-center">No</th>
            <th>Id Dokter</th>
            <th width="20%" class="text-center">Nama Dokter</th>
            <th width="280px" class="text-center">Tanggal Lahir</th>
            <th width="280px" class="text-center">Spesialisasi</th>
            <th width="20%" class="text-center">Action</th>
        </tr>
        @foreach ($dokters as $dokter)
        <tr>
            <td class="text-center">{{ ++$i }}</td>
            <td>{{ $dokter->idDokter }}</td>
            <td>{{ $dokter->namaDokter }}</td>
            <td>{{ $dokter->tanggalLahir }}</td>
            <td>{{ $dokter->spesialisasi }}</td>
            <td class="text-center">
                <form action="{{ route('dokters.destroy', $dokter->idDokter) }}" method="POST">
                    <a class="btn btn-info" href="{{ route('dokters.show', $dokter->idDokter) }}">Show</a>
                    <a class="btn btn-primary" href="{{ route('dokters.edit', $dokter->idDokter) }}">Edit</a>
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
    {!! $dokters->links() !!}
@endsection
