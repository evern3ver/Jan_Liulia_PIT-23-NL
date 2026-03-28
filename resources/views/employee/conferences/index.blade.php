@extends('layouts.app')

@section('title', __('messages.employee_subsystem') . ' - ' . __('messages.conference_list'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>
            <i class="bi bi-calendar-event me-2"></i>
            {{ __('messages.conference_list') }}
        </h2>
        <p class="text-muted mb-0">
            {{ __('messages.employee_subsystem') }} - {{ __('messages.all_conferences') }}</p>
    </div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        {{ __('messages.back') }}
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="conferencesTable">
                <thead class="table-dark">
                    <tr>
                        <th>{{ __('messages.title') }}</th>
                        <th>{{ __('messages.date') }}</th>
                        <th>{{ __('messages.time') }}</th>
                        <th>{{ __('messages.address') }}</th>
                        <th>{{ __('messages.registered_count') }}</th>
                        <th>{{ __('messages.status') }}</th>
                        <th>{{ __('messages.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($conferences as $conference)
                        <tr>
                            <td>
                                <strong>{{ $conference->title }}</strong>
                            </td>
                            <td>{{ $conference->date }}</td>
                            <td>{{ $conference->time }}</td>
                            <td>{{ $conference->address }}</td>
                            <td>
                                <span class="badge bg-info">
                                    {{ $conference->registered }} / {{ $conference->max_participants }}
                                </span>
                            </td>
                            <td>
                                @if($conference->is_past)
                                    <span class="badge bg-secondary">{{ __('messages.past_conference') }}</span>
                                @else
                                    <span class="badge bg-success">{{ __('messages.upcoming_conference') }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('employee.conferences.show', $conference->id) }}"
                                   class="btn btn-sm btn-outline-info">
                                    <i class="bi bi-eye me-1"></i>
                                    {{ __('messages.view_conference') }}
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
