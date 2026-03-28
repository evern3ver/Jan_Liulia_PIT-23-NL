{{-- Reusable form fields for conference create/edit forms --}}

<div class="mb-3">
    <label for="title" class="form-label">{{ __('messages.title') }} <span class="text-danger">*</span></label>
    <input type="text" 
           class="form-control @error('title') is-invalid @enderror" 
           id="title" 
           name="title" 
           value="{{ old('title', $conference->title ?? '') }}"
           required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">{{ __('messages.description') }} <span class="text-danger">*</span></label>
    <textarea class="form-control @error('description') is-invalid @enderror" 
              id="description" 
              name="description" 
              rows="4"
              required>{{ old('description', $conference->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="lecturers" class="form-label">{{ __('messages.lecturers') }} <span class="text-danger">*</span></label>
    <input type="text" 
           class="form-control @error('lecturers') is-invalid @enderror" 
           id="lecturers" 
           name="lecturers" 
           value="{{ old('lecturers', $conference->lecturers ?? '') }}"
           placeholder="pvz.: Jonas Jonaitis, Petras Petraitis"
           required>
    @error('lecturers')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="mb-3">
            <label for="date" class="form-label">{{ __('messages.date') }} <span class="text-danger">*</span></label>
            <input type="date" 
                   class="form-control @error('date') is-invalid @enderror" 
                   id="date" 
                   name="date" 
                   value="{{ old('date', $conference->date ?? '') }}"
                   required>
            @error('date')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-6">
        <div class="mb-3">
            <label for="time" class="form-label">{{ __('messages.time') }} <span class="text-danger">*</span></label>
            <input type="time" 
                   class="form-control @error('time') is-invalid @enderror" 
                   id="time" 
                   name="time" 
                   value="{{ old('time', $conference->time ?? '') }}"
                   required>
            @error('time')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="mb-3">
    <label for="address" class="form-label">{{ __('messages.address') }} <span class="text-danger">*</span></label>
    <input type="text" 
           class="form-control @error('address') is-invalid @enderror" 
           id="address" 
           name="address" 
           value="{{ old('address', $conference->address ?? '') }}"
           placeholder="pvz.: Vilnius Tech Park, Antakalnio g. 17"
           required>
    @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="max_participants" class="form-label">{{ __('messages.max_participants') }} <span class="text-danger">*</span></label>
    <input type="number" 
           class="form-control @error('max_participants') is-invalid @enderror" 
           id="max_participants" 
           name="max_participants" 
           value="{{ old('max_participants', $conference->max_participants ?? '') }}"
           min="1"
           required>
    @error('max_participants')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
