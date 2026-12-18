@php
  $accent = ($portfolio->primary_color && $portfolio->primary_color !== '#149ddd') ? $portfolio->primary_color : '#a45f42';
  $parts = preg_split('/\s+/', trim($portfolio->full_name ?: $user->name), 2);
  $firstName = $parts[0] ?? $user->name;
  $restName = $parts[1] ?? '';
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
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    :root { --exec-accent: {{ $accent }}; }
    * { box-sizing: border-box; }
    html { scroll-behavior: smooth; }
    body { margin: 0; background: #f8f6f0; color: #252820; font-family: "{{ $portfolio->font_family ?: 'DM Sans' }}", "DM Sans", sans-serif; overflow-x: clip; overflow-wrap: anywhere; }
    a { text-decoration: none; color: inherit; }
    .ex-container { max-width: 1120px; margin: auto; padding: 0 24px; }
    .ex-top { border-bottom: 1px solid #dedbd1; position: sticky; top: 0; background: rgba(248, 246, 240, .95); backdrop-filter: blur(8px); z-index: 100; }
    .ex-logo { font: 800 20px Manrope, sans-serif; letter-spacing: -.8px; color: #252820; }
    .ex-logo b { color: var(--exec-accent); }
    .ex-nav-link { font-size: 13px; color: #6f7068 !important; font-weight: 600; }
    .ex-nav-link:hover { color: var(--exec-accent) !important; }
    .ex-hero { padding: clamp(42px, 7vw, 75px) 0; }
    .ex-hero-grid { display: grid; grid-template-columns: 1fr .8fr; gap: 45px; align-items: center; }
    .ex-tag { font-size: 11px; letter-spacing: 1.5px; font-weight: 700; color: var(--exec-accent); text-transform: uppercase; }
    .ex-hero h1 { font: 500 clamp(2.2rem, 5.5vw, 4.3rem)/1.05 Georgia, serif; letter-spacing: -1.5px; margin: 18px 0; color: #252820; }
    .ex-hero h1 em { font-style: italic; color: var(--exec-accent); }
    .ex-hero p.lead-copy { line-height: 1.85; color: #6f7068; max-width: 500px; font-size: 15px; }
    .ex-portrait { width: 100%; max-width: 310px; height: 340px; border-radius: 180px 180px 10px 10px; overflow: hidden; border: 8px solid #fff; box-shadow: 0 15px 45px rgba(93, 89, 66, .12); margin: auto; background: #e8e1d5; }
    .ex-portrait img { width: 100%; height: 100%; object-fit: cover; }
    .ex-btn { display: inline-flex; align-items: center; gap: 6px; padding: 12px 18px; border-radius: 7px; font-weight: 700; font-size: 13px; }
    .ex-btn-fill { background: var(--exec-accent); color: #fff; }
    .ex-btn-fill:hover { opacity: .9; color: #fff; }
    .ex-btn-outline { border: 1px solid #c9c2b5; color: #49483f; }
    .ex-btn-outline:hover { border-color: var(--exec-accent); color: var(--exec-accent); }
    .ex-facts { display: grid; grid-template-columns: repeat(4, 1fr); border-top: 1px solid #dedbd1; border-bottom: 1px solid #dedbd1; padding: 22px 0; margin-top: 38px; gap: 16px; }
    .ex-facts strong { font: 700 26px Georgia, serif; color: var(--exec-accent); display: block; }
    .ex-facts small { font-size: 11px; color: #77766e; }
    .ex-section { padding: clamp(38px, 5vw, 55px) 0; border-bottom: 1px solid #e6e1d7; overflow-x: clip; }
    .ex-section h2 { font: 500 clamp(1.5rem, 3vw, 2rem) Georgia, serif; margin: 0 0 20px; color: #252820; }
    .ex-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 36px; }
    .ex-timeline { border-left: 1px solid #b8a998; padding-left: 20px; }
    .ex-item { margin: 0 0 22px; position: relative; }
    .ex-item:before { content: ""; position: absolute; left: -25px; top: 5px; width: 9px; height: 9px; background: var(--exec-accent); border-radius: 50%; }
    .ex-item h3 { font-size: 15px; font-weight: 700; margin: 0 0 4px; color: #252820; }
    .ex-item small { color: var(--exec-accent); font-size: 11px; font-weight: 700; display: block; margin-bottom: 6px; }
    .ex-item p, .ex-item li { font-size: 13px; line-height: 1.7; color: #6f7068; }
    .ex-skills { display: flex; flex-wrap: wrap; gap: 8px; }
    .ex-skills span { padding: 8px 12px; background: #eee9df; border-radius: 4px; font-size: 12px; font-weight: 600; color: #3d3e34; }
    .ex-projects { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; }
    .ex-project { background: #fff; padding: 14px; border: 1px solid #e7e1d7; border-radius: 6px; }
    .ex-project img { width: 100%; aspect-ratio: 16/10; object-fit: cover; margin-bottom: 12px; border-radius: 4px; }
    .ex-project h3 { font: 700 15px Georgia, serif; margin: 0 0 6px; }
    .ex-project p { font-size: 12px; line-height: 1.6; color: #6f7068; margin: 0 0 8px; }
    .ex-foot { padding: 28px 0; color: #77766e; font-size: 12px; }
    @media (max-width: 991px) { .ex-hero-grid, .ex-grid { grid-template-columns: 1fr; gap: 28px; } .ex-projects { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .ex-container { padding: 0 16px; } .ex-projects { grid-template-columns: 1fr; } .ex-facts { grid-template-columns: repeat(2, 1fr); } .ex-portrait { height: 290px; } }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')

  <header class="ex-top">
    <nav class="navbar navbar-expand-md navbar-light ex-container py-2">
      <a class="ex-logo" href="#top">{{ $firstName }}@if($restName) <b>{{ $restName }}.</b>@endif</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#execEdNav" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="execEdNav">
        <ul class="navbar-nav ms-auto gap-md-3 pt-2 pt-md-0">
          <li class="nav-item"><a class="nav-link ex-nav-link" href="#profile">Profile</a></li>
          @if($user->experiences->isNotEmpty() || $user->educations->isNotEmpty())<li class="nav-item"><a class="nav-link ex-nav-link" href="#career">Career</a></li>@endif
          @if($portfolio->show_portfolio && $user->projects->isNotEmpty())<li class="nav-item"><a class="nav-link ex-nav-link" href="#work">Selected Work</a></li>@endif
          <li class="nav-item"><a class="nav-link ex-nav-link" href="#contact">Contact</a></li>
          @if($user->resume?->show_download_button ?? true)
            <li class="nav-item"><a class="nav-link ex-nav-link" style="color:var(--exec-accent) !important;" href="{{ route('portfolio.resume', $user->username) }}">Download CV</a></li>
          @endif
        </ul>
      </div>
    </nav>
  </header>

  <section id="top" class="ex-container ex-hero">
    <div class="ex-hero-grid">
      <div>
        <div class="ex-tag">{{ $portfolio->headline ?: 'Professional Portfolio' }}@if($portfolio->city) &middot; {{ $portfolio->city }}@endif</div>
        <h1>{{ $portfolio->full_name }}<br><em>{{ $portfolio->about_title ?: ($portfolio->headline ?: 'Portfolio') }}</em></h1>
        @if($portfolio->short_bio)<p class="lead-copy">{{ $portfolio->short_bio }}</p>@endif
        <div class="d-flex flex-wrap gap-2 mt-4">
          @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
            <a class="ex-btn ex-btn-fill" href="#work">View selected work &nearr;</a>
          @endif
          <a class="ex-btn ex-btn-outline" href="#contact">Contact me</a>
          @if($user->resume?->show_download_button ?? true)
            <a class="ex-btn ex-btn-outline" href="{{ route('portfolio.resume', $user->username) }}"><i class="bi bi-download"></i> Resume</a>
          @endif
        </div>
      </div>
      <div>
        <div class="ex-portrait">
          <img src="{{ $portfolio->profileImageUrl() }}" alt="{{ $portfolio->full_name }}">
        </div>
      </div>
    </div>

    @if($portfolio->show_facts && $user->profileStats->isNotEmpty())
      <div class="ex-facts">
        @foreach($user->profileStats as $stat)
          <div><strong>{{ $stat->value }}</strong><small>{{ $stat->label }}</small></div>
        @endforeach
      </div>
    @endif
  </section>

  <section id="profile" class="ex-container ex-section">
    <h2>Professional profile</h2>
    <p style="max-width:780px;color:#5c5d54;line-height:1.9;font-size:15px;">{{ $portfolio->about_description ?: $portfolio->resume_summary }}</p>
    @if($portfolio->show_services && $user->services->isNotEmpty())
      <div class="row g-3 mt-3">
        @foreach($user->services as $service)
          <div class="col-md-4">
            <div class="p-3 bg-white border rounded-2 h-100" style="border-color:#e7e1d7 !important;">
              <h5 class="fw-bold mb-1" style="font-family:Georgia,serif;font-size:16px;"><i class="bi {{ $service->icon ?: 'bi-briefcase' }} me-2" style="color:var(--exec-accent);"></i>{{ $service->title }}</h5>
              <p class="small text-muted mb-0">{{ $service->description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    @endif
  </section>

  @if($user->experiences->isNotEmpty() || $user->educations->isNotEmpty() || $user->skills->isNotEmpty())
  <section id="career" class="ex-container ex-section">
    <div class="ex-grid">
      <div>
        @if($user->experiences->isNotEmpty())
          <h2>Career</h2>
          <div class="ex-timeline">
            @foreach($user->experiences as $exp)
              <div class="ex-item">
                <h3>{{ $exp->role }} &middot; {{ $exp->company }}</h3>
                <small>{{ $exp->start_date }} &mdash; {{ $exp->is_current ? 'Present' : $exp->end_date }}</small>
                @if(count($exp->descriptionLines()) > 0)
                  <ul class="ps-3 mb-1">
                    @foreach($exp->descriptionLines() as $line)<li>{{ $line }}</li>@endforeach
                  </ul>
                @endif
              </div>
            @endforeach
          </div>
        @endif
      </div>
      <div>
        @if($user->educations->isNotEmpty())
          <h2>Education</h2>
          <div class="ex-timeline">
            @foreach($user->educations as $edu)
              <div class="ex-item">
                <h3>{{ $edu->degree }}</h3>
                <small>{{ $edu->start_year }}@if($edu->end_year) &mdash; {{ $edu->end_year }}@endif</small>
                <p class="mb-0">{{ $edu->institution }}</p>
              </div>
            @endforeach
          </div>
        @endif

        @if($user->skills->isNotEmpty())
          <h2 class="mt-4">Expertise</h2>
          <div class="ex-skills">
            @foreach($user->skills as $skill)
              <span>{{ $skill->name }} &middot; {{ $skill->percentage }}%</span>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </section>
  @endif

  @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
  <section id="work" class="ex-container ex-section">
    <h2>Selected projects</h2>
    <div class="ex-projects">
      @foreach($user->projects as $project)
        <div class="ex-project d-flex flex-column justify-content-between">
          <div>
            <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}">
            <h3>{{ $project->title }}</h3>
            <p>{{ $project->short_description }}</p>
          </div>
          <div class="d-flex justify-content-between align-items-center small pt-2 border-top" style="border-color:#eee9df !important;">
            <span style="color:var(--exec-accent);">{{ $project->technologies ?: ucfirst($project->category) }}</span>
            @if($project->project_url || $project->github_url)
              <a href="{{ $project->project_url ?: $project->github_url }}" target="_blank" rel="noopener" style="color:#252820;font-weight:700;">View &nearr;</a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </section>
  @endif

  @if(($portfolio->show_certifications && $user->certifications->isNotEmpty()) || ($portfolio->show_awards && $user->awards->isNotEmpty()))
  <section class="ex-container ex-section">
    <h2>Certifications &amp; awards</h2>
    <div class="ex-timeline">
      @if($portfolio->show_certifications)
        @foreach($user->certifications as $cert)
          <div class="ex-item">
            <h3>{{ $cert->title }}</h3>
            <small>{{ $cert->issuer }}@if($cert->issue_date) &middot; {{ $cert->issue_date }}@endif</small>
          </div>
        @endforeach
      @endif
      @if($portfolio->show_awards)
        @foreach($user->awards as $award)
          <div class="ex-item">
            <h3>{{ $award->title }}</h3>
            <small>{{ $award->issuer }}@if($award->award_date) &middot; {{ $award->award_date }}@endif</small>
            @if($award->description)<p class="mb-0">{{ $award->description }}</p>@endif
          </div>
        @endforeach
      @endif
    </div>
  </section>
  @endif

  <section id="contact" class="ex-container ex-section">
    <h2>Get in touch</h2>
    <div class="row g-4">
      <div class="col-lg-4 small text-muted">
        <p class="fw-bold text-dark mb-1">{{ $portfolio->full_name }}</p>
        @if($portfolio->email)<p class="mb-1"><i class="bi bi-envelope me-1" style="color:var(--exec-accent);"></i>{{ $portfolio->email }}</p>@endif
        @if($portfolio->phone)<p class="mb-1"><i class="bi bi-phone me-1" style="color:var(--exec-accent);"></i>{{ $portfolio->phone }}</p>@endif
        @if($portfolio->city)<p class="mb-3"><i class="bi bi-geo-alt me-1" style="color:var(--exec-accent);"></i>{{ $portfolio->city }}</p>@endif
        <div class="d-flex flex-wrap gap-2">
          @foreach($user->socialLinks as $social)
            <a href="{{ $social->url }}" target="_blank" rel="noopener" class="ex-btn ex-btn-outline py-2 px-3"><i class="{{ $social->icon_class }}"></i></a>
          @endforeach
        </div>
      </div>
      <div class="col-lg-8">
        @include('themes.partials.contact-form', ['accent' => $accent])
      </div>
    </div>
  </section>

  <footer class="ex-container ex-foot d-flex flex-wrap justify-content-between gap-2">
    <span>{{ $portfolio->full_name }} &middot; {{ $portfolio->headline }}</span>
    <span>{{ $portfolio->city }} @if($portfolio->email)&middot; {{ $portfolio->email }}@endif</span>
  </footer>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
