@extends('layouts.app-shell')
@section('title', 'Dashboard — ' . $user->name . ' | PortfolioHub')

@php
  $tabs = [
    'overview' => ['Overview', 'bi-speedometer2'],
    'profile' => ['Profile & About', 'bi-person-lines-fill'],
    'skills' => ['Skills', 'bi-bar-chart-fill'],
    'resume' => ['Experience & Edu', 'bi-file-earmark-text'],
    'resume-manager' => ['Resume Manager', 'bi-file-earmark-pdf'],
    'projects' => ['Projects', 'bi-kanban'],
    'services' => ['Services', 'bi-briefcase'],
    'credentials' => ['Certs & Awards', 'bi-award'],
    'socials' => ['Socials & Extras', 'bi-share'],
    'themes' => ['Themes & Colors', 'bi-palette'],
    'messages' => ['Messages', 'bi-envelope'],
  ];

  $completionChecks = [
    !empty($user->portfolio->headline),
    !empty($user->portfolio->short_bio),
    !empty($user->portfolio->about_description),
    $user->skills->isNotEmpty(),
    $user->experiences->isNotEmpty(),
    $user->educations->isNotEmpty(),
    $user->projects->isNotEmpty(),
    $user->socialLinks->isNotEmpty(),
  ];
  $completionPct = (int) round((collect($completionChecks)->filter()->count() / count($completionChecks)) * 100);
@endphp

@section('sidebar')
    <div>
      <div class="d-flex d-lg-none align-items-center justify-content-between py-1">
        <div class="d-flex align-items-center gap-2">
          <img src="{{ $user->portfolio->profileImageUrl() }}" class="rounded-circle border border-2 border-light border-opacity-25" width="38" height="38" style="object-fit:cover;" alt="{{ $user->name }}">
          <div>
            <div class="fw-bold small lh-sm">{{ $user->portfolio->full_name }}</div>
            <small style="font-size:11px;color:#d6ff78;">/{{ $user->username }}</small>
          </div>
        </div>
        <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#dashSidebarMenu" aria-expanded="false" aria-label="Toggle dashboard menu">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>

      <div class="d-none d-lg-block text-center py-3 border-bottom border-light border-opacity-10 mb-3">
        <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
          <span class="brand-mark">P</span>
          <span class="fw-bold fs-6 manrope">PortfolioHub</span>
        </div>
        <img src="{{ $user->portfolio->profileImageUrl() }}" class="rounded-circle border border-3 border-light border-opacity-25 mb-2" width="76" height="76" style="object-fit:cover;" alt="{{ $user->name }}">
        <h6 class="fw-bold mb-0">{{ $user->portfolio->full_name }}</h6>
        <small style="color:#d6ff78;">/{{ $user->username }}</small>
      </div>

      <div class="collapse d-lg-block mt-3 mt-lg-0" id="dashSidebarMenu">
        <nav class="nav flex-column">
          @foreach($tabs as $key => [$label, $icon])
            <a href="{{ route('dashboard', ['tab' => $key]) }}" class="nav-link {{ $tab === $key ? 'active' : '' }}">
              <i class="bi {{ $icon }}"></i> <span>{{ $label }}</span>
              @if($key === 'messages' && $user->contactMessages->where('is_read', false)->count() > 0)
                <span class="badge bg-danger ms-auto">{{ $user->contactMessages->where('is_read', false)->count() }}</span>
              @endif
            </a>
          @endforeach
          <a href="{{ route('career.index') }}" class="nav-link border border-info border-opacity-25 mt-2">
            <i class="bi bi-stars text-info"></i> <span>AI Career Intelligence</span>
          </a>
        </nav>

        <div class="pt-3 mt-3 border-top border-light border-opacity-10 d-grid gap-2">
          <a href="{{ route('portfolio.show', $user->username) }}?preview=1" target="_blank" class="btn btn-lime btn-sm">
            <i class="bi bi-eye me-1"></i> Preview Portfolio
          </a>
          @if($user->isAdmin())
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-warning btn-sm">Admin Panel</a>
          @endif
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-light btn-sm w-100 opacity-75" type="submit">Logout</button>
          </form>
        </div>
      </div>
    </div>
@endsection

@section('topbar')
  <div class="d-flex align-items-center gap-2">
    <h5 class="fw-bold mb-0 manrope">{{ $tabs[$tab][0] ?? 'Dashboard' }}</h5>
    <span class="badge {{ $user->portfolio->is_published ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-secondary-subtle text-secondary' }}">
      {{ $user->portfolio->is_published ? 'Live' : 'Draft' }}
    </span>
  </div>
  <div class="d-flex flex-wrap align-items-center gap-2">
    <a href="{{ route('portfolio.show', $user->username) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
      <i class="bi bi-box-arrow-up-right me-1"></i>/{{ $user->username }}
    </a>
    <form method="POST" action="{{ route('dashboard.toggle-publish') }}" class="d-inline">
      @csrf
      <button type="submit" class="btn btn-sm {{ $user->portfolio->is_published ? 'btn-outline-danger' : 'btn-accent' }}">
        {{ $user->portfolio->is_published ? 'Unpublish' : 'Publish Now' }}
      </button>
    </form>
  </div>
@endsection

@section('content')
    @if(session('success'))
      <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
    @endif
    @if(!$user->hasVerifiedEmail())
      <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="small"><i class="bi bi-exclamation-triangle me-1"></i> Your email address is not verified yet.</span>
        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-dark">Resend Verification Email</button>
        </form>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger">
        @foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach
      </div>
    @endif

    @if($tab === 'overview')
      <div class="card-box mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div>
            <h5 class="fw-bold mb-0">Welcome back, {{ $user->name }}</h5>
            <small class="text-muted">Profile Completion: <strong>{{ $completionPct }}%</strong> &bull; Plan: <strong>{{ $user->plan?->name ?? 'Free' }}</strong></small>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('dashboard', ['tab' => 'profile']) }}" class="btn btn-outline-secondary btn-sm">Edit Profile &amp; SEO</a>
            <a href="{{ route('dashboard', ['tab' => 'resume-manager']) }}" class="btn btn-outline-secondary btn-sm">Resume Builder</a>
            <a href="{{ route('dashboard', ['tab' => 'themes']) }}" class="btn btn-accent btn-sm">Switch Theme</a>
          </div>
        </div>
        <div class="progress" style="height:8px;background:#e9f0ea;">
          <div class="progress-bar" style="width:{{ $completionPct }}%;background:#126b50;"></div>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="card-box"><div class="text-muted small">Total Views</div><div class="fs-3 fw-bold text-info">{{ $user->portfolio->views_count }}</div><small class="text-muted">{{ $analytics['daily_views'] }} today</small></div></div>
        <div class="col-6 col-md-3"><div class="card-box"><div class="text-muted small">CV Downloads</div><div class="fs-3 fw-bold text-success">{{ $user->portfolio->resume_downloads_count }}</div><small class="text-muted">{{ $user->resumes->count() }} profile(s)</small></div></div>
        <div class="col-6 col-md-3"><div class="card-box"><div class="text-muted small">Skills / Projects</div><div class="fs-5 fw-bold mt-1">{{ $user->skills->count() }}/{{ $user->plan?->max_skills ?? '∞' }} &bull; {{ $user->projects->count() }}/{{ $user->plan?->max_projects ?? '∞' }}</div><small class="text-muted">{{ $user->plan?->name ?? 'Free' }} Plan</small></div></div>
        <div class="col-6 col-md-3"><div class="card-box"><div class="text-muted small">Active Theme</div><div class="fs-6 fw-bold mt-2">{{ $user->selectedTheme?->name ?? 'iPortfolio Classic' }}</div></div></div>
      </div>

      <div class="row g-4 mb-4">
        <div class="col-lg-8">
          <div class="card-box h-100">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h5 class="fw-bold mb-0">Portfolio Analytics</h5>
              <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap gap-2 align-items-center">
                <input type="hidden" name="tab" value="overview">
                <input type="date" name="from" value="{{ $analytics['from'] }}" class="form-control form-control-sm" style="width:auto;">
                <input type="date" name="to" value="{{ $analytics['to'] }}" class="form-control form-control-sm" style="width:auto;">
                <button class="btn btn-outline-primary btn-sm" type="submit">Apply</button>
              </form>
            </div>
            <div class="row g-2 mb-3 text-center small">
              <div class="col-3"><div class="p-2 bg-light rounded"><strong>{{ $analytics['daily_views'] }}</strong><div class="text-muted">Today</div></div></div>
              <div class="col-3"><div class="p-2 bg-light rounded"><strong>{{ $analytics['weekly_views'] }}</strong><div class="text-muted">7 Days</div></div></div>
              <div class="col-3"><div class="p-2 bg-light rounded"><strong>{{ $analytics['monthly_views'] }}</strong><div class="text-muted">30 Days</div></div></div>
              <div class="col-3"><div class="p-2 bg-light rounded"><strong>{{ $analytics['range_views'] }}</strong><div class="text-muted">Selected</div></div></div>
            </div>
            @php $maxDay = max(1, $analytics['daily_series']->max('count')); @endphp
            <div class="d-flex align-items-end gap-2 pt-2" style="height:110px;">
              @foreach($analytics['daily_series'] as $bar)
                <div class="flex-fill text-center">
                  <div class="mx-auto rounded-top" style="width:70%;height:{{ max(6, (int) round(($bar['count'] / $maxDay) * 75)) }}px;background:#126b50;" title="{{ $bar['label'] }}: {{ $bar['count'] }}"></div>
                  <div style="font-size:10px;" class="text-muted mt-1">{{ $bar['label'] }}</div>
                </div>
              @endforeach
            </div>
            @if($analytics['top_referrers']->isNotEmpty())
              <div class="mt-3 pt-2 border-top small">
                <strong>Top Sources:</strong>
                @foreach($analytics['top_referrers'] as $ref)
                  <span class="badge bg-light text-dark border me-1">{{ $ref->referrer }} ({{ $ref->total }})</span>
                @endforeach
              </div>
            @endif
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-box h-100 text-center">
            <h5 class="fw-bold mb-2">Portfolio QR Code</h5>
            <img src="{{ route('portfolio.qr', $user->username) }}" alt="Portfolio QR" class="img-fluid border rounded p-2 mb-3" style="max-width:155px;">
            <div class="d-grid gap-2">
              <a href="{{ route('portfolio.qr', $user->username) }}?download=1" class="btn btn-accent btn-sm"><i class="bi bi-qr-code me-1"></i>Download QR PNG</a>
              <button type="button" class="btn btn-outline-secondary btn-sm" onclick="navigator.clipboard?.writeText('{{ route('portfolio.show', $user->username) }}')"><i class="bi bi-clipboard me-1"></i>Copy Public URL</button>
            </div>
          </div>
        </div>
      </div>

      <div class="card-box">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">Recent Contact Messages</h5>
          <a href="{{ route('dashboard', ['tab' => 'messages']) }}" class="small text-accent fw-semibold">View All &rarr;</a>
        </div>
        @forelse($messages->take(3) as $recentMsg)
          <div class="d-flex justify-content-between align-items-center border-top py-2 small">
            <div>
              <strong>{{ $recentMsg->subject }}</strong>
              <span class="text-muted">from {{ $recentMsg->sender_name }}</span>
            </div>
            <span class="badge bg-light text-dark border">{{ $recentMsg->status ?? 'new' }}</span>
          </div>
        @empty
          <p class="small text-muted mb-0">No contact enquiries yet.</p>
        @endforelse
      </div>

    @elseif($tab === 'profile')
      <div class="card-box">
        <h4 class="fw-bold mb-4">Profile, About &amp; Contact Settings</h4>
        <form method="POST" action="{{ route('dashboard.profile.update') }}" enctype="multipart/form-data">
          @csrf
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="full_name" class="form-control" value="{{ old('full_name', $user->portfolio->full_name) }}" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Headline</label><input type="text" name="headline" class="form-control" value="{{ old('headline', $user->portfolio->headline) }}"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Hero Typed Titles (comma-separated)</label><input type="text" name="typed_titles" class="form-control" value="{{ old('typed_titles', $user->portfolio->typed_titles) }}"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Short Bio</label><textarea name="short_bio" rows="2" class="form-control">{{ old('short_bio', $user->portfolio->short_bio) }}</textarea></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">About Title</label><input type="text" name="about_title" class="form-control" value="{{ old('about_title', $user->portfolio->about_title) }}"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">About Subtitle</label><input type="text" name="about_subtitle" class="form-control" value="{{ old('about_subtitle', $user->portfolio->about_subtitle) }}"></div>
            <div class="col-12"><label class="form-label small fw-semibold">About Description</label><textarea name="about_description" rows="3" class="form-control">{{ old('about_description', $user->portfolio->about_description) }}</textarea></div>
            <div class="col-12"><label class="form-label small fw-semibold">Resume Summary</label><textarea name="resume_summary" rows="2" class="form-control">{{ old('resume_summary', $user->portfolio->resume_summary) }}</textarea></div>

            <div class="col-md-3"><label class="form-label small fw-semibold">Birthday</label><input type="text" name="birthday" class="form-control" value="{{ old('birthday', $user->portfolio->birthday) }}"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Age</label><input type="text" name="age" class="form-control" value="{{ old('age', $user->portfolio->age) }}"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Degree</label><input type="text" name="degree" class="form-control" value="{{ old('degree', $user->portfolio->degree) }}"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Phone</label><input type="text" name="phone" class="form-control" value="{{ old('phone', $user->portfolio->phone) }}"></div>

            <div class="col-md-4"><label class="form-label small fw-semibold">Contact Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $user->portfolio->email) }}"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Website</label><input type="text" name="website" class="form-control" value="{{ old('website', $user->portfolio->website) }}"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">City</label><input type="text" name="city" class="form-control" value="{{ old('city', $user->portfolio->city) }}"></div>

            <div class="col-md-6"><label class="form-label small fw-semibold">Address</label><input type="text" name="address" class="form-control" value="{{ old('address', $user->portfolio->address) }}"></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Google Maps Embed URL (HTTPS)</label><input type="url" name="map_embed_url" class="form-control" value="{{ old('map_embed_url', $user->portfolio->map_embed_url) }}"></div>

            <div class="col-md-4"><label class="form-label small fw-semibold">SEO Meta Title</label><input type="text" name="meta_title" class="form-control" value="{{ old('meta_title', $user->portfolio->meta_title) }}"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">SEO Meta Description</label><input type="text" name="meta_description" class="form-control" value="{{ old('meta_description', $user->portfolio->meta_description) }}"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Custom Domain @if($user->plan && !$user->plan->custom_domain)<span class="badge bg-warning text-dark">Pro</span>@endif</label><input type="text" name="custom_domain" class="form-control" value="{{ old('custom_domain', $user->portfolio->custom_domain) }}" placeholder="e.g. portfolio.yourdomain.com"></div>

            <div class="col-md-4"><label class="form-label small fw-semibold">Profile Image</label><input type="file" name="profile_image" class="form-control" accept="image/*"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Hero Background Image</label><input type="file" name="hero_image" class="form-control" accept="image/*"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Open Graph Social Image</label><input type="file" name="og_image" class="form-control" accept="image/*"></div>

            <div class="col-12 pt-2">
              <label class="form-label small fw-semibold d-block">Visible Sections</label>
              @foreach(['show_facts'=>'Facts/Stats','show_portfolio'=>'Projects','show_services'=>'Services','show_certifications'=>'Certifications','show_awards'=>'Awards','show_testimonials'=>'Testimonials','show_contact_form'=>'Contact Form'] as $field => $label)
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" name="{{ $field }}" value="1" id="{{ $field }}" {{ $user->portfolio->$field ? 'checked' : '' }}>
                  <label class="form-check-label small" for="{{ $field }}">{{ $label }}</label>
                </div>
              @endforeach
            </div>
          </div>
          <button type="submit" class="btn btn-accent mt-4 px-4">Save Profile</button>
        </form>
      </div>

    @elseif($tab === 'skills')
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Add Skill</h5>
            <form method="POST" action="{{ route('dashboard.skills.store') }}">
              @csrf
              <div class="mb-3"><label class="form-label small">Skill Name</label><input type="text" name="name" class="form-control" required></div>
              <div class="mb-3"><label class="form-label small">Percentage (1-100)</label><input type="number" name="percentage" min="1" max="100" value="80" class="form-control" required></div>
              <div class="mb-3"><label class="form-label small">Category</label><input type="text" name="category" value="Technical" class="form-control"></div>
              <button class="btn btn-accent w-100" type="submit">Add Skill</button>
            </form>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Your Skills ({{ $user->skills->count() }})</h5>
            @foreach($user->skills as $skill)
              <div class="d-flex flex-wrap align-items-center justify-content-between border-bottom py-2 gap-2">
                <form method="POST" action="{{ route('dashboard.skills.update', $skill) }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1">
                  @csrf @method('PUT')
                  <input type="text" name="name" value="{{ $skill->name }}" class="form-control form-control-sm" style="max-width:180px;" required>
                  <input type="number" name="percentage" value="{{ $skill->percentage }}" min="1" max="100" class="form-control form-control-sm" style="max-width:85px;" required>
                  <button class="btn btn-outline-primary btn-sm" type="submit">Save</button>
                </form>
                <form method="POST" action="{{ route('dashboard.skills.destroy', $skill) }}">
                  @csrf @method('DELETE')
                  <button class="btn btn-outline-danger btn-sm" type="submit"><i class="bi bi-trash"></i></button>
                </form>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    @elseif($tab === 'resume')
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-box mb-4">
            <h5 class="fw-bold mb-3">Add Work Experience</h5>
            <form method="POST" action="{{ route('dashboard.experiences.store') }}" class="row g-2">
              @csrf
              <div class="col-md-6"><input type="text" name="role" class="form-control form-control-sm" placeholder="Role / Job Title" required></div>
              <div class="col-md-6"><input type="text" name="company" class="form-control form-control-sm" placeholder="Company" required></div>
              <div class="col-md-4"><input type="text" name="location" class="form-control form-control-sm" placeholder="Location"></div>
              <div class="col-md-4"><input type="text" name="start_date" class="form-control form-control-sm" placeholder="Start (e.g. Jan 2023)"></div>
              <div class="col-md-4"><input type="text" name="end_date" class="form-control form-control-sm" placeholder="End (e.g. Present)"></div>
              <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_current" value="1" id="addExpCur"><label class="form-check-label small" for="addExpCur">Currently working here</label></div></div>
              <div class="col-12"><textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Bullet points (one per line)"></textarea></div>
              <div class="col-12"><input type="text" name="skills_used" class="form-control form-control-sm" placeholder="Skills used"></div>
              <div class="col-12"><button class="btn btn-accent btn-sm" type="submit">Add Experience</button></div>
            </form>
          </div>
          <div class="card-box">
            <h6 class="fw-bold mb-3">Experiences</h6>
            @foreach($user->experiences as $exp)
              <div class="d-flex justify-content-between align-items-start border-bottom py-2 gap-2">
                <div><strong>{{ $exp->role }}</strong> at {{ $exp->company }}<div class="small text-muted">{{ $exp->start_date }} - {{ $exp->is_current ? 'Present' : $exp->end_date }}</div></div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editExp{{ $exp->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.experiences.destroy', $exp) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editExp{{ $exp->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.experiences.update', $exp) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Experience</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body row g-2">
                      <div class="col-md-6"><label class="form-label small mb-1">Role</label><input type="text" name="role" value="{{ $exp->role }}" class="form-control form-control-sm" required></div>
                      <div class="col-md-6"><label class="form-label small mb-1">Company</label><input type="text" name="company" value="{{ $exp->company }}" class="form-control form-control-sm" required></div>
                      <div class="col-md-4"><label class="form-label small mb-1">Location</label><input type="text" name="location" value="{{ $exp->location }}" class="form-control form-control-sm"></div>
                      <div class="col-md-4"><label class="form-label small mb-1">Start Date</label><input type="text" name="start_date" value="{{ $exp->start_date }}" class="form-control form-control-sm"></div>
                      <div class="col-md-4"><label class="form-label small mb-1">End Date</label><input type="text" name="end_date" value="{{ $exp->end_date }}" class="form-control form-control-sm"></div>
                      <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_current" value="1" id="cur{{ $exp->id }}" {{ $exp->is_current ? 'checked' : '' }}><label class="form-check-label small" for="cur{{ $exp->id }}">Currently working here</label></div></div>
                      <div class="col-12"><label class="form-label small mb-1">Description (one bullet per line)</label><textarea name="description" rows="4" class="form-control form-control-sm">{{ $exp->description }}</textarea></div>
                      <div class="col-12"><label class="form-label small mb-1">Skills Used</label><input type="text" name="skills_used" value="{{ $exp->skills_used }}" class="form-control form-control-sm"></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Changes</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>

        <div class="col-lg-6">
          <div class="card-box mb-4">
            <h5 class="fw-bold mb-3">Add Education</h5>
            <form method="POST" action="{{ route('dashboard.educations.store') }}" class="row g-2">
              @csrf
              <div class="col-12"><input type="text" name="degree" class="form-control form-control-sm" placeholder="Degree" required></div>
              <div class="col-12"><input type="text" name="institution" class="form-control form-control-sm" placeholder="Institution" required></div>
              <div class="col-md-4"><input type="text" name="start_year" class="form-control form-control-sm" placeholder="Start Year"></div>
              <div class="col-md-4"><input type="text" name="end_year" class="form-control form-control-sm" placeholder="End Year"></div>
              <div class="col-md-4"><input type="text" name="grade" class="form-control form-control-sm" placeholder="Grade/CGPA"></div>
              <div class="col-12"><textarea name="description" rows="2" class="form-control form-control-sm" placeholder="Description"></textarea></div>
              <div class="col-12"><button class="btn btn-accent btn-sm" type="submit">Add Education</button></div>
            </form>
          </div>
          <div class="card-box">
            <h6 class="fw-bold mb-3">Education</h6>
            @foreach($user->educations as $edu)
              <div class="d-flex justify-content-between align-items-start border-bottom py-2 gap-2">
                <div><strong>{{ $edu->degree }}</strong><div class="small text-muted">{{ $edu->institution }} ({{ $edu->start_year }}-{{ $edu->end_year }})</div></div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editEdu{{ $edu->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.educations.destroy', $edu) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editEdu{{ $edu->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.educations.update', $edu) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Education</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body row g-2">
                      <div class="col-12"><label class="form-label small mb-1">Degree</label><input type="text" name="degree" value="{{ $edu->degree }}" class="form-control form-control-sm" required></div>
                      <div class="col-12"><label class="form-label small mb-1">Institution</label><input type="text" name="institution" value="{{ $edu->institution }}" class="form-control form-control-sm" required></div>
                      <div class="col-md-4"><label class="form-label small mb-1">Start Year</label><input type="text" name="start_year" value="{{ $edu->start_year }}" class="form-control form-control-sm"></div>
                      <div class="col-md-4"><label class="form-label small mb-1">End Year</label><input type="text" name="end_year" value="{{ $edu->end_year }}" class="form-control form-control-sm"></div>
                      <div class="col-md-4"><label class="form-label small mb-1">Grade/CGPA</label><input type="text" name="grade" value="{{ $edu->grade }}" class="form-control form-control-sm"></div>
                      <div class="col-12"><label class="form-label small mb-1">Description</label><textarea name="description" rows="3" class="form-control form-control-sm">{{ $edu->description }}</textarea></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Changes</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    @elseif($tab === 'projects')
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Add Project</h5>
            <form method="POST" action="{{ route('dashboard.projects.store') }}" enctype="multipart/form-data" class="d-grid gap-2">
              @csrf
              <input type="text" name="title" class="form-control form-control-sm" placeholder="Project Title" required>
              <select name="category" class="form-select form-select-sm"><option value="web">Web</option><option value="app">App</option><option value="card">Card</option></select>
              <input type="text" name="short_description" class="form-control form-control-sm" placeholder="Short summary">
              <input type="text" name="technologies" class="form-control form-control-sm" placeholder="Technologies">
              <input type="url" name="project_url" class="form-control form-control-sm" placeholder="Live URL (optional)">
              <input type="file" name="image" class="form-control form-control-sm" accept="image/*">
              <button class="btn btn-accent btn-sm mt-2" type="submit">Add Project</button>
            </form>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Projects ({{ $user->projects->count() }})</h5>
            <div class="row g-3">
              @foreach($user->projects as $project)
                <div class="col-md-6">
                  <div class="border rounded p-3 d-flex justify-content-between align-items-start gap-2">
                    <div>
                      <span class="badge bg-light text-dark border mb-1">{{ $project->category }}</span>
                      <div class="fw-bold">{{ $project->title }}</div>
                      <small class="text-muted">{{ $project->short_description }}</small>
                    </div>
                    <div class="d-flex gap-1">
                      <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editProj{{ $project->id }}"><i class="bi bi-pencil"></i></button>
                      <form method="POST" action="{{ route('dashboard.projects.destroy', $project) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                    </div>
                  </div>
                </div>
                <div class="modal fade" id="editProj{{ $project->id }}" tabindex="-1">
                  <div class="modal-dialog"><div class="modal-content">
                    <form method="POST" action="{{ route('dashboard.projects.update', $project) }}" enctype="multipart/form-data">
                      @csrf @method('PUT')
                      <div class="modal-header"><h6 class="modal-title fw-bold">Edit Project</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                      <div class="modal-body d-grid gap-2">
                        <div><label class="form-label small mb-1">Title</label><input type="text" name="title" value="{{ $project->title }}" class="form-control form-control-sm" required></div>
                        <div><label class="form-label small mb-1">Category</label><select name="category" class="form-select form-select-sm"><option value="web" {{ $project->category === 'web' ? 'selected' : '' }}>Web</option><option value="app" {{ $project->category === 'app' ? 'selected' : '' }}>App</option><option value="card" {{ $project->category === 'card' ? 'selected' : '' }}>Card</option></select></div>
                        <div><label class="form-label small mb-1">Short Summary</label><input type="text" name="short_description" value="{{ $project->short_description }}" class="form-control form-control-sm"></div>
                        <div><label class="form-label small mb-1">Technologies</label><input type="text" name="technologies" value="{{ $project->technologies }}" class="form-control form-control-sm"></div>
                        <div><label class="form-label small mb-1">Live URL</label><input type="url" name="project_url" value="{{ $project->project_url }}" class="form-control form-control-sm"></div>
                        <div><label class="form-label small mb-1">Replace Image (optional)</label><input type="file" name="image" class="form-control form-control-sm" accept="image/*"></div>
                      </div>
                      <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Changes</button></div>
                    </form>
                  </div></div>
                </div>
              @endforeach
            </div>
          </div>
        </div>
      </div>

    @elseif($tab === 'services')
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Add Service</h5>
            <form method="POST" action="{{ route('dashboard.services.store') }}" class="d-grid gap-2">
              @csrf
              <input type="text" name="title" class="form-control form-control-sm" placeholder="Service Title" required>
              <input type="text" name="icon" class="form-control form-control-sm" value="bi-briefcase" placeholder="Bootstrap Icon (e.g. bi-code-slash)">
              <textarea name="description" rows="3" class="form-control form-control-sm" placeholder="Description"></textarea>
              <button class="btn btn-accent btn-sm" type="submit">Add Service</button>
            </form>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Services</h5>
            @foreach($user->services as $service)
              <div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2">
                <div><i class="bi {{ $service->icon }} text-info me-2"></i><strong>{{ $service->title }}</strong><div class="small text-muted">{{ $service->description }}</div></div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editSvc{{ $service->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.services.destroy', $service) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editSvc{{ $service->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.services.update', $service) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Service</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body d-grid gap-2">
                      <div><label class="form-label small mb-1">Title</label><input type="text" name="title" value="{{ $service->title }}" class="form-control form-control-sm" required></div>
                      <div><label class="form-label small mb-1">Icon</label><input type="text" name="icon" value="{{ $service->icon }}" class="form-control form-control-sm"></div>
                      <div><label class="form-label small mb-1">Description</label><textarea name="description" rows="3" class="form-control form-control-sm">{{ $service->description }}</textarea></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Changes</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    @elseif($tab === 'credentials')
      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-box mb-3">
            <h5 class="fw-bold mb-3">Add Certification</h5>
            <form method="POST" action="{{ route('dashboard.certifications.store') }}" class="row g-2">
              @csrf
              <div class="col-12"><input type="text" name="title" class="form-control form-control-sm" placeholder="Certification Title" required></div>
              <div class="col-md-6"><input type="text" name="issuer" class="form-control form-control-sm" placeholder="Issuer" required></div>
              <div class="col-md-6"><input type="text" name="issue_date" class="form-control form-control-sm" placeholder="Year / Date"></div>
              <div class="col-12"><button class="btn btn-accent btn-sm" type="submit">Add Certification</button></div>
            </form>
          </div>
          <div class="card-box">
            @foreach($user->certifications as $cert)
              <div class="d-flex justify-content-between border-bottom py-2 gap-2">
                <div><strong>{{ $cert->title }}</strong><div class="small text-muted">{{ $cert->issuer }} ({{ $cert->issue_date }})</div></div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editCert{{ $cert->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.certifications.destroy', $cert) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editCert{{ $cert->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.certifications.update', $cert) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Certification</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body row g-2">
                      <div class="col-12"><label class="form-label small mb-1">Title</label><input type="text" name="title" value="{{ $cert->title }}" class="form-control form-control-sm" required></div>
                      <div class="col-md-6"><label class="form-label small mb-1">Issuer</label><input type="text" name="issuer" value="{{ $cert->issuer }}" class="form-control form-control-sm" required></div>
                      <div class="col-md-6"><label class="form-label small mb-1">Issue Date</label><input type="text" name="issue_date" value="{{ $cert->issue_date }}" class="form-control form-control-sm"></div>
                      <div class="col-12"><label class="form-label small mb-1">Credential ID</label><input type="text" name="credential_id" value="{{ $cert->credential_id }}" class="form-control form-control-sm"></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Changes</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-box mb-3">
            <h5 class="fw-bold mb-3">Add Award</h5>
            <form method="POST" action="{{ route('dashboard.awards.store') }}" class="row g-2">
              @csrf
              <div class="col-12"><input type="text" name="title" class="form-control form-control-sm" placeholder="Award Title" required></div>
              <div class="col-md-6"><input type="text" name="issuer" class="form-control form-control-sm" placeholder="Issuer"></div>
              <div class="col-md-6"><input type="text" name="award_date" class="form-control form-control-sm" placeholder="Year"></div>
              <div class="col-12"><button class="btn btn-accent btn-sm" type="submit">Add Award</button></div>
            </form>
          </div>
          <div class="card-box">
            @foreach($user->awards as $award)
              <div class="d-flex justify-content-between border-bottom py-2 gap-2">
                <div><strong>{{ $award->title }}</strong><div class="small text-muted">{{ $award->issuer }} ({{ $award->award_date }})</div></div>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editAward{{ $award->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.awards.destroy', $award) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editAward{{ $award->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.awards.update', $award) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Award</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body row g-2">
                      <div class="col-12"><label class="form-label small mb-1">Title</label><input type="text" name="title" value="{{ $award->title }}" class="form-control form-control-sm" required></div>
                      <div class="col-md-6"><label class="form-label small mb-1">Issuer</label><input type="text" name="issuer" value="{{ $award->issuer }}" class="form-control form-control-sm"></div>
                      <div class="col-md-6"><label class="form-label small mb-1">Year</label><input type="text" name="award_date" value="{{ $award->award_date }}" class="form-control form-control-sm"></div>
                      <div class="col-12"><label class="form-label small mb-1">Description</label><textarea name="description" rows="2" class="form-control form-control-sm">{{ $award->description }}</textarea></div>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save Changes</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    @elseif($tab === 'socials')
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Social Links</h5>
            <form method="POST" action="{{ route('dashboard.socials.store') }}" class="d-grid gap-2 mb-3">
              @csrf
              <select name="platform" class="form-select form-select-sm"><option value="linkedin">LinkedIn</option><option value="github">GitHub</option><option value="twitter">Twitter / X</option><option value="instagram">Instagram</option><option value="facebook">Facebook</option><option value="youtube">YouTube</option><option value="website">Website</option></select>
              <input type="url" name="url" class="form-control form-control-sm" placeholder="https://..." required>
              <button class="btn btn-accent btn-sm" type="submit">Add Link</button>
            </form>
            @foreach($user->socialLinks as $social)
              <div class="d-flex justify-content-between align-items-center border-top py-2 small gap-1">
                <span><i class="{{ $social->icon_class }} me-1"></i>{{ ucfirst($social->platform) }}</span>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editSocial{{ $social->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.socials.destroy', $social) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editSocial{{ $social->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.socials.update', $social) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Social Link</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body d-grid gap-2">
                      <select name="platform" class="form-select form-select-sm">@foreach(['linkedin'=>'LinkedIn','github'=>'GitHub','twitter'=>'Twitter / X','instagram'=>'Instagram','facebook'=>'Facebook','youtube'=>'YouTube','website'=>'Website'] as $pk=>$pl)<option value="{{ $pk }}" {{ strtolower($social->platform) === $pk ? 'selected' : '' }}>{{ $pl }}</option>@endforeach</select>
                      <input type="url" name="url" value="{{ $social->url }}" class="form-control form-control-sm" required>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Profile Stats</h5>
            <form method="POST" action="{{ route('dashboard.stats.store') }}" class="d-grid gap-2 mb-3">
              @csrf
              <input type="text" name="label" class="form-control form-control-sm" placeholder="Label (e.g. Happy Clients)" required>
              <input type="number" name="value" class="form-control form-control-sm" placeholder="Count (e.g. 25)" required>
              <button class="btn btn-accent btn-sm" type="submit">Add Stat</button>
            </form>
            @foreach($user->profileStats as $stat)
              <div class="d-flex justify-content-between align-items-center border-top py-2 small gap-1">
                <span><strong>{{ $stat->value }}</strong> {{ $stat->label }}</span>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editStat{{ $stat->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.stats.destroy', $stat) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editStat{{ $stat->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.stats.update', $stat) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Stat</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body d-grid gap-2">
                      <input type="text" name="label" value="{{ $stat->label }}" class="form-control form-control-sm" required>
                      <input type="number" name="value" value="{{ $stat->value }}" class="form-control form-control-sm" required>
                      <input type="text" name="subtitle" value="{{ $stat->subtitle }}" class="form-control form-control-sm" placeholder="Subtitle">
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Testimonials</h5>
            <form method="POST" action="{{ route('dashboard.testimonials.store') }}" class="d-grid gap-2 mb-3">
              @csrf
              <input type="text" name="author_name" class="form-control form-control-sm" placeholder="Author Name" required>
              <input type="text" name="author_role" class="form-control form-control-sm" placeholder="Role / Company">
              <textarea name="quote" rows="2" class="form-control form-control-sm" placeholder="Quote" required></textarea>
              <button class="btn btn-accent btn-sm" type="submit">Add Testimonial</button>
            </form>
            @foreach($user->testimonials as $t)
              <div class="d-flex justify-content-between align-items-center border-top py-2 small gap-1">
                <span><strong>{{ $t->author_name }}</strong></span>
                <div class="d-flex gap-1">
                  <button type="button" class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editTestimonial{{ $t->id }}"><i class="bi bi-pencil"></i></button>
                  <form method="POST" action="{{ route('dashboard.testimonials.destroy', $t) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
                </div>
              </div>
              <div class="modal fade" id="editTestimonial{{ $t->id }}" tabindex="-1">
                <div class="modal-dialog"><div class="modal-content">
                  <form method="POST" action="{{ route('dashboard.testimonials.update', $t) }}">
                    @csrf @method('PUT')
                    <div class="modal-header"><h6 class="modal-title fw-bold">Edit Testimonial</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                    <div class="modal-body d-grid gap-2">
                      <input type="text" name="author_name" value="{{ $t->author_name }}" class="form-control form-control-sm" required>
                      <input type="text" name="author_role" value="{{ $t->author_role }}" class="form-control form-control-sm" placeholder="Role / Company">
                      <textarea name="quote" rows="3" class="form-control form-control-sm" required>{{ $t->quote }}</textarea>
                    </div>
                    <div class="modal-footer"><button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-accent btn-sm">Save</button></div>
                  </form>
                </div></div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

    @elseif($tab === 'themes')
      <div class="card-box">
        <h4 class="fw-bold mb-3">Select Theme &amp; Customize Colors / Fonts</h4>
        <form method="POST" action="{{ route('dashboard.appearance.update') }}" id="appearanceForm">
          @csrf
          <div class="row g-3 mb-4">
            @foreach($themes as $theme)
              @php
                $isActive = $user->selected_theme_id === $theme->id;
                $bgThumb = match($theme->slug) {
                  'modern-developer' => 'background:#0c151b;color:#e9f1f0;',
                  'executive-editorial' => 'background:#f8f6f0;color:#252820;',
                  'dark-developer' => 'background:#0d1117;color:#c9d1d9;',
                  'glassmorphic-neon' => 'background:linear-gradient(135deg,#3b0764,#0f172a);color:#fff;',
                  'corporate-executive' => 'background:#0f172a;color:#fff;',
                  'editorial-serif' => 'background:#faf8f5;color:#292524;',
                  default => 'background:#f1f5f9;color:#0f172a;',
                };
              @endphp
              <div class="col-md-6 col-lg-3">
                <div class="border rounded-3 p-3 d-flex flex-column justify-content-between h-100 {{ $isActive ? 'border-info border-2 bg-info bg-opacity-10' : 'bg-white' }}">
                  <div>
                    <div class="rounded-2 p-3 mb-2 position-relative" style="{{ $bgThumb }}min-height:84px;border:1px solid rgba(0,0,0,.08);">
                      <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="rounded-circle d-inline-block" style="width:12px;height:12px;background:{{ $theme->accent_color }};"></span>
                        <span class="badge {{ $theme->is_premium ? 'bg-warning text-dark' : 'bg-light text-dark border' }}" style="font-size:10px;">{{ $theme->is_premium ? 'Pro' : 'Free' }}</span>
                      </div>
                      <div style="height:6px;width:65%;border-radius:4px;background:{{ $theme->accent_color }};opacity:.9;margin-bottom:6px;"></div>
                      <div style="height:4px;width:90%;border-radius:4px;background:currentColor;opacity:.25;"></div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <label class="fw-bold mb-0 small" style="cursor:pointer;">
                        <input type="radio" name="selected_theme_id" value="{{ $theme->id }}" {{ $isActive ? 'checked' : '' }} class="me-1">
                        {{ $theme->name }}
                      </label>
                      @if($isActive)
                        <span class="badge bg-success" style="font-size:10px;">Active</span>
                      @endif
                    </div>
                    <div class="small text-muted mb-3" style="font-size:12px;">{{ $theme->description }}</div>
                  </div>
                  <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
                    <a href="{{ route('portfolio.show', $user->username) }}?preview=1&theme={{ $theme->slug }}" target="_blank" class="btn btn-outline-secondary btn-sm flex-fill">Preview</a>
                    <button type="button" class="btn {{ $isActive ? 'btn-success' : 'btn-accent' }} btn-sm flex-fill" onclick="const r=this.closest('.border').querySelector('input[type=radio]');r.checked=true;document.getElementById('appearanceForm').submit();">{{ $isActive ? 'Applied' : 'Apply' }}</button>
                  </div>
                </div>
              </div>
            @endforeach
          </div>

          <div class="row g-3 align-items-end">
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Primary Accent Color</label>
              <input type="color" name="primary_color" class="form-control form-control-color w-100" value="{{ $user->portfolio->primary_color ?: '#149ddd' }}">
            </div>
            <div class="col-md-3">
              <label class="form-label small fw-semibold">Secondary Color</label>
              <input type="color" name="secondary_color" class="form-control form-control-color w-100" value="{{ $user->portfolio->secondary_color ?: '#173b6c' }}">
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Font Family</label>
              <select name="font_family" class="form-select">
                @foreach(['Open Sans', 'Poppins', 'Raleway', 'Inter', 'Merriweather'] as $font)
                  <option value="{{ $font }}" {{ $user->portfolio->font_family === $font ? 'selected' : '' }}>{{ $font }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-accent w-100">Apply Theme</button>
            </div>
          </div>
        </form>
      </div>

    @elseif($tab === 'messages')
      <div class="card-box">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
          <h4 class="fw-bold mb-0">Contact Inbox</h4>
          <form method="GET" action="{{ route('dashboard') }}" class="d-flex flex-wrap gap-2">
            <input type="hidden" name="tab" value="messages">
            <input type="text" name="msg_q" value="{{ request('msg_q') }}" class="form-control form-control-sm" placeholder="Search sender or subject" style="width:180px;">
            <select name="msg_status" class="form-select form-select-sm" style="width:130px;">
              <option value="">All Status</option>
              <option value="new" {{ request('msg_status') === 'new' ? 'selected' : '' }}>New</option>
              <option value="replied" {{ request('msg_status') === 'replied' ? 'selected' : '' }}>Replied</option>
              <option value="archived" {{ request('msg_status') === 'archived' ? 'selected' : '' }}>Archived</option>
            </select>
            <button class="btn btn-outline-primary btn-sm" type="submit">Filter</button>
          </form>
        </div>
        @forelse($messages as $msg)
          <div class="border rounded p-3 mb-3 {{ $msg->is_read ? 'bg-light' : 'border-info' }}">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div><strong>{{ $msg->subject }}</strong> <span class="badge bg-secondary text-uppercase ms-1">{{ $msg->status ?? 'new' }}</span></div>
              <small class="text-muted">{{ $msg->created_at->diffForHumans() }}</small>
            </div>
            <div class="small text-muted mb-2">From: {{ $msg->sender_name }} ({{ $msg->sender_email }})</div>
            <p class="small mb-2">{{ $msg->message }}</p>
            <form method="POST" action="{{ route('dashboard.messages.update', $msg) }}" class="row g-2 align-items-center mb-2">
              @csrf @method('PUT')
              <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                  <option value="new" {{ ($msg->status ?? 'new') === 'new' ? 'selected' : '' }}>New</option>
                  <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>Replied</option>
                  <option value="archived" {{ $msg->status === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
              </div>
              <div class="col-md-7"><input type="text" name="notes" value="{{ $msg->notes }}" class="form-control form-control-sm" placeholder="Internal note..."></div>
              <div class="col-md-2"><button class="btn btn-outline-primary btn-sm w-100" type="submit">Save</button></div>
            </form>
            <div class="d-flex gap-2">
              <form method="POST" action="{{ route('dashboard.messages.read', $msg) }}">@csrf<button class="btn btn-outline-success btn-sm">{{ $msg->is_read ? 'Mark Unread' : 'Mark Read' }}</button></form>
              <form method="POST" action="{{ route('dashboard.messages.destroy', $msg) }}" onsubmit="return confirm('Delete this message?');">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form>
            </div>
          </div>
        @empty
          <p class="text-muted mb-0">No contact messages match your filter.</p>
        @endforelse
      </div>

    @elseif($tab === 'resume-manager')
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
          <h4 class="fw-bold mb-0">Resume Manager &amp; A4 Builder</h4>
          <small class="text-muted">Manage multiple resume profiles, upload CVs, restore versions, or export PDF/DOCX.</small>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="{{ route('dashboard.resume.download.pdf', ['resume_id' => $resume->id]) }}" class="btn btn-accent btn-sm"><i class="bi bi-file-earmark-pdf me-1"></i>Download PDF</a>
          <a href="{{ route('dashboard.resume.download.docx', ['resume_id' => $resume->id]) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-file-earmark-word me-1"></i>Download DOCX</a>
          <button type="button" onclick="document.getElementById('resumePreviewFrame').contentWindow.print()" class="btn btn-outline-dark btn-sm"><i class="bi bi-printer me-1"></i>Print</button>
        </div>
      </div>

      <div class="card-box mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="d-flex flex-wrap align-items-center gap-2">
            @foreach($user->resumes as $rProf)
              <a href="{{ route('dashboard', ['tab' => 'resume-manager', 'resume_id' => $rProf->id]) }}" class="btn btn-sm {{ $rProf->id === $resume->id ? 'btn-dark' : 'btn-outline-secondary' }}">
                {{ $rProf->title }} @if($rProf->is_default)<span class="badge bg-info text-dark ms-1">Default</span>@endif
              </a>
            @endforeach
            @if(!$resume->is_default)
              <form method="POST" action="{{ route('dashboard.resume.profiles.default', $resume) }}">@csrf<button class="btn btn-outline-success btn-sm">Set as Default</button></form>
              <form method="POST" action="{{ route('dashboard.resume.profiles.delete', $resume) }}" onsubmit="return confirm('Delete this resume profile?');">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete Profile</button></form>
            @endif
          </div>
          <form method="POST" action="{{ route('dashboard.resume.profiles.create') }}" class="d-flex gap-2">
            @csrf
            <input type="text" name="title" class="form-control form-control-sm" placeholder="New profile title (e.g. Backend CV)" required style="width:210px;">
            <button class="btn btn-accent btn-sm" type="submit">+ New Profile</button>
          </form>
        </div>
      </div>

      <div class="row g-4">
        <div class="col-lg-5 d-grid gap-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3"><i class="bi bi-cloud-upload text-info me-2"></i>Upload Existing Resume</h5>
            @if($resume->uploaded_file_path)
              <div class="p-3 bg-light rounded border mb-3">
                <div class="d-flex justify-content-between align-items-start gap-2">
                  <div>
                    <div class="fw-bold small text-break">{{ $resume->uploaded_file_name }}</div>
                    <span class="badge bg-info text-dark text-uppercase">{{ $resume->uploaded_file_type }}</span>
                    <span class="small text-muted ms-1">{{ $resume->formattedFileSize() }}</span>
                  </div>
                  <form method="POST" action="{{ route('dashboard.resume.uploaded.delete', ['resume_id' => $resume->id]) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger btn-sm" title="Delete uploaded resume"><i class="bi bi-trash"></i></button>
                  </form>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-3">
                  @if($resume->uploaded_file_type === 'pdf')
                    <a href="{{ route('dashboard.resume.uploaded.preview', ['resume_id' => $resume->id]) }}" target="_blank" class="btn btn-outline-dark btn-sm"><i class="bi bi-eye me-1"></i>Preview PDF</a>
                  @endif
                  <a href="{{ route('dashboard.resume.uploaded.download', ['resume_id' => $resume->id]) }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-download me-1"></i>Download Original</a>
                </div>
              </div>
            @else
              <p class="small text-muted">No custom resume file uploaded yet.</p>
            @endif

            <form method="POST" action="{{ route('dashboard.resume.upload') }}" enctype="multipart/form-data">
              @csrf
              <input type="hidden" name="resume_id" value="{{ $resume->id }}">
              <label class="form-label small fw-semibold">{{ $resume->uploaded_file_path ? 'Replace Uploaded File' : 'Select File' }} (PDF, DOC, DOCX — max 5MB)</label>
              <div class="input-group input-group-sm">
                <input type="file" name="resume_file" class="form-control" accept=".pdf,.doc,.docx" required>
                <button class="btn btn-accent" type="submit">{{ $resume->uploaded_file_path ? 'Replace' : 'Upload' }}</button>
              </div>
            </form>
          </div>

          <div class="card-box">
            <h5 class="fw-bold mb-3"><i class="bi bi-sliders text-info me-2"></i>Builder &amp; Customization</h5>
            <form method="POST" action="{{ route('dashboard.resume.settings') }}" class="row g-3">
              @csrf
              <input type="hidden" name="resume_id" value="{{ $resume->id }}">
              <div class="col-12">
                <label class="form-label small fw-semibold">Profile Title</label>
                <input type="text" name="title" value="{{ $resume->title }}" class="form-control form-control-sm">
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Template</label>
                <select name="template" class="form-select form-select-sm">
                  @foreach(\App\Models\Resume::TEMPLATES as $slug => $label)
                    <option value="{{ $slug }}" {{ $resume->template === $slug ? 'selected' : '' }}>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Font Family</label>
                <select name="font_family" class="form-select form-select-sm">
                  @foreach(['DejaVu Sans' => 'Sans (DejaVu)', 'Helvetica' => 'Helvetica', 'Times-Roman' => 'Serif (Times)', 'Courier' => 'Monospace'] as $fk => $fl)
                    <option value="{{ $fk }}" {{ $resume->font_family === $fk ? 'selected' : '' }}>{{ $fl }}</option>
                  @endforeach
                </select>
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Font Size (pt)</label>
                <input type="number" name="font_size" min="9" max="14" value="{{ $resume->font_size }}" class="form-control form-control-sm">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Primary Color</label>
                <input type="color" name="primary_color" value="{{ $resume->primary_color }}" class="form-control form-control-color form-control-sm w-100">
              </div>
              <div class="col-md-4">
                <label class="form-label small fw-semibold">Public CV Source</label>
                <select name="public_resume_source" class="form-select form-select-sm">
                  <option value="generated" {{ $resume->public_resume_source === 'generated' ? 'selected' : '' }}>Generated PDF</option>
                  <option value="uploaded" {{ $resume->public_resume_source === 'uploaded' ? 'selected' : '' }}>Uploaded File</option>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Languages</label>
                <input type="text" name="languages" value="{{ $resume->languages }}" class="form-control form-control-sm" placeholder="e.g. English, Hindi">
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Custom Summary (leave blank to use profile summary)</label>
                <textarea name="custom_summary" rows="2" class="form-control form-control-sm">{{ $resume->custom_summary }}</textarea>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold d-block">Included Sections</label>
                @php $vis = $resume->visible_sections ?? \App\Models\Resume::DEFAULT_SECTIONS; @endphp
                @foreach(\App\Models\Resume::DEFAULT_SECTIONS as $sec)
                  <div class="form-check form-check-inline">
                    <input class="form-check-input" type="checkbox" name="visible_sections[]" value="{{ $sec }}" id="sec_{{ $sec }}" {{ in_array($sec, $vis, true) ? 'checked' : '' }}>
                    <label class="form-check-label small" for="sec_{{ $sec }}">{{ ucfirst($sec) }}</label>
                  </div>
                @endforeach
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Section Order (comma-separated)</label>
                <input type="text" name="section_order_input" value="{{ implode(',', $resume->section_order ?? \App\Models\Resume::DEFAULT_SECTIONS) }}" class="form-control form-control-sm">
              </div>
              <div class="col-12">
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" name="show_photo" value="1" id="show_photo" {{ $resume->show_photo ? 'checked' : '' }}>
                  <label class="form-check-label small" for="show_photo">Show Profile Photo</label>
                </div>
                <div class="form-check form-check-inline">
                  <input class="form-check-input" type="checkbox" name="show_download_button" value="1" id="show_download_button" {{ $resume->show_download_button ? 'checked' : '' }}>
                  <label class="form-check-label small" for="show_download_button">Show Download Button on Public Portfolio</label>
                </div>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-accent w-100 btn-sm">Save &amp; Regenerate Preview</button>
              </div>
            </form>
          </div>
        </div>

        <div class="col-lg-7 d-grid gap-4">
          <div class="card-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0">Live A4 Resume Preview</h5>
              <a href="{{ route('dashboard.resume.preview', ['resume_id' => $resume->id]) }}" target="_blank" class="small text-info">Open Full Screen &rarr;</a>
            </div>
            <iframe id="resumePreviewFrame" src="{{ route('dashboard.resume.preview', ['resume_id' => $resume->id]) }}" style="width:100%;height:720px;border:1px solid #cbd5e1;border-radius:8px;background:#e2e8f0;"></iframe>
          </div>
          <div class="card-box">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <h5 class="fw-bold mb-0">Version History ({{ $resume->versions->count() }})</h5>
              <form method="POST" action="{{ route('dashboard.resume.versions.save', $resume) }}" class="d-flex gap-2">
                @csrf
                <input type="text" name="version_label" class="form-control form-control-sm" placeholder="Snapshot label (optional)">
                <button class="btn btn-outline-primary btn-sm" type="submit">Save Snapshot</button>
              </form>
            </div>
            @forelse($resume->versions as $ver)
              <div class="d-flex justify-content-between align-items-center border-top py-2 small">
                <div><strong>{{ $ver->version_label }}</strong> <span class="text-muted">({{ $ver->created_at?->diffForHumans() }})</span></div>
                <form method="POST" action="{{ route('dashboard.resume.versions.restore', $ver) }}">@csrf<button class="btn btn-outline-success btn-sm">Restore</button></form>
              </div>
            @empty
              <p class="small text-muted mb-0">No saved versions yet. Saving settings or clicking "Save Snapshot" creates a version.</p>
            @endforelse
          </div>
        </div>
      </div>
    @endif
@endsection
