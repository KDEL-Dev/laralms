@extends('template')
@section('content')
<h3> Update Course </h3>

<form action="{{ route('courses.update', $course->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $course->name }}" placeholder="Course Name" />
    <br><br>

    <textarea name="description" placeholder="Description">{{ $course->description }}</textarea>
    <br><br>

    <input type="submit" value="Update Course" class="btn btn-primary">
</form>

@endsection
