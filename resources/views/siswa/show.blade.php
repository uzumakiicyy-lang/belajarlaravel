@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Detail Siswa</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">NIS</th>
            <th width="10px">:</th>
            <td>{{ $siswa->nis}}</td>
        </tr>
        <tr>
            <th width="25%">nama siswa</th>
            <th width="10px">:</th>
            <td>{{ $siswa->nama}}</td>
        </tr>
        <tr>
            <th width="25%">umur</th>
            <th width="10px">:</th>
            <td>{{ $siswa->umur}}</td>
        </tr>
        <tr>
            <th width="25%">jenis kelamin</th>
            <th width="10px">:</th>
            <td>{{ $siswa->jenis_kelamin == 'L' ? 'Laki-Laki' : 'Perempuan'}}</td>
        </tr>
        <tr>
            <th width="25%">tempat, tanggal lahir</th>
            <th width="10px">:</th>
            <td>{{ $siswa->tempat_lahir}},{{Carbon\Carbon::parse($siswa->tanggal_lahir)->isoFormat('DD MMMM Y')}}</td>
        </tr>
        <tr>
            <th width="25%">alamat</th>
            <th width="10px">:</th>
            <td>{{ $siswa->alamat}}</td>
        </tr>
        <tr>
            <th width="25%">nomor telepon</th>
            <th width="10px">:</th>
            <td>{{ $siswa->no_telp}}</td>
        </tr>
        <tr>
            <th width="25%">Dibuat pada</th>
            <th width="10px">:</th>
            <td>{{Carbon\Carbon::parse($siswa->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
        <tr>
            <th width="25%">Diperbarui pada</th>
            <th width="10px">:</th>
            <td>{{Carbon\Carbon::parse($siswa->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
    </table>
    <div class="mt-3">
        <a href="{{ route('siswa.index') }}">Kembali</a>
        Edit Hapus
    </div>
</div>
@endsection