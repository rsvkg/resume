@extends('layouts.saas-auth')
@section('title', 'Reset Password — PortfolioHub')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
          <a href="{{ route('home') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-2 fw-bold fs-4 brand-font">
            <span class="brand-mark">P</span> PortfolioHub
          </a>
          <p class="text-muted small mt-2 mb-0">Choose a new password</p>
        </div>

        @if($errors->any())
          <div class="alert alert-danger small">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
          @csrf
          <input type="hidden" name="token" value="{{ $token }}">
          <div class="mb-3">
            <label class="form-label fw-semibold small">Email Address</label>
            <input type="email" name="email" value="{{ old('email', request('email')) }}" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">New Password</label>
            <input type="password" name="password" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold small">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-saas w-100 py-2">Reset Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
