@extends('app')

@push('title')
        Student Update
@endpush
@section('content')



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center">Student Update</h1>

            <form action="{{ route('student.update') }}" method="post" >
            @csrf

                <input type="hidden" name="id" value="{{$student->id }}">

                <div class="form-group mb-3">
                    <label for="registerNo">Register No</label>
                    <input type="text" id="registerNo" name="register_no" class="form-control" placeholder="Register no" required value="{{$student->reg_no}}">
                </div>

                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Student name" required value="{{$student->name}}">
                </div>

                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" required value="{{$student->email}}">
                </div>

                <div class="form-group mb-3">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="form-control" placeholder="address" required value="{{$student->address}}">
                </div>

                <div class="form-group mb-3">
                    <label for="dob">DOB</label>
                    <input type="date" id="dob" name="dob" class="form-control" required value="{{$student->DOB}}">
                </div>

                <div class="form-group mb-3">
                    <label for="phone">Phone No</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Contact number" required value="{{$student->phone_no}}">
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required value="{{$student->password}}">
                </div>

                <button type="submit" class="btn btn-primary w-100">Update Form</button>
            </form>
        </div>
    </div>
    <div class="col-6">
        <a href="{{route('student.list')}}" class="btn btn-primary">View List</a>
    </div>
</div>
@endsection