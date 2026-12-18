@extends('layouts.saas-auth')
@section('title', 'Verify Email — PortfolioHub')
@section('content')
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5 col-lg-4">
      <div class="auth-card p-4 p-md-5 text-center">
        <i class="bi bi-envelope-check text-saas fs-1 mb-2"></i>
        <h4 class="fw-bold">Verify Your Email</h4>
        <p class="text-muted small">Please check your inbox for a verification link, or request a new one below.</p>
        @if(session('status') === 'verification-link-sent')
          <div class="alert alert-success small">A fresh verification link has been sent to your email address.</div>
        @endif
        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="btn btn-saas w-100 py-2">Resend Verification Email</button>
        </form>
        <a href="{{ route('dashboard') }}" class="btn btn-link btn-sm mt-3 text-saas">Go to Dashboard</a>
      </div>
    </div>
  </div>
</div>
@endsection
