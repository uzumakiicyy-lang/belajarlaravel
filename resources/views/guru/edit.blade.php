@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Edit Guru</h3>
    <a href="{{ route('guru.index') }}" class="btn btn-secondary my-3">Kembali</a>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('guru.update', $guru->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="nip">NIP</label>
                        <input type="text" name="nip" id="nip" class="form-control" 
                            value="{{ old('nip', $guru->nip) }}">
                        @error('nip') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="nama">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" 
                            value="{{ old('nama', $guru->nama) }}">
                        @error('nama') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="tempat_lahir">Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" 
                            value="{{ old('tempat_lahir', $guru->tempat_lahir) }}">
                        @error('tempat_lahir') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="tanggal_lahir">Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" 
                            value="{{ old('tanggal_lahir', $guru->tanggal_lahir) }}">
                        @error('tanggal_lahir') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label>Jenis Kelamin</label>
                        <div class="form-check">
                            <input type="radio" class="form-check-input" name="jenis_kelamin" id="jenis_kelamin_l" value="L"
                                {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'L' ? 'checked' : '' }}>
                            <label for="jenis_kelamin_l" class="form-check-label">Laki-laki</label>
                        </div>
                        <div class="form-check">
                            <input type="radio" class="form-check-input" name="jenis_kelamin" id="jenis_kelamin_p" value="P"
                                {{ old('jenis_kelamin', $guru->jenis_kelamin) == 'P' ? 'checked' : '' }}>
                            <label for="jenis_kelamin_p" class="form-check-label">Perempuan</label>
                        </div>
                        @error('jenis_kelamin') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="alamat">Alamat</label>
                        <textarea name="alamat" id="alamat" class="form-control">{{ old('alamat', $guru->alamat) }}</textarea>
                        @error('alamat') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" class="form-control" 
                            value="{{ old('email', $guru->email) }}">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="no_telp">Nomor Telepon</label>
                        <input type="tel" name="no_telp" id="no_telp" class="form-control" 
                            value="{{ old('no_telp', $guru->no_telp) }}">
                        @error('no_telp') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="foto">Foto</label>
                        <input type="text" name="foto" id="foto" class="form-control" 
                            value="{{ old('foto', $guru->foto) }}">
                        @error('foto') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="reset" class="btn btn-warning">Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
