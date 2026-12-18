@extends('layouts.saas-auth')
@section('title', 'Sign In — PortfolioHub')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
          <a href="{{ route('home') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-2 fw-bold fs-4 brand-font">
            <span class="brand-mark">P</span> PortfolioHub
          </a>
          <p class="text-muted small mt-2 mb-0">Sign in to manage your portfolio</p>
        </div>

        @if(session('status'))
          <div class="alert alert-success small">{{ session('status') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger small">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
          @csrf
          <div class="mb-3">
            <label class="form-label fw-semibold small">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-4 d-flex justify-content-between align-items-center">
            <div class="form-check">
              <input type="checkbox" name="remember" class="form-check-input" id="remember">
              <label class="form-check-label small" for="remember">Remember me</label>
            </div>
            <a href="{{ route('password.request') }}" class="small text-saas fw-semibold text-decoration-none">Forgot password?</a>
          </div>
          <button type="submit" class="btn btn-saas w-100 py-2">Sign In</button>
        </form>

        <div class="text-center mt-4 small text-muted">
          Don't have an account? <a href="{{ route('register') }}" class="text-saas fw-bold text-decoration-none">Create portfolio</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
