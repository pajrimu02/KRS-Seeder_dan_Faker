@extends('layouts.template')

@section('content')

<div class="card p-4">

    <h3 class="mb-4">Detail Mahasiswa</h3>

    <table class="table table-bordered">

        <tr>
            <th width="250">NPM</th>
            <td>{{ $mahasiswa->npm }}</td>
        </tr>

        <tr>
            <th>Nama Mahasiswa</th>
            <td>{{ $mahasiswa->nama }}</td>
        </tr>

        <tr>
            <th>NIDN Dosen</th>
            <td>{{ $mahasiswa->nidn }}</td>
        </tr>

        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $mahasiswa->created_at }}</td>
        </tr>

    </table>

    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection