@extends('template')

@section('content')
<h1>All Courses</h1>
<br>
<div>
    <a class="btn btn-success" aria-current="page" href="{{ route('courses.create') }}">Add Courses</a>
</div>
<br>
<div class="container">
    <div class="row">
        @foreach($courses as $course)
            <div class="col-sm-3 mb-4">
                <div class="card border-dark mb-3" style="width: 18rem;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $course->name }}</h5>
                        <p class="card-text">{{ $course->description }}</p>
                    </div>
                    <div class="card-footer border-dark d-flex justify-content-start gap-2">
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    </div>
                    <div class="card-footer border-dark" >
                        <form action="{{ route('courses.destroy', $course) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <input type="submit" class="btn btn-sm btn-danger" value="Delete">
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
