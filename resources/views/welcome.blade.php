<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ config('app.name', 'PortfolioHub') }} — Make your work impossible to ignore</title>
<meta name="description" content="Build a dynamic multi-user developer portfolio, A4 PDF/DOCX resume, QR code, and AI career intelligence profile in minutes with {{ $themes->count() }} responsive themes.">
<link rel="canonical" href="{{ url('/') }}">
<link rel="alternate" type="text/plain" title="LLMs.txt" href="{{ route('seo.llms') }}">
@php
  $jsonLd = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'Organization',
        '@id' => url('/#organization'),
        'name' => 'PortfolioHub',
        'url' => url('/'),
        'logo' => asset('assets/img/IMG_20220825_202454_1.jpg'),
        'description' => 'Multi-user portfolio builder, A4 PDF/DOCX resume generator, and AI career intelligence platform.',
        'email' => 'contact@portfoliohub.astrosvia.com',
        'contactPoint' => [
          '@type' => 'ContactPoint',
          'contactType' => 'customer support',
          'email' => 'contact@portfoliohub.astrosvia.com',
          'url' => route('page.contact'),
        ],
        'sameAs' => [
          'https://github.com/rsvkg/resume',
          url('/about'),
          url('/contact'),
        ],
      ],
      [
        '@type' => 'WebSite',
        '@id' => url('/#website'),
        'url' => url('/'),
        'name' => 'PortfolioHub',
        'description' => 'Build and publish your professional portfolio and resume online.',
        'publisher' => ['@id' => url('/#organization')],
      ],
      [
        '@type' => 'WebApplication',
        '@id' => url('/#app'),
        'name' => 'PortfolioHub',
        'url' => url('/'),
        'applicationCategory' => 'BusinessApplication',
        'operatingSystem' => 'Web',
        'offers' => [
          '@type' => 'Offer',
          'price' => '0',
          'priceCurrency' => 'USD',
        ],
      ],
      [
        '@type' => 'WebPage',
        '@id' => url('/#webpage'),
        'url' => url('/'),
        'name' => 'PortfolioHub — Make your work impossible to ignore',
        'description' => 'Build a dynamic multi-user developer portfolio, A4 PDF/DOCX resume, and AI career intelligence profile.',
        'isPartOf' => ['@id' => url('/#website')],
        'about' => ['@id' => url('/#organization')],
      ],
    ],
  ];
@endphp
<script type="application/ld+json">{!! json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root{--green:#126b50;--deep:#0c3027;--lime:#d6ff78;--ink:#14231e;--muted:#66766f;--paper:#f7f9f5;--line:#e6ece6;--white:#fff;--shadow:0 24px 70px rgba(12,48,39,.15)}
*{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--paper);color:var(--ink);font-family:"DM Sans",sans-serif;overflow-x:clip}a{text-decoration:none;color:inherit}.wrap{width:min(1180px,calc(100% - 44px));margin:auto}.btn{display:inline-flex;align-items:center;justify-content:center;gap:9px;padding:14px 20px;border-radius:11px;font-weight:700;font-size:14px;transition:.22s;border:0;cursor:pointer}.btn:hover{transform:translateY(-3px)}.btn-primary{background:var(--lime);color:#16382b;box-shadow:0 8px 25px #d6ff7830}.btn-outline{border:1px solid #ffffff55;color:#fff;background:#ffffff0d}.btn-green{background:var(--green);color:#fff;box-shadow:0 8px 22px #126b5025}
header{position:sticky;top:0;z-index:10;background:#f7f9f5eF;backdrop-filter:blur(16px);border-bottom:1px solid #e7ece6}nav{height:76px;display:flex;align-items:center;justify-content:space-between}.brand{display:flex;align-items:center;gap:10px;font:800 20px Manrope;letter-spacing:-.7px}.brandmark{width:34px;height:34px;border-radius:11px;background:var(--green);color:#fff;display:grid;place-items:center;font-weight:800}.navlinks{display:flex;gap:30px;font-size:13px;font-weight:600;color:#53645c}.navright{display:flex;align-items:center;gap:22px;font-size:13px;font-weight:700}.navright .login{color:#44564d}.logout-btn{background:none;border:0;padding:0;color:#b91c1c;font:700 13px "DM Sans",sans-serif;cursor:pointer}
.hero{background:radial-gradient(circle at 78% 25%,#226d52 0,#164d3c 30%,transparent 56%),linear-gradient(120deg,#0b2b23,#104532 65%,#0c3429);color:#fff;overflow:hidden;position:relative}.hero:before{content:"";position:absolute;width:620px;height:620px;border:1px solid #ffffff13;border-radius:50%;right:-140px;top:-260px;box-shadow:0 0 0 55px #ffffff08,0 0 0 110px #ffffff05}.hero-grid{display:grid;grid-template-columns:1fr 1.05fr;gap:40px;align-items:center;padding:82px 0 92px;position:relative;z-index:1}.eyebrow{display:inline-flex;align-items:center;gap:8px;padding:8px 13px;border:1px solid #d6ff7840;background:#d6ff7812;border-radius:30px;color:var(--lime);font-size:11px;font-weight:800;letter-spacing:1px;text-transform:uppercase}.eyebrow i{width:7px;height:7px;background:var(--lime);border-radius:50%;box-shadow:0 0 12px var(--lime)}h1,h2,h3,p{margin-top:0}h1{font:800 clamp(42px,5.5vw,70px)/1.04 Manrope;letter-spacing:-3.7px;margin:23px 0 20px}h1 span{color:var(--lime)}.hero-copy{font-size:16px;line-height:1.8;color:#d0e1d8;max-width:490px}.actions{display:flex;gap:12px;margin:29px 0 24px;flex-wrap:wrap}.proof{display:flex;align-items:center;gap:12px;font-size:12px;color:#c5d8ce;flex-wrap:wrap}.faces{display:flex}.faces i{width:27px;height:27px;border:2px solid #164735;border-radius:50%;margin-left:-7px;background:linear-gradient(135deg,#f2c7a7,#9e5f4b)}.faces i:nth-child(2){background:linear-gradient(135deg,#e4c6f2,#75638c)}.faces i:nth-child(3){background:linear-gradient(135deg,#f3d77f,#66836d)}.faces i:first-child{margin:0}
.visual{height:440px;position:relative}.glow{position:absolute;width:390px;height:390px;border-radius:50%;background:#b8f18c20;filter:blur(3px);right:35px;top:20px}.mock{position:absolute;width:min(100%,510px);right:12px;top:28px;background:#fff;color:#182820;border-radius:18px;box-shadow:0 35px 90px #061b14a8;overflow:hidden;transform:rotate(2deg)}.mockbar{height:37px;background:#f6f8f5;border-bottom:1px solid #e9eee9;display:flex;align-items:center;gap:6px;padding:0 14px}.mockbar b{width:7px;height:7px;border-radius:50%;background:#d8ded8}.mockbar span{font-size:9px;color:#87948c;margin:auto}.mockbody{padding:23px 26px 25px}.mocknav{display:flex;justify-content:space-between;font-size:9px;color:#6d7b73}.mocknav strong{font:800 11px Manrope;color:#1d382c}.profile{display:grid;grid-template-columns:1fr 130px;gap:20px;align-items:center;padding:29px 0 22px}.tag{font-size:8px;color:#27805c;font-weight:800;letter-spacing:1.2px}.profile h2{font:800 29px/1.1 Manrope;letter-spacing:-1px;margin:9px 0}.profile h2 em{color:#25805c;font-style:normal}.profile p{font-size:9px;line-height:1.6;color:#849088;max-width:220px}.avatar{height:150px;border-radius:70px 70px 14px 14px;background:linear-gradient(145deg,#d5e6d8,#8eaf99);position:relative;overflow:hidden}.avatar:before{content:"";position:absolute;top:24px;left:37px;width:57px;height:65px;border-radius:50%;background:#c78f70}.avatar:after{content:"";position:absolute;bottom:-27px;left:19px;width:95px;height:95px;border-radius:50% 50% 0 0;background:#23483a}.stats{display:flex;gap:28px;border-top:1px solid #edf1ec;padding-top:16px}.stats strong{display:block;font:800 17px Manrope}.stats small{font-size:8px;color:#8a968f}.float{position:absolute;background:#fff;color:#172c22;border-radius:14px;box-shadow:0 18px 50px #041a1270;padding:15px 18px}.float.views{right:-3px;bottom:32px;width:174px}.float small{font-size:9px;color:#7b8981}.float strong{display:block;font:800 21px Manrope;margin:4px 0}.float span{font-size:9px;color:#25805c;font-weight:700}.float.badge{left:5px;bottom:62px;background:var(--lime);color:#163b2b;font-size:24px;width:54px;height:54px;display:grid;place-items:center;transform:rotate(-12deg);padding:0}.float.resume{left:0;top:0;padding:11px 14px;font-size:10px;font-weight:700;transform:rotate(-5deg)}.float.resume span{display:block;font-size:8px;color:#7b8981;font-weight:500}
section{padding:88px 0}.heading{text-align:center;max-width:660px;margin:0 auto 44px}.kicker{color:var(--green);font-size:11px;font-weight:800;letter-spacing:1.6px;text-transform:uppercase}.heading h2{font:800 clamp(31px,4vw,44px)/1.13 Manrope;letter-spacing:-1.9px;margin:13px 0}.heading p{color:var(--muted);font-size:15px;line-height:1.75;margin:0}.features{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.feature{background:#fff;border:1px solid var(--line);border-radius:17px;padding:26px;min-height:205px;box-shadow:0 5px 18px #173b2510;transition:.25s}.feature:hover{transform:translateY(-6px);box-shadow:var(--shadow);border-color:#cbdcca}.ico{width:46px;height:46px;border-radius:14px;background:linear-gradient(145deg,#eaf6e9,#dcefe0);color:var(--green);display:grid;place-items:center;font-size:21px;margin-bottom:20px}.feature h3{font:700 17px Manrope;margin-bottom:9px}.feature p{font-size:13px;line-height:1.7;color:var(--muted);margin:0}
.templates{background:linear-gradient(180deg,#edf4ec,#e8f0e7)}.template-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:17px}.template{background:#fff;padding:9px;border-radius:15px;border:1px solid #dfe9df;box-shadow:0 8px 22px #24442a0c;transition:.25s}.template:hover{transform:translateY(-7px);box-shadow:var(--shadow)}.screen{height:190px;border-radius:9px;position:relative;overflow:hidden;padding:15px}.screen:before{content:"";display:block;height:5px;width:35px;border-radius:5px;background:#829f8d;margin-bottom:17px}.screen .headshot{width:48px;height:48px;border-radius:50%;margin:8px auto 11px;background:#d9b18e;box-shadow:0 0 0 7px #ffffff55}.screen .lines{height:5px;width:75%;margin:7px auto;background:#9ab5a3;border-radius:8px;box-shadow:0 12px 0 #c4d3c7,0 24px 0 #dce5dc}.screen.one{background:#e7f0e8}.screen.two{background:#202e3a}.screen.two:before{background:#d6ff78}.screen.two .headshot{background:#d9a786}.screen.two .lines{background:#d6e4e8;box-shadow:0 12px 0 #8ea3ad,0 24px 0 #526977}.screen.three{background:#f3e9df}.screen.three .headshot{border-radius:12px;background:#c98e68}.screen.four{background:#e9e5f4}.screen.four .headshot{background:#9d8bb7}.screen.five{background:#e4eee9}.screen.six{background:#273a36}.screen.six .headshot{background:#e4bb9c}.screen.six .lines{background:#d7e4d8;box-shadow:0 12px 0 #849e91,0 24px 0 #526d60}.screen.seven{background:#e9f0fa}.screen.seven .headshot{border-radius:9px;background:#6e99bd}.screen.eight{background:#f2edf0}.screen.eight .headshot{background:#c4a0aa}.template-meta{display:flex;align-items:center;justify-content:space-between;padding:12px 5px 5px;font-size:12px;font-weight:700;gap:6px}.template-meta small{font-size:10px;color:#77857c;font-weight:600}.demo-links{display:flex;justify-content:center;flex-wrap:wrap;gap:10px;margin-top:25px}.demo-links a{background:#fff;border:1px solid #dce8db;border-radius:30px;padding:9px 13px;font-size:11px;font-weight:700;color:#456454}.demo-links a:before{content:"●";font-size:8px;color:#63a66e;margin-right:7px}.demo-links a:hover{border-color:var(--green);color:var(--green)}
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:30px}.step{padding:8px 18px}.number{font:800 48px Manrope;color:#bfd3c3;letter-spacing:-3px}.step h3{font:700 18px Manrope;margin:12px 0 9px}.step p{font-size:13px;color:var(--muted);line-height:1.75}
.cta{background:linear-gradient(115deg,#0b3026,#176b50);border-radius:24px;padding:55px 60px;color:#fff;display:flex;align-items:center;justify-content:space-between;gap:25px;position:relative;overflow:hidden;box-shadow:0 20px 55px #12563c28}.cta:after{content:"✳";position:absolute;right:29%;top:-68px;font-size:230px;color:#ffffff09}.cta .kicker{color:var(--lime)}.cta h2{font:800 37px/1.14 Manrope;letter-spacing:-1.6px;margin:12px 0}.cta p{color:#d1e2d9;font-size:14px;margin:0}.cta .btn{position:relative;z-index:1;white-space:nowrap}
footer{padding:34px 0;color:#75837b;font-size:12px}.foot{border-top:1px solid var(--line);padding-top:26px;display:flex;justify-content:space-between;align-items:center;gap:18px}.footlinks{display:flex;gap:20px}
@media(max-width:850px){.navlinks{display:none}.hero-grid{grid-template-columns:1fr;gap:5px;padding:65px 0 70px}.visual{width:min(100%,560px);margin:auto}.features{grid-template-columns:repeat(2,1fr)}.template-grid{grid-template-columns:repeat(2,1fr)}.cta{padding:42px;align-items:flex-start;flex-direction:column}}
@media(max-width:560px){.wrap{width:calc(100% - 32px)}nav{height:68px}.navright{gap:12px}.navright .login{display:none}.navright .btn{padding:11px 13px;font-size:12px}.brand{font-size:18px}.hero-grid{padding:48px 0 45px}h1{font-size:44px;letter-spacing:-2.5px}.hero-copy{font-size:14px}.actions{flex-wrap:wrap}.actions .btn{flex:1;padding:13px 12px;font-size:12px}.visual{height:355px}.glow{width:290px;height:290px;right:0;top:35px}.mock{top:30px;right:0;width:100%}.mockbody{padding:17px}.profile{grid-template-columns:1fr 90px;gap:12px;padding:22px 0 17px}.profile h2{font-size:22px}.avatar{height:115px}.avatar:before{left:24px;width:43px;height:50px}.avatar:after{left:9px;width:72px}.stats{gap:17px}.stats strong{font-size:14px}.float.views{right:-3px;bottom:0;width:145px;padding:11px}.float.badge{left:0;bottom:36px;width:43px;height:43px}.float.resume{top:0}.heading{margin-bottom:30px}.heading h2{font-size:32px}.features{grid-template-columns:1fr;gap:12px}.feature{min-height:0;padding:22px}.ico{margin-bottom:14px}.template-grid{gap:10px}.screen{height:145px}.template-meta{font-size:10px}.template-meta small{font-size:9px}section{padding:65px 0}.steps{grid-template-columns:1fr;gap:17px}.step{padding:0}.number{font-size:39px}.cta{padding:31px 24px;border-radius:18px}.cta h2{font-size:30px}.foot{align-items:flex-start;flex-direction:column}.footlinks{flex-wrap:wrap}}
</style></head>
<body>
<header><div class="wrap"><nav>
  <a class="brand" href="{{ route('home') }}"><span class="brandmark">P</span>PortfolioHub</a>
  <div class="navlinks"><a href="#features">Features</a><a href="#templates">Templates ({{ $themes->count() }})</a><a href="#how">How it works</a><a href="#start">Get started</a></div>
  <div class="navright">
    @auth
      @if(auth()->user()->isAdmin())
        <a class="login" href="{{ route('admin.dashboard') }}">Admin</a>
      @endif
      <a class="btn btn-green" href="{{ route('dashboard') }}">Dashboard ↗</a>
      <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf<button type="submit" class="logout-btn">Logout</button></form>
    @else
      <a class="login" href="{{ route('login') }}">Log in</a>
      <a class="btn btn-green" href="{{ route('register') }}">Create portfolio ↗</a>
    @endauth
  </div>
</nav></div></header>
<main>
<div class="hero"><div class="wrap hero-grid">
  <div>
    <div class="eyebrow"><i></i> YOUR CAREER, BEAUTIFULLY PRESENTED</div>
    <h1>Your work.<br>Your story.<br><span>Your portfolio.</span></h1>
    <p class="hero-copy">Build a professional portfolio and resume that opens doors. Choose a design, add your story, and share one link with the world.</p>
    <div class="actions">
      <a class="btn btn-primary" href="{{ route('register') }}">Build my portfolio ↗</a>
      <a class="btn btn-outline" href="#templates">Explore templates →</a>
    </div>
    @php $demoUser = $featuredUsers->first(); @endphp
    <div class="proof"><div class="faces"><i></i><i></i><i></i></div><span>Made for creators, developers &amp; professionals @if($demoUser)· Live demo: <a href="{{ route('portfolio.show', $demoUser->username) }}" style="color:var(--lime);font-weight:700">/{{ $demoUser->username }}</a>@endif</span></div>
  </div>
  <div class="visual">
    <div class="glow"></div>
    <div class="float resume">✦ Resume ready <span>PDF · DOCX export</span></div>
    <div class="mock">
      <div class="mockbar"><b></b><b></b><b></b><span>portfoliohub.astrosvia.com/rsvkg</span></div>
      <div class="mockbody">
        <div class="mocknav"><strong>JORDAN LEE</strong><span>ABOUT　 WORK　 CONTACT</span></div>
        <div class="profile">
          <div><div class="tag">DESIGNER &amp; CREATIVE THINKER</div><h2>Hey, I'm<br><em>Jordan Lee.</em></h2><p>I create thoughtful digital experiences that make life simpler and more delightful.</p></div>
          <div class="avatar"></div>
        </div>
        <div class="stats"><div><strong>6+</strong><small>YEARS EXPERIENCE</small></div><div><strong>42</strong><small>PROJECTS</small></div><div><strong>18</strong><small>HAPPY CLIENTS</small></div></div>
      </div>
    </div>
    <div class="float badge">✳</div>
    <div class="float views"><small>Portfolio performance</small><strong>1,284 views</strong><span>↗ 24% this month</span></div>
  </div>
</div></div>

<section id="features"><div class="wrap">
  <div class="heading"><div class="kicker">Everything in one place</div><h2>A stronger presence.<br>A simpler way to build it.</h2><p>All the tools you need to showcase your work, tell your story and move your career forward.</p></div>
  <div class="features">
    <div class="feature"><div class="ico">✦</div><h3>Beautiful portfolio themes</h3><p>Choose from {{ $themes->count() }} professionally designed layouts that make your work stand out on every screen.</p></div>
    <div class="feature"><div class="ico">▤</div><h3>Resume builder</h3><p>Create polished, recruiter-friendly A4 resumes and export them as PDF or DOCX.</p></div>
    <div class="feature"><div class="ico">↗</div><h3>Your own public link</h3><p>Publish your portfolio with a memorable URL and downloadable QR code.</p></div>
    <div class="feature"><div class="ico">▦</div><h3>Personal dashboard</h3><p>Update your profile, skills, experience, projects and portfolio content in one place.</p></div>
    <div class="feature"><div class="ico">◉</div><h3>Visitor insights</h3><p>Understand how people discover your portfolio with clear, privacy-conscious analytics.</p></div>
    <div class="feature"><div class="ico">⌁</div><h3>Messages &amp; enquiries</h3><p>Receive messages from potential clients and employers directly in your inbox.</p></div>
  </div>
</div></section>

<section class="templates" id="templates"><div class="wrap">
  <div class="heading"><div class="kicker">Find your style</div><h2>One platform. Many ways<br>to stand out.</h2><p>Pick a look that reflects your personality and the work you want to be known for.</p></div>
  <div class="template-grid">
    @php $screenClasses = ['one','two','three','four','five','six','seven','eight']; @endphp
    @foreach($themes as $idx => $theme)
      <div class="template">
        <div class="screen {{ $screenClasses[$idx % 8] }}"><div class="headshot"></div><div class="lines"></div></div>
        <div class="template-meta"><span>{{ $theme->name }}</span><small>{{ $theme->is_premium ? 'Pro' : 'Free' }}</small></div>
      </div>
    @endforeach
  </div>
  @if($featuredUsers->isNotEmpty())
    <div class="demo-links">
      @foreach($featuredUsers as $featured)
        <a href="{{ route('portfolio.show', $featured->username) }}">/{{ $featured->username }} — {{ $featured->portfolio->full_name }}</a>
      @endforeach
    </div>
  @endif
</div></section>

<section id="how"><div class="wrap">
  <div class="heading"><div class="kicker">Get started in minutes</div><h2>From blank page to<br>brilliant portfolio.</h2><p>No coding. No complicated setup. Just your story, presented beautifully.</p></div>
  <div class="steps">
    <div class="step"><div class="number">01</div><h3>Create your account</h3><p>Sign up and add your name, professional title and a few details about yourself.</p></div>
    <div class="step"><div class="number">02</div><h3>Make it yours</h3><p>Add your experience, skills, education and projects. Choose the theme that fits you.</p></div>
    <div class="step"><div class="number">03</div><h3>Publish &amp; share</h3><p>Publish your portfolio, download your resume and share your link with confidence.</p></div>
  </div>
</div></section>

<section id="start" style="padding-top:12px"><div class="wrap">
  <div class="cta">
    <div><div class="kicker">Your next opportunity starts here</div><h2>Make your first impression<br>your best one.</h2><p>Build a portfolio that works as hard as you do.</p></div>
    <a class="btn btn-primary" href="{{ route('register') }}">Create your free portfolio ↗</a>
  </div>
</div></section>
</main>
<footer><div class="wrap foot">
  <a class="brand" href="{{ route('home') }}"><span class="brandmark">P</span>PortfolioHub</a>
  <span>© {{ date('Y') }} PortfolioHub · <a href="mailto:contact@portfoliohub.astrosvia.com">contact@portfoliohub.astrosvia.com</a></span>
  <div class="footlinks">
    <a href="{{ route('page.about') }}">About</a>
    <a href="{{ route('page.contact') }}">Contact</a>
    <a href="{{ route('page.terms') }}">Terms</a>
    <a href="{{ route('page.privacy') }}">Privacy</a>
    <a href="{{ route('seo.llms') }}">llms.txt</a>
  </div>
</div></footer>
<script>
(function () {
  if (typeof navigator !== 'undefined' && navigator.modelContext && typeof navigator.modelContext.registerTool === 'function') {
    navigator.modelContext.registerTool({
      name: 'list_portfolio_themes',
      description: 'List all active PortfolioHub portfolio themes and their free/pro tiers.',
      inputSchema: { type: 'object', properties: {} },
      execute: async function () {
        return {
          themes: @json($themes->map(fn ($t) => ['name' => $t->name, 'slug' => $t->slug, 'tier' => $t->is_premium ? 'pro' : 'free'])->values())
        };
      }
    });
    navigator.modelContext.registerTool({
      name: 'get_platform_info',
      description: 'Get PortfolioHub platform details, public pages, and machine-readable endpoints.',
      inputSchema: { type: 'object', properties: {} },
      execute: async function () {
        return {
          name: 'PortfolioHub',
          url: @json(url('/')),
          contactEmail: 'contact@portfoliohub.astrosvia.com',
          pages: {
            about: @json(route('page.about')),
            contact: @json(route('page.contact')),
            terms: @json(route('page.terms')),
            privacy: @json(route('page.privacy')),
            llms: @json(route('seo.llms'))
          }
        };
      }
    });
  }
})();
</script>
</body></html>
