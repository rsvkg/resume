@php $accent = $portfolio->primary_color ?: '#0f766e'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Executive Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@700&family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { background: #f8fafc; font-family: "{{ $portfolio->font_family ?: 'Open Sans' }}", sans-serif; color: #1e293b; overflow-x: clip; overflow-wrap: anywhere; }
    .exec-header { background: #0f172a; color: #fff; border-bottom: 4px solid {{ $accent }}; }
    .exec-title { font-family: 'Merriweather', serif; }
    .accent { color: {{ $accent }}; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <header class="exec-header py-5">
    <div class="container">
      <div class="d-flex flex-column flex-md-row align-items-center gap-4">
        <img src="{{ $portfolio->profileImageUrl() }}" class="rounded-3 border border-2 border-light" width="110" height="110" style="object-fit:cover;" alt="{{ $portfolio->full_name }}">
        <div>
          <h1 class="exec-title fw-bold mb-1">{{ $portfolio->full_name }}</h1>
          <p class="lead mb-2" style="color: {{ $accent }}">{{ $portfolio->headline }}</p>
          <div class="small text-white-50 d-flex flex-wrap gap-3">
            @if($portfolio->city)<span><i class="bi bi-geo-alt me-1"></i>{{ $portfolio->city }}</span>@endif
            @if($portfolio->email)<span><i class="bi bi-envelope me-1"></i>{{ $portfolio->email }}</span>@endif
            @if($portfolio->phone)<span><i class="bi bi-phone me-1"></i>{{ $portfolio->phone }}</span>@endif
          </div>
        </div>
      </div>
    </div>
  </header>

  <main class="container py-5">
    <div class="bg-white p-4 p-md-5 shadow-sm rounded-2">
      <section class="mb-5">
        <h4 class="exec-title border-bottom pb-2 mb-3">Executive Summary</h4>
        <p class="text-muted">{{ $portfolio->short_bio }}</p>
        <p class="text-muted mb-0">{{ $portfolio->about_description }}</p>
      </section>

      <section class="mb-5">
        <h4 class="exec-title border-bottom pb-2 mb-3">Core Competencies</h4>
        <div class="row g-3">
          @foreach($user->skills as $skill)
            <div class="col-md-4 small">
              <div class="d-flex justify-content-between fw-semibold mb-1"><span>{{ $skill->name }}</span><span>{{ $skill->percentage }}%</span></div>
              <div class="progress" style="height:5px;"><div class="progress-bar" style="width:{{ $skill->percentage }}%;background:{{ $accent }}"></div></div>
            </div>
          @endforeach
        </div>
      </section>

      <section class="mb-5">
        <h4 class="exec-title border-bottom pb-2 mb-3">Professional Experience</h4>
        @foreach($user->experiences as $exp)
          <div class="mb-4">
            <div class="d-flex justify-content-between flex-wrap">
              <h5 class="fw-bold mb-0">{{ $exp->role }} — <span class="accent">{{ $exp->company }}</span></h5>
              <span class="small text-muted">{{ $exp->start_date }} – {{ $exp->is_current ? 'Present' : $exp->end_date }}</span>
            </div>
            <p class="small text-muted mt-2 mb-0">{{ $exp->description }}</p>
          </div>
        @endforeach
      </section>

      <section class="mb-5">
        <h4 class="exec-title border-bottom pb-2 mb-3">Education &amp; Credentials</h4>
        @foreach($user->educations as $edu)
          <div class="mb-3">
            <strong>{{ $edu->degree }}</strong> &bull; {{ $edu->institution }} <span class="text-muted small">({{ $edu->start_year }}–{{ $edu->end_year }})</span>
          </div>
        @endforeach
        @foreach($user->certifications as $cert)
          <div class="mb-2 small"><i class="bi bi-award accent me-1"></i> <strong>{{ $cert->title }}</strong> — {{ $cert->issuer }} ({{ $cert->issue_date }})</div>
        @endforeach
      </section>

      <section>
        <h4 class="exec-title border-bottom pb-2 mb-3">Direct Contact</h4>
        @include('themes.partials.contact-form', ['accent' => $accent])
      </section>
    </div>
  </main>
</body>
</html>
