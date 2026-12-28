@extends('app')

@push('title')
    Student Dashboard
@endpush

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4 ">Teacher List</h1>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-nowrap">
                        <tr>
                            
                            <th scope="col">Name</th>
                            <th scope="col">Email</th>
                            <th scope="col">NIC</th>
                            <th scope="col">Address</th>
                            <th scope="col">Qualification</th>
                            <th scope="col">Phone No</th>
                            <th>Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $teacher)
                        <tr>
                            
                            <td>{{$teacher->name}}</td>
                            <td>{{$teacher->email}}</td>
                            <td>{{$teacher->nic}}</td>
                            <td>{{$teacher->address}}</td>
                            <td>{{$teacher->qualification}}</td>
                            <td>{{$teacher->phone_no}}</td>
                            <td class="text-nowrap">
                                <a href="{{route('teacher.edit', $teacher->id)}}" class= "btn btn-warning btn-sm">Update</a>
                                <a href="{{route('teacher.delete', $teacher->id)}}" class= "btn btn-danger btn-sm">Delete</a>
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

        