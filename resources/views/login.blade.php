<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign In | EduCore SMS</title>
  <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/login.css') }}">
</head>
<body>

<main class="container-fluid min-vh-100 p-0">
  <div class="row g-0 min-vh-100">
    
    <!-- LEFT SIDE: Updated MaterialM-Style Branding Panel -->
    <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between text-white p-5 brand-panel">
      <div class="shape-ring"></div>
      <div class="shape-dot"></div>
      <div class="shape-pill shape-pill-1"></div>
      <div class="shape-pill shape-pill-2"></div>

      <div class="position-relative z-1 fs-5 fw-semibold text-white-50">
        Student Portal
      </div>

      <div class="position-relative z-1 my-auto mx-auto" style="max-width: 420px;">
        <h2 class="display-5 fw-bold lh-sm mb-3">
          Welcome to<br>EduCore SMS
        </h2>
        <p class="text-white-50 fs-6 mb-4">
          EduCore helps students and faculty manage courses, attendance, and academic records in one organized portal.
        </p>
        <a href="{{route('admin.about')}}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
          Learn More
        </a>
      </div>

      <div class="position-relative z-1 small text-white-50">
        &copy; {{ date('Y') }} Student Management System.
      </div>
    </div>

    <!-- RIGHT SIDE: Login Screen -->
    <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 bg-white">
      <form class="w-100" style="max-width: 360px;" action="{{ route('login.check') }}" method="POST">
        @csrf
        <h1 class="fs-4 fw-semibold mb-4">Sign in</h1>

        @if ($errors->any())
          <div class="alert alert-danger py-2 small" role="alert">
            @foreach ($errors->all() as $error)
              <div>{{ $error }}</div>
            @endforeach
          </div>
        @endif
        
        <div class="mb-3">
          <label for="s-email" class="form-label small fw-medium">Email</label>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control" id="s-email"  autocomplete="username" required>
        </div>
        
        <div class="mb-4">
          <label for="s-pass" class="form-label small fw-medium">Password</label>
          <input type="password" name="password" class="form-control" id="s-pass"  autocomplete="current-password" required>
        </div>
        
        <button class="btn btn-primary w-100 mb-3 py-2 fw-medium" type="submit">
          Continue
        </button>
        
        <p class="small text-body-secondary text-center mb-0">
          No account? <a href="{{ route('students.create') }}" class="text-decoration-none fw-medium">Register as student</a>
        </p>
      </form>
    </div>

  </div>
</main>

</body>
</html>
