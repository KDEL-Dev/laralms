@extends('template')

@section('content')
    <h1>All Students</h1>
    <br>
    <div>
        <a class="btn btn-success" href="{{ route('students.create') }}">Add Student</a>
    </div>
    <br>
    <div class="container">
        <div class="row">
            @foreach ($students as $student)
                <div class="col-sm-3 mb-4">
                    <div class="card border-dark mb-3" style="width: 18rem;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $student->fname }} {{ $student->lname }}</h5>
                            <a href="mailto:{{ $student->email }}" class="btn btn-link">{{ $student->email }}</a>
                        </div>
                        <div class="card-footer border-dark d-flex justify-content-start gap-2">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        </div>
                        <div class="card-footer border-dark">
                            <form action="{{ route('students.destroy', $student) }}" method="POST">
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
