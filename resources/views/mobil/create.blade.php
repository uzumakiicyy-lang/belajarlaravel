@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Data Mobil</h3>
    <a href="{{ route('mobil.index') }}" class="my-3">Kembali</a>
    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('mobil.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group mb-3">
                        <label for="merek">Merek</label>
                        <input type="text" name="merek" id="merek" class="form-control" value="{{ old('merek') }}">
                        @error('merek')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="tipe">Tipe</label>
                        <input type="text" name="tipe" id="tipe" class="form-control" value="{{ old('tipe') }}">
                        @error('tipe')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="warna">Warna</label>
                        <input type="text" name="warna" id="warna" class="form-control" value="{{ old('warna') }}">
                        @error('warna')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="jumlah_roda">Jumlah Roda</label>
                        <input type="text" name="jumlah_roda" id="jumlah_roda" class="form-control" value="{{ old('jumlah_roda') }}">
                        @error('jumlah_roda')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="nomor_mesin">Nomor Mesin</label>
                        <input type="text" name="nomor_mesin" id="nomor_mesin" class="form-control" value="{{ old('nomor_mesin') }}">
                        @error('nomor_mesin')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="gambar">Gambar</label>
                        <input type="file" name="gambar" id="gambar" class="form-control">
                    </div>

                    </div class="flex">
                <button type="submit" class="btn btn-primary">Save</button>
                <a href="{{ route ('mobil.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
