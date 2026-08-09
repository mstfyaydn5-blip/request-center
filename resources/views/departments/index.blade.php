<x-app-layout>

@section('title', __('messages.departments_page_title'))

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">{{ __('messages.departments_page_title') }}</h3>
            <p class="text-muted">{{ __('messages.departments_page_subtitle') }}</p>
        </div>

        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i>
            {{ __('messages.new_department') }}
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

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>{{ __('messages.name') }}</th>
                            <th>{{ __('messages.description') }}</th>
                            <th>{{ __('messages.employees_count') }}</th>
                            <th>{{ __('messages.requests_count') }}</th>
                            <th>{{ __('messages.status') }}</th>
                            <th>{{ __('messages.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $department)
                        <tr>
                            <td><strong>{{ $department->name }}</strong></td>
                            <td>{{ $department->description ?: '—' }}</td>
                            <td>{{ $department->users()->count() }}</td>
                            <td>{{ $department->tickets()->count() }}</td>
                            <td>
                                @if($department->active)
                                    <span class="badge bg-success">{{ __('messages.active') }}</span>
                                @else
                                    <span class="badge bg-secondary">{{ __('messages.disabled') }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('departments.edit', $department) }}" class="btn btn-sm btn-warning">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('departments.destroy', $department) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('{{ __('messages.delete_department_relation_confirm') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">{{ __('messages.no_departments') }}</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $departments->links() }}
            </div>
        </div>
    </div>

</div>

</x-app-layout>
