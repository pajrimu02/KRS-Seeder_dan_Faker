@extends('layouts.template')

@section('content')

<div class="card p-4">

    <h3 class="mb-4">Detail Matakuliah</h3>

    <table class="table table-bordered">

        <tr>
            <th width="250">Kode Matakuliah</th>
            <td>{{ $matakuliah->kode_matakuliah }}</td>
        </tr>

        <tr>
            <th>Nama Matakuliah</th>
            <td>{{ $matakuliah->nama_matakuliah }}</td>
        </tr>

        <tr>
            <th>SKS</th>
            <td>{{ $matakuliah->sks }}</td>
        </tr>

        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $matakuliah->created_at }}</td>
        </tr>

    </table>

    <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection