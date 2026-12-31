<nav class="d-flex flex-column flex-shrink-0 text-bg-dark" style="width: 265px" data-bs-theme="dark">
  <a href="#" class="d-flex align-items-center p-3 text-white text-decoration-none border-bottom border-secondary">
    <i class="bi bi-grid-1x2 me-2 fs-5"></i><span class="fs-5 fw-semibold">Student<b>LMS</b></span>
  </a>
  <div class="p-3 d-flex align-items-center gap-2 border-bottom border-secondary">
    <span class="rounded-circle bg-secondary d-inline-flex align-items-center justify-content-center" style="width:36px;height:36px"><i class="bi bi-person"></i></span>
    <div class="lh-sm small"><strong class="d-block">Admin</strong><span class="text-white-50"><i class="bi bi-circle-fill text-success me-1" style="font-size:.5rem"></i>Online</span></div>
  </div>

  <ul class="nav nav-pills flex-column mb-auto p-2">
    <li class="nav-item small text-uppercase text-white-50 px-2 pt-2 pb-1">Main</li>
    <li><a class="nav-link active" href="{{route('admin.home')}}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>

    {{-- 1. Students Dropdown --}}
    <li>
      <button class="nav-link w-100 text-start d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#menu-students" aria-expanded="true" aria-controls="menu-students">
        <i class="bi bi-people me-2"></i>Students <i class="bi bi-chevron-down ms-auto small"></i>
      </button>
      <div class="collapse show" id="menu-students">
        <ul class="nav flex-column ms-4">
          <li><a class="nav-link py-1" href="{{ route('students.create') }}"><i class="bi bi-circle me-2" style="font-size:.5rem"></i>Student Register</a></li>
          <li><a class="nav-link py-1" href="{{ route('student.list') }}"><i class="bi bi-circle me-2" style="font-size:.5rem"></i>Student List</a></li>
        </ul>
      </div>
    </li>

    {{-- 2. Teachers Dropdown --}}
    <li>
      <button class="nav-link w-100 text-start d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#menu-teachers" aria-expanded="false" aria-controls="menu-teachers">
        <i class="bi bi-person-badge me-2"></i>Teachers <i class="bi bi-chevron-down ms-auto small"></i>
      </button>
      <div class="collapse" id="menu-teachers">
        <ul class="nav flex-column ms-4">
          <li><a class="nav-link py-1" href="{{ route('teachers.create') }}"><i class="bi bi-circle me-2" style="font-size:.5rem"></i>Teacher Register</a></li>
          <li><a class="nav-link py-1" href="{{ route('teacher.list') }}"><i class="bi bi-circle me-2" style="font-size:.5rem"></i>Teacher List</a></li>
        </ul>
      </div>
    </li>

    {{-- 3. Subjects (Courses) Dropdown --}}
    <li>
      <button class="nav-link w-100 text-start d-flex align-items-center" data-bs-toggle="collapse" data-bs-target="#menu-courses" aria-expanded="false" aria-controls="menu-courses">
        <i class="bi bi-book me-2"></i>Subjects <i class="bi bi-chevron-down ms-auto small"></i>
      </button>
      <div class="collapse" id="menu-courses">
        <ul class="nav flex-column ms-4">
          <li><a class="nav-link py-1" href="{{ route('course.create') }}"><i class="bi bi-circle me-2" style="font-size:.5rem"></i>Course Form</a></li>
          <li><a class="nav-link py-1" href="{{ route('course.list') }}"><i class="bi bi-circle me-2" style="font-size:.5rem"></i>Course List</a></li>
        </ul>
      </div>
    </li>

    <li class="nav-item small text-uppercase text-white-50 px-2 pt-3 pb-1">System</li>
    <li><a class="nav-link" href="#"><i class="bi bi-gear me-2"></i>Settings</a></li>
  </ul>

  <div class="p-3 border-top border-secondary small text-white-50">v4.2.0</div>
</nav>
