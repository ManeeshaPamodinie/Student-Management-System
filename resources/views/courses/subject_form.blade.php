@extends('app')

@push('title')
        Student dashboard
@endpush
@section('content')



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center">Course Register Form</h1>

            <form action="{{ route('course.form') }}" method="post">
            @csrf

                <div class="form-group mb-3">
                    <label for="courseCode">course code</label>
                    <input type="text" id="courseCode" name="courseCode" class="form-control"  required>
                </div>

                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="course name" required>
                </div>

                <div class="form-group mb-3">
                    <label for="description">description</label>
                    <input type="text" id="description" name="description" class="form-control" placeholder="description of the course" required>
                </div>


                <div class="form-group mb-3">
                    <label for="credits">Credits</label>
                    <input type="number" id="credits" name="credits" class="form-control" placeholder="no of credits" required>
                </div>


                <button type="submit" class="btn btn-primary w-100">Add new Course</button>
            </form>
        </div>
    </div>
    <div class="col-6">
        <a href="{{route('course.list')}}" class="btn btn-primary">View List</a>
    </div>
</div>
@endsection