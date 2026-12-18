@extends('layouts.saas-auth')
@section('title', 'Forgot Password — PortfolioHub')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
          <a href="{{ route('home') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-2 fw-bold fs-4 brand-font">
            <span class="brand-mark">P</span> PortfolioHub
          </a>
          <p class="text-muted small mt-2 mb-0">Reset your account password</p>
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
          <button type="submit" class="btn btn-saas w-100 py-2">Send Password Reset Link</button>
        </form>

        <div class="text-center mt-4 small">
          <a href="{{ route('login') }}" class="text-saas fw-bold text-decoration-none">Back to Sign In</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
