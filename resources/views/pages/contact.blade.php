@extends('pages.layout')
@section('title', 'Contact Us')
@section('description', 'Contact the PortfolioHub support team for questions, account assistance, or business inquiries.')
@section('content')
  <h1>Contact PortfolioHub</h1>
  <p>Have questions about your portfolio, resume builder, subscription plan, or partnership opportunities? Reach out to our team directly.</p>
  <h2>Support &amp; Business Inquiries</h2>
  <ul>
    <li><strong>Email:</strong> <a href="mailto:contact@portfoliohub.astrosvia.com">contact@portfoliohub.astrosvia.com</a></li>
    <li><strong>Website:</strong> <a href="{{ url('/') }}">{{ url('/') }}</a></li>
    <li><strong>Dashboard Support:</strong> Sign in to your <a href="{{ route('login') }}">PortfolioHub account</a> to manage your profile, messages, and settings.</li>
  </ul>
@endsection
