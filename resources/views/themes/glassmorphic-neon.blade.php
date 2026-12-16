@php $accent = $portfolio->primary_color ?: '#a855f7'; @endphp
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>{{ $portfolio->full_name }} — Glassmorphic Neon</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/boxicons/css/boxicons.min.css') }}" rel="stylesheet">
  <style>
    body {
      min-height: 100vh;
      background: radial-gradient(circle at top left, #3b0764, #090d16 55%, #0f172a 100%);
      color: #f8fafc;
      font-family: "{{ $portfolio->font_family ?: 'Poppins' }}", sans-serif;
      overflow-x: clip;
      overflow-wrap: anywhere;
    }
    .glass {
      background: rgba(255, 255, 255, 0.06);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      border-radius: 20px;
    }
    .neon { color: {{ $accent }}; }
    .form-control { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.2); color: #fff; }
    .form-control::placeholder { color: rgba(255,255,255,0.55); }
    .form-control:focus { background: rgba(255,255,255,0.12); color: #fff; border-color: {{ $accent }}; box-shadow: none; }
  </style>
</head>
<body>
  @include('themes.partials.preview-banner')
  <div class="container py-5 d-grid gap-4">
    <div class="glass p-4 p-md-5">
      <div class="row align-items-center g-4">
        <div class="col-md-3 text-center">
          <img src="{{ $portfolio->profileImageUrl() }}" class="rounded-circle border border-2" width="150" height="150" style="object-fit:cover;border-color:{{ $accent }} !important;" alt="{{ $portfolio->full_name }}">
        </div>
        <div class="col-md-9">
          <span class="badge rounded-pill px-3 py-2 mb-2" style="background:{{ $accent }}">{{ $portfolio->headline }}</span>
          <h1 class="display-5 fw-bold">{{ $portfolio->full_name }}</h1>
          <p class="opacity-75 mb-3">{{ $portfolio->short_bio }}</p>
          <div class="d-flex flex-wrap gap-2">
            @foreach($user->socialLinks as $social)
              <a href="{{ $social->url }}" target="_blank" class="btn btn-outline-light btn-sm rounded-pill"><i class="{{ $social->icon_class }} me-1"></i>{{ ucfirst($social->platform) }}</a>
            @endforeach
          </div>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <div class="col-lg-6">
        <div class="glass p-4 h-100">
          <h4 class="fw-bold neon mb-3">Skills</h4>
          @foreach($user->skills as $skill)
            <div class="mb-3">
              <div class="d-flex justify-content-between small mb-1"><span>{{ $skill->name }}</span><span>{{ $skill->percentage }}%</span></div>
              <div class="progress" style="height:7px;background:rgba(255,255,255,0.1);"><div class="progress-bar" style="width:{{ $skill->percentage }}%;background:{{ $accent }};"></div></div>
            </div>
          @endforeach
        </div>
      </div>
      <div class="col-lg-6">
        <div class="glass p-4 h-100">
          <h4 class="fw-bold neon mb-3">Experience</h4>
          @foreach($user->experiences as $exp)
            <div class="mb-3 pb-3 border-bottom border-white border-opacity-10">
              <h6 class="fw-bold mb-0">{{ $exp->role }}</h6>
              <div class="small neon">{{ $exp->company }} ({{ $exp->start_date }} - {{ $exp->is_current ? 'Present' : $exp->end_date }})</div>
              <p class="small opacity-75 mb-0 mt-1">{{ $exp->description }}</p>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    @if($portfolio->show_portfolio && $user->projects->isNotEmpty())
    <div class="glass p-4">
      <h4 class="fw-bold neon mb-3">Projects</h4>
      <div class="row g-3">
        @foreach($user->projects as $project)
          <div class="col-md-4">
            <div class="p-3 rounded-4 bg-white bg-opacity-10 h-100">
              <img src="{{ $project->imageUrl() }}" class="w-100 rounded-3 mb-2" style="height:150px;object-fit:cover;" alt="{{ $project->title }}">
              <h6 class="fw-bold">{{ $project->title }}</h6>
              <p class="small opacity-75 mb-0">{{ $project->short_description }}</p>
            </div>
          </div>
        @endforeach
      </div>
    </div>
    @endif

    <div class="glass p-4">
      <h4 class="fw-bold neon mb-3">Contact</h4>
      @include('themes.partials.contact-form', ['accent' => $accent])
    </div>
  </div>
</body>
</html>
