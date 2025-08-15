@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Customers</h3>
    <a href="{{ route('customers.index') }}" class="btn btn-secondary my-3">Kembali</a>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('customers.update', $customers->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="name">Name</label>
                        <input type="text" name="name" id="name" class="form-control" 
                            value="{{ old('name', $customers->name) }}">
                        @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="address">Address</label>
                        <textarea name="address" id="address" class="form-control">{{ old('address', $customers->address) }}</textarea>
                        @error('address') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="province">Province</label>
                        <input type="text" name="province" id="province" class="form-control" 
                            value="{{ old('province', $customers->province) }}">
                        @error('province') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="city">City</label>
                        <input type="text" name="city" id="city" class="form-control" 
                            value="{{ old('city', $customers->city) }}">
                        @error('city') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="phone">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control" 
                            value="{{ old('phone', $customers->phone) }}">
                        @error('phone') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="email">email</label>
                        <input type="text" name="email" id="email" class="form-control" 
                            value="{{ old('fax', $customers->email) }}">
                        @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Edit</button>
                    <button type="reset" class="btn btn-warning">Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
