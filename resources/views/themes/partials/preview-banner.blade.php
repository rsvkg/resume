@if(!empty($isPreview))
  <div style="position:fixed;top:14px;right:14px;z-index:9999;">
    <a href="{{ route('dashboard') }}" class="btn btn-dark btn-sm shadow rounded-pill px-3">
      <i class="bi bi-arrow-left me-1"></i> Back to Dashboard (Preview)
    </a>
  </div>
@endif
