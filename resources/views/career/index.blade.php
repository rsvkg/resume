<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>AI Career Intelligence — {{ $user->name }} | PortfolioHub</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600|Poppins:500,600,700" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <style>
    body { font-family: "Open Sans", sans-serif; background: #f5f8fd; color: #272829; overflow-x: clip; }
    .sidebar { width: 270px; background: #040b14; min-height: 100vh; color: #fff; position: fixed; top: 0; left: 0; overflow-y: auto; z-index: 100; }
    .main-wrap { margin-left: 270px; padding: 28px; }
    .sidebar .nav-link { color: #a8a9b4; border-radius: 8px; padding: 9px 14px; margin-bottom: 4px; font-size: 13.5px; display: flex; align-items: center; gap: 10px; }
    .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(20, 157, 221, 0.18); }
    .sidebar .nav-link.active i { color: #149ddd; }
    .card-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: clamp(16px, 3vw, 22px); }
    .btn-accent { background: #149ddd; color: #fff; border: none; }
    .btn-accent:hover { background: #0f88c2; color: #fff; }
    @media (max-width: 991px) {
      .sidebar { position: static; width: 100%; min-height: auto; }
      .main-wrap { margin-left: 0; padding: 16px; }
    }
  </style>
</head>
<body>
  <aside class="sidebar p-3 d-flex flex-column justify-content-between">
    <div>
      <div class="d-flex d-lg-none align-items-center justify-content-between py-1">
        <div class="fw-bold small"><i class="bi bi-stars text-info me-1"></i>AI Career Intelligence</div>
        <button class="btn btn-outline-light btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#careerSidebarMenu" aria-label="Toggle menu">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>
      <div class="d-none d-lg-block py-3 px-2 border-bottom border-secondary border-opacity-25 mb-3">
        <h6 class="fw-bold mb-0"><i class="bi bi-stars text-info me-2"></i>AI Career Intelligence</h6>
        <small class="text-info text-capitalize">{{ $tier }} Plan</small>
      </div>

      @php
        $subs = [
          'dashboard' => ['Career Dashboard', 'bi-speedometer2'],
          'analyzer' => ['CV Analyzer', 'bi-file-earmark-text'],
          'ats' => ['ATS Resume Score', 'bi-check2-circle'],
          'jobs' => ['Job Recommendations', 'bi-briefcase'],
          'roles' => ['Career Path Suggestions', 'bi-signpost-split'],
          'gaps' => ['Skill Gap Analysis', 'bi-diagram-3'],
          'trends' => ['Future Market Trends', 'bi-graph-up-arrow'],
          'roadmap' => ['Learning Roadmap', 'bi-map'],
          'saved' => ['Saved Jobs', 'bi-bookmark-heart'],
          'assistant' => ['AI Career Assistant', 'bi-chat-dots'],
          'reports' => ['Career Reports', 'bi-file-earmark-pdf'],
        ];
      @endphp

      <div class="collapse d-lg-block mt-2 mt-lg-0" id="careerSidebarMenu">
        <nav class="nav flex-column">
          @foreach($subs as $k => [$lbl, $ico])
            <a href="{{ route('career.index', ['sub' => $k]) }}" class="nav-link {{ $sub === $k ? 'active' : '' }}">
              <i class="bi {{ $ico }}"></i> <span>{{ $lbl }}</span>
            </a>
          @endforeach
        </nav>
        <div class="pt-3 mt-3 border-top border-secondary border-opacity-25 d-grid gap-2">
          <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm"><i class="bi bi-arrow-left me-1"></i>Main Dashboard</a>
        </div>
      </div>
    </div>
  </aside>

  <main class="main-wrap">
    @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if(session('warning'))<div class="alert alert-warning alert-dismissible fade show">{{ session('warning') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif

    @if($sub === 'dashboard')
      <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
          <h3 class="fw-bold mb-0">Career Intelligence Overview</h3>
          <small class="text-muted">Plan: <strong class="text-uppercase">{{ $tier }}</strong> &bull; Analyses used: {{ $user->careerAnalyses->count() }}/{{ $analysisLimit ?? '∞' }}</small>
        </div>
        <a href="{{ route('career.index', ['sub' => 'analyzer']) }}" class="btn btn-accent btn-sm">Run New CV Analysis</a>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-md-3"><div class="card-box"><div class="small text-muted">Latest ATS Score</div><div class="fs-3 fw-bold text-info">{{ $latestAnalysis ? $latestAnalysis->ats_score . '/100' : '—' }}</div></div></div>
        <div class="col-6 col-md-3"><div class="card-box"><div class="small text-muted">Top Role Match</div><div class="fs-6 fw-bold mt-2">{{ $user->careerRecommendations->first()?->role_title ?? 'Run Analysis' }}</div></div></div>
        <div class="col-6 col-md-3"><div class="card-box"><div class="small text-muted">Job Matches</div><div class="fs-3 fw-bold">{{ $jobs->count() }}</div></div></div>
        <div class="col-6 col-md-3"><div class="card-box"><div class="small text-muted">Saved Jobs</div><div class="fs-3 fw-bold text-success">{{ $user->savedJobs->count() }}</div></div></div>
      </div>

      <div class="card-box">
        <h5 class="fw-bold mb-3">Location, Salary &amp; Career Preferences</h5>
        <form method="POST" action="{{ route('career.preferences.save') }}" class="row g-3">
          @csrf
          <div class="col-md-3"><label class="form-label small fw-semibold">Country</label><input type="text" name="country" value="{{ $pref->country }}" class="form-control form-control-sm" required></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">State</label><input type="text" name="state" value="{{ $pref->state }}" class="form-control form-control-sm"></div>
          <div class="col-md-3">
            <label class="form-label small fw-semibold">Primary City</label>
            <input type="text" name="city" list="indianCitiesList" value="{{ $pref->city }}" class="form-control form-control-sm">
            <datalist id="indianCitiesList">@foreach($indianCities as $c)<option value="{{ $c }}">@endforeach</datalist>
          </div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Preferred Locations</label><input type="text" name="preferred_locations" value="{{ $pref->preferred_locations }}" class="form-control form-control-sm" placeholder="Chandigarh, Noida, Remote"></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Work Mode</label><select name="work_mode" class="form-select form-select-sm">@foreach(['any'=>'Any','remote'=>'Remote','hybrid'=>'Hybrid','onsite'=>'On-site'] as $wk=>$wl)<option value="{{ $wk }}" {{ $pref->work_mode === $wk ? 'selected' : '' }}>{{ $wl }}</option>@endforeach</select></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Experience Level</label><select name="experience_level" class="form-select form-select-sm">@foreach(['entry'=>'Entry','mid'=>'Mid','senior'=>'Senior','lead'=>'Lead'] as $ek=>$el)<option value="{{ $ek }}" {{ $pref->experience_level === $ek ? 'selected' : '' }}>{{ $el }}</option>@endforeach</select></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Job Type</label><select name="job_type" class="form-select form-select-sm">@foreach(['full-time'=>'Full-time','part-time'=>'Part-time','contract'=>'Contract','internship'=>'Internship'] as $jk=>$jl)<option value="{{ $jk }}" {{ $pref->job_type === $jk ? 'selected' : '' }}>{{ $jl }}</option>@endforeach</select></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Target Role</label><input type="text" name="target_role" value="{{ $pref->target_role }}" class="form-control form-control-sm"></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Min Salary (INR)</label><input type="number" name="expected_salary_min" value="{{ $pref->expected_salary_min }}" class="form-control form-control-sm"></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Max Salary (INR)</label><input type="number" name="expected_salary_max" value="{{ $pref->expected_salary_max }}" class="form-control form-control-sm"></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Radius (km)</label><input type="number" name="search_radius_km" value="{{ $pref->search_radius_km }}" class="form-control form-control-sm"></div>
          <div class="col-md-3"><label class="form-label small fw-semibold">Industry</label><input type="text" name="preferred_industry" value="{{ $pref->preferred_industry }}" class="form-control form-control-sm"></div>
          <div class="col-12">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="ai_consent_given" value="1" id="aiConsentPref" {{ $pref->ai_consent_given ? 'checked' : '' }}>
              <label class="form-check-label small" for="aiConsentPref">I consent to sending my resume text to an external AI provider (if configured); otherwise local analysis is used.</label>
            </div>
          </div>
          <div class="col-12"><button class="btn btn-accent btn-sm px-4" type="submit">Save Preferences</button></div>
        </form>
      </div>

    @elseif($sub === 'analyzer')
      <div class="row g-4">
        <div class="col-lg-5">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Analyze CV or Portfolio Profile</h5>
            <form method="POST" action="{{ route('career.analyze') }}" enctype="multipart/form-data" class="d-grid gap-3">
              @csrf
              <div>
                <label class="form-label small fw-semibold">Analysis Source</label>
                <select name="source_type" class="form-select form-select-sm" id="cvSourceSelect" onchange="document.getElementById('cvUploadWrap').style.display=this.value==='upload'?'block':'none';document.getElementById('existingResumeWrap').style.display=this.value==='uploaded_resume'?'block':'none';">
                  <option value="profile">Existing PortfolioHub Profile</option>
                  <option value="uploaded_resume">Existing Uploaded Resume</option>
                  <option value="upload">Upload New PDF / DOCX</option>
                </select>
              </div>
              <div id="existingResumeWrap" style="display:none;">
                <label class="form-label small fw-semibold">Select Resume Profile</label>
                <select name="resume_id" class="form-select form-select-sm">
                  @foreach($user->resumes as $r)
                    <option value="{{ $r->id }}">{{ $r->title }} ({{ $r->uploaded_file_name ?: 'No file uploaded' }})</option>
                  @endforeach
                </select>
              </div>
              <div id="cvUploadWrap" style="display:none;">
                <label class="form-label small fw-semibold">Upload PDF or DOCX (max 5MB)</label>
                <input type="file" name="cv_file" class="form-control form-control-sm" accept=".pdf,.docx">
              </div>
              <div>
                <label class="form-label small fw-semibold">Target Job Role</label>
                <input type="text" name="target_role" value="{{ $pref->target_role ?: 'Laravel Developer' }}" class="form-control form-control-sm">
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="ai_consent" value="1" id="aiConsentAnalyze" {{ $pref->ai_consent_given ? 'checked' : '' }}>
                <label class="form-check-label small" for="aiConsentAnalyze">Allow external AI provider if configured</label>
              </div>
              <button type="submit" class="btn btn-accent btn-sm">Run CV Analysis</button>
            </form>
          </div>
        </div>

        <div class="col-lg-7">
          <div class="card-box">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold mb-0">Extracted CV Details</h5>
              @if($latestAnalysis)
                <form method="POST" action="{{ route('career.analyses.destroy', $latestAnalysis) }}" onsubmit="return confirm('Delete this analysis?');">
                  @csrf @method('DELETE')
                  <button class="btn btn-outline-danger btn-sm">Delete Analysis</button>
                </form>
              @endif
            </div>
            @if($latestAnalysis?->result)
              @php $res = $latestAnalysis->result; @endphp
              <form method="POST" action="{{ route('career.results.update', $res) }}" class="row g-2">
                @csrf @method('PUT')
                <div class="col-md-6"><label class="form-label small mb-1">Name</label><input type="text" name="extracted_name" value="{{ $res->extracted_name }}" class="form-control form-control-sm"></div>
                <div class="col-md-6"><label class="form-label small mb-1">Experience (Years)</label><input type="number" step="0.1" name="total_experience_years" value="{{ $res->total_experience_years }}" class="form-control form-control-sm"></div>
                <div class="col-12"><label class="form-label small mb-1">Summary</label><textarea name="extracted_summary" rows="2" class="form-control form-control-sm">{{ $res->extracted_summary }}</textarea></div>
                <div class="col-12"><label class="form-label small mb-1">Technical Skills (comma-separated)</label><input type="text" name="technical_skills_csv" value="{{ implode(', ', $res->technical_skills ?? []) }}" class="form-control form-control-sm"></div>
                <div class="col-12"><label class="form-label small mb-1">Soft Skills (comma-separated)</label><input type="text" name="soft_skills_csv" value="{{ implode(', ', $res->soft_skills ?? []) }}" class="form-control form-control-sm"></div>
                <div class="col-12"><button class="btn btn-outline-primary btn-sm mt-2" type="submit">Save Extracted Details</button></div>
              </form>
            @else
              <p class="text-muted small mb-0">Run a CV analysis to view and edit extracted details.</p>
            @endif
          </div>
        </div>
      </div>

    @elseif($sub === 'ats')
      <div class="card-box">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
          <div>
            <h4 class="fw-bold mb-0">ATS Resume Score</h4>
            <small class="text-muted">Estimated compatibility score — not a guarantee of passing any specific employer's ATS.</small>
          </div>
          <a href="{{ route('dashboard', ['tab' => 'resume-manager']) }}" class="btn btn-accent btn-sm">Improve &amp; Export PDF/DOCX</a>
        </div>
        @if($latestAnalysis)
          <div class="p-3 bg-light rounded border mb-4 d-flex flex-wrap align-items-center justify-content-between gap-2">
            <div><div class="small text-muted">Overall Estimated Compatibility</div><div class="display-6 fw-bold text-info">{{ $latestAnalysis->ats_score }}/100</div></div>
            <div class="small text-muted">Target Role: <strong>{{ $latestAnalysis->target_role }}</strong> &bull; Engine: {{ $latestAnalysis->ai_provider_used }}</div>
          </div>
          <div class="row g-3 mb-4">
            @foreach(($latestAnalysis->category_scores ?? []) as $cat => $val)
              <div class="col-md-6">
                <div class="d-flex justify-content-between small fw-semibold mb-1"><span>{{ ucwords(str_replace('_', ' ', $cat)) }}</span><span>{{ $val }}%</span></div>
                <div class="progress" style="height:8px;"><div class="progress-bar bg-info" style="width:{{ $val }}%"></div></div>
              </div>
            @endforeach
          </div>
          @if(!empty($latestAnalysis->missing_keywords))
            <div class="mb-3"><strong>Missing Keywords:</strong> @foreach($latestAnalysis->missing_keywords as $kw)<span class="badge bg-warning text-dark me-1">{{ $kw }}</span>@endforeach</div>
          @endif
          @if(!empty($latestAnalysis->recommendations))
            <h6 class="fw-bold">Recommendations</h6>
            <ul class="small">@foreach($latestAnalysis->recommendations as $rec)<li>{{ $rec }}</li>@endforeach</ul>
          @endif
          @if(!empty($latestAnalysis->before_after_tips))
            <h6 class="fw-bold">Before / After Examples</h6>
            @foreach($latestAnalysis->before_after_tips as $tip)
              <div class="border rounded p-2 mb-2 small">
                <div class="text-danger"><strong>Before:</strong> {{ $tip['before'] }}</div>
                <div class="text-success"><strong>After:</strong> {{ $tip['after'] }}</div>
              </div>
            @endforeach
          @endif
        @else
          <p class="text-muted mb-0">No ATS evaluation yet. <a href="{{ route('career.index', ['sub' => 'analyzer']) }}">Run CV Analyzer</a> first.</p>
        @endif
      </div>

    @elseif($sub === 'jobs')
      <div class="card-box mb-4">
        <h4 class="fw-bold mb-3">Location-Based Live Job Recommendations</h4>
        <form method="POST" action="{{ route('career.jobs.search') }}" class="row g-2 align-items-end">
          @csrf
          <div class="col-md-4"><label class="form-label small mb-1">Target Role</label><input type="text" name="target_role" value="{{ $pref->target_role }}" class="form-control form-control-sm"></div>
          <div class="col-md-3">
            <label class="form-label small mb-1">City (India / Remote)</label>
            <select name="city" class="form-select form-select-sm">@foreach($indianCities as $c)<option value="{{ $c }}" {{ $pref->city === $c ? 'selected' : '' }}>{{ $c }}</option>@endforeach</select>
          </div>
          <div class="col-md-3"><label class="form-label small mb-1">Work Mode</label><select name="work_mode" class="form-select form-select-sm">@foreach(['any'=>'Any','remote'=>'Remote','hybrid'=>'Hybrid','onsite'=>'On-site'] as $wk=>$wl)<option value="{{ $wk }}" {{ $pref->work_mode === $wk ? 'selected' : '' }}>{{ $wl }}</option>@endforeach</select></div>
          <div class="col-md-2"><button class="btn btn-accent btn-sm w-100" type="submit">Fetch Live Jobs</button></div>
        </form>
      </div>

      @if($jobs->isNotEmpty())
        <div class="row g-3">
          @foreach($jobs as $job)
            <div class="col-md-6">
              <div class="card-box h-100 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                    <h6 class="fw-bold mb-0">{{ $job->title }}</h6>
                    <span class="badge bg-info text-dark">{{ $job->match_percentage }}% Match</span>
                  </div>
                  <div class="small text-muted mb-2">{{ $job->company }} &bull; {{ $job->location }} &bull; {{ ucfirst($job->work_mode) }}</div>
                  <p class="small mb-2">{{ $job->description_summary }}</p>
                  <div class="small text-muted mb-2">Source: {{ $job->source_name }} @if($job->posted_at)&bull; {{ $job->posted_at }}@endif</div>
                </div>
                <div class="d-flex gap-2 pt-2 border-top">
                  @if($job->apply_url)<a href="{{ $job->apply_url }}" target="_blank" rel="noopener" class="btn btn-accent btn-sm">Apply &nearr;</a>@endif
                  <form method="POST" action="{{ route('career.jobs.save') }}">
                    @csrf
                    <input type="hidden" name="job_recommendation_id" value="{{ $job->id }}">
                    <input type="hidden" name="title" value="{{ $job->title }}">
                    <input type="hidden" name="company" value="{{ $job->company }}">
                    <input type="hidden" name="location" value="{{ $job->location }}">
                    <input type="hidden" name="source_name" value="{{ $job->source_name }}">
                    <input type="hidden" name="apply_url" value="{{ $job->apply_url }}">
                    <button class="btn btn-outline-secondary btn-sm" type="submit">Save Job</button>
                  </form>
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="card-box">
          <div class="alert alert-info small mb-3">
            Live job API listings are shown here when <code>ADZUNA_APP_ID</code>, <code>JSEARCH_API_KEY</code>, or the Remotive public feed is reachable. Showing regional <strong>Market Insights</strong> below instead of synthetic job listings.
          </div>
          <div class="row g-3">
            @foreach($snapshots->take(4) as $snap)
              <div class="col-md-6">
                <div class="border rounded p-3">
                  <div class="fw-bold">{{ $snap->role_title }} &mdash; {{ $snap->city }}</div>
                  <div class="small text-muted">Demand Score: {{ $snap->demand_score }}/100 &bull; Salary Band: {{ number_format((int) $snap->salary_min) }}–{{ number_format((int) $snap->salary_max) }} {{ $snap->salary_currency }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      @endif

    @elseif($sub === 'roles')
      <h4 class="fw-bold mb-3">AI Career Path Recommendations</h4>
      <div class="row g-3">
        @forelse($user->careerRecommendations as $rec)
          <div class="col-md-6">
            <div class="card-box h-100">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="fw-bold mb-0">{{ $rec->role_title }}</h5>
                <span class="badge bg-info text-dark">{{ $rec->readiness_percentage }}% Ready</span>
              </div>
              <p class="small text-muted mb-2">{{ $rec->match_reason }}</p>
              <div class="small mb-2"><strong>Possessed:</strong> {{ implode(', ', $rec->matched_skills ?? []) ?: '—' }}</div>
              <div class="small mb-2"><strong>Missing:</strong> {{ implode(', ', $rec->missing_skills ?? []) ?: 'None' }}</div>
              <div class="small text-muted"><strong>Progression:</strong> {{ $rec->career_progression }}</div>
            </div>
          </div>
        @empty
          <div class="col-12"><div class="card-box text-muted">Run CV Analyzer to generate role recommendations.</div></div>
        @endforelse
      </div>

    @elseif($sub === 'gaps')
      <div class="card-box mb-4">
        <h4 class="fw-bold mb-3">Skill Gap Analysis</h4>
        <form method="POST" action="{{ route('career.skill-gap') }}" class="d-flex flex-wrap gap-2">
          @csrf
          <select name="target_role" class="form-select form-select-sm" style="max-width:260px;">
            @foreach($availableRoles as $rName)<option value="{{ $rName }}" {{ ($latestGap?->target_role ?? $pref->target_role) === $rName ? 'selected' : '' }}>{{ $rName }}</option>@endforeach
          </select>
          <button class="btn btn-accent btn-sm" type="submit">Analyze Skill Gap &amp; Build Roadmap</button>
        </form>
      </div>
      @if($latestGap)
        <div class="card-box">
          <h5 class="fw-bold mb-3">{{ $latestGap->target_role }} (Est. {{ $latestGap->estimated_hours }} hrs)</h5>
          <div class="row g-3 small">
            <div class="col-md-4"><strong>Mastered</strong><ul class="mt-1">@foreach(($latestGap->mastered_skills ?? []) as $s)<li>{{ $s }}</li>@endforeach</ul></div>
            <div class="col-md-4"><strong>Improving</strong><ul class="mt-1">@foreach(($latestGap->improving_skills ?? []) as $s)<li>{{ $s }}</li>@endforeach</ul></div>
            <div class="col-md-4"><strong>Missing</strong><ul class="mt-1">@foreach(($latestGap->missing_skills ?? []) as $s)<li>{{ $s }} ({{ $latestGap->priority_map[$s] ?? 'Medium' }})</li>@endforeach</ul></div>
          </div>
        </div>
      @endif

    @elseif($sub === 'trends')
      <div class="card-box mb-4">
        <h4 class="fw-bold mb-1">Job Market Intelligence &amp; Future Outlook</h4>
        <p class="small text-muted mb-3">Future forecasts are scenario-based estimates with confidence levels, not guaranteed outcomes.</p>
        @foreach($marketSources as $src)
          <div class="small text-muted">Source: <a href="{{ $src->source_url }}" target="_blank" rel="noopener">{{ $src->name }}</a> &bull; Collected: {{ $src->last_collected_at?->format('Y-m-d') }}</div>
        @endforeach
      </div>
      <div class="row g-3">
        @foreach($snapshots as $snap)
          <div class="col-md-6">
            <div class="card-box h-100">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold mb-0">{{ $snap->role_title }} &mdash; {{ $snap->city }}</h6>
                <span class="badge bg-light text-dark border">Demand {{ $snap->demand_score }}/100</span>
              </div>
              <div class="small text-muted mb-2">Salary Band: {{ number_format((int) $snap->salary_min) }}–{{ number_format((int) $snap->salary_max) }} {{ $snap->salary_currency }} &bull; Remote: {{ $snap->remote_share_pct }}% &bull; Confidence: <strong>{{ $snap->confidence_level }}</strong></div>
              <div class="small mb-2"><strong>Top Skills:</strong> {{ implode(', ', $snap->top_skills ?? []) }}</div>
              <div class="small mb-2"><strong>Emerging:</strong> {{ implode(', ', $snap->emerging_skills ?? []) }}</div>
              <div class="small text-muted"><strong>6M Outlook:</strong> {{ $snap->forecast_6m['outlook'] ?? '' }} | <strong>3Y:</strong> {{ $snap->forecast_3y['outlook'] ?? '' }}</div>
            </div>
          </div>
        @endforeach
      </div>

    @elseif($sub === 'roadmap')
      <h4 class="fw-bold mb-3">Learning Roadmap &amp; Career Comparison</h4>
      <div class="row g-3 mb-4">
        @forelse($user->learningRoadmaps as $rm)
          <div class="col-md-6 col-lg-3">
            <div class="card-box h-100">
              <span class="badge bg-info text-dark mb-2">{{ $rm->horizon_days }}-Day Plan</span>
              <h6 class="fw-bold">{{ $rm->target_role }}</h6>
              <ul class="small ps-3 mb-0">@foreach(($rm->milestones ?? []) as $m)<li>{{ $m }}</li>@endforeach</ul>
            </div>
          </div>
        @empty
          <div class="col-12"><div class="card-box text-muted">Generate a Skill Gap Analysis to build your 30/60/90/180-day roadmap.</div></div>
        @endforelse
      </div>

      <div class="card-box table-responsive">
        <h5 class="fw-bold mb-3">Career Path Comparison</h5>
        <table class="table table-sm align-middle small">
          <thead><tr><th>Role</th><th>Compatibility</th><th>Salary Band</th><th>Experience</th><th>Difficulty</th><th>Missing Skills</th></tr></thead>
          <tbody>
            @foreach($comparison as $cmp)
              <tr>
                <td class="fw-bold">{{ $cmp['role'] }}</td>
                <td><span class="badge bg-info text-dark">{{ $cmp['compatibility'] }}%</span></td>
                <td>{{ $cmp['salary_inr'] }}</td>
                <td>{{ $cmp['experience'] }}</td>
                <td>{{ $cmp['difficulty'] }}</td>
                <td>{{ implode(', ', $cmp['missing_skills']) ?: 'None' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    @elseif($sub === 'saved')
      <div class="card-box">
        <h4 class="fw-bold mb-3">Saved Jobs Tracker</h4>
        @forelse($user->savedJobs as $sj)
          <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start gap-2">
              <div><strong>{{ $sj->title }}</strong> &mdash; {{ $sj->company }} <div class="small text-muted">{{ $sj->location }}</div></div>
              <form method="POST" action="{{ route('career.saved.destroy', $sj) }}">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm"><i class="bi bi-trash"></i></button></form>
            </div>
            <form method="POST" action="{{ route('career.saved.update', $sj) }}" class="row g-2 mt-2">
              @csrf @method('PUT')
              <div class="col-md-3"><select name="status" class="form-select form-select-sm">@foreach(['saved'=>'Saved','applied'=>'Applied','interviewing'=>'Interviewing','archived'=>'Archived'] as $sk=>$sl)<option value="{{ $sk }}" {{ $sj->status === $sk ? 'selected' : '' }}>{{ $sl }}</option>@endforeach</select></div>
              <div class="col-md-7"><input type="text" name="notes" value="{{ $sj->notes }}" class="form-control form-control-sm" placeholder="Application notes..."></div>
              <div class="col-md-2"><button class="btn btn-outline-primary btn-sm w-100" type="submit">Update</button></div>
            </form>
          </div>
        @empty
          <p class="text-muted mb-0">No saved jobs yet.</p>
        @endforelse
      </div>

    @elseif($sub === 'assistant')
      <div class="card-box">
        <h4 class="fw-bold mb-3">AI Career Assistant @if($tier !== 'premium')<span class="badge bg-warning text-dark ms-1">Enterprise / Premium</span>@endif</h4>
        <form method="POST" action="{{ route('career.assistant') }}" class="d-flex gap-2 mb-4">
          @csrf
          <input type="text" name="question" class="form-control" placeholder="Ask about your CV, next skills, cities, or salary growth..." required>
          <button class="btn btn-accent px-4" type="submit">Ask</button>
        </form>
        @forelse($user->careerAssistantMessages as $chat)
          <div class="border rounded p-3 mb-3 bg-light">
            <div class="fw-bold small mb-1">You: {{ $chat->question }}</div>
            <div class="small" style="white-space:pre-line;">{{ $chat->answer }}</div>
            <div class="text-muted mt-1" style="font-size:11px;">Engine: {{ $chat->provider }} &bull; {{ $chat->created_at->diffForHumans() }}</div>
          </div>
        @empty
          <p class="text-muted small mb-0">Ask a question above to get career guidance grounded in your profile.</p>
        @endforelse
      </div>

    @elseif($sub === 'reports')
      <div class="card-box">
        <h4 class="fw-bold mb-2">Downloadable Career Intelligence Report (PDF)</h4>
        <p class="small text-muted mb-3">Includes your CV analysis, estimated ATS score, skill gaps, career recommendations, learning roadmap, and market outlook.</p>
        <a href="{{ route('career.report.pdf') }}" class="btn btn-accent"><i class="bi bi-file-earmark-pdf me-1"></i>Download Career Report PDF</a>
      </div>
    @endif
  </main>

  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
