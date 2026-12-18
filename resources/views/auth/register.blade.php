@extends('layouts.saas-auth')
@section('title', 'Create Portfolio — PortfolioHub')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
      <div class="auth-card p-4 p-md-5">
        <div class="text-center mb-4">
          <a href="{{ route('home') }}" class="text-decoration-none text-dark d-inline-flex align-items-center gap-2 fw-bold fs-4 brand-font">
            <span class="brand-mark">P</span> PortfolioHub
          </a>
          <p class="text-muted small mt-2 mb-0">Claim your unique public portfolio URL</p>
        </div>

        @if($errors->any())
          <div class="alert alert-danger small">
            @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
          </div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
          @csrf
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Full Name</label>
              <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Username (Public URL)</label>
              <div class="input-group">
                <span class="input-group-text">/</span>
                <input type="text" name="username" value="{{ old('username') }}" class="form-control" placeholder="johndoe" required>
              </div>
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Professional Headline</label>
              <input type="text" name="headline" value="{{ old('headline') }}" class="form-control" placeholder="e.g. Full Stack Laravel Developer">
            </div>
            <div class="col-12">
              <label class="form-label fw-semibold small">Email Address</label>
              <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label fw-semibold small">Confirm Password</label>
              <input type="password" name="password_confirmation" class="form-control" required>
            </div>
          </div>
          <button type="submit" class="btn btn-saas w-100 py-2 mt-4">Create My Portfolio ↗</button>
        </form>

        <div class="text-center mt-4 small text-muted">
          Already registered? <a href="{{ route('login') }}" class="text-saas fw-bold text-decoration-none">Sign in</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
