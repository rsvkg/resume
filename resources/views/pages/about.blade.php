@extends('pages.layout')
@section('title', 'About PortfolioHub')
@section('description', 'Learn about PortfolioHub, our multi-user portfolio platform, A4 resume builder, and AI career intelligence tools.')
@section('content')
  <h1>About PortfolioHub</h1>
  <p>PortfolioHub is a multi-user portfolio, A4 resume builder, and AI career intelligence platform built to help developers, designers, and professionals present their work clearly.</p>
  <h2>What We Offer</h2>
  <ul>
    <li><strong>{{ $themesCount }} Responsive Portfolio Themes:</strong> Switch designs anytime without losing your content.</li>
    <li><strong>Resume Manager &amp; Builder:</strong> Upload existing PDF/DOCX resumes or generate A4 PDF and DOCX resumes across 4 templates.</li>
    <li><strong>Unique Public URLs &amp; QR Codes:</strong> Share your portfolio at <code>/your-username</code> with downloadable QR codes and SEO metadata.</li>
    <li><strong>AI Career Intelligence:</strong> Analyze CVs, estimate ATS compatibility, explore location-based job recommendations, and plan skill roadmaps.</li>
  </ul>
@endsection
