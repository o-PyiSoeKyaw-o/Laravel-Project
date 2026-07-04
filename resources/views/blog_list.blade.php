@extends('partials/base')

@section('content')
<div class="container">
    <div>
        <a href="{{ route('blog_create') }}" class="btn btn-outline-primary my-3">Create Blog</a>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Date</th>
                <th scope="col">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($blogs as $blog)
            <tr>
                <th scope="row">1</th>
                <td>{{$blog->title}}</td>
                <td>{{$blog->description}}</td>
                <td>{{$blog->created_at}}</td>
                <td>
                    <a href="{{ route('blog_edit', $blog->id) }}" class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('blog_destroy', $blog->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE') <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection