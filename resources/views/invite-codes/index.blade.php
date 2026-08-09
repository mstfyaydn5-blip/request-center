<x-app-layout>

@section('title', __('messages.invite_codes_page_title'))

<div class="container-fluid">

    <div class="mb-4">
        <h3 class="fw-bold">{{ __('messages.invite_codes_page_title') }}</h3>
        <p class="text-muted">{{ __('messages.invite_codes_intro') }}</p>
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

    {{-- Generate new code --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">
                <i class="bi bi-plus-circle text-primary"></i>
                {{ __('messages.generate_new_code') }}
            </h5>

            <form method="POST" action="{{ route('invite-codes.store') }}" class="row g-3 align-items-end">
                @csrf

                <div class="col-md-3">
                    <label class="form-label fw-bold">{{ __('messages.role') }}</label>
                    <select name="role" class="form-select" required>
                        <option value="employee" selected>{{ __('messages.role_employee') }}</option>
                        <option value="manager">{{ __('messages.role_manager') }}</option>
                        <option value="admin">{{ __('messages.role_admin') }}</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">{{ __('messages.department') }}</label>
                    <select name="department_id" class="form-select">
                        <option value="">{{ __('messages.choose_department') }}</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label fw-bold">{{ __('messages.expiry_date_optional') }}</label>
                    <input type="datetime-local" name="expires_at" class="form-control">
                </div>

                <div class="col-md-3">
                    <button class="btn btn-primary w-100">
                        <i class="bi bi-magic"></i>
                        {{ __('messages.generate_code_btn') }}
                    </button>
                </div>

            </form>
        </div>
    </div>

    {{-- List of codes --}}
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('messages.code') }}</th>
                            <th>{{ __('messages.role') }}</th>
                            <th>{{ __('messages.department') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.used_by_col') }}</th>
                            <th>{{ __('messages.expires_at_col') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($inviteCodes as $code)
                        <tr>
                            <td>
                                <code class="fs-6 user-select-all">{{ $code->code }}</code>
                                <button type="button" class="btn btn-sm btn-link p-0 ms-1"
                                        onclick="navigator.clipboard.writeText('{{ $code->code }}')" title="{{ __('messages.copy') }}">
                                    <i class="bi bi-clipboard"></i>
                                </button>
                            </td>
                            <td>
                                @switch($code->role)
                                    @case('employee') <span class="badge bg-primary">{{ __('messages.role_employee') }}</span> @break
                                    @case('manager') <span class="badge bg-warning text-dark">{{ __('messages.role_manager') }}</span> @break
                                    @case('admin') <span class="badge bg-danger">{{ __('messages.role_admin') }}</span> @break
                                @endswitch
                            </td>
                            <td>{{ $code->department?->name ?? '—' }}</td>
                            <td>
                                @if($code->used_by)
                                    <span class="badge bg-secondary">{{ __('messages.used') }}</span>
                                @elseif($code->expires_at && $code->expires_at->isPast())
                                    <span class="badge bg-dark">{{ __('messages.expired') }}</span>
                                @else
                                    <span class="badge bg-success">{{ __('messages.available') }}</span>
                                @endif
                            </td>
                            <td>{{ $code->usedBy?->name ?? '—' }}</td>
                            <td>{{ $code->expires_at?->format('Y-m-d H:i') ?? __('messages.no_expiry') }}</td>
                            <td>
                                @if(!$code->used_by)
                                <form method="POST" action="{{ route('invite-codes.destroy', $code) }}"
                                      onsubmit="return confirm('{{ __('messages.delete_code_confirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">{{ __('messages.no_codes_yet') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $inviteCodes->links() }}
            </div>
        </div>
    </div>

</div>

</x-app-layout>
