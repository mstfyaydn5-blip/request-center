<x-app-layout>

@section('title', __('messages.account'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-person-circle text-primary"></i>
                {{ __('messages.account') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.profile_page_subtitle') }}
            </p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back_to_settings') }}
        </a>

    </div>

    <div class="card border-0 shadow-sm rounded-4">

        <div class="card-body p-4">

            <div class="d-flex align-items-center mb-4">

                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold"
                     style="width:70px;height:70px;font-size:26px;">
                    {{ strtoupper(substr(auth()->user()->name,0,1)) }}
                </div>

                <div class="ms-3">

                    <h4 class="fw-bold mb-1">
                        {{ auth()->user()->name }}
                    </h4>

                    <div class="text-muted">
                        {{ auth()->user()->email }}
                    </div>

                </div>

            </div>

            <hr class="my-4">

            <div class="row g-4">

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-shield-check me-1"></i>
                        {{ __('messages.role') }}
                    </label>

                    <div class="form-control bg-light">

                        @switch(auth()->user()->role)
                            @case('admin')
                                {{ __('messages.role_admin') }}
                                @break

                            @case('manager')
                                {{ __('messages.role_manager') }}
                                @break

                            @default
                                {{ __('messages.role_employee') }}
                        @endswitch

                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-building me-1"></i>
                        {{ __('messages.department') }}
                    </label>

                    <div class="form-control bg-light">
                        {{ auth()->user()->department?->name ?? __('messages.not_specified') }}
                    </div>

                </div>

                <div class="col-md-6">

                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-event me-1"></i>
                        {{ __('messages.account_created_at') }}
                    </label>

                    <div class="form-control bg-light">
                        {{ auth()->user()->created_at->format('Y-m-d') }}
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layout>