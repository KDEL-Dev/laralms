@extends('template')
@section('content')
<h3> Update Professor </h3>

<form action="{{ route('professors.update', $professor->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $professor->name }}" placeholder="Professor Name" />
    <br><br>

    <input type="submit" value="Update Professor" class="btn btn-primary">
</form>

@endsection
