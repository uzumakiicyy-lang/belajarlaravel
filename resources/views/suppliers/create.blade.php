@extends('layouts.app')
@section('content')
<div class="container">
<h3>Tambah Suppliers</h3>
<a href="{{ route('suppliers.index') }}" class="my-3">kembali</a>
<div class="row">
    <div class="col-md-6">
<div class="card card-body">
    <form action="{{ route('suppliers.store') }}" method="POST">
        @csrf
        <div class="from-group mb-3">
            <label for="name">name</label>
            <input type="text" name="name" id="name" class="form-control" />
            @error('name')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

            <div class="from-group mb-3">
            <label for="address">address</label>
            <textarea name="address" id="address" class="form-control"></textarea>
            @error('address')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="from-group mb-3">
            <label for="province">province</label>
            <input type="text" name="province" id="province" class="form-control" />
            @error('province')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="from-group mb-3">
            <label for="city">city</label>
            <input type="text" name="city" id="city" class="form-control" />
            @error('city')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="from-group mb-3">
            <label for="postcode">postcode</label>
            <input type="text" name="postcode" id="postcode" class="form-control">
            @error('postcode')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

         <div class="from-group mb-3">
            <label for="phone">phone</label>
            <input type="text" name="phone" id="phone" class="form-control">
            @error('phone')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

         <div class="from-group mb-3">
            <label for="fax">fax</label>
            <input type="text" name="fax" id="fax" class="form-control">
            @error('fax')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <button type="reset" class="btn btn-secondary">Reset</button>
    </form>
</div>
    </div>
</div>
</div>
@endsection