@extends ('template')
@section('content')
  <h3>Create Student</h3>
    <div class="container">
        <div class="row">
            <div class="col">
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <form action="{{ route('students.store') }}" method="POST">
        {{ csrf_field() }}
        <input type="text" name="fname" placeholder="First Name">
        @error('fname')
            <span class="text-danger">
                {{ $message }}
            </span>
        @enderror
        <br><br>
        <input type="text" name="lname" placeholder="Last Name">
        @error('lname')
            <span class="text-danger">
            {{ $message }}
            </span>
        @enderror
        <br><br>
        <input type="email" name="email" placeholder="Email">
        @error('email')
            <span class="text-danger">
                {{ $message }}
            </span>
        @enderror
        <br><br>

        <label for="courses">Select the Course</label>
        <br>
        <!-- Needed to comeback in here and switch courses to courses[] -->
            @foreach($courses as $course)
            
                <input type="checkbox" name="courses[]" id="courses" value="{{$course->id}}">
                    {{$course -> name}}
            @endforeach
        <br>
        <br>

        <input type="submit" value="Add Student">
    </form>
@endsection