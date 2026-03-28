@extends('layouts.app')

@section('title', __('messages.home'))

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">

            {{-- Hero --}}
            <div class="card border-0 text-center py-5 mb-4">
                <div class="card-body">
                    <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-primary bg-opacity-10"
                         style="width:64px;height:64px;">
                        <i class="bi bi-calendar-check fs-3 text-primary"></i>
                    </div>
                    <h1 class="h4 fw-semibold mb-2">{{ __('messages.welcome') }}</h1>
                    <p class="text-muted mb-0">{{ __('messages.welcome_subtitle') }}</p>
                </div>
            </div>

            {{-- Student info --}}
            <div class="card border-0 mb-4">
                <div class="card-body">
                    <p class="text-uppercase text-muted small fw-semibold mb-3" style="letter-spacing:.05em">
                        {{ __('messages.student_info') }}
                    </p>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bg-light rounded-3 p-3">
                                <p class="small text-muted mb-1">{{ __('messages.student_name') }}</p>
                                <p class="fw-semibold mb-0">Jan Liulia</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="bg-light rounded-3 p-3">
                                <p class="small text-muted mb-1">{{ __('messages.student_group') }}</p>
                                <p class="fw-semibold mb-0">PIT-23-NL</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Guest: login/register --}}
            @guest
                <div class="card border-0 mb-4">
                    <div class="card-body">
                        <p class="text-uppercase text-muted small fw-semibold mb-3" style="letter-spacing:.05em">
                            {{ __('messages.login') }} / {{ __('messages.register') }}
                        </p>
                        <p class="text-muted small mb-3">{{ __('messages.please_login_or_register') }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('login') }}" class="btn btn-primary flex-fill">
                                <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('messages.login') }}
                            </a>
                            <a href="{{ route('register') }}" class="btn btn-outline-secondary flex-fill">
                                <i class="bi bi-person-plus me-1"></i>{{ __('messages.register') }}
                            </a>
                        </div>
                    </div>
                </div>
            @endguest

            {{-- Authenticated: quick actions --}}
            @auth
                <div class="card border-0 mb-4">
                    <div class="card-body">
                        <p class="text-uppercase text-muted small fw-semibold mb-3" style="letter-spacing:.05em">
                            {{ __('messages.quick_actions') }}
                        </p>

                        @if(Auth::user()->isClient())
                            <div class="text-center py-3">
                                <i class="bi bi-calendar-event fs-1 text-success mb-2 d-block"></i>
                                <h5 class="fw-semibold">{{ __('messages.client_subsystem') }}</h5>
                                <p class="text-muted small mb-3">{{ __('messages.client_home_desc') }}</p>
                                <a href="{{ route('client.conferences.index') }}" class="btn btn-success px-4">
                                    {{ __('messages.view_conferences') }}
                                </a>
                            </div>
                        @endif

                        @if(Auth::user()->isEmployee())
                            <div class="text-center py-3">
                                <i class="bi bi-calendar-event fs-1 text-info mb-2 d-block"></i>
                                <h5 class="fw-semibold">{{ __('messages.employee_subsystem') }}</h5>
                                <p class="text-muted small mb-3">{{ __('messages.employee_home_desc') }}</p>
                                <a href="{{ route('employee.conferences.index') }}" class="btn btn-info text-white px-4">
                                    {{ __('messages.view_conferences') }}
                                </a>
                            </div>
                        @endif

                        @if(Auth::user()->isAdmin())
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3 text-center h-100">
                                        <i class="bi bi-calendar2-event fs-2 text-danger mb-2 d-block"></i>
                                        <h6 class="fw-semibold">{{ __('messages.manage_conferences') }}</h6>
                                        <p class="text-muted small mb-3">{{ __('messages.manage_conferences_desc') }}</p>
                                        <a href="{{ route('admin.conferences.index') }}" class="btn btn-danger btn-sm px-3">
                                            {{ __('messages.enter') }}
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="bg-light rounded-3 p-3 text-center h-100">
                                        <i class="bi bi-people fs-2 text-warning mb-2 d-block"></i>
                                        <h6 class="fw-semibold">{{ __('messages.manage_users') }}</h6>
                                        <p class="text-muted small mb-3">{{ __('messages.manage_users_desc') }}</p>
                                        <a href="{{ route('admin.users.index') }}" class="btn btn-warning btn-sm px-3">
                                            {{ __('messages.enter') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            @endauth

        </div>
    </div>
@endsection
