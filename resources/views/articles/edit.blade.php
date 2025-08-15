@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Articles</h3>
    <a href="{{ route('articles.index') }}" class="btn btn-secondary my-3">Back</a>
    
    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('articles.update', $articles->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label for="tittle">Title</label>
                        <input type="text" name="tittle" id="tittle" value="{{ old('tittle', $articles->tittle) }}" class="form-control" />
                        @error('tittle')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="slug">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $articles->slug) }}" class="form-control" />
                        @error('slug')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="content">Content</label>
                        <input type="text" name="content" id="content" value="{{ old('content', $articles->content) }}" class="form-control" />
                        @error('content')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="author">Author</label>
                        <input type="text" name="author" id="author" value="{{ old('author', $articles->author) }}" class="form-control" />
                        @error('author')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label for="category_id" class="form-label">Category</label>
                        <select name="category_id" id="category_id" class="form-select">
                            <option value="">Choose Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" 
                                    {{ old('category_id', $articles->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
