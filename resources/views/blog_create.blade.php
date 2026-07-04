@extends('partials/base')

@section('content')
<div class="container">
    <h2 class="text-center my-5">Create Form</h2>

    <form action="{{ route('blog_store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" class="form-control" name="title" placeholder="Enter blog title...">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea class="form-control" name="description" placeholder="Enter blog title..."></textarea>
        </div>
        <button class="btn btn-outline-success w-100">Submit</button>
    </form>
</div>
@endsection