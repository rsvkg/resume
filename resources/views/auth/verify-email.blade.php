<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Verify Email — PortfolioHub</title>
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
        <div class="card auth-card p-4 p-md-5 text-center">
          <i class="bi bi-envelope-check text-info fs-1 mb-2"></i>
          <h4 class="fw-bold">Verify Your Email</h4>
          <p class="text-muted small">Please check your inbox for a verification link, or request a new one below.</p>
          @if(session('status') === 'verification-link-sent')
            <div class="alert alert-success small">A fresh verification link has been sent to your email address.</div>
          @endif
          <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-accent w-100 py-2 fw-semibold">Resend Verification Email</button>
          </form>
          <a href="{{ route('dashboard') }}" class="btn btn-link btn-sm mt-3">Go to Dashboard</a>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
