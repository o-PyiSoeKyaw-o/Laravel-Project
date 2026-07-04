@extends('partials/base')
@section('title', 'Edit Blog')

@section('content')
<div class="container mt-5">
    <h2 class="text-center">Edit Blog</h2>

    <form action="{{ route('blog_update', $blog->id) }}" method="POST">
        @csrf
        @method('PUT') 
        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" value="{{ $blog->title }}" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="content" class="form-control" rows="5" required>{{ $blog->description }}</textarea>
        </div>

        <button type="submit" class="btn btn-outline-success">Submit</button>
        <a href="{{ route('blog_list') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection