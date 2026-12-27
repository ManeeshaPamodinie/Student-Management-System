@extends('app')

@push('title')
    Student Dashboard
@endpush

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4 ">Subject List</h1>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-nowrap">
                        <tr>
                            <th scope="col">Course code</th>
                            <th scope="col">Name</th>
                            <th scope="col">Description</th>
                            <th scope="col">Credits</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($courses as $course)
                        <tr>
                            <td>{{$course->course_code}}</td>
                            <td>{{$course->name}}</td>
                            <td>{{$course->description}}</td>
                            <td>{{$course->credits}}</td>
                            <td>
                                <button class= "btn btn-warning btn-sm">Update</button>
                                <button class= "btn btn-danger btn-sm">Delete</button>
                            </td>
                        </tr>

                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

        