@extends('layouts.template')

@section('content')

<div class="card p-4">

    <h3 class="mb-4">Detail Dosen</h3>

    <table class="table table-bordered">

        <tr>
            <th width="200">NIDN</th>
            <td>{{ $dosen->nidn }}</td>
        </tr>

        <tr>
            <th>Nama Dosen</th>
            <td>{{ $dosen->nama }}</td>
        </tr>

        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $dosen->created_at }}</td>
        </tr>

    </table>

    <a href="{{ route('dosen.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection