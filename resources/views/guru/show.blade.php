@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Detail Guru</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">NIP</th>
            <th width="10px">:</th>
            <td>{{ $guru->nip }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <th>:</th>
            <td>{{ $guru->nama }}</td>
        </tr>
        <tr>
            <th>Tempat, Tanggal Lahir</th>
            <th>:</th>
            <td>{{ $guru->tempat_lahir }}, {{ Carbon\Carbon::parse($guru->tanggal_lahir)->isoFormat('DD MMMM Y') }}</td>
        </tr>
        <tr>
            <th>Jenis Kelamin</th>
            <th>:</th>
            <td>{{ $guru->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan' }}</td>
        </tr>
        <tr>
            <th>Alamat</th>
            <th>:</th>
            <td>{{ $guru->alamat }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <th>:</th>
            <td>{{ $guru->email }}</td>
        </tr>
        <tr>
            <th>Nomor Telepon</th>
            <th>:</th>
            <td>{{ $guru->no_telp }}</td>
        </tr>
        <tr>
            <th>Foto</th>
            <th>:</th>
            <td>{{ $guru->foto }}</td>
        </tr>
        <tr>
            <th>Dibuat pada</th>
            <th>:</th>
            <td>{{ Carbon\Carbon::parse($guru->created_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
        <tr>
            <th>Diperbarui pada</th>
            <th>:</th>
            <td>{{ Carbon\Carbon::parse($guru->updated_at)->isoFormat('DD/MM/Y HH:mm') }}</td>
        </tr>
    </table>
    <div class="mt-3">
        <a href="{{ route('guru.index') }}" class="btn btn-primary">Back</a>
        <a href="{{ route('guru.edit', $guru->id) }}" class="btn btn-secondary">Edit</a>
    </div>
</div>
@endsection
