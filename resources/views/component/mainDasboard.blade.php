@extends('app')

@push('title')
    Admin Dashboard | EduCore SMS
@endpush

@section('content')
<div class="container-fluid px-2 px-md-3">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Admin Dashboard</h1>
            <p class="text-body-secondary mb-0 small">Overview of students, teachers, and courses in EduCore SMS.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('students.create') }}" class="btn btn-primary btn-sm px-3 py-2 fw-medium">
                + Register Student
            </a>
            <a href="{{ route('teachers.create') }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-medium">
                + Add Teacher
            </a>
            <a href="{{ route('course.create') }}" class="btn btn-outline-secondary btn-sm px-3 py-2 fw-medium">
                + Add Course
            </a>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-body-secondary fw-semibold small">Total Students</span>
                            <h2 class="display-6 fw-bold mb-0 mt-1">{{ $studentCount }}</h2>
                        </div>
                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2">Students</span>
                    </div>
                    <a href="{{ route('student.list') }}" class="text-decoration-none small fw-semibold">
                        View all students &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-body-secondary fw-semibold small">Total Teachers</span>
                            <h2 class="display-6 fw-bold mb-0 mt-1">{{ $teacherCount }}</h2>
                        </div>
                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">Faculty</span>
                    </div>
                    <a href="{{ route('teacher.list') }}" class="text-decoration-none small fw-semibold text-success">
                        View all teachers &rarr;
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body d-flex flex-column justify-content-between p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="text-uppercase text-body-secondary fw-semibold small">Total Courses</span>
                            <h2 class="display-6 fw-bold mb-0 mt-1">{{ $courseCount }}</h2>
                        </div>
                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-3 py-2">Subjects</span>
                    </div>
                    <a href="{{ route('course.list') }}" class="text-decoration-none small fw-semibold text-warning-emphasis">
                        View all courses &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Students & Quick Links --}}
    <div class="row g-3">
        <div class="col-12 col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h2 class="h6 fw-bold mb-0">Recent Students</h2>
                    <a href="{{ route('student.list') }}" class="btn btn-sm btn-light">See All</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-body-secondary">
                                <tr>
                                    <th class="ps-4">Reg No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th class="text-end pe-4">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentStudents as $student)
                                    <tr>
                                        <td class="ps-4 fw-medium">{{ $student->reg_no }}</td>
                                        <td>{{ $student->name }}</td>
                                        <td class="text-body-secondary">{{ $student->email }}</td>
                                        <td class="text-body-secondary">{{ $student->phone_no }}</td>
                                        <td class="text-end pe-4">
                                            <a href="{{ route('student.edit', $student->id) }}" class="btn btn-sm btn-outline-primary">
                                                Edit
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-body-secondary py-4">
                                            No students registered yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h2 class="h6 fw-bold mb-0">Quick Management</h2>
                </div>
                <div class="list-group list-group-flush">
                    <a href="{{ route('students.create') }}" class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">Register New Student</div>
                            <small class="text-body-secondary">Create a student profile and login</small>
                        </div>
                        <span class="text-primary fw-bold">&rsaquo;</span>
                    </a>
                    <a href="{{ route('teachers.create') }}" class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">Register New Teacher</div>
                            <small class="text-body-secondary">Add faculty member details</small>
                        </div>
                        <span class="text-primary fw-bold">&rsaquo;</span>
                    </a>
                    <a href="{{ route('course.create') }}" class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">Add New Course</div>
                            <small class="text-body-secondary">Manage subjects and curriculum</small>
                        </div>
                        <span class="text-primary fw-bold">&rsaquo;</span>
                    </a>
                    <a href="{{ route('login') }}" class="list-group-item list-group-item-action py-3 px-4 d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">Student Login Portal</div>
                            <small class="text-body-secondary">Open the student sign-in screen</small>
                        </div>
                        <span class="text-primary fw-bold">&rsaquo;</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
