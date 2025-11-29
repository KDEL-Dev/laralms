@extends('template')
@section('content')
<h3>Add a student</h3>

<form action="{{ route('students.store') }}"
method="POST">
<!--csrf_field is what we use for security. If you dont have this form would give an error. We need to add it whenever we have a form -->
    {{ csrf_field() }}
    <input type="text" name="fname"
    placeholder="First Name">
    <br><br>
    <input type="text" name="lname"
    placeholder="Last Name">
    <br><br>
    <input type="email" name="email"
    placeholder="Email">
    <br><br>
    <input type="submit" value="Add Student">
</form>
@endsection