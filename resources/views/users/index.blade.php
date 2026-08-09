<x-app-layout>

@section('title', __('messages.users_page_title'))

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">{{ __('messages.users_page_title') }}</h3>
            <p class="text-muted">{{ __('messages.users_page_subtitle') }}</p>
        </div>

        <a href="{{ route('invite-codes.index') }}" class="btn btn-primary">
            <i class="bi bi-person-plus"></i>
            {{ __('messages.invite_new_user') }}
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success rounded-4 shadow-sm">
            <i class="bi bi-check-circle-fill"></i>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- فلاتر --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('users.index') }}" class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('messages.role') }}</label>
                    <select name="role" class="form-select" onchange="this.form.submit()">
                        <option value="">-- {{ __('messages.all') }} --</option>
                        <option value="employee" {{ request('role') == 'employee' ? 'selected' : '' }}>{{ __('messages.role_employee') }}</option>
                        <option value="manager" {{ request('role') == 'manager' ? 'selected' : '' }}>{{ __('messages.role_manager') }}</option>
                        <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>{{ __('messages.role_admin') }}</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-bold">{{ __('messages.department') }}</label>
                    <select name="department_id" class="form-select" onchange="this.form.submit()">
                        <option value="">-- {{ __('messages.all') }} --</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" {{ request('department_id') == $department->id ? 'selected' : '' }}>
                                {{ $department->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    @if(request()->hasAny(['role', 'department_id']))
                        <a href="{{ route('users.index') }}" class="btn btn-light w-100">
                            <i class="bi bi-x-circle"></i>
                            {{ __('messages.clear_filter') }}
                        </a>
                    @endif
                </div>

            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('messages.name') }}</th>
                            <th>{{ __('messages.email') }}</th>
                            <th>{{ __('messages.role') }}</th>
                            <th>{{ __('messages.department') }}</th>
                            <th>{{ __('messages.join_date') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>
                                <strong>{{ $user->name }}</strong>
                                @if($user->id === auth()->id())
                                    <span class="badge bg-light text-dark border">{{ __('messages.you_badge') }}</span>
                                @endif
                            </td>
                            <td>{{ $user->email }}</td>
                            <td>
                                @switch($user->role)
                                    @case('employee') <span class="badge bg-primary">{{ __('messages.role_employee') }}</span> @break
                                    @case('manager') <span class="badge bg-warning text-dark">{{ __('messages.role_manager') }}</span> @break
                                    @case('admin') <span class="badge bg-danger">{{ __('messages.role_admin') }}</span> @break
                                @endswitch
                            </td>
                            <td>{{ $user->department?->name ?? '—' }}</td>
                            <td>{{ $user->created_at->format('Y-m-d') }}</td>
                            <td>
                                @if($user->id !== auth()->id())
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-warning" title="{{ __('messages.edit') }}">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('users.destroy', $user) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('{{ __('messages.delete_user_relation_confirm') }}')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="{{ __('messages.delete') }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary" title="{{ __('messages.your_profile') }}">
                                        <i class="bi bi-person"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">{{ __('messages.no_matching_users') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>

</div>

</x-app-layout>
