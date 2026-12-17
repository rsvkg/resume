<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Forgot Password — PortfolioHub</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600|Poppins:500,600,700" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <style>
    body { font-family: "Open Sans", sans-serif; background: #040b14; min-height: 100vh; display: flex; align-items: center; }
    .auth-card { border-radius: 16px; border: none; box-shadow: 0 20px 50px rgba(0,0,0,.35); }
    .btn-accent { background: #149ddd; color: #fff; border: none; }
    .btn-accent:hover { background: #0f88c2; color: #fff; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card auth-card p-4 p-md-5">
          <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="text-decoration-none text-dark fw-bold fs-4">
              <i class="bi bi-person-badge-fill text-info me-1"></i> PortfolioHub
            </a>
            <p class="text-muted small mt-1 mb-0">Reset your account password</p>
          </div>

          @if(session('status'))
            <div class="alert alert-success small">{{ session('status') }}</div>
          @endif
          @if($errors->any())
            <div class="alert alert-danger small">
              @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
            </div>
          @endif

          <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
              <label class="form-label fw-semibold small">Email Address</label>
              <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>
            <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">Send Password Reset Link</button>
          </form>

          <div class="text-center mt-4 small">
            <a href="{{ route('login') }}" class="text-info fw-semibold">Back to Sign In</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
