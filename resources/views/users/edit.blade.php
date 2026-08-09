<x-app-layout>

@section('title', __('messages.edit_user'))

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">{{ __('messages.edit_user') }}</h3>
        <p class="text-muted">{{ $user->name }} — {{ $user->email }}</p>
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

            <form method="POST" action="{{ route('users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.role') }}</label>
                    <select name="role" class="form-select">
                        @php $role = old('role', $user->role); @endphp
                        <option value="employee" {{ $role == 'employee' ? 'selected' : '' }}>{{ __('messages.role_employee') }}</option>
                        <option value="manager" {{ $role == 'manager' ? 'selected' : '' }}>{{ __('messages.role_manager') }}</option>
                        <option value="admin" {{ $role == 'admin' ? 'selected' : '' }}>{{ __('messages.role_admin') }}</option>
                    </select>
                    @error('role')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">{{ __('messages.department') }}</label>
                    <select name="department_id" class="form-select">
                        <option value="">{{ __('messages.choose_department') }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}"
                                {{ old('department_id', $user->department_id) == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('department_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="d-flex gap-2">
                    <button class="btn btn-primary px-4">
                        <i class="bi bi-check-circle"></i>
                        {{ __('messages.save_edits') }}
                    </button>

                    <a href="{{ route('users.index') }}" class="btn btn-light px-4">{{ __('messages.cancel') }}</a>
                </div>

            </form>

        </div>
    </div>

</div>

</x-app-layout>
