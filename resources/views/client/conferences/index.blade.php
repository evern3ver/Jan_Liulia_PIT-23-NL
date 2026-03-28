@extends('layouts.app')

@section('title', __('messages.client_subsystem') . ' - ' . __('messages.conference_list'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-calendar-event me-2"></i>
            {{ __('messages.conference_list') }}
        </h2>
        <p class="text-muted mb-0">{{ __('messages.client_subsystem') }}</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('messages.back') }}
    </a>
</div>

@if($conferences->isEmpty())
    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        {{ __('messages.no_upcoming_conferences') }}
    </div>
@else
    <div class="row g-4">
        @foreach($conferences as $conference)
            <div class="col-md-6">
                <div class="card h-100 shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="bi bi-calendar-check me-2"></i>
                            {{ $conference->title }}
                        </h5>
                    </div>
                    <div class="card-body">
                        <p class="card-text">{{ Str::limit($conference->description, 150) }}</p>

                        <ul class="list-unstyled">
                            <li class="mb-2">
                                <i class="bi bi-person-video3 text-primary me-2"></i>
                                <strong>{{ __('messages.lecturers') }}:</strong> {{ $conference->lecturers }}
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-calendar text-primary me-2"></i>
                                <strong>{{ __('messages.date') }}:</strong> {{ $conference->date }}
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-clock text-primary me-2"></i>
                                <strong>{{ __('messages.time') }}:</strong> {{ $conference->time }}
                            </li>
                            <li class="mb-2">
                                <i class="bi bi-geo-alt text-primary me-2"></i>
                                <strong>{{ __('messages.address') }}:</strong> {{ $conference->address }}
                            </li>
                            <li>
                                <i class="bi bi-people text-primary me-2"></i>
                                <strong>{{ __('messages.registered_count') }}:</strong>
                                {{ $conference->registered }} / {{ $conference->max_participants }}
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex gap-2">
                            <a href="{{ route('client.conferences.show', $conference->id) }}"
                               class="btn btn-outline-primary flex-grow-1">
                                <i class="bi bi-eye me-1"></i>
                                {{ __('messages.view_conference') }}
                            </a>
                            @if(!Auth::user()->conferences()->where('conference_id', $conference->id)->exists())
                                @if($conference->registered < $conference->max_participants)
                                    <form action="{{ route('client.conferences.register', $conference->id) }}" method="POST" class="flex-grow-1">
                                        @csrf
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-check-circle me-1"></i>
                                            {{ __('messages.register_conference') }}
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-secondary flex-grow-1" disabled>
                                        <i class="bi bi-x-circle me-1"></i>
                                        {{ __('messages.conference_full') }}
                                    </button>
                                @endif
                            @else
                                <button class="btn btn-outline-success flex-grow-1" disabled>
                                    <i class="bi bi-check2-circle me-1"></i>
                                    {{ __('messages.registered') }}
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
