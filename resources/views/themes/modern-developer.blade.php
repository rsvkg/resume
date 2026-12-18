@php
  $accent = ($portfolio->primary_color && $portfolio->primary_color !== '#149ddd') ? $portfolio->primary_color : '#a6f36b';
  $nameParts = preg_split('/\s+/', trim($portfolio->full_name ?: $user->name));
  $initials = strtoupper(substr($nameParts[0] ?? 'U', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $portfolio->meta_title ?: ($portfolio->full_name . ' — ' . ($portfolio->headline ?: 'Portfolio')) }}</title>
  <meta name="description" content="{{ $portfolio->meta_description ?: $portfolio->short_bio }}">
  <meta property="og:title" content="{{ $portfolio->meta_title ?: ($portfolio->full_name . ' — ' . $portfolio->headline) }}">
  <meta property="og:description" content="{{ $portfolio->meta_description ?: $portfolio->short_bio }}">
  <meta property="og:image" content="{{ $portfolio->ogImageUrl() }}">
  <link href="{{ $portfolio->profileImageUrl() }}" rel="icon">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    :root { --dev-accent: {{ $accent }}; }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { margin: 0; background: #0c151b; color: #e9f1f0; font-family: "{{ $portfolio->font_family ?: 'DM Sans' }}", "DM Sans", sans-serif; overflow-x: clip; overflow-wrap: anywhere; }
    a { text-decoration: none; color: inherit; }
    .dev-container { max-width: 1120px; margin: auto; padding: 0 24px; }
    .dev-top { border-bottom: 1px solid #27353c; position: sticky; top: 0; background: rgba(12, 21, 27, .94); backdrop-filter: blur(10px); z-index: 100; }
    .dev-logo { font: 800 17px Manrope, sans-serif; letter-spacing: -.5px; color: #fff; }
    .dev-logo b { color: var(--dev-accent); }
    .dev-nav-link { color: #a5b5b5 !important; font-size: 12px; font-weight: 600; letter-spacing: .5px; text-transform: uppercase; }
    .dev-nav-link:hover { color: var(--dev-accent) !important; }
    .dev-hero { padding: clamp(44px, 7vw, 78px) 0; background: radial-gradient(circle at 82% 30%, #174c3d66, transparent 36%); }
    .dev-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 44px; align-items: center; }
    .dev-tag { font-size: 11px; letter-spacing: 1.5px; font-weight: 700; color: var(--dev-accent); text-transform: uppercase; }
    .dev-hero h1 { font: 800 clamp(2.15rem, 5.5vw, 4.4rem)/1.05 Manrope, sans-serif; letter-spacing: -2px; margin: 16px 0; color: #fff; }
    .dev-hero h1 span { color: var(--dev-accent); }
    .dev-hero p.lead-copy { color: #aebcbd; line-height: 1.8; max-width: 520px; font-size: 15px; }
    .dev-btn { display: inline-flex; align-items: center; gap: 6px; padding: 12px 18px; border-radius: 8px; font-weight: 700; font-size: 13px; transition: .2s; }
    .dev-btn-primary { background: var(--dev-accent); color: #0c151b; }
    .dev-btn-primary:hover { opacity: .9; color: #0c151b; }
    .dev-btn-outline { border: 1px solid #44585c; color: #fff; }
    .dev-btn-outline:hover { border-color: var(--dev-accent); color: var(--dev-accent); }
    .dev-terminal { border: 1px solid #33434a; background: #111f25; border-radius: 13px; box-shadow: 0 24px 65px rgba(0,0,0,.5); overflow: hidden; }
    .dev-termbar { padding: 12px 15px; background: #1b2b31; color: #91a4a3; font: 11px "Space Mono", monospace; display: flex; justify-content: space-between; align-items: center; }
    .dev-termcontent { padding: 22px; font: 12px/1.95 "Space Mono", monospace; color: var(--dev-accent); }
    .dev-termcontent span { color: #e4eeee; }
    .dev-stats { display: flex; flex-wrap: wrap; gap: 28px; margin-top: 28px; }
    .dev-stats strong { display: block; font: 800 24px Manrope, sans-serif; color: var(--dev-accent); }
    .dev-stats small { font-size: 10px; color: #9baead; text-transform: uppercase; letter-spacing: .8px; }
    .dev-section { padding: clamp(38px, 5vw, 58px) 0; border-top: 1px solid #1b2830; }
    .dev-section h2 { font: 800 clamp(1.5rem, 3vw, 1.95rem) Manrope, sans-serif; margin: 0 0 22px; letter-spacing: -.8px; color: #fff; }
    .dev-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .dev-cards-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; }
    .dev-card { padding: 22px; border: 1px solid #2c3c42; background: #142229; border-radius: 11px; }
    .dev-card h3 { font: 700 16px Manrope, sans-serif; color: #fff; margin: 0 0 8px; }
    .dev-card p, .dev-card li { font-size: 13px; line-height: 1.7; color: #a8b8b6; }
    .dev-pill { display: inline-block; border: 1px solid #47634e; color: var(--dev-accent); border-radius: 30px; padding: 6px 12px; font-size: 12px; margin: 4px; background: rgba(166,243,107,.06); }
    .dev-project-img { width: 100%; aspect-ratio: 16/10; object-fit: cover; border-radius: 8px; margin-bottom: 14px; border: 1px solid #273940; }
    .dev-avatar { width: 76px; height: 76px; border-radius: 50%; object-fit: cover; border: 2px solid var(--dev-accent); }
    .dev-foot { padding: 28px 0; border-top: 1px solid #29383e; color: #91a2a2; font-size: 12px; }
    .form-control { background: #0c151b; border-color: #33434a; color: #e9f1f0; }
    .form-control::placeholder { color: #7e9294; }
    .form-control:focus { background: #0c151b; color: #fff; border-color: var(--dev-accent); box-shadow: none; }
    @media (max-width: 991px) { .dev-grid { grid-template-columns: 1fr; gap: 30px; } .dev-cards { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .dev-container { padding: 0 16px; } .dev-cards, .dev-cards-2 { grid-template-columns: 1fr; } .dev-hero h1 { letter-spacing: -1px; } .dev-stats { gap: 18px; } }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')

  <header class="dev-top">
    <nav class="navbar navbar-expand-md navbar-dark dev-container py-2">
      <a class="dev-logo" href="#top"><b>{{ $initials }}</b> / {{ strtoupper($portfolio->full_name) }}</a>
      <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#modDevNav" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="modDevNav">
        <ul class="navbar-nav ms-auto gap-md-3 pt-2 pt-md-0">
          <li class="nav-item"><a class="nav-link dev-nav-link" href="#about">About</a></li>
          @if($user->skills->isNotEmpty())<li class="nav-item"><a class="nav-link dev-nav-link" href="#skills">Skills</a></li>@endif
          @if($portfolio->show_portfolio && $user->projects->isNotEmpty())<li class="nav-item"><a class="nav-link dev-nav-link" href="#projects">Projects</a></li>@endif
          @if($user->experiences->isNotEmpty() || $user->educations->isNotEmpty())<li class="nav-item"><a class="nav-link dev-nav-link" href="#experience">Experience</a></li>@endif
          <li class="nav-item"><a class="nav-link dev-nav-link" href="#contact">Contact</a></li>
          @if($user->resume?->show_download_button ?? true)
            <li class="nav-item"><a class="nav-link dev-nav-link" style="color:var(--dev-accent) !important;" href="{{ route('portfolio.resume', $user->username) }}">CV &darr;</a></li>
          @endif
        </ul>
      </div>
    </nav>
  </header>

  <section id="top" class="dev-hero">
    <div class="dev-container dev-grid">
      <div>
        <div class="dev-tag">{{ $portfolio->headline ?: 'Software Developer' }}</div>
        <h1>{{ $portfolio->full_name }}<br><span>{{ $portfolio->about_title ?: ($portfolio->headline ?: 'Portfolio') }}</span></h1>
        @if($portfolio->short_bio)<p class="lead-copy">{{ $portfolio->short_bio }}</p>@endif
        <div class="d-flex flex-wrap gap-2 mt-4">
          @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
            <a class="dev-btn dev-btn-primary" href="#projects">Explore my work &nearr;</a>
          @endif
          <a class="dev-btn dev-btn-outline" href="#contact">Let's talk</a>
          @if($user->resume?->show_download_button ?? true)
            <a class="dev-btn dev-btn-outline" href="{{ route('portfolio.resume', $user->username) }}"><i class="bi bi-download"></i> Resume</a>
          @endif
        </div>
        @if($portfolio->show_facts && $user->profileStats->isNotEmpty())
          <div class="dev-stats">
            @foreach($user->profileStats as $stat)
              <div><strong>{{ $stat->value }}</strong><small>{{ $stat->label }}</small></div>
            @endforeach
          </div>
        @endif
      </div>

      <div class="dev-terminal">
        <div class="dev-termbar">
          <span>{{ $user->username }}@portfolio: ~/profile</span>
          <span>bash</span>
        </div>
        <div class="dev-termcontent">
          <span>$ whoami</span><br>{{ $portfolio->full_name }}<br>
          @if($user->skills->isNotEmpty())
            <span>$ expertise --list</span><br>{{ $user->skills->take(6)->pluck('name')->implode(' · ') }}<br>
          @endif
          @if($portfolio->city)
            <span>$ location</span><br>{{ $portfolio->city }}<br>
          @endif
          <span>$ status</span><br>{{ $portfolio->about_subtitle ?: 'Open to impactful opportunities' }}<span>_</span>
        </div>
      </div>
    </div>
  </section>

  <section id="about" class="dev-section">
    <div class="dev-container">
      <div class="dev-card d-flex flex-column flex-md-row align-items-md-center gap-4 mb-4">
        <img src="{{ $portfolio->profileImageUrl() }}" class="dev-avatar" alt="{{ $portfolio->full_name }}">
        <div>
          <h3 class="mb-1">{{ $portfolio->about_title ?: $portfolio->full_name }}</h3>
          <p class="mb-2">{{ $portfolio->about_description ?: $portfolio->resume_summary }}</p>
          <div class="d-flex flex-wrap gap-3 small" style="color:#9baead;">
            @if($portfolio->email)<span><i class="bi bi-envelope me-1" style="color:var(--dev-accent);"></i>{{ $portfolio->email }}</span>@endif
            @if($portfolio->phone)<span><i class="bi bi-phone me-1" style="color:var(--dev-accent);"></i>{{ $portfolio->phone }}</span>@endif
            @if($portfolio->city)<span><i class="bi bi-geo-alt me-1" style="color:var(--dev-accent);"></i>{{ $portfolio->city }}</span>@endif
          </div>
        </div>
      </div>

      @if($portfolio->show_services && $user->services->isNotEmpty())
        <h2>What I bring to the table.</h2>
        <div class="dev-cards">
          @foreach($user->services as $service)
            <div class="dev-card">
              <h3><i class="bi {{ $service->icon ?: 'bi-terminal' }} me-2" style="color:var(--dev-accent);"></i>{{ $service->title }}</h3>
              <p class="mb-0">{{ $service->description }}</p>
            </div>
          @endforeach
        </div>
      @endif
    </div>
  </section>

  @if($user->skills->isNotEmpty())
  <section id="skills" class="dev-section">
    <div class="dev-container">
      <h2>Technical toolkit</h2>
      <div>
        @foreach($user->skills as $skill)
          <span class="dev-pill">{{ $skill->name }} &middot; {{ $skill->percentage }}%</span>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
  <section id="projects" class="dev-section">
    <div class="dev-container">
      <h2>Selected work</h2>
      <div class="dev-cards">
        @foreach($user->projects as $project)
          <div class="dev-card d-flex flex-column justify-content-between">
            <div>
              <img src="{{ $project->imageUrl() }}" class="dev-project-img" alt="{{ $project->title }}">
              <h3>{{ $project->title }}</h3>
              <p>{{ $project->short_description }}</p>
            </div>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top border-secondary border-opacity-25 small">
              <span style="color:var(--dev-accent);">{{ $project->technologies ?: ucfirst($project->category) }}</span>
              @if($project->project_url || $project->github_url)
                <a href="{{ $project->project_url ?: $project->github_url }}" target="_blank" rel="noopener" style="color:#fff;">View &nearr;</a>
              @endif
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if($user->experiences->isNotEmpty() || $user->educations->isNotEmpty())
  <section id="experience" class="dev-section">
    <div class="dev-container">
      <h2>Experience &amp; education</h2>
      <div class="dev-cards-2">
        @foreach($user->experiences as $exp)
          <div class="dev-card">
            <div class="dev-tag mb-2">{{ $exp->start_date }} &mdash; {{ $exp->is_current ? 'Present' : $exp->end_date }}</div>
            <h3>{{ $exp->role }}</h3>
            <p class="mb-2" style="color:#cbd5e1;">{{ $exp->company }}@if($exp->location) &middot; {{ $exp->location }}@endif</p>
            @if(count($exp->descriptionLines()) > 0)
              <ul class="ps-3 mb-2">
                @foreach($exp->descriptionLines() as $line)<li>{{ $line }}</li>@endforeach
              </ul>
            @endif
            @if($exp->skills_used)<p class="mb-0 small" style="color:var(--dev-accent);">{{ $exp->skills_used }}</p>@endif
          </div>
        @endforeach
        @foreach($user->educations as $edu)
          <div class="dev-card">
            <div class="dev-tag mb-2">{{ $edu->start_year }}@if($edu->end_year) &mdash; {{ $edu->end_year }}@endif</div>
            <h3>{{ $edu->degree }}</h3>
            <p class="mb-1" style="color:#cbd5e1;">{{ $edu->institution }}</p>
            @if($edu->description)<p class="mb-0">{{ $edu->description }}</p>@endif
          </div>
        @endforeach
      </div>
    </div>
  </section>
  @endif

  @if(($portfolio->show_certifications && $user->certifications->isNotEmpty()) || ($portfolio->show_awards && $user->awards->isNotEmpty()))
  <section class="dev-section">
    <div class="dev-container">
      <h2>Certifications &amp; awards</h2>
      <div class="dev-cards">
        @if($portfolio->show_certifications)
          @foreach($user->certifications as $cert)
            <div class="dev-card">
              <div class="dev-tag mb-1">Certification @if($cert->issue_date)&middot; {{ $cert->issue_date }}@endif</div>
              <h3>{{ $cert->title }}</h3>
              <p class="mb-0">{{ $cert->issuer }}@if($cert->credential_id) &middot; ID: {{ $cert->credential_id }}@endif</p>
            </div>
          @endforeach
        @endif
        @if($portfolio->show_awards)
          @foreach($user->awards as $award)
            <div class="dev-card">
              <div class="dev-tag mb-1">Award @if($award->award_date)&middot; {{ $award->award_date }}@endif</div>
              <h3>{{ $award->title }}</h3>
              <p class="mb-0">{{ $award->issuer }}</p>
            </div>
          @endforeach
        @endif
      </div>
    </div>
  </section>
  @endif

  <section id="contact" class="dev-section">
    <div class="dev-container">
      <h2>Get in touch</h2>
      <div class="dev-card">
        <div class="row g-4">
          <div class="col-lg-4">
            <p class="mb-2"><strong>{{ $portfolio->full_name }}</strong></p>
            @if($portfolio->email)<p class="mb-1">{{ $portfolio->email }}</p>@endif
            @if($portfolio->phone)<p class="mb-1">{{ $portfolio->phone }}</p>@endif
            @if($portfolio->city)<p class="mb-3">{{ $portfolio->city }}</p>@endif
            <div class="d-flex flex-wrap gap-2">
              @foreach($user->socialLinks as $social)
                <a href="{{ $social->url }}" target="_blank" rel="noopener" class="dev-btn dev-btn-outline py-2 px-3"><i class="{{ $social->icon_class }}"></i></a>
              @endforeach
            </div>
          </div>
          <div class="col-lg-8">
            @include('themes.partials.contact-form', ['accent' => $accent])
          </div>
        </div>
      </div>
    </div>
  </section>

  <footer class="dev-container dev-foot d-flex flex-wrap justify-content-between gap-2">
    <span>{{ strtoupper($portfolio->full_name) }} &middot; {{ $portfolio->headline }}</span>
    <span>{{ $portfolio->city }} @if($portfolio->email)&middot; {{ $portfolio->email }}@endif</span>
  </footer>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
