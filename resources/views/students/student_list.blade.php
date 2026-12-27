@extends('app')

@push('title')
    Student Dashboard
@endpush

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4 ">Student List</h1>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-nowrap">
                        <tr>
                            <th scope="col">Reg No</th>
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">Address</th>
                            <th scope="col">Date of Birth</th>
                            <th scope="col">Phone No</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td>{{$student->reg_no}}</td>
                            <td>{{$student->name}}</td>
                            <td>{{$student->email}}</td>
                            <td>{{$student->address}}</td>
                            <td>{{$student->DOB}}</td>
                            <td>{{$student->phone_no}}</td>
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

        