@extends('layouts.app')
@section('content')
<div class="container">
<h3>Detail Products</h3>
<table class="table table-striped">
    <tbody>
        <tr>
            <th width="25%">name</th>
            <th width="10px">:</th>
            <td>{{ $products->name}}</td>
        </tr>
        <tr>
            <th width="25%">images</th>
            <th width="10px">:</th>
            <td colspan="2">
            <img src="{{ asset('storage/images/'. $products->images) }}" widht="150">
            </td>
        </tr>
        <tr>
            <th width="25%">stock</th>
            <th width="10px">:</th>
            <td>{{ $products->stock}}</td>
        </tr>
        <tr>
            <th width="25%">unit</th>
            <th width="10px">:</th>
            <td>{{ $products->unit}}</td>
        </tr>
        <tr>
            <th width="25%">price</th>
            <th width="10px">:</th>
            <td>{{ $products->price}}</td>
        </tr>
        <tr>
            <th width="25%">discount</th>
            <th width="10px">:</th>
            <td>{{ $products->discount}}</td>
        </tr>
        <tr>
            <th width="25%">description</th>
            <th width="10px">:</th>
            <td>{{ $products->description}}</td>
        </tr>
         <tr>
            <th width="25%">suppliers_id</th>
            <th width="10px">:</th>
            <td>{{ $products->suppliers_id}}</td>
        </tr>
        <tr>
            <th width="25%">created At</th>
            <th width="10px">:</th>
            <td>{{\carbon\carbon::parse($products->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
        <tr>
            <th width="25%">Updated At</th>
            <th width="10px">:</th>
            <td>{{\carbon\carbon::parse($products->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
    </tbody>
</table>
<div class="mt-3">
    <a href="{{ route('products.index', $products->id) }}" calss="btn btn-primary">Back</a>
    <a href="{{ route('products.edit', $products->id) }}" calss="btn btn-secondary">Edit</a>
</div>
</div>
@endsection