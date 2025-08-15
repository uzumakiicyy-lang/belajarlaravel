@extends('layouts.app')
@section('content')
<div class="container">
    <h3>Detail Suppliers</h3>
    <table class="table table-bordered table-striped">
        <tr>
            <th width="25%">name</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->name}}</td>
        </tr>
        <tr>
            <th width="25%">address</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->address}}</td>
        </tr>
        <tr>
            <th width="25%">province</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->province}}</td>
        </tr>
        <tr>
            <th width="25%">city</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->city}}</td>
        </tr>
        <tr>
            <th width="25%">postcode</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->postcode}}</td>
        </tr>
        <tr>
            <th width="25%">phone</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->phone}}</td>
        </tr>
        <tr>
            <th width="25%">fax</th>
            <th width="10px">:</th>
            <td>{{ $suppliers->fax}}</td>
        </tr>
        <tr>
            <th width="25%">Dibuat pada</th>
            <th width="10px">:</th>
            <td>{{Carbon\Carbon::parse($suppliers->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
        <tr>
            <th width="25%">Diperbarui pada</th>
            <th width="10px">:</th>
            <td>{{Carbon\Carbon::parse($suppliers->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
    </table>
    <div class="mt-3">
        <a href="{{ route('suppliers.index', $suppliers->id) }}" class="btn btn-primary">Back</a>
        <a href="{{ route('suppliers.edit', $suppliers->id) }}" class="btn btn-secondary">Edit</a>
    </div>
</div>
@endsection