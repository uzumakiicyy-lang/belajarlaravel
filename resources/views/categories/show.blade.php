@extends('layouts.app')
@section('content')
<div class="container">
<h3>Detail Category</h3>
<table class="table table-striped">
    <tbody>
        <tr>
            <th width="25%">id</th>
            <th width="10px">:</th>
            <td>{{ $category->id}}</td>
        </tr>
        <tr>
            <th width="25%">name</th>
            <th width="10px">:</th>
            <td>{{ $category->name}}</td>
        </tr>
        <tr>
            <th width="25%">slug</th>
            <th width="10px">:</th>
            <td>{{ $category->slug}}</td>
        </tr>
        <tr>
            <th width="25%">description</th>
            <th width="10px">:</th>
            <td>{{ $category->description}}</td>
        </tr>
        <tr>
            <th width="25%">created At</th>
            <th width="10px">:</th>
            <td>{{\carbon\carbon::parse($category->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
        <tr>
            <th width="25%">Updated At</th>
            <th width="10px">:</th>
            <td>{{\carbon\carbon::parse($category->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
    </tbody>
</table>
<div class="mt-3">
    <a href="{{ route('category.index', $category->id) }}" calss="btn btn-primary">Back</a>
    <a href="{{ route('category.edit', $category->id) }}" calss="btn btn-secondary">Edit</a>
</div>
</div>
@endsection