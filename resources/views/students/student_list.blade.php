@extends('app')

@push('title')
    Student List
@endpush

@section('content')
<div class="container-fluid px-4 mt-5">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4 ">Student List</h1>
            <form action="{{ route('student.list') }}" method="get">
                <input type="text" name="search" class="form-contrl" value="{{request('search') }}">
                <button type="submit" class="btn btn-primary w-60">Search</button>
                @if(request('search'))
                    <a href="{{route('student.list')}}" class="btn btn-secondary">Reset</a>
                @endif 
            </form>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="text-nowrap">
                        <tr>
                            <th scope="col">Profile Photo</th>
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
                            <td>
                                @if($student->image)
                                    <img src="{{asset('storage/'.$student->image)}}"
                                        width="50" 
                                        height="50" 
                                        class="rounded-circle object-fit-cover border">
                                @endif

                            </td>
                            <td>{{$student->reg_no}}</td>
                            <td>{{$student->name}}</td>
                            <td>{{$student->email}}</td>
                            <td>{{$student->address}}</td>
                            <td>{{$student->DOB}}</td>
                            <td>{{$student->phone_no}}</td>
                            <td>
                                <a href="{{route('student.edit', $student->id)}}" class= "btn btn-warning btn-sm">Update</a>
                                <a href="{{route('student.delete', $student->id)}}" class= "btn btn-danger btn-sm">Delete</a>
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

        