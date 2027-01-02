@extends('app')

@push('title')
    Student List
@endpush

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="row">
        <div class="col-md-12">

            <h1 class="mb-4">Student List</h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="table-responsive">
                <table id="studentTable" class="table align-middle table-striped table-bordered">
                    <thead class="text-nowrap">
                        <tr>
                            <th>Profile Photo</th>
                            <th>Reg No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Date of Birth</th>
                            <th>Phone No</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($students as $student)
                        <tr>
                            <td>
                                @if($student->image)
                                    <img src="{{ asset('storage/'.$student->image) }}"
                                         width="50"
                                         height="50"
                                         class="rounded-circle object-fit-cover border">
                                @endif
                            </td>
                            <td>{{ $student->reg_no }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->address }}</td>
                            <td>{{ $student->DOB }}</td>
                            <td>{{ $student->phone_no }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('student.edit', $student->id) }}"
                                   class="btn btn-warning btn-sm">Update</a>

                                <a href="{{ route('student.delete', $student->id) }}"
                                   class="btn btn-danger btn-sm">Delete</a>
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
