@extends('layouts.app')
@section('content')
<div class="container">
<h3>Detail Articles</h3>
<table class="table table-striped">
    <tbody>
        <tr>
            <th width="25%">id</th>
            <th width="10px">:</th>
            <td>{{ $articles->id}}</td>
        </tr>
        <tr>
            <th width="25%">tittle</th>
            <th width="10px">:</th>
            <td>{{ $articles->tittle}}</td>
        </tr>
        <tr>
            <th width="25%">slug</th>
            <th width="10px">:</th>
            <td>{{ $articles->slug}}</td>
        </tr>
        <tr>
            <th width="25%">content</th>
            <th width="10px">:</th>
            <td>{{ $articles->content}}</td>
        </tr>
        <tr>
            <th width="25%">author</th>
            <th width="10px">:</th>
            <td>{{ $articles->author}}</td>
        </tr>
         <tr>
            <th width="25%">category_id</th>
            <th width="10px">:</th>
            <td>{{ $articles->category_id}}</td>
        </tr>
        <tr>
            <th width="25%">created At</th>
            <th width="10px">:</th>
            <td>{{\carbon\carbon::parse($articles->created_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
        <tr>
            <th width="25%">Updated At</th>
            <th width="10px">:</th>
            <td>{{\carbon\carbon::parse($articles->updated_at)->isoFormat('DD/MM/Y HH:mm')}}</td>
        </tr>
    </tbody>
</table>
<div class="mt-3">
    <a href="{{ route('articles.index', $articles->id) }}" calss="btn btn-primary">Back</a>
    <a href="{{ route('articles.edit', $articles->id) }}" calss="btn btn-secondary">Edit</a>
</div>
</div>
@endsection