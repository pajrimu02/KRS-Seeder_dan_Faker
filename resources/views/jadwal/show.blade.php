@extends('layouts.template')

@section('content')

<div class="card p-4">

    <h3 class="mb-4">Detail Jadwal</h3>

    <table class="table table-bordered">

        <tr>
            <th width="250">Kode Matakuliah</th>
            <td>{{ $jadwal->kode_matakuliah }}</td>
        </tr>

        <tr>
            <th>NIDN</th>
            <td>{{ $jadwal->nidn }}</td>
        </tr>

        <tr>
            <th>Kelas</th>
            <td>{{ $jadwal->kelas }}</td>
        </tr>

        <tr>
            <th>Hari</th>
            <td>{{ $jadwal->hari }}</td>
        </tr>

        <tr>
            <th>Jam</th>
            <td>{{ $jadwal->jam }}</td>
        </tr>

        <tr>
            <th>Dibuat Pada</th>
            <td>{{ $jadwal->created_at }}</td>
        </tr>

    </table>

    <a href="{{ route('jadwal.index') }}" class="btn btn-secondary">
        Kembali
    </a>

</div>

@endsection