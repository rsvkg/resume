<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', config('app.name', 'PortfolioHub'))</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <style>
    :root {
      --green: #126b50;
      --deep: #0c3027;
      --lime: #d6ff78;
      --ink: #14231e;
      --muted: #66766f;
      --paper: #f7f9f5;
      --line: #e6ece6;
    }
    body {
      margin: 0;
      background: linear-gradient(135deg, #0b2b23 0%, #104532 60%, #0c3429 100%);
      color: var(--ink);
      font-family: "DM Sans", sans-serif;
      min-height: 100vh;
      overflow-x: clip;
    }
    h1, h2, h3, h4, h5, .brand-font { font-family: "Manrope", sans-serif; }
    .auth-card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 20px;
      box-shadow: 0 28px 80px rgba(4, 24, 18, 0.45);
    }
    .brand-mark {
      width: 36px; height: 36px; border-radius: 11px;
      background: var(--green); color: #fff;
      display: inline-grid; place-items: center;
      font-family: "Manrope", sans-serif; font-weight: 800; font-size: 18px;
    }
    .btn-saas {
      background: var(--green); color: #fff; border: none;
      border-radius: 10px; font-weight: 700; transition: .2s;
    }
    .btn-saas:hover { background: #0e5640; color: #fff; transform: translateY(-1px); }
    .form-control:focus, .form-select:focus {
      border-color: var(--green);
      box-shadow: 0 0 0 0.2rem rgba(18, 107, 80, 0.16);
    }
    .text-saas { color: var(--green) !important; }
  </style>
  @stack('styles')
</head>
<body class="d-flex align-items-center py-4">
  @yield('content')
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
