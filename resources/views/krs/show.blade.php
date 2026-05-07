@extends('layouts.template')

@section('content')

<div class="card p-4">

    <h3 class="mb-4">Detail KRS</h3>

    <table class="table table-bordered">

        <tr>
            <th width="250">ID KRS</th>
            <td>{{ $krs->id }}</td>
        </tr>

        <tr>
            <th>NPM</th>
            <td>{{ $krs->npm }}</td>
        </tr>

        <tr>
            <th>Kode Matakuliah</th>
            <td>{{ $krs->kode_matakuliah }}</td>
        </tr>

        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $krs->created_at }}</td>
        </tr>

    </table>

    <a href="{{ route('krs.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection