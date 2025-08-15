@extends('layouts.app')
@section('content')
<div class="container">
<h3>Tambah Customers</h3>
<a href="{{ route('customers.index') }}" class="my-3">kembali</a>
<div class="row">
    <div class="col-md-6">
<div class="card card-body">
    <form action="{{ route('customers.store') }}" method="POST">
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
            <label for="phone">phone</label>
            <input type="text" name="phone" id="phone" class="form-control">
            @error('phone')
                <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

         <div class="from-group mb-3">
            <label for="email">email</label>
            <input type="text" name="email" id="email" class="form-control">
            @error('email')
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