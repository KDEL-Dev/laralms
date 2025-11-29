@extends('template')
@section('content')

<h1>All Students</h1>

@foreach ($students as $student)
    {{  $student -> fname }} 
    <br>
    <a href="{{ route('students.edit', $student -> id ) }}" class="card-link">Edit</a>
    <br>
    <!-- <a href="{{ route('students.destroy', $student -> id )}}" method="Delete" class="card-link">Delete</a> -->
    <!-- <br> -->

<!-- The mistake I was trying to delete with using the form tags for one. Also didn't need to have all the inputs just having the input button alone was enough. In order to delete, you need a submit button otherwise I was just displaying the information I believe.  -->
    <form action="{{ route('students.destroy', $student -> id )}}" method="POST">
    @csrf
<!-- The method above will only take GET/POST if I want to do anything extra the method below is how I would implement it, method('PUT') or method('Delete'php) -->
    @method('DELETE')
    <input type="submit" value="Delete Student">
    <br>

</form>
@endforeach


@endsection




<!-- 
<h2>All Students</h2>

@foreach ($students as $student)
    {{  $student -> fname }} <br>
@endforeach -->