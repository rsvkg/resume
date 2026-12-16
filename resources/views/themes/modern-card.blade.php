@php $accent = $portfolio->primary_color ?: '#6366f1'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Modern Bento</title>
  <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { background: #f1f5f9; font-family: "{{ $portfolio->font_family ?: 'Open Sans' }}", sans-serif; color: #1e293b; overflow-x: clip; overflow-wrap: anywhere; }
    .bento { background: #fff; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 20px rgba(15,23,42,.04); }
    .accent { color: {{ $accent }}; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <div class="container py-5">
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="bento p-4 text-center h-100">
          <img src="{{ $portfolio->profileImageUrl() }}" class="rounded-circle mb-3" width="120" height="120" style="object-fit:cover;" alt="{{ $portfolio->full_name }}">
          <h3 class="fw-bold mb-1">{{ $portfolio->full_name }}</h3>
          <p class="accent fw-semibold small mb-3">{{ $portfolio->headline }}</p>
          <p class="small text-muted">{{ $portfolio->short_bio }}</p>
          <div class="d-flex justify-content-center gap-2 my-3">
            @foreach($user->socialLinks as $social)
              <a href="{{ $social->url }}" target="_blank" class="btn btn-light btn-sm rounded-circle"><i class="{{ $social->icon_class }}"></i></a>
            @endforeach
          </div>
          @if($portfolio->resume_pdf)
            <a href="{{ route('portfolio.resume', $user->username) }}" class="btn btn-sm text-white rounded-pill px-4" style="background:{{ $accent }}">Download CV</a>
          @endif
        </div>
      </div>

      <div class="col-lg-8">
        <div class="bento p-4 mb-4">
          <h5 class="fw-bold mb-2">About</h5>
          <p class="text-muted small mb-2">{{ $portfolio->about_description }}</p>
          <div class="d-flex flex-wrap gap-3 small text-muted">
            @if($portfolio->city)<span><i class="bi bi-geo-alt accent"></i> {{ $portfolio->city }}</span>@endif
            @if($portfolio->email)<span><i class="bi bi-envelope accent"></i> {{ $portfolio->email }}</span>@endif
            @if($portfolio->phone)<span><i class="bi bi-phone accent"></i> {{ $portfolio->phone }}</span>@endif
          </div>
        </div>

        <div class="bento p-4">
          <h5 class="fw-bold mb-3">Skills</h5>
          <div class="d-flex flex-wrap gap-2">
            @foreach($user->skills as $skill)
              <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">{{ $skill->name }} &bull; <span class="accent">{{ $skill->percentage }}%</span></span>
            @endforeach
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="bento p-4 h-100">
          <h5 class="fw-bold mb-3">Experience</h5>
          @foreach($user->experiences as $exp)
            <div class="mb-3 pb-3 border-bottom">
              <div class="fw-bold">{{ $exp->role }}</div>
              <div class="small accent">{{ $exp->company }} ({{ $exp->start_date }} - {{ $exp->is_current ? 'Present' : $exp->end_date }})</div>
              <p class="small text-muted mb-0 mt-1">{{ $exp->description }}</p>
            </div>
          @endforeach
        </div>
      </div>

      <div class="col-lg-6">
        <div class="bento p-4 h-100">
          <h5 class="fw-bold mb-3">Education</h5>
          @foreach($user->educations as $edu)
            <div class="mb-3 pb-3 border-bottom">
              <div class="fw-bold">{{ $edu->degree }}</div>
              <div class="small accent">{{ $edu->institution }} ({{ $edu->start_year }} - {{ $edu->end_year }})</div>
              <p class="small text-muted mb-0 mt-1">{{ $edu->description }}</p>
            </div>
          @endforeach
        </div>
      </div>

      @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
      <div class="col-12">
        <div class="bento p-4">
          <h5 class="fw-bold mb-3">Projects</h5>
          <div class="row g-3">
            @foreach($user->projects as $project)
              <div class="col-md-4">
                <div class="border rounded-4 overflow-hidden h-100">
                  <img src="{{ $project->imageUrl() }}" class="w-100" style="height:160px;object-fit:cover;" alt="{{ $project->title }}">
                  <div class="p-3">
                    <h6 class="fw-bold">{{ $project->title }}</h6>
                    <p class="small text-muted mb-0">{{ $project->short_description }}</p>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      <div class="col-12">
        <div class="bento p-4">
          <h5 class="fw-bold mb-3">Send a Message</h5>
          @include('themes.partials.contact-form', ['accent' => $accent])
        </div>
      </div>
    </div>
  </div>
</body>
</html>
