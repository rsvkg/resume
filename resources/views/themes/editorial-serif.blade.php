@php $accent = $portfolio->primary_color ?: '#b45309'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Editorial Serif</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Source+Sans+3:wght@400;600&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { background: #faf8f5; color: #292524; font-family: "{{ $portfolio->font_family ?: 'Source Sans 3' }}", sans-serif; overflow-x: clip; overflow-wrap: anywhere; }
    h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }
    h1.display-3 { font-size: clamp(2rem, 5vw, 3.75rem); }
    .accent { color: {{ $accent }}; }
    .editorial-rule { border-top: 2px solid #292524; border-bottom: 1px solid #d6d3d1; padding: 14px 0; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <div class="container py-5" style="max-width: 980px;">
    <header class="text-center mb-5">
      <div class="small text-uppercase tracking-wide accent fw-semibold mb-2">{{ $portfolio->headline }}</div>
      <h1 class="display-3 fw-bold mb-3">{{ $portfolio->full_name }}</h1>
      <div class="editorial-rule d-flex justify-content-center flex-wrap gap-4 small text-muted">
        @if($portfolio->city)<span>{{ $portfolio->city }}</span>@endif
        @if($portfolio->email)<span>{{ $portfolio->email }}</span>@endif
        @if($portfolio->phone)<span>{{ $portfolio->phone }}</span>@endif
        @if($portfolio->resume_pdf)<a href="{{ route('portfolio.resume', $user->username) }}" class="accent fw-semibold text-decoration-none">Download CV</a>@endif
      </div>
    </header>

    <section class="row align-items-center g-4 mb-5">
      <div class="col-md-4 text-center">
        <img src="{{ $portfolio->profileImageUrl() }}" class="img-fluid rounded-2 shadow-sm" alt="{{ $portfolio->full_name }}">
      </div>
      <div class="col-md-8">
        <h3 class="mb-3">{{ $portfolio->about_title ?: 'Profile' }}</h3>
        <p class="lead">{{ $portfolio->short_bio }}</p>
        <p class="text-muted">{{ $portfolio->about_description }}</p>
      </div>
    </section>

    <section class="row g-4 g-lg-5 mb-5 pt-4 border-top">
      <div class="col-md-6">
        <h3 class="mb-3">Experience</h3>
        @foreach($user->experiences as $exp)
          <div class="mb-4">
            <h5 class="fw-bold mb-0">{{ $exp->role }}</h5>
            <div class="small accent fst-italic mb-1">{{ $exp->company }} &bull; {{ $exp->start_date }} – {{ $exp->is_current ? 'Present' : $exp->end_date }}</div>
            <p class="small text-muted">{{ $exp->description }}</p>
          </div>
        @endforeach
      </div>
      <div class="col-md-6">
        <h3 class="mb-3">Education</h3>
        @foreach($user->educations as $edu)
          <div class="mb-4">
            <h5 class="fw-bold mb-0">{{ $edu->degree }}</h5>
            <div class="small accent fst-italic mb-1">{{ $edu->institution }} ({{ $edu->start_year }}–{{ $edu->end_year }})</div>
            <p class="small text-muted">{{ $edu->description }}</p>
          </div>
        @endforeach
      </div>
    </section>

    <section class="mb-5 pt-4 border-top">
      <h3 class="mb-3">Skills</h3>
      <div class="row g-2">
        @foreach($user->skills as $skill)
          <div class="col-md-4 small"><strong>{{ $skill->name }}</strong> — <span class="accent">{{ $skill->percentage }}%</span></div>
        @endforeach
      </div>
    </section>

    <section class="pt-4 border-top">
      <h3 class="mb-3">Correspondence</h3>
      @include('themes.partials.contact-form', ['accent' => $accent])
    </section>
  </div>
</body>
</html>
