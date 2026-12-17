<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Admin Panel — PortfolioHub</title>
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:400,600|Poppins:500,600,700" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <style>
    body { font-family: "Open Sans", sans-serif; background: #f1f5f9; overflow-x: clip; }
    .sidebar { width: 250px; background: #040b14; min-height: 100vh; color: #fff; position: fixed; top: 0; left: 0; z-index: 100; }
    .main-wrap { margin-left: 250px; padding: 28px; }
    .sidebar .nav-link { color: #a8a9b4; border-radius: 8px; padding: 10px 14px; margin-bottom: 4px; font-size: 14px; display: flex; align-items: center; gap: 10px; }
    .sidebar .nav-link.active, .sidebar .nav-link:hover { color: #fff; background: rgba(20,157,221,.2); }
    .card-box { background: #fff; border: 1px solid #e2e8f0; border-radius: 12px; padding: clamp(16px, 3vw, 22px); }
    @media (max-width: 991px) {
      .sidebar { position: static; width: 100%; min-height: auto; }
      .main-wrap { margin-left: 0; padding: 16px; }
    }
  </style>
</head>
<body>
  <aside class="sidebar p-3 d-flex flex-column justify-content-between">
    <div>
      <div class="d-flex align-items-center justify-content-between py-2 px-2 border-bottom border-secondary border-opacity-25 mb-3">
        <div>
          <h5 class="fw-bold mb-0"><i class="bi bi-shield-lock text-info me-2"></i>Admin Panel</h5>
          <small class="text-white-50">PortfolioHub Control</small>
        </div>
        <button class="btn btn-outline-light btn-sm d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#adminSidebarMenu" aria-label="Toggle admin menu">
          <i class="bi bi-list fs-5"></i>
        </button>
      </div>
      <div class="collapse d-lg-block" id="adminSidebarMenu">
        <nav class="nav flex-column">
          @foreach(['analytics'=>['Analytics','bi-graph-up'],'users'=>['Users','bi-people'],'portfolios'=>['Portfolios','bi-collection'],'themes'=>['Themes','bi-palette'],'plans'=>['Plans','bi-credit-card']] as $k => [$lbl, $ico])
            <a href="{{ route('admin.dashboard', ['tab' => $k]) }}" class="nav-link {{ $tab === $k ? 'active' : '' }}">
              <i class="bi {{ $ico }}"></i> {{ $lbl }}
            </a>
          @endforeach
        </nav>
        <div class="d-grid gap-2 mt-3 pt-3 border-top border-secondary border-opacity-25">
          <a href="{{ route('home') }}" class="btn btn-outline-light btn-sm">Public Site</a>
          <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-outline-danger btn-sm w-100">Logout</button></form>
        </div>
      </div>
    </div>
  </aside>

  <main class="main-wrap">
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if($tab === 'analytics')
      <h3 class="fw-bold mb-4">Platform Analytics</h3>
      <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card-box"><div class="small text-muted">Registered Users</div><div class="fs-3 fw-bold">{{ $stats['total_users'] }}</div><small class="text-success">{{ $stats['active_users'] }} active</small></div></div>
        <div class="col-md-3"><div class="card-box"><div class="small text-muted">Published Portfolios</div><div class="fs-3 fw-bold text-info">{{ $stats['published_portfolios'] }}</div></div></div>
        <div class="col-md-3"><div class="card-box"><div class="small text-muted">Total Portfolio Views</div><div class="fs-3 fw-bold">{{ $stats['total_views'] }}</div></div></div>
        <div class="col-md-3"><div class="card-box"><div class="small text-muted">Contact Messages</div><div class="fs-3 fw-bold">{{ $stats['total_messages'] }}</div></div></div>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Theme Adoption</h5>
            @foreach($themes as $theme)
              <div class="d-flex justify-content-between border-bottom py-2 small">
                <span>{{ $theme->name }}</span>
                <span class="badge bg-info text-dark">{{ $theme->users_count }} users</span>
              </div>
            @endforeach
          </div>
        </div>
        <div class="col-lg-6">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Recent Portfolio Traffic</h5>
            @forelse($recentViews as $v)
              <div class="d-flex justify-content-between border-bottom py-2 small">
                <span>/{{ $v->user?->username }}</span>
                <span class="text-muted">{{ $v->viewed_at->diffForHumans() }}</span>
              </div>
            @empty
              <p class="text-muted small mb-0">No traffic recorded yet.</p>
            @endforelse
          </div>
        </div>
      </div>

    @elseif($tab === 'users')
      <h3 class="fw-bold mb-3">Manage Users</h3>
      <form method="GET" action="{{ route('admin.dashboard') }}" class="card-box mb-3 row g-2 align-items-end">
        <input type="hidden" name="tab" value="users">
        <div class="col-md-4"><label class="form-label small mb-1">Search</label><input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Name, username or email"></div>
        <div class="col-md-3"><label class="form-label small mb-1">Status</label><select name="status" class="form-select form-select-sm"><option value="">All Statuses</option><option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option><option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option></select></div>
        <div class="col-md-3"><label class="form-label small mb-1">Plan</label><select name="plan_id" class="form-select form-select-sm"><option value="">All Plans</option>@foreach($plans as $p)<option value="{{ $p->id }}" {{ (string) request('plan_id') === (string) $p->id ? 'selected' : '' }}>{{ $p->name }}</option>@endforeach</select></div>
        <div class="col-md-2 d-flex gap-1"><button class="btn btn-primary btn-sm w-100" type="submit">Filter</button><a href="{{ route('admin.dashboard', ['tab' => 'users']) }}" class="btn btn-light btn-sm">Reset</a></div>
      </form>
      <div class="card-box table-responsive">
        <table class="table align-middle small">
          <thead><tr><th>Name</th><th>Username</th><th>Email</th><th>Plan</th><th>Portfolio</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
            @foreach($users as $u)
              <tr>
                <td class="fw-semibold">{{ $u->name }}</td>
                <td><a href="{{ route('portfolio.show', $u->username) }}" target="_blank">/{{ $u->username }}</a></td>
                <td>{{ $u->email }}</td>
                <td>
                  <form method="POST" action="{{ route('admin.users.plan', $u) }}" class="d-flex gap-1">
                    @csrf
                    <select name="plan_id" class="form-select form-select-sm" style="width:110px;">
                      @foreach($plans as $p)
                        <option value="{{ $p->id }}" {{ $u->plan_id === $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                      @endforeach
                    </select>
                    <button class="btn btn-outline-primary btn-sm">Set</button>
                  </form>
                </td>
                <td>
                  <span class="text-muted">{{ $u->skills_count }} skills &bull; {{ $u->projects_count }} proj &bull; {{ $u->resumes->count() }} CV</span>
                </td>
                <td><span class="badge {{ $u->is_active ? 'bg-success' : 'bg-danger' }}">{{ $u->is_active ? 'Active' : 'Inactive' }}</span></td>
                <td>
                  <form method="POST" action="{{ route('admin.users.toggle', $u) }}" onsubmit="return confirm('Change active status for {{ $u->username }}?');">
                    @csrf
                    <button class="btn btn-sm {{ $u->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">
                      {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                  </form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
        <div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
      </div>

    @elseif($tab === 'portfolios')
      <h3 class="fw-bold mb-4">Manage Portfolios</h3>
      <div class="card-box table-responsive">
        <table class="table align-middle small">
          <thead><tr><th>Owner</th><th>Headline</th><th>Theme</th><th>Views</th><th>Status</th><th>Action</th></tr></thead>
          <tbody>
            @foreach($users as $u)
              @if($u->portfolio)
              <tr>
                <td><a href="{{ route('portfolio.show', $u->username) }}" target="_blank" class="fw-semibold">{{ $u->portfolio->full_name }}</a></td>
                <td>{{ $u->portfolio->headline }}</td>
                <td>{{ $u->selectedTheme?->name }}</td>
                <td>{{ $u->portfolio->views_count }}</td>
                <td><span class="badge {{ $u->portfolio->is_published ? 'bg-success' : 'bg-secondary' }}">{{ $u->portfolio->is_published ? 'Published' : 'Draft' }}</span></td>
                <td>
                  <form method="POST" action="{{ route('admin.portfolios.toggle', $u->portfolio) }}">
                    @csrf
                    <button class="btn btn-sm btn-outline-dark">{{ $u->portfolio->is_published ? 'Unpublish' : 'Publish' }}</button>
                  </form>
                </td>
              </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>

    @elseif($tab === 'themes')
      <h3 class="fw-bold mb-4">Manage Themes ({{ $themes->count() }})</h3>
      <div class="card-box table-responsive">
        <table class="table align-middle small">
          <thead><tr><th>Name</th><th>Slug</th><th>Users</th><th>Tier</th><th>Status</th><th>Actions</th></tr></thead>
          <tbody>
            @foreach($themes as $theme)
              <tr>
                <td class="fw-semibold">{{ $theme->name }}</td>
                <td><code>{{ $theme->slug }}</code></td>
                <td>{{ $theme->users_count }}</td>
                <td><span class="badge {{ $theme->is_premium ? 'bg-warning text-dark' : 'bg-light text-dark border' }}">{{ $theme->is_premium ? 'Premium' : 'Free' }}</span></td>
                <td><span class="badge {{ $theme->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $theme->is_active ? 'Active' : 'Disabled' }}</span></td>
                <td class="d-flex gap-2">
                  <form method="POST" action="{{ route('admin.themes.toggle', $theme) }}">@csrf<button class="btn btn-sm btn-outline-dark">Toggle Active</button></form>
                  <form method="POST" action="{{ route('admin.themes.premium', $theme) }}">@csrf<button class="btn btn-sm btn-outline-warning">Toggle Pro</button></form>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

    @elseif($tab === 'plans')
      <h3 class="fw-bold mb-4">Subscription Plans</h3>
      <div class="row g-4">
        <div class="col-lg-4">
          <div class="card-box">
            <h5 class="fw-bold mb-3">Create Plan</h5>
            <form method="POST" action="{{ route('admin.plans.store') }}" class="d-grid gap-2">
              @csrf
              <input type="text" name="name" class="form-control form-control-sm" placeholder="Plan Name" required>
              <input type="text" name="slug" class="form-control form-control-sm" placeholder="slug-name" required>
              <input type="number" step="0.01" name="price" class="form-control form-control-sm" placeholder="Price ($)" required>
              <select name="billing_cycle" class="form-select form-select-sm"><option value="monthly">Monthly</option><option value="yearly">Yearly</option></select>
              <input type="number" name="max_projects" class="form-control form-control-sm" value="20" placeholder="Max Projects" required>
              <input type="number" name="max_skills" class="form-control form-control-sm" value="30" placeholder="Max Skills" required>
              <div class="form-check"><input type="checkbox" name="premium_themes" value="1" class="form-check-input" id="premCheck"><label for="premCheck" class="form-check-label small">Include Premium Themes</label></div>
              <button class="btn btn-primary btn-sm" type="submit">Create Plan</button>
            </form>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="card-box table-responsive">
            <table class="table align-middle small">
              <thead><tr><th>Plan</th><th>Price</th><th>Limits</th><th>Users</th><th>Status</th><th>Action</th></tr></thead>
              <tbody>
                @foreach($plans as $plan)
                  <tr>
                    <td class="fw-bold">{{ $plan->name }}</td>
                    <td>${{ $plan->price }} / {{ $plan->billing_cycle }}</td>
                    <td>{{ $plan->max_projects }} projects, {{ $plan->max_skills }} skills</td>
                    <td>{{ $plan->users_count }}</td>
                    <td><span class="badge {{ $plan->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $plan->is_active ? 'Active' : 'Disabled' }}</span></td>
                    <td>
                      <form method="POST" action="{{ route('admin.plans.toggle', $plan) }}">@csrf<button class="btn btn-sm btn-outline-dark">Toggle</button></form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    @endif
  </main>
  <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
