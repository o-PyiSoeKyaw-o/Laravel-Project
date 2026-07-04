@extends('partials/base')

@section('content')
<div class="container mt-3">
    <div class="row row-cols-1 row-cols-md-3 g-4"> 
        @foreach($blogs as $blog)
        <div class="col">
            <div class="card h-100">

                <div class="card-body">
                    <h5 class="card-title">{{ $blog->title }}</h5>

                    <p class="card-text">
                        {{ Str::limit($blog->description, 100, '...') }}
                    </p>
                </div>

                <div class="card-footer bg-transparent border-top-0">
                    <a href="#" class="btn btn-primary btn-sm">Read More</a>
                </div>
            </div>
        </div>
        @endforeach

        @if($blogs->isEmpty())
        <div class="col-12 text-center my-5">
            <p class="text-muted">No blogs available right now.</p>
        </div>
        @endif

    </div>
</div>
@endsection