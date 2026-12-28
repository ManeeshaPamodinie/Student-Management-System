@extends('app')

@push('title')
        Teacher Update
@endpush
@section('content')



<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h1 class="mb-4 text-center">Teacher Update</h1>

            <form action="{{ route('teacher.update') }}" method="post">
            @csrf

                <input type="hidden" name="id" value="{{$teacher->id }}">
                <div class="form-group mb-3">
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="Teacher name" required value="{{$teacher->name}}">
                </div>

                <div class="form-group mb-3">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" required value="{{$teacher->email}}">
                </div>

                <div class="form-group mb-3">
                    <label for="nic">NIC</label>
                    <input type="integer" id="nic" name="nic" class="form-control" placeholder="nic" required value="{{$teacher->nic}}">
                </div>

                <div class="form-group mb-3">
                    <label for="address">Address</label>
                    <input type="text" id="address" name="address" class="form-control" placeholder="address" required value="{{$teacher->address}}">
                </div>

                <div class="form-group mb-3">
                    <label for="qualification">Qualification</label>
                    <input type="text" id="qualification" name="qualification" class="form-control" required value="{{$teacher->qualification}}">
                </div>

                <div class="form-group mb-3">
                    <label for="phone">Phone No</label>
                    <input type="tel" id="phone" name="phone" class="form-control" placeholder="Contact number" required value="{{$teacher->phone_no}}">
                </div>

                <div class="form-group mb-3">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required value="{{$teacher->password}}">
                </div>

                <button type="submit" class="btn btn-primary w-100">Update Form</button>
            </form>
        </div>
    </div>
    <div class="col-6">
        <a href="{{route('teacher.list')}}" class="btn btn-primary">View List</a>
    </div>
</div>
@endsection