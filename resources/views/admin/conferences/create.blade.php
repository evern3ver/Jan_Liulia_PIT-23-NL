@extends('layouts.app')

@section('title', __('messages.create_conference'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-plus-circle me-2"></i>
            {{ __('messages.create_conference') }}
        </h2>
        <p class="text-muted mb-0">{{ __('messages.admin_subsystem') }}</p>
    </div>
    <a href="{{ route('admin.conferences.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('messages.back') }}
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.conferences.store') }}" method="POST">
            @csrf
            
            @include('admin.conferences._form_fields', ['conference' => []])
            
            <hr>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.conferences.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>
                    {{ __('messages.cancel') }}
                </a>
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ __('messages.create') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
