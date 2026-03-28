@extends('layouts.app')

@section('title', __('messages.edit_conference'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-pencil me-2"></i>
            {{ __('messages.edit_conference') }}
        </h2>
        <p class="text-muted mb-0">{{ $conference->title }}</p>
    </div>
    <a href="{{ route('admin.conferences.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('messages.back') }}
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.conferences.update', $conference->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            @include('admin.conferences._form_fields', ['conference' => $conference])
            
            <hr>
            
            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('admin.conferences.index') }}" class="btn btn-secondary">
                    <i class="bi bi-x-lg me-1"></i>
                    {{ __('messages.cancel') }}
                </a>
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-check-lg me-1"></i>
                    {{ __('messages.save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
