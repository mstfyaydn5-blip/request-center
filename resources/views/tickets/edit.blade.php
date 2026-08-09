<x-app-layout>

@section('title', __('messages.edit_request'))

@php
    $isStaff = auth()->user()->isManager() || auth()->user()->isAdmin();
@endphp

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">
            {{ __('messages.edit_request') }} #{{ $ticket->id }}
        </h3>
        <p class="text-muted">
            {{ $isStaff ? __('messages.edit_permission_staff') : __('messages.edit_permission_employee') }}
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">

            <form method="POST" action="{{ route('tickets.update', $ticket) }}">
                @csrf
                @method('PUT')

                {{-- Title --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.request_title') }}</label>
                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        value="{{ old('title', $ticket->title) }}"
                    >
                    @error('title')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.request_description') }}</label>
                    <textarea
                        name="description"
                        rows="5"
                        class="form-control"
                    >{{ old('description', $ticket->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Department --}}
                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.request_department') }}</label>
                    <select name="department_id" class="form-select">
                        <option value="">{{ __('messages.choose_department') }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id', $ticket->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="row">

                    {{-- Priority --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">{{ __('messages.priority') }}</label>
                        <select name="priority" class="form-select">
                            @php $priority = old('priority', $ticket->priority); @endphp
                            <option value="low" {{ $priority == 'low' ? 'selected' : '' }}>{{ __('messages.priority_low') }}</option>
                            <option value="medium" {{ $priority == 'medium' ? 'selected' : '' }}>{{ __('messages.priority_medium') }}</option>
                            <option value="high" {{ $priority == 'high' ? 'selected' : '' }}>{{ __('messages.priority_high') }}</option>
                            <option value="urgent" {{ $priority == 'urgent' ? 'selected' : '' }}>{{ __('messages.priority_urgent') }}</option>
                        </select>
                        @error('priority')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    {{-- Status (staff only) --}}
                    @if($isStaff)
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">{{ __('messages.status') }}</label>
                        <select name="status" class="form-select">
                            @php $status = old('status', $ticket->status); @endphp
                            <option value="new" {{ $status == 'new' ? 'selected' : '' }}>{{ __('messages.status_new') }}</option>
                            <option value="in_progress" {{ $status == 'in_progress' ? 'selected' : '' }}>{{ __('messages.status_in_progress') }}</option>
                            <option value="waiting_employee" {{ $status == 'waiting_employee' ? 'selected' : '' }}>{{ __('messages.status_waiting_employee') }}</option>
                            <option value="resolved" {{ $status == 'resolved' ? 'selected' : '' }}>{{ __('messages.status_resolved') }}</option>
                            <option value="closed" {{ $status == 'closed' ? 'selected' : '' }}>{{ __('messages.status_closed') }}</option>
                        </select>
                        @error('status')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>
                    @endif

                </div>

                {{-- Buttons --}}
                <div class="d-flex gap-2 mt-3">
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i>
                        {{ __('messages.save_edits') }}
                    </button>

                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-light px-4">
                        {{ __('messages.cancel') }}
                    </a>
                </div>

            </form>

            @if($isStaff)
            <form method="POST" action="{{ route('tickets.destroy', $ticket) }}"
                  class="mt-3 pt-3 border-top d-flex justify-content-end"
                  onsubmit="return confirm('{{ __('messages.delete_ticket_confirm') }}')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger px-4">
                    <i class="bi bi-trash"></i>
                    {{ __('messages.delete_request') }}
                </button>
            </form>
            @endif

        </div>
    </div>

</div>

</x-app-layout>
