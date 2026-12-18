<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ config('app.name', 'PortfolioHub') }} — Your work. Your story. Your portfolio.</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--ink:#17211d;--muted:#66736d;--green:#176b50;--lime:#c9f36b;--cream:#f7f8f3;--line:#e5e9e2;--white:#fff;--shadow:0 22px 70px rgba(25,54,42,.10)}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--cream);color:var(--ink);font-family:"DM Sans",sans-serif;overflow-x:clip}a{text-decoration:none;color:inherit}button{font:inherit;cursor:pointer}.wrap{width:min(1180px,calc(100% - 44px));margin:auto}
nav{height:82px;display:flex;align-items:center;justify-content:space-between}.brand{display:flex;align-items:center;gap:10px;font:800 21px Manrope,sans-serif;letter-spacing:-.8px}.brand-mark{width:34px;height:34px;border-radius:11px;background:var(--green);color:white;display:grid;place-items:center;font-weight:800;font-size:18px}.navlinks{display:flex;gap:32px;color:#52615a;font-size:14px;font-weight:600}.navright{display:flex;align-items:center;gap:22px;font-size:14px;font-weight:700}.btn{display:inline-flex;align-items:center;justify-content:center;border:0;border-radius:10px;padding:13px 19px;font-weight:700;font-size:14px;transition:.2s}.btn-dark{background:var(--green);color:white;box-shadow:0 7px 18px #176b5026}.btn-dark:hover{background:#10563f;transform:translateY(-2px)}.btn-light{background:white;border:1px solid var(--line);color:var(--ink)}.btn-lime{background:var(--lime);color:#17211d}.hero{padding:75px 0 88px;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center}.eyebrow{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #dce7d7;background:#f0f6e9;border-radius:30px;color:var(--green);font-size:12px;font-weight:700;letter-spacing:.3px}.dot{width:7px;height:7px;background:#71ad4e;border-radius:50%}h1,h2,h3,p{margin-top:0}h1{font:800 clamp(44px,5.2vw,68px)/1.06 Manrope,sans-serif;letter-spacing:-3.5px;margin:22px 0}.hero h1 span{color:var(--green)}.hero-copy{font-size:17px;line-height:1.75;color:var(--muted);max-width:510px}.hero-actions{display:flex;gap:12px;margin:28px 0 22px;flex-wrap:wrap}.trust{display:flex;align-items:center;gap:12px;color:#6b7771;font-size:12px;flex-wrap:wrap}.avatars{display:flex}.avatars i{width:25px;height:25px;border-radius:50%;border:2px solid var(--cream);margin-left:-6px;background:linear-gradient(135deg,#d5a18c,#5b756c)}.avatars i:first-child{margin:0;background:linear-gradient(135deg,#f1c5a5,#a35f49)}.avatars i:nth-child(2){background:linear-gradient(135deg,#d8b6ed,#655b8c)}.avatars i:nth-child(3){background:linear-gradient(135deg,#e8d28c,#567b65)}.hero-visual{position:relative;min-height:490px}.orb{position:absolute;width:370px;height:370px;border-radius:50%;background:#e8f0df;right:45px;top:42px}.browser{position:absolute;top:58px;left:12px;width:min(100%,510px);background:white;border:1px solid #e8ece6;border-radius:17px;box-shadow:var(--shadow);overflow:hidden;transform:rotate(-2deg)}.browser-top{height:39px;border-bottom:1px solid #edf0eb;display:flex;align-items:center;padding:0 14px;gap:6px}.browser-top b{width:7px;height:7px;border-radius:50%;background:#d8ded8}.browser-top span{margin:auto;font-size:9px;color:#a1aaa4}.preview{padding:24px 25px 26px;background:#fbfcfa}.mini-nav{display:flex;justify-content:space-between;align-items:center;font-size:9px;color:#69756e}.mini-logo{font:800 11px Manrope}.mini-hero{display:grid;grid-template-columns:1fr 120px;gap:12px;align-items:center;padding:31px 0 22px}.mini-tag{font-size:7px;letter-spacing:1px;color:#57906d;font-weight:700}.mini-title{font:800 27px/1.1 Manrope;letter-spacing:-1.2px;margin:9px 0}.mini-title em{color:#32815d;font-style:normal}.mini-desc{font-size:8px;color:#7a857e;line-height:1.6}.portrait{width:115px;height:145px;border-radius:60px 60px 13px 13px;background:linear-gradient(145deg,#c4d5c7,#7c9c86);position:relative;overflow:hidden}.portrait:before{content:"";position:absolute;width:58px;height:66px;border-radius:50% 50% 44% 44%;background:#bd896b;left:29px;top:25px}.portrait:after{content:"";position:absolute;width:88px;height:80px;border-radius:50% 50% 0 0;background:#253c34;left:14px;bottom:-26px}.mini-stats{display:flex;gap:20px;border-top:1px solid #e9eee8;padding-top:15px}.mini-stats strong{display:block;font:800 14px Manrope}.mini-stats small{font-size:7px;color:#8a958e}.float-card{position:absolute;right:-5px;bottom:35px;background:white;border:1px solid #e9eee8;border-radius:13px;padding:15px 17px;box-shadow:0 15px 35px #1b34251c;width:185px}.float-card small{font-size:9px;color:#7b8880}.float-card strong{display:block;font:800 20px Manrope;margin:4px 0}.float-card span{font-size:9px;color:#39835f}.spark{position:absolute;left:-5px;bottom:77px;background:var(--lime);width:54px;height:54px;border-radius:17px;display:grid;place-items:center;font-size:25px;transform:rotate(-12deg);box-shadow:0 12px 24px #8fae5a40}
section{padding:78px 0}.section-head{text-align:center;max-width:650px;margin:0 auto 42px}.kicker{color:var(--green);font-size:11px;font-weight:800;letter-spacing:1.5px;text-transform:uppercase}.section-head h2{font:800 clamp(30px,4vw,43px)/1.15 Manrope;letter-spacing:-1.8px;margin:12px 0}.section-head p{color:var(--muted);line-height:1.7;font-size:15px}.features{display:grid;grid-template-columns:repeat(3,1fr);gap:17px}.feature{background:white;border:1px solid var(--line);border-radius:15px;padding:25px;min-height:190px}.feature-icon{width:42px;height:42px;border-radius:12px;background:#edf5e9;color:var(--green);display:grid;place-items:center;font-size:20px;margin-bottom:19px}.feature h3{font:700 17px Manrope;margin-bottom:9px}.feature p{color:var(--muted);font-size:13px;line-height:1.65;margin:0}.themes-section{background:#eef2e9}.theme-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}.theme{background:white;border:1px solid #e1e7de;border-radius:13px;padding:10px;transition:.2s}.theme:hover{transform:translateY(-5px);box-shadow:var(--shadow)}.theme-art{height:185px;border-radius:8px;overflow:hidden;padding:14px;position:relative}.theme-art:before{content:"";display:block;width:34px;height:34px;border-radius:50%;background:#d8c0a6;margin:12px auto 10px}.theme-art:after{content:"";display:block;height:5px;width:70%;margin:8px auto;background:#b6c8bb;border-radius:5px;box-shadow:0 12px 0 #d8e0d8,0 24px 0 #e5ebe4}.theme-art.a{background:#e7eee5}.theme-art.b{background:#222d38}.theme-art.b:before{background:#e3bca2}.theme-art.b:after{background:#c7d7df;box-shadow:0 12px 0 #637583,0 24px 0 #637583}.theme-art.c{background:#f1e9df}.theme-art.c:before{width:55px;height:55px;border-radius:10px;background:#c88e69}.theme-art.d{background:#e9e6f2}.theme-art.d:before{background:#9e8db8}.theme-art .art-lines{position:absolute;left:17px;right:17px;bottom:16px;height:38px;border-top:1px solid #ffffff88}.theme-info{display:flex;justify-content:space-between;align-items:center;padding:12px 4px 4px;font-size:12px;font-weight:700;gap:8px}.theme-info small{font-size:10px;color:#7d8982;font-weight:500}.live-demos{display:flex;flex-wrap:wrap;justify-content:center;gap:10px;margin-top:28px}.demo-pill{display:inline-flex;align-items:center;gap:8px;background:white;border:1px solid #dce3d8;padding:9px 14px;border-radius:99px;font-size:12px;font-weight:700;transition:.2s}.demo-pill:hover{border-color:var(--green);color:var(--green)}.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:30px}.step{position:relative;padding:12px 12px 10px}.step-no{font:800 42px Manrope;color:#c5d4c5;letter-spacing:-2px}.step h3{font:700 18px Manrope;margin:10px 0}.step p{font-size:13px;line-height:1.7;color:var(--muted)}.cta{background:var(--green);border-radius:20px;padding:55px 60px;color:white;display:flex;justify-content:space-between;align-items:center;gap:30px}.cta h2{font:800 36px/1.15 Manrope;letter-spacing:-1.4px;margin:10px 0}.cta p{color:#d0e0d7;font-size:14px;margin:0}.cta .kicker{color:var(--lime)}footer{padding:35px 0;color:#718078;font-size:12px}.footer-row{display:flex;justify-content:space-between;align-items:center;border-top:1px solid var(--line);padding-top:25px}.footer-links{display:flex;gap:20px}.logout-btn{background:none;border:0;padding:0;color:#b91c1c;font-weight:700;font-size:14px}
@media(max-width:850px){.navlinks{display:none}.hero{grid-template-columns:1fr;gap:15px;padding:55px 0}.hero-visual{min-height:440px;width:min(100%,560px);margin:auto}.features{grid-template-columns:repeat(2,1fr)}.theme-grid{grid-template-columns:repeat(2,1fr)}.cta{padding:40px;flex-direction:column;align-items:flex-start}.steps{gap:12px}}
@media(max-width:560px){.wrap{width:min(100% - 30px,1180px)}nav{height:70px}.navright>a:first-child{display:none}.navright{gap:10px}.navright .btn{padding:11px 13px}.brand{font-size:19px}.hero{padding:43px 0 55px}.hero h1{letter-spacing:-2.3px}.hero-copy{font-size:15px}.hero-actions{flex-wrap:wrap}.hero-actions .btn{flex:1}.hero-visual{min-height:365px}.orb{width:280px;height:280px;right:5px;top:40px}.browser{top:45px;left:0;width:100%}.preview{padding:17px}.mini-hero{grid-template-columns:1fr 90px;padding:22px 0 16px}.mini-title{font-size:21px}.portrait{width:86px;height:115px}.portrait:before{left:21px;width:45px;height:52px}.portrait:after{left:8px;width:70px}.float-card{right:-2px;bottom:4px;width:150px;padding:11px}.spark{left:0;bottom:40px;width:43px;height:43px}.features{grid-template-columns:1fr}.feature{min-height:auto}.theme-grid{gap:10px}.theme-art{height:145px}.steps{grid-template-columns:1fr;gap:10px}.step{padding:4px 0}.cta{padding:30px 24px}.cta h2{font-size:29px}.footer-row{align-items:flex-start;gap:18px;flex-direction:column}.footer-links{flex-wrap:wrap}}
</style>
</head>
<body>
<header class="wrap">
<nav>
<a class="brand" href="{{ route('home') }}"><span class="brand-mark">P</span> PortfolioHub</a>
<div class="navlinks"><a href="#features">Features</a><a href="#themes">Templates ({{ $themes->count() }})</a><a href="#how">How it works</a><a href="#pricing">Get started</a></div>
<div class="navright">
@auth
  @if(auth()->user()->isAdmin())
    <a href="{{ route('admin.dashboard') }}">Admin</a>
  @endif
  <a class="btn btn-dark" href="{{ route('dashboard') }}">Dashboard ↗</a>
  <form method="POST" action="{{ route('logout') }}" style="display:inline">
    @csrf
    <button type="submit" class="logout-btn">Logout</button>
  </form>
@else
  <a href="{{ route('login') }}">Log in</a>
  <a class="btn btn-dark" href="{{ route('register') }}">Create portfolio ↗</a>
@endauth
</div>
</nav>
</header>
<main>
<div class="wrap hero">
<div>
<div class="eyebrow"><span class="dot"></span> YOUR CAREER, BEAUTIFULLY PRESENTED</div>
<h1>Your work.<br>Your story.<br><span>Your portfolio.</span></h1>
<p class="hero-copy">Build a professional portfolio and resume that opens doors. Choose a design, add your story, and share one link with the world.</p>
<div class="hero-actions">
  <a class="btn btn-dark" href="{{ route('register') }}">Build my portfolio&nbsp; ↗</a>
  <a class="btn btn-light" href="#themes">Explore templates&nbsp; →</a>
</div>
<div class="trust"><div class="avatars"><i></i><i></i><i></i></div><span>Made for creators, developers &amp; professionals &bull; Live demo: <a href="{{ route('portfolio.show', 'vikash') }}" style="color:var(--green);font-weight:700">/vikash</a></span></div>
</div>
<div class="hero-visual">
<div class="orb"></div>
<div class="browser"><div class="browser-top"><b></b><b></b><b></b><span>portfoliohub.astrosvia.com/vikash</span></div>
<div class="preview"><div class="mini-nav"><span class="mini-logo">JORDAN LEE</span><span>ABOUT&nbsp;&nbsp; WORK&nbsp;&nbsp; CONTACT</span></div>
<div class="mini-hero"><div><div class="mini-tag">DESIGNER &amp; CREATIVE THINKER</div><div class="mini-title">Hey, I'm<br><em>Jordan Lee.</em></div><div class="mini-desc">I create thoughtful digital experiences that make life simpler.</div></div><div class="portrait"></div></div>
<div class="mini-stats"><div><strong>6+</strong><small>YEARS EXPERIENCE</small></div><div><strong>42</strong><small>PROJECTS</small></div><div><strong>18</strong><small>HAPPY CLIENTS</small></div></div></div></div>
<div class="spark">✳</div><div class="float-card"><small>Portfolio performance</small><strong>1,284 views</strong><span>↗ 24% this month</span></div>
</div>
</div>
<section id="features"><div class="wrap"><div class="section-head"><div class="kicker">Everything in one place</div><h2>A stronger presence.<br>A simpler way to build it.</h2><p>All the tools you need to showcase your work, tell your story and move your career forward.</p></div>
<div class="features">
<div class="feature"><div class="feature-icon">✦</div><h3>Beautiful portfolio themes</h3><p>Choose from {{ $themes->count() }} professionally designed layouts that make your work stand out on every screen.</p></div>
<div class="feature"><div class="feature-icon">▤</div><h3>Resume builder</h3><p>Create polished, recruiter-friendly resumes and export them as PDF or DOCX.</p></div>
<div class="feature"><div class="feature-icon">↗</div><h3>Your own public link</h3><p>Publish your portfolio with a memorable URL and downloadable QR code.</p></div>
<div class="feature"><div class="feature-icon">▥</div><h3>Simple personal dashboard</h3><p>Update your profile, skills, experience, projects and portfolio content in one place.</p></div>
<div class="feature"><div class="feature-icon">◉</div><h3>Visitor insights</h3><p>Understand how people discover your portfolio with clear, privacy-conscious analytics.</p></div>
<div class="feature"><div class="feature-icon">⌁</div><h3>Messages &amp; enquiries</h3><p>Receive messages from potential clients and employers directly in your inbox.</p></div>
</div></div></section>
<section class="themes-section" id="themes"><div class="wrap"><div class="section-head"><div class="kicker">Find your style</div><h2>One platform. Many ways to stand out.</h2><p>Pick a look that reflects your personality and the work you want to be known for.</p></div>
<div class="theme-grid">
@php $artClasses = ['a', 'b', 'c', 'd']; @endphp
@foreach($themes as $idx => $theme)
<div class="theme">
  <div class="theme-art {{ $artClasses[$idx % 4] }}"><div class="art-lines"></div></div>
  <div class="theme-info"><span>{{ $theme->name }}</span><small>{{ $theme->is_premium ? 'Pro' : 'Free' }}</small></div>
</div>
@endforeach
</div>
@if($featuredUsers->isNotEmpty())
<div class="live-demos">
  @foreach($featuredUsers as $featured)
    <a href="{{ route('portfolio.show', $featured->username) }}" class="demo-pill">
      <span class="dot"></span> /{{ $featured->username }} &mdash; {{ $featured->portfolio->full_name }}
    </a>
  @endforeach
</div>
@endif
</div></section>
<section id="how"><div class="wrap"><div class="section-head"><div class="kicker">Get started in minutes</div><h2>From blank page to<br>brilliant portfolio.</h2><p>No coding. No complicated setup. Just your story, presented beautifully.</p></div>
<div class="steps"><div class="step"><div class="step-no">01</div><h3>Create your account</h3><p>Sign up and add your name, professional title and a few details about yourself.</p></div><div class="step"><div class="step-no">02</div><h3>Make it yours</h3><p>Add your experience, skills, education and projects. Choose the theme that fits you.</p></div><div class="step"><div class="step-no">03</div><h3>Publish &amp; share</h3><p>Publish your portfolio, download your resume and share your link with confidence.</p></div></div></div></section>
<section id="pricing" style="padding-top:15px"><div class="wrap"><div class="cta"><div><div class="kicker">Your next opportunity starts here</div><h2>Make your first impression<br>your best one.</h2><p>Build a portfolio that works as hard as you do.</p></div><a class="btn btn-lime" href="{{ route('register') }}">Create your free portfolio&nbsp; ↗</a></div></div></section>
</main>
<footer><div class="wrap footer-row"><a class="brand" href="{{ route('home') }}"><span class="brand-mark">P</span> PortfolioHub</a><span>© {{ date('Y') }} PortfolioHub. Built for your next chapter.</span><div class="footer-links"><a href="#features">Features</a><a href="#themes">Templates</a><a href="{{ route('register') }}">Get started</a></div></div></footer>
<script>
document.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{const target=document.querySelector(a.getAttribute('href'));if(target){e.preventDefault();target.scrollIntoView({behavior:'smooth'});}}));
</script>
</body>
</html>
