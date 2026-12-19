<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>@yield('title') — PortfolioHub</title>
<meta name="description" content="@yield('description', 'PortfolioHub — Dynamic multi-user portfolio builder, A4 resume generator, and AI career intelligence.')">
<link rel="canonical" href="{{ url()->current() }}">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--green:#126b50;--deep:#0c3027;--lime:#d6ff78;--ink:#14231e;--muted:#66766f;--paper:#f7f9f5;--line:#e6ece6;--white:#fff}
*{box-sizing:border-box}body{margin:0;background:var(--paper);color:var(--ink);font-family:"DM Sans",sans-serif;line-height:1.7}a{color:var(--green);text-decoration:none}.wrap{width:min(960px,calc(100% - 40px));margin:auto}
header{background:#fff;border-bottom:1px solid var(--line)}nav{height:72px;display:flex;align-items:center;justify-content:space-between;gap:16px}.brand{display:flex;align-items:center;gap:10px;font:800 19px Manrope;color:var(--ink)}.brandmark{width:32px;height:32px;border-radius:10px;background:var(--green);color:#fff;display:grid;place-items:center}.navlinks{display:flex;gap:20px;font-size:14px;font-weight:600;flex-wrap:wrap}.navlinks a{color:var(--muted)}.navlinks a:hover{color:var(--green)}
main{padding:48px 0 64px}.card{background:#fff;border:1px solid var(--line);border-radius:18px;padding:clamp(22px,4vw,40px);box-shadow:0 8px 28px rgba(12,48,39,.05)}h1{font:800 clamp(28px,4vw,40px)/1.15 Manrope;margin:0 0 14px;letter-spacing:-1px}h2{font:700 20px Manrope;margin:28px 0 10px}p,li{color:#3c4d45;font-size:15px}
footer{border-top:1px solid var(--line);padding:28px 0;font-size:13px;color:var(--muted)}.foot{display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}.footlinks{display:flex;gap:18px;flex-wrap:wrap}
</style>
</head>
<body>
<header><div class="wrap"><nav>
  <a class="brand" href="{{ route('home') }}"><span class="brandmark">P</span>PortfolioHub</a>
  <div class="navlinks">
    <a href="{{ route('home') }}">Home</a>
    <a href="{{ route('page.about') }}">About</a>
    <a href="{{ route('page.contact') }}">Contact</a>
    <a href="{{ route('page.terms') }}">Terms</a>
    <a href="{{ route('page.privacy') }}">Privacy</a>
  </div>
</nav></div></header>
<main><div class="wrap"><div class="card">@yield('content')</div></div></main>
<footer><div class="wrap foot">
  <span>© {{ date('Y') }} PortfolioHub · <a href="mailto:contact@portfoliohub.astrosvia.com">contact@portfoliohub.astrosvia.com</a></span>
  <div class="footlinks">
    <a href="{{ route('page.about') }}">About</a>
    <a href="{{ route('page.contact') }}">Contact</a>
    <a href="{{ route('page.terms') }}">Terms</a>
    <a href="{{ route('page.privacy') }}">Privacy</a>
  </div>
</div></footer>
</body>
</html>
