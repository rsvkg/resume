@php $accent = $portfolio->primary_color ?: '#2563eb'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Minimal Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { font-family: "{{ $portfolio->font_family ?: 'Inter' }}", sans-serif; color: #0f172a; background: #ffffff; overflow-x: clip; }
    .accent { color: {{ $accent }}; }
    .bg-accent { background: {{ $accent }}; }
    .border-accent { border-color: {{ $accent }} !important; }
    .section-pad { padding: clamp(44px, 6vw, 72px) 0; border-bottom: 1px solid #f1f5f9; overflow-x: clip; overflow-wrap: anywhere; }
    .skill-bar { height: 6px; background: #e2e8f0; border-radius: 99px; overflow: hidden; }
    .skill-fill { height: 100%; background: {{ $accent }}; border-radius: 99px; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
      <a class="navbar-brand fw-bold" href="#top">{{ $portfolio->full_name }}</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#minNav"><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="minNav">
        <ul class="navbar-nav ms-auto gap-3 small fw-semibold">
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#skills">Skills</a></li>
          <li class="nav-item"><a class="nav-link" href="#resume">Experience</a></li>
          @if($portfolio->show_portfolio && $user->projects->isNotEmpty())<li class="nav-item"><a class="nav-link" href="#projects">Projects</a></li>@endif
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          @if($portfolio->resume_pdf)<li class="nav-item"><a class="btn btn-sm text-white bg-accent rounded-pill px-3" href="{{ route('portfolio.resume', $user->username) }}">CV</a></li>@endif
        </ul>
      </div>
    </div>
  </nav>

  <header id="top" class="section-pad">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-8">
          <p class="text-uppercase small fw-bold accent mb-2">{{ $portfolio->headline }}</p>
          <h1 class="display-4 fw-bold mb-3">{{ $portfolio->full_name }}</h1>
          <p class="lead text-secondary mb-4">{{ $portfolio->short_bio }}</p>
          <div class="d-flex flex-wrap gap-2">
            @foreach($user->socialLinks as $social)
              <a href="{{ $social->url }}" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3"><i class="{{ $social->icon_class }} me-1"></i>{{ ucfirst($social->platform) }}</a>
            @endforeach
          </div>
        </div>
        <div class="col-lg-4 text-center">
          <img src="{{ $portfolio->profileImageUrl() }}" class="img-fluid rounded-4 shadow-sm" style="max-height:280px;object-fit:cover;" alt="{{ $portfolio->full_name }}">
        </div>
      </div>
    </div>
  </header>

  <section id="about" class="section-pad bg-light bg-opacity-50">
    <div class="container">
      <h2 class="h4 fw-bold mb-4">About Me</h2>
      <div class="row g-4">
        <div class="col-lg-7">
          <h5 class="fw-semibold">{{ $portfolio->about_title }}</h5>
          <p class="text-muted">{{ $portfolio->about_description }}</p>
        </div>
        <div class="col-lg-5">
          <ul class="list-unstyled small d-grid gap-2">
            @if($portfolio->email)<li><strong>Email:</strong> {{ $portfolio->email }}</li>@endif
            @if($portfolio->phone)<li><strong>Phone:</strong> {{ $portfolio->phone }}</li>@endif
            @if($portfolio->city)<li><strong>Location:</strong> {{ $portfolio->city }}</li>@endif
            @if($portfolio->degree)<li><strong>Degree:</strong> {{ $portfolio->degree }}</li>@endif
            @if($portfolio->website)<li><strong>Website:</strong> {{ $portfolio->website }}</li>@endif
          </ul>
        </div>
      </div>
    </div>
  </section>

  @if($user->skills->isNotEmpty())
  <section id="skills" class="section-pad">
    <div class="container">
      <h2 class="h4 fw-bold mb-4">Skills</h2>
      <div class="row g-4">
        @foreach($user->skills as $skill)
          <div class="col-md-6">
            <div class="d-flex justify-content-between small fw-semibold mb-1">
              <span>{{ $skill->name }}</span><span class="accent">{{ $skill->percentage }}%</span>
            </div>
            <div class="skill-bar"><div class="skill-fill" style="width: {{ $skill->percentage }}%"></div></div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <section id="resume" class="section-pad bg-light bg-opacity-50">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-6">
          <h2 class="h4 fw-bold mb-4">Experience</h2>
          @foreach($user->experiences as $exp)
            <div class="border-start border-2 border-accent ps-3 mb-4">
              <div class="small text-muted">{{ $exp->start_date }} — {{ $exp->is_current ? 'Present' : $exp->end_date }}</div>
              <h5 class="fw-bold mb-1">{{ $exp->role }}</h5>
              <div class="small fw-semibold accent mb-2">{{ $exp->company }}</div>
              <p class="small text-muted mb-0">{{ $exp->description }}</p>
            </div>
          @endforeach
        </div>
        <div class="col-lg-6">
          <h2 class="h4 fw-bold mb-4">Education</h2>
          @foreach($user->educations as $edu)
            <div class="border-start border-2 border-secondary ps-3 mb-4">
              <div class="small text-muted">{{ $edu->start_year }} — {{ $edu->end_year }}</div>
              <h5 class="fw-bold mb-1">{{ $edu->degree }}</h5>
              <div class="small fw-semibold mb-1">{{ $edu->institution }}</div>
              <p class="small text-muted mb-0">{{ $edu->description }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </section>

  @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
  <section id="projects" class="section-pad">
    <div class="container">
      <h2 class="h4 fw-bold mb-4">Selected Projects</h2>
      <div class="row g-4">
        @foreach($user->projects as $project)
          <div class="col-md-4">
            <div class="border rounded-3 overflow-hidden h-100">
              <img src="{{ $project->imageUrl() }}" class="w-100" style="height:190px;object-fit:cover;" alt="{{ $project->title }}">
              <div class="p-3">
                <span class="badge bg-light text-dark border mb-2">{{ ucfirst($project->category) }}</span>
                <h5 class="fw-bold">{{ $project->title }}</h5>
                <p class="small text-muted">{{ $project->short_description }}</p>
                @if($project->project_url)<a href="{{ $project->project_url }}" target="_blank" class="small accent fw-semibold">View Project &rarr;</a>@endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if($portfolio->show_services && $user->services->isNotEmpty())
  <section class="section-pad bg-light bg-opacity-50">
    <div class="container">
      <h2 class="h4 fw-bold mb-4">Services</h2>
      <div class="row g-4">
        @foreach($user->services as $service)
          <div class="col-md-4"><div class="p-4 bg-white border rounded-3 h-100"><i class="bi {{ $service->icon }} fs-3 accent"></i><h5 class="fw-bold mt-3">{{ $service->title }}</h5><p class="small text-muted mb-0">{{ $service->description }}</p></div></div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  <section id="contact" class="section-pad">
    <div class="container">
      <h2 class="h4 fw-bold mb-4">Get in Touch</h2>
      <div class="row g-4">
        <div class="col-lg-4 small text-muted">
          @if($portfolio->address || $portfolio->city)<p><i class="bi bi-geo-alt accent me-2"></i>{{ $portfolio->address ?: $portfolio->city }}</p>@endif
          @if($portfolio->email)<p><i class="bi bi-envelope accent me-2"></i>{{ $portfolio->email }}</p>@endif
          @if($portfolio->phone)<p><i class="bi bi-phone accent me-2"></i>{{ $portfolio->phone }}</p>@endif
        </div>
        <div class="col-lg-8">
          @include('themes.partials.contact-form', ['accent' => $accent])
        </div>
      </div>
    </div>
  </section>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
