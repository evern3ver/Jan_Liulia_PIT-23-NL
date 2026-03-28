@extends('layouts.app')

@section('title', $conference->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('client.conferences.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('messages.back') }}
    </a>
</div>

<div class="card shadow">
    <div class="card-header bg-success text-white">
        <h3 class="mb-0">
            <i class="bi bi-calendar-event me-2"></i>
            {{ $conference->title }}
        </h3>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-8">
                <h5>{{ __('messages.description') }}</h5>
                <p class="text-muted">{{ $conference->description }}</p>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <p>
                            <i class="bi bi-person-video3 text-primary me-2"></i>
                            <strong>{{ __('messages.lecturers') }}:</strong><br>
                            <span class="text-muted">{{ $conference->lecturers }}</span>
                        </p>
                        <p>
                            <i class="bi bi-calendar text-primary me-2"></i>
                            <strong>{{ __('messages.date') }}:</strong><br>
                            <span class="text-muted">{{ $conference->date }}</span>
                        </p>
                        <p>
                            <i class="bi bi-clock text-primary me-2"></i>
                            <strong>{{ __('messages.time') }}:</strong><br>
                            <span class="text-muted">{{ $conference->time }}</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p>
                            <i class="bi bi-geo-alt text-primary me-2"></i>
                            <strong>{{ __('messages.address') }}:</strong><br>
                            <span class="text-muted">{{ $conference->address }}</span>
                        </p>
                        <p>
                            <i class="bi bi-people text-primary me-2"></i>
                            <strong>{{ __('messages.max_participants') }}:</strong><br>
                            <span class="text-muted">{{ $conference->max_participants }}</span>
                        </p>
                        <p>
                            <i class="bi bi-person-check text-primary me-2"></i>
                            <strong>{{ __('messages.registered_count') }}:</strong><br>
                            <span class="text-muted">{{ $conference->registered }} / {{ $conference->max_participants }}</span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <i class="bi bi-calendar-check display-4 text-success mb-3"></i>
                        <h5>{{ __('messages.register_conference') }}</h5>
                        <p class="text-muted small">Užsiregistruokite ir dalyvaukite konferencijoje</p>
                        
                        @if(!$conference->is_past)
                            @if(!Auth::user()->conferences()->where('conference_id', $conference->id)->exists())
                                @if($conference->registered < $conference->max_participants)
                                    <form action="{{ route('client.conferences.register', $conference->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-lg w-100">
                                            <i class="bi bi-check-circle me-1"></i>
                                            {{ __('messages.register_conference') }}
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary btn-lg w-100" disabled>
                                        <i class="bi bi-x-circle me-1"></i>
                                        {{ __('messages.conference_full') }}
                                    </button>
                                @endif
                            @else
                                <button class="btn btn-outline-success btn-lg w-100" disabled>
                                    <i class="bi bi-check2-circle me-1"></i>
                                    Užsiregistruota
                                </button>
                            @endif
                        @else
                            <button class="btn btn-secondary btn-lg w-100" disabled>
                                {{ __('messages.past_conference') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
