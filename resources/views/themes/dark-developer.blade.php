@php $accent = $portfolio->primary_color ?: '#22d3ee'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Dark Developer</title>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { background: #0d1117; color: #c9d1d9; font-family: "{{ $portfolio->font_family ?: 'Inter' }}", sans-serif; overflow-x: clip; }
    .mono { font-family: 'JetBrains Mono', monospace; }
    .accent { color: {{ $accent }}; }
    .dev-card { background: #161b22; border: 1px solid #30363d; border-radius: 10px; }
    .form-control { background: #0d1117; border-color: #30363d; color: #c9d1d9; }
    .form-control:focus { background: #0d1117; color: #fff; border-color: {{ $accent }}; box-shadow: none; }
    .nav-link { color: #8b949e !important; }
    .nav-link:hover { color: {{ $accent }} !important; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <nav class="navbar navbar-expand-lg navbar-dark border-bottom border-secondary border-opacity-25 py-3 sticky-top" style="background:#0d1117;">
    <div class="container">
      <a class="navbar-brand text-white mono fw-bold" href="#"><span class="accent">~/</span>{{ $user->username }}</a>
      <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#devNav" aria-controls="devNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="devNav">
        <div class="navbar-nav ms-auto gap-lg-3 small mono pt-2 pt-lg-0">
          <a class="nav-link" href="#about">about()</a>
          <a class="nav-link" href="#skills">skills[]</a>
          <a class="nav-link" href="#experience">exp</a>
          <a class="nav-link" href="#projects">projects</a>
          <a class="nav-link" href="#contact">contact</a>
        </div>
      </div>
    </div>
  </nav>

  <header class="py-5 border-bottom border-secondary border-opacity-25">
    <div class="container py-4">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <div class="mono small accent mb-2">$ whoami</div>
          <h1 class="display-4 fw-bold text-white mb-2">{{ $portfolio->full_name }}</h1>
          <h4 class="text-secondary mono mb-3">{{ $portfolio->headline }}</h4>
          <p class="lead text-secondary mb-4">{{ $portfolio->short_bio }}</p>
          <div class="d-flex flex-wrap gap-2">
            @foreach($user->socialLinks as $social)
              <a href="{{ $social->url }}" target="_blank" class="btn btn-outline-secondary btn-sm text-light"><i class="{{ $social->icon_class }} me-1"></i>{{ $social->platform }}</a>
            @endforeach
            @if($portfolio->resume_pdf)
              <a href="{{ route('portfolio.resume', $user->username) }}" class="btn btn-sm text-dark fw-semibold" style="background:{{ $accent }}">Download CV</a>
            @endif
          </div>
        </div>
        <div class="col-lg-4 text-center">
          <img src="{{ $portfolio->profileImageUrl() }}" class="rounded-circle border border-2 p-1" style="width:200px;height:200px;object-fit:cover;border-color:{{ $accent }} !important;" alt="{{ $portfolio->full_name }}">
        </div>
      </div>
    </div>
  </header>

  <main class="container py-5 d-grid gap-5">
    <section id="about" class="dev-card p-4">
      <div class="mono small accent mb-2">// about.md</div>
      <h3 class="text-white fw-bold">{{ $portfolio->about_title }}</h3>
      <p class="text-secondary">{{ $portfolio->about_description }}</p>
      <div class="row small mono text-secondary mt-3">
        @if($portfolio->city)<div class="col-md-4"><span class="accent">location:</span> {{ $portfolio->city }}</div>@endif
        @if($portfolio->email)<div class="col-md-4"><span class="accent">email:</span> {{ $portfolio->email }}</div>@endif
        @if($portfolio->degree)<div class="col-md-4"><span class="accent">degree:</span> {{ $portfolio->degree }}</div>@endif
      </div>
    </section>

    @if($user->skills->isNotEmpty())
    <section id="skills">
      <div class="mono small accent mb-2">// tech_stack</div>
      <div class="row g-3">
        @foreach($user->skills as $skill)
          <div class="col-md-4">
            <div class="dev-card p-3">
              <div class="d-flex justify-content-between mono small mb-2">
                <span class="text-white">{{ $skill->name }}</span><span class="accent">{{ $skill->percentage }}%</span>
              </div>
              <div class="progress" style="height:6px;background:#30363d;">
                <div class="progress-bar" style="width:{{ $skill->percentage }}%;background:{{ $accent }};"></div>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
    @endif

    <section id="experience" class="row g-4">
      <div class="col-lg-6">
        <div class="mono small accent mb-2">// experience</div>
        @foreach($user->experiences as $exp)
          <div class="dev-card p-4 mb-3">
            <div class="mono small accent">{{ $exp->start_date }} - {{ $exp->is_current ? 'Present' : $exp->end_date }}</div>
            <h5 class="text-white fw-bold mt-1">{{ $exp->role }} @ {{ $exp->company }}</h5>
            <p class="small text-secondary mb-0">{{ $exp->description }}</p>
          </div>
        @endforeach
      </div>
      <div class="col-lg-6">
        <div class="mono small accent mb-2">// education</div>
        @foreach($user->educations as $edu)
          <div class="dev-card p-4 mb-3">
            <div class="mono small accent">{{ $edu->start_year }} - {{ $edu->end_year }}</div>
            <h5 class="text-white fw-bold mt-1">{{ $edu->degree }}</h5>
            <div class="small text-light mb-1">{{ $edu->institution }}</div>
            <p class="small text-secondary mb-0">{{ $edu->description }}</p>
          </div>
        @endforeach
      </div>
    </section>

    @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
    <section id="projects">
      <div class="mono small accent mb-2">// repositories_&_projects</div>
      <div class="row g-4">
        @foreach($user->projects as $project)
          <div class="col-md-4">
            <div class="dev-card overflow-hidden h-100">
              <img src="{{ $project->imageUrl() }}" class="w-100" style="height:170px;object-fit:cover;" alt="{{ $project->title }}">
              <div class="p-3">
                <h5 class="text-white fw-bold">{{ $project->title }}</h5>
                <p class="small text-secondary">{{ $project->short_description }}</p>
                @if($project->technologies)<div class="mono small accent mb-2">{{ $project->technologies }}</div>@endif
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </section>
    @endif

    <section id="contact" class="dev-card p-4">
      <div class="mono small accent mb-2">// send_message</div>
      @include('themes.partials.contact-form', ['accent' => $accent])
    </section>
  </main>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
