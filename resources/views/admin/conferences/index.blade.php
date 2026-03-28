@extends('layouts.app')

@section('title', __('messages.conference_management'))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>
                <i class="bi bi-calendar-event me-2"></i>
                {{ __('messages.conference_management') }}
            </h2>
            <p class="text-muted mb-0">{{ __('messages.admin_subsystem') }}</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary me-2">
                <i class="bi bi-arrow-left me-1"></i>
                {{ __('messages.back') }}
            </a>
            <a href="{{ route('admin.conferences.create') }}" class="btn btn-success">
                <i class="bi bi-plus-lg me-1"></i>
                {{ __('messages.create_conference') }}
            </a>
        </div>
    </div>

    <div class="row g-3">
        @foreach($conferences as $conference)
            @php
                $percent = $conference->max_participants > 0
                    ? round(($conference->registered / $conference->max_participants) * 100)
                    : 0;
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card h-100 hover-shadow">
                    <div class="card-body d-flex flex-column gap-3">

                        {{-- Header --}}
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <span class="text-muted small">#{{ $conference->id }}</span>
                                <h6 class="mb-0 mt-1 fw-semibold">{{ $conference->title }}</h6>
                            </div>
                            @if($conference->is_past)
                                <span class="badge bg-secondary">{{ __('messages.past_conference') }}</span>
                            @else
                                <span class="badge bg-success">{{ __('messages.upcoming_conference') }}</span>
                            @endif
                        </div>

                        {{-- Date & Time --}}
                        <div class="d-flex gap-3">
                        <span class="small text-muted">
                            <i class="bi bi-calendar3 me-1"></i>{{ $conference->date }}
                        </span>
                            <span class="small text-muted">
                            <i class="bi bi-clock me-1"></i>{{ $conference->time }}
                        </span>
                        </div>

                        {{-- Progress --}}
                        <div>
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="text-muted">{{ __('messages.registered_count') }}</span>
                                <span class="fw-semibold">{{ $conference->registered }} / {{ $conference->max_participants }}</span>
                            </div>
                            <div class="progress" style="height: 6px;">
                                <div class="progress-bar @if($percent >= 90) bg-danger @elseif($percent >= 60) bg-warning @else bg-success @endif"
                                     style="width: {{ $percent }}%"></div>
                            </div>
                            <div class="text-end small text-muted mt-1">{{ $percent }}%</div>
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex gap-2 mt-auto">
                            <a href="{{ route('admin.conferences.show', $conference->id) }}"
                               class="btn btn-sm btn-outline-info flex-fill" title="{{ __('messages.view_conference') }}">
                                <i class="bi bi-eye me-1"></i>{{ __('messages.view_conference') }}
                            </a>
                            <a href="{{ route('admin.conferences.edit', $conference->id) }}"
                               class="btn btn-sm btn-outline-warning" title="{{ __('messages.edit') }}">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if(!$conference->is_past)
                                <form action="{{ route('admin.conferences.destroy', $conference->id) }}"
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Ar tikrai norite ištrinti šią konferenciją?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            @else
                                <button class="btn btn-sm btn-outline-secondary" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
