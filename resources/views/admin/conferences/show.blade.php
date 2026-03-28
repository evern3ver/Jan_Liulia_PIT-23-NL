@extends('layouts.app')

@section('title', $conference->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.conferences.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> {{ __('messages.back') }}
    </a>
</div>

<div class="row">
    {{-- Conference Details --}}
    <div class="col-md-7">
        <div class="card mb-4">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="bi bi-calendar-event me-2"></i>
                    {{ $conference->title }}
                </h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.conferences.edit', $conference->id) }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        {{ __('messages.edit') }}
                    </a>
                    @if(!$conference->is_past)
                    <form action="{{ route('admin.conferences.destroy', $conference->id) }}" method="POST"
                          onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>
                            {{ __('messages.delete') }}
                        </button>
                    </form>
                    @endif
                </div>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <span class="badge {{ $conference->is_past ? 'bg-secondary' : 'bg-success' }}">
                        {{ $conference->is_past ? __('messages.past_conference') : __('messages.upcoming_conference') }}
                    </span>
                </div>

                <h5>{{ __('messages.description') }}</h5>
                <p class="text-muted mb-4">{{ $conference->description }}</p>

                <hr>

                <div class="row mt-3">
                    <div class="col-md-6">
                        <p class="mb-3">
                            <i class="bi bi-person-video3 text-primary me-2"></i>
                            <strong>{{ __('messages.lecturers') }}:</strong><br>
                            <span class="text-muted">{{ $conference->lecturers }}</span>
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-calendar text-primary me-2"></i>
                            <strong>{{ __('messages.date') }}:</strong><br>
                            <span class="text-muted">{{ $conference->date }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-3">
                            <i class="bi bi-clock text-primary me-2"></i>
                            <strong>{{ __('messages.time') }}:</strong><br>
                            <span class="text-muted">{{ $conference->time }}</span>
                        </p>
                        <p class="mb-3">
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <strong>{{ __('messages.address') }}:</strong><br>
                            <span class="text-muted">{{ $conference->address }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Participants List --}}
    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5 class="mb-0 d-flex align-items-center justify-content-between">
                    <span>
                        <i class="bi bi-people me-2"></i>
                        {{ __('messages.participants_list') }}
                    </span>
                    <span class="badge bg-light text-dark">
                        {{ $conference->users->count() }}
                    </span>
                </h5>
            </div>

            <div class="card-body">
                @if($conference->users->count() > 0)
                <div class="list-group list-group-flush">
                    @foreach($conference->users as $participant)
                    <div class="list-group-item d-flex align-items-center">
                        <i class="bi bi-person-circle text-muted me-3 fs-4"></i>
                        <div class="text-truncate">
                            <strong>{{ $participant->full_name }}</strong><br>
                            <small class="text-muted">{{ $participant->email }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="text-center text-muted py-4">
                    <i class="bi bi-people display-4 mb-3"></i>
                    <p class="mb-0">{{ __('messages.no_participants') }}</p>
                </div>
                @endif
            </div>

            <div class="card-footer bg-light">
                <small class="text-muted">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ __('messages.registered_count') }}: {{ $conference->registered }} / {{ $conference->max_participants }}
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
