<x-app-layout>

@section('title', __('messages.security'))

<div class="container-fluid" style="max-width:900px">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2 class="fw-bold mb-1 d-flex align-items-center gap-2">
                <i class="bi bi-shield-lock text-primary"></i>
                {{ __('messages.security') }}
            </h2>

            <p class="text-muted mb-0">
                {{ __('messages.security_manage_intro') }}
            </p>
        </div>

        <a href="{{ route('settings.index') }}"
           class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-arrow-right me-1"></i>
            {{ __('messages.back_to_settings') }}
        </a>

    </div>

    {{-- تغيير كلمة المرور --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">
                <i class="bi bi-key-fill text-primary me-2"></i>
                {{ __('messages.change_password') }}
            </h5>

            <form method="POST" action="{{ route('password.update') }}">

                @csrf
                @method('PUT')

                <div class="row g-4">

                    <div class="col-12">

                        <label class="form-label fw-semibold">
                            {{ __('messages.current_password') }}
                        </label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control @error('current_password','updatePassword') is-invalid @enderror">

                        @error('current_password','updatePassword')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            {{ __('messages.new_password') }}
                        </label>

                        <input
                            type="password"
                            name="password"
                            class="form-control @error('password','updatePassword') is-invalid @enderror">

                        @error('password','updatePassword')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">
                            {{ __('messages.confirm_password') }}
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control">

                    </div>

                </div>

                <div class="mt-4 d-flex align-items-center gap-3">

                    <button class="btn btn-primary px-4">

                        <i class="bi bi-check-circle me-1"></i>

                        {{ __('messages.save_changes') }}

                    </button>

                    @if(session('status') === 'password-updated')

                        <span class="text-success fw-semibold">

                            <i class="bi bi-check-circle-fill"></i>

                            {{ __('messages.password_updated') }}

                        </span>

                    @endif

                </div>

            </form>

        </div>

    </div>

    {{-- حالة الأمان --}}
    <div class="card border-0 shadow-sm rounded-4 mb-4">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-4">

                <i class="bi bi-shield-check text-success me-2"></i>

                {{ __('messages.security_status') }}

            </h5>

            <div class="row g-4">

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-envelope-check-fill text-success fs-2"></i>

                        <h6 class="fw-bold mt-3">
                            {{ __('messages.email') }}
                        </h6>

                        <span class="badge bg-success">

                            {{ auth()->user()->email_verified_at ? __('messages.verified') : __('messages.unverified') }}

                        </span>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-lock-fill text-primary fs-2"></i>

                        <h6 class="fw-bold mt-3">
                            {{ __('messages.password') }}
                        </h6>

                        <span class="badge bg-primary">

                            {{ __('messages.protected') }}

                        </span>

                    </div>

                </div>

                <div class="col-md-4">

                    <div class="border rounded-4 p-4 text-center h-100">

                        <i class="bi bi-laptop text-warning fs-2"></i>

                        <h6 class="fw-bold mt-3">
                            {{ __('messages.devices') }}
                        </h6>

                        <span class="badge bg-warning text-dark">

                            {{ __('messages.coming_soon') }}

                        </span>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- المنطقة الخطرة --}}
    <div class="card border-danger shadow-sm rounded-4">

        <div class="card-header bg-danger text-white">

            <h5 class="mb-0">

                <i class="bi bi-exclamation-triangle-fill me-2"></i>

                {{ __('messages.danger_zone') }}

            </h5>

        </div>

        <div class="card-body p-4">

            <div class="alert alert-danger">

                <i class="bi bi-exclamation-circle-fill me-2"></i>

                {{ __('messages.danger_zone_warning') }}

            </div>

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <h6 class="fw-bold mb-1">

                        {{ __('messages.delete_account_manage_title') }}

                    </h6>

                    <p class="text-muted mb-0">

                        {{ __('messages.delete_account_manage_desc') }}

                    </p>

                </div>

                <a href="{{ route('settings.danger') }}"
                   class="btn btn-danger rounded-pill px-4">

                    <i class="bi bi-arrow-left-circle me-2"></i>

                    {{ __('messages.enter_action') }}

                </a>

            </div>

        </div>

    </div>

</div>

</x-app-layout>