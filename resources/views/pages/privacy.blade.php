@extends('pages.layout')
@section('title', 'Privacy Policy')
@section('description', 'PortfolioHub Privacy Policy detailing how portfolio data, uploaded resumes, and visitor analytics are handled.')
@section('content')
  <h1>Privacy Policy</h1>
  <p>Last updated: {{ date('Y') }}</p>
  <h2>1. Information We Store</h2>
  <p>We store the account and portfolio details you provide so your public portfolio and generated resumes can be rendered as requested. Uploaded private resumes remain protected behind authentication unless you explicitly enable public resume downloads.</p>
  <h2>2. Privacy-Conscious Analytics</h2>
  <p>PortfolioHub tracks aggregate portfolio views and referrers without storing raw visitor IP addresses.</p>
  <h2>3. AI Analysis Consent</h2>
  <p>Resume data is only sent to configured external AI providers when you explicitly grant AI consent in Career Preferences.</p>
  <h2>4. Contact</h2>
  <p>For privacy inquiries or data removal requests, email <a href="mailto:contact@portfoliohub.astrosvia.com">contact@portfoliohub.astrosvia.com</a>.</p>
@endsection
