@extends('layouts.app')

@section('title', __('messages.admin_dashboard'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-shield-lock me-2"></i>
            {{ __('messages.admin_dashboard') }}
        </h2>
        <p class="text-muted mb-0">{{ __('messages.admin_subsystem') }}</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('messages.back') }}
    </a>
</div>

<div class="row g-4">
    <!-- Conference management -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-primary">
            <div class="card-body text-center py-5">
                <i class="bi bi-calendar-event display-1 text-primary mb-4"></i>
                <h3 class="card-title">{{ __('messages.conference_management') }}</h3>
                <p class="card-text text-muted">
                    {{ __('messages.manage_conferences_desc') }}
                </p>
                <a href="{{ route('admin.conferences.index') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-arrow-right me-1"></i>
                    {{ __('messages.manage_conferences') }}
                </a>
            </div>
        </div>
    </div>

    <!-- User management -->
    <div class="col-md-6">
        <div class="card h-100 shadow-sm border-warning">
            <div class="card-body text-center py-5">
                <i class="bi bi-people display-1 text-warning mb-4"></i>
                <h3 class="card-title">{{ __('messages.user_management') }}</h3>
                <p class="card-text text-muted">
                    {{ __('messages.manage_conferences_desc') }}
                </p>
                <a href="{{ route('admin.users.index') }}" class="btn btn-warning btn-lg">
                    <i class="bi bi-arrow-right me-1"></i>
                    {{ __('messages.manage_users') }}
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
