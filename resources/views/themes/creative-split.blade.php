@php $accent = $portfolio->primary_color ?: '#e11d48'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Creative Split</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { font-family: "{{ $portfolio->font_family ?: 'Poppins' }}", sans-serif; color: #18181b; overflow-x: clip; overflow-wrap: anywhere; }
    .split-left { background: {{ $accent }}; color: #fff; }
    @media (min-width: 992px) { .split-left { min-height: 85vh; } }
    .accent { color: {{ $accent }}; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <div class="container-fluid p-0">
    <div class="row g-0">
      <div class="col-lg-5 split-left p-4 p-lg-5 d-flex flex-column justify-content-between">
        <div class="d-flex justify-content-between align-items-center">
          <span class="fw-bold fs-5">{{ $user->username }}.</span>
          <div class="d-flex gap-2">
            @foreach($user->socialLinks as $social)
              <a href="{{ $social->url }}" target="_blank" class="text-white fs-5"><i class="{{ $social->icon_class }}"></i></a>
            @endforeach
          </div>
        </div>
        <div class="my-5">
          <p class="text-uppercase small fw-semibold opacity-75 mb-2">{{ $portfolio->headline }}</p>
          <h1 class="display-4 fw-bold mb-3">{{ $portfolio->full_name }}</h1>
          <p class="opacity-90">{{ $portfolio->short_bio }}</p>
          @if($portfolio->resume_pdf)
            <a href="{{ route('portfolio.resume', $user->username) }}" class="btn btn-light rounded-pill px-4 mt-3 fw-semibold">Download Resume</a>
          @endif
        </div>
        <div class="small opacity-75">{{ $portfolio->city }} &bull; {{ $portfolio->email }}</div>
      </div>
      <div class="col-lg-7 p-4 p-lg-5 bg-white d-flex align-items-center justify-content-center">
        <div class="text-center">
          <img src="{{ $portfolio->profileImageUrl() }}" class="img-fluid rounded-4 shadow" style="max-height:420px;object-fit:cover;" alt="{{ $portfolio->full_name }}">
        </div>
      </div>
    </div>
  </div>

  <div class="container py-5 d-grid gap-5">
    <section>
      <h2 class="fw-bold mb-3">About &amp; Capabilities</h2>
      <p class="text-muted">{{ $portfolio->about_description }}</p>
      <div class="row g-3 mt-2">
        @foreach($user->skills as $skill)
          <div class="col-md-3 col-6">
            <div class="p-3 border rounded-3">
              <div class="fw-bold">{{ $skill->name }}</div>
              <div class="small accent fw-semibold">{{ $skill->percentage }}%</div>
            </div>
          </div>
        @endforeach
      </div>
    </section>

    <section class="row g-4">
      <div class="col-lg-6">
        <h3 class="fw-bold mb-3">Experience</h3>
        @foreach($user->experiences as $exp)
          <div class="p-4 bg-light rounded-3 mb-3">
            <span class="badge text-white mb-2" style="background:{{ $accent }}">{{ $exp->start_date }} - {{ $exp->is_current ? 'Present' : $exp->end_date }}</span>
            <h5 class="fw-bold">{{ $exp->role }}</h5>
            <div class="small text-muted mb-2">{{ $exp->company }}</div>
            <p class="small mb-0">{{ $exp->description }}</p>
          </div>
        @endforeach
      </div>
      <div class="col-lg-6">
        <h3 class="fw-bold mb-3">Education</h3>
        @foreach($user->educations as $edu)
          <div class="p-4 bg-light rounded-3 mb-3">
            <span class="badge bg-dark mb-2">{{ $edu->start_year }} - {{ $edu->end_year }}</span>
            <h5 class="fw-bold">{{ $edu->degree }}</h5>
            <div class="small text-muted mb-2">{{ $edu->institution }}</div>
            <p class="small mb-0">{{ $edu->description }}</p>
          </div>
        @endforeach
      </div>
    </section>

    @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
    <section>
      <h3 class="fw-bold mb-3">Featured Work</h3>
      <div class="row g-4">
        @foreach($user->projects as $project)
          <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
              <img src="{{ $project->imageUrl() }}" class="card-img-top" style="height:200px;object-fit:cover;" alt="{{ $project->title }}">
              <div class="card-body">
                <h5 class="fw-bold">{{ $project->title }}</h5>
                <p class="small text-muted">{{ $project->short_description }}</p>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
    @endif

    <section class="p-4 bg-light rounded-4">
      <h3 class="fw-bold mb-3">Contact Me</h3>
      @include('themes.partials.contact-form', ['accent' => $accent])
    </section>
  </div>
</body>
</html>
