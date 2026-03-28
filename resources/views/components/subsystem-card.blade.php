<div class="col-md-4">
  <div class="card h-100 border-{{ $border }} subsystem-card">
    <div class="card-body text-center">
      <i class="bi {{ $icon }} display-4 {{ $iconClass }} mb-3"></i>
      <h5 class="card-title">{{ $title }}</h5>
      <p class="card-text text-muted small">{{ $text }}</p>
      <a href="{{ $href }}" class="btn {{ $btnClass }}">
        <i class="bi bi-arrow-right me-1"></i> {{ __('messages.enter') }}
      </a>
    </div>
  </div>
</div>
