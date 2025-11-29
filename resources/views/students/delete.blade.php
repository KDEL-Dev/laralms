@extends('template')
@section('content')
<h3> Delete Student </h3>
<!--we're adding method POST and @method('PUT') in the form because last year students complained that the forms didn't work -->
<form action= "{{ route('students.destroy', $student -> id) }}" method=DELETE>
    <!-- @method('PUT') -->
    <input type="text" name="fname" value=" {{ $student -> fname }}" />
    <br><br>
    <input type="text" name="lname" value=" {{ $student -> lname }}" />
    <br><br>
    <input type="email" name="email" value=" {{ $student -> email }}" />
    <br><br>
    <input type="submit" value="Delete Student">
</form>


@endsection