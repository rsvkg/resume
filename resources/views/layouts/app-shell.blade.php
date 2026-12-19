<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>@yield('title', 'PortfolioHub')</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    :root {
      --green: #126b50;
      --deep: #0c3027;
      --lime: #d6ff78;
      --ink: #14231e;
      --muted: #66766f;
      --paper: #f7f9f5;
      --line: #e4ebe4;
    }
    body {
      font-family: "DM Sans", sans-serif;
      background: var(--paper);
      color: var(--ink);
      overflow-x: clip;
    }
    h1, h2, h3, h4, h5, h6, .manrope { font-family: "Manrope", sans-serif; }
    .app-sidebar {
      width: 270px;
      background: linear-gradient(180deg, #0b2b23 0%, #0c3027 100%);
      min-height: 100vh;
      color: #fff;
      position: fixed;
      top: 0;
      bottom: 0;
      left: 0;
      overflow-y: auto;
      z-index: 100;
      border-right: 1px solid rgba(255,255,255,0.08);
    }
    .app-main {
      margin-left: 270px;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }
    .app-topbar {
      background: rgba(255, 255, 255, 0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--line);
      padding: 14px 28px;
      position: sticky;
      top: 0;
      z-index: 50;
    }
    .app-content { padding: 26px 28px; flex: 1; }
    .app-sidebar .nav-link {
      color: #b7cbc2;
      border-radius: 10px;
      padding: 10px 14px;
      margin-bottom: 4px;
      font-size: 14px;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 10px;
      transition: .18s;
    }
    .app-sidebar .nav-link:hover { color: #fff; background: rgba(255,255,255,0.08); }
    .app-sidebar .nav-link.active {
      color: #0c3027;
      background: var(--lime);
      font-weight: 700;
    }
    .app-sidebar .nav-link.active i { color: #0c3027; }
    .card-box {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: clamp(16px, 2.5vw, 24px);
      box-shadow: 0 6px 24px rgba(12, 48, 39, 0.04);
    }
    .btn-accent {
      background: var(--green);
      color: #fff;
      border: none;
      border-radius: 10px;
      font-weight: 600;
    }
    .btn-accent:hover { background: #0e5640; color: #fff; }
    .btn-lime {
      background: var(--lime);
      color: #0c3027;
      border: none;
      border-radius: 10px;
      font-weight: 700;
    }
    .btn-lime:hover { background: #c5f55b; color: #0c3027; }
    .text-accent { color: var(--green) !important; }
    .brand-mark {
      width: 30px; height: 30px; border-radius: 9px;
      background: var(--lime); color: #0c3027;
      display: inline-grid; place-items: center;
      font-family: "Manrope", sans-serif; font-weight: 800; font-size: 15px;
    }
    @media (max-width: 991px) {
      .app-sidebar { position: static; width: 100%; min-height: auto; bottom: auto; }
      .app-main { margin-left: 0; }
      .app-topbar { padding: 12px 16px; position: static; }
      .app-content { padding: 16px; }
    }
  </style>
  @stack('styles')
</head>
<body>
  <aside class="app-sidebar p-3 d-flex flex-column justify-content-between">
    @yield('sidebar')
  </aside>

  <div class="app-main">
    <header class="app-topbar d-flex flex-wrap justify-content-between align-items-center gap-2">
      @yield('topbar')
    </header>
    <main class="app-content">
      @yield('content')
    </main>
  </div>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
