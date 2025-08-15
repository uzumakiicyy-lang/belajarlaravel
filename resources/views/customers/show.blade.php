@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Detail Customers</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">name</th>
            <th width="10px">:</th>
            <td>{{ $customers->name}}</td>
        </tr>
        <tr>
            <th width="25%">address</th>
            <th width="10px">:</th>
            <td>{{ $customers->address}}</td>
        </tr>
        <tr>
            <th width="25%">province</th>
            <th width="10px">:</th>
            <td>{{ $customers->province}}</td>
        </tr>
        <tr>
            <th width="25%">city</th>
            <th width="10px">:</th>
            <td>{{ $customers->city}}</td>
        </tr>
        <tr>
            <th width="25%">phone</th>
            <th width="10px">:</th>
            <td>{{ $customers->phone}}</td>
        </tr>
        <tr>
            <th width="25%">email</th>
            <th width="10px">:</th>
            <td>{{ $customers->email}}</td>
        </tr>
        <tr>
            <th width="25%">Dibuat pada</th>
            <th width="10px">:</th>
            <td>{{Carbon\Carbon::parse($customers->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
        <tr>
            <th width="25%">Diperbarui pada</th>
            <th width="10px">:</th>
            <td>{{Carbon\Carbon::parse($customers->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
    </table>
    <div class="mt-3">
        <a href="{{ route('customers.index', $customers->id) }}" class="btn btn-primary">Back</a>
        <a href="{{ route('customers.edit', $customers->id) }}" class="btn btn-secondary">Edit</a>
    </div>
</div>
@endsection