<x-app-layout>

@section('title', __('messages.edit') . ' - ' . __('messages.departments_page_title'))

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">{{ __('messages.edit') }} {{ __('messages.department') }}</h3>
        <p class="text-muted">{{ $department->name }}</p>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('departments.update', $department) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.department_name') }}</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.description') }}</label>
                    <textarea name="description" rows="3" class="form-control">{{ old('description', $department->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="active" value="1" id="active" {{ old('active', $department->active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">{{ __('messages.department_active_switch') }}</label>
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i>
                        {{ __('messages.save_edits') }}
                    </button>
                    <a href="{{ route('departments.index') }}" class="btn btn-light px-4">{{ __('messages.cancel') }}</a>
                </div>

            </form>

        </div>
    </div>

</div>

</x-app-layout>
