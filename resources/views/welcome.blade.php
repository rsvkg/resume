<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ config('app.name') }} — Multi-User Dynamic Portfolio Platform</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Raleway:400,600,700|Poppins:400,500,600,700" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body { font-family: "Open Sans", sans-serif; color: #272829; background: #f8fafc; }
    h1, h2, h3, h4, h5 { font-family: "Raleway", sans-serif; }
    .navbar-brand { font-family: "Poppins", sans-serif; font-weight: 700; color: #040b14 !important; }
    .hero-banner { background: linear-gradient(135deg, #040b14 0%, #173b6c 60%, #149ddd 100%); color: #fff; padding: 90px 0 80px; }
    .btn-accent { background: #149ddd; color: #fff; border: none; }
    .btn-accent:hover { background: #0f88c2; color: #fff; }
    .theme-card, .user-card { border: 1px solid #e2e8f0; border-radius: 12px; transition: transform .2s, box-shadow .2s; background: #fff; }
    .theme-card:hover, .user-card:hover { transform: translateY(-4px); box-shadow: 0 12px 28px rgba(4, 11, 20, .09); }
    .color-dot { width: 14px; height: 14px; border-radius: 50%; display: inline-block; }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
        <i class="bi bi-person-badge-fill text-info"></i> PortfolioHub
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
          <li class="nav-item"><a class="nav-link" href="#themes">Themes ({{ $themes->count() }})</a></li>
          <li class="nav-item"><a class="nav-link" href="#portfolios">Live Portfolios</a></li>
          @auth
            @if(auth()->user()->isAdmin())
              <li class="nav-item"><a class="nav-link fw-semibold" href="{{ route('admin.dashboard') }}">Admin Panel</a></li>
            @endif
            <li class="nav-item"><a class="btn btn-outline-dark btn-sm px-3" href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="nav-item">
              <form method="POST" action="{{ route('logout') }}" class="d-inline">
                @csrf
                <button class="btn btn-link nav-link text-danger" type="submit">Logout</button>
              </form>
            </li>
          @else
            <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
            <li class="nav-item"><a class="btn btn-accent px-4 rounded-pill" href="{{ route('register') }}">Create Portfolio</a></li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>

  <section class="hero-banner">
    <div class="container">
      <div class="row align-items-center g-5">
        <div class="col-lg-7">
          <span class="badge bg-info text-dark mb-3 px-3 py-2 rounded-pill">Multi-User Laravel &amp; MySQL Platform</span>
          <h1 class="display-5 fw-bold mb-3">Build &amp; Publish Your Dynamic Developer Portfolio in Minutes</h1>
          <p class="lead opacity-75 mb-4">
            Start with the classic iPortfolio design or switch across {{ $themes->count() }} responsive themes anytime without losing a single skill, project, or resume entry.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="{{ route('register') }}" class="btn btn-accent btn-lg px-4 rounded-pill">Get Your Public URL</a>
            <a href="{{ route('portfolio.show', 'vikash') }}" class="btn btn-outline-light btn-lg px-4 rounded-pill">View Demo: /vikash</a>
          </div>
        </div>
        <div class="col-lg-5">
          <div class="bg-white text-dark p-4 rounded-4 shadow-lg">
            <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-info me-2"></i>Demo Accounts &amp; Live URLs</h5>
            <div class="list-group list-group-flush small">
              <a href="{{ route('portfolio.show', 'vikash') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span><strong>/vikash</strong> — Vikash Gupta (iPortfolio Classic)</span>
                <span class="badge bg-primary rounded-pill">Live</span>
              </a>
              <a href="{{ route('portfolio.show', 'rahul') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span><strong>/rahul</strong> — Rahul Sharma (Dark Developer)</span>
                <span class="badge bg-dark rounded-pill">Live</span>
              </a>
              <a href="{{ route('portfolio.show', 'amit') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                <span><strong>/amit</strong> — Amit Verma (Modern Bento Card)</span>
                <span class="badge bg-info text-dark rounded-pill">Live</span>
              </a>
            </div>
            <div class="mt-3 text-muted small">
              Demo login password: <code>password</code> &bull; Admin: <code>admin@portfoliohub.test</code>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="themes" class="py-5">
    <div class="container py-3">
      <div class="text-center mb-5">
        <h2 class="fw-bold">8 Switchable Portfolio Themes</h2>
        <p class="text-muted">One database profile, eight distinct layouts. Switch anytime from your dashboard.</p>
      </div>
      <div class="row g-4">
        @foreach($themes as $theme)
          <div class="col-md-6 col-lg-3">
            <div class="theme-card p-4 h-100 d-flex flex-column justify-content-between">
              <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <span class="color-dot" style="background: {{ $theme->accent_color }}"></span>
                  @if($theme->is_premium)
                    <span class="badge bg-warning text-dark">Pro</span>
                  @else
                    <span class="badge bg-light text-dark border">Free</span>
                  @endif
                </div>
                <h5 class="fw-bold mb-2">{{ $theme->name }}</h5>
                <p class="text-muted small mb-0">{{ $theme->description }}</p>
              </div>
              <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center">
                <code class="small text-secondary">{{ $theme->slug }}</code>
                <span class="small text-info fw-semibold">Ready</span>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <section id="portfolios" class="py-5 bg-white border-top">
    <div class="container py-3">
      <div class="text-center mb-5">
        <h2 class="fw-bold">Featured Public Portfolios</h2>
        <p class="text-muted">Each user gets a unique URL slug, custom theme, and private dashboard.</p>
      </div>
      <div class="row g-4">
        @foreach($featuredUsers as $featured)
          <div class="col-md-6 col-lg-4">
            <div class="user-card p-4 h-100">
              <div class="d-flex align-items-center gap-3 mb-3">
                <img src="{{ $featured->portfolio->profileImageUrl() }}" alt="{{ $featured->name }}" class="rounded-circle object-fit-cover" width="56" height="56">
                <div>
                  <h5 class="fw-bold mb-0">{{ $featured->portfolio->full_name }}</h5>
                  <small class="text-muted">{{ $featured->portfolio->headline }}</small>
                </div>
              </div>
              <p class="small text-muted mb-3">{{ \Illuminate\Support\Str::limit($featured->portfolio->short_bio, 110) }}</p>
              <div class="d-flex justify-content-between align-items-center">
                <span class="badge bg-light text-dark border">{{ $featured->selectedTheme?->name ?? 'iPortfolio Classic' }}</span>
                <a href="{{ route('portfolio.show', $featured->username) }}" class="btn btn-sm btn-accent rounded-pill px-3">/{{ $featured->username }}</a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <footer class="py-4 bg-dark text-white-50 text-center small">
    <div class="container">PortfolioHub &mdash; Powered by Laravel &amp; MySQL</div>
  </footer>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
